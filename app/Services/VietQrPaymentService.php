<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class VietQrPaymentService
{
    public function create(int $orderId)
    {
        return DB::transaction(function () use ($orderId) {

            $order = DB::table('orders')
                ->where('id', $orderId)
                ->lockForUpdate()
                ->first();

            abort_unless($order, 404);

            if (!in_array($order->status, [
                'pending', 'confirmed', 'preparing', 'ready'
            ], true)) {

                throw ValidationException::withMessages([
                    'order' => 'Đơn hàng không thể thanh toán.'
                ]);
            }

            // Tính số tiền thực tế còn phải thu
            $paid = DB::table('payments')
                ->where('order_id', $orderId)
                ->where('status', 'completed')
                ->sum('amount');

            $amount = round(
                (float) $order->total_amount - (float) $paid,
                2
            );

            if ($amount <= 0 || floor($amount) != $amount) {
                throw ValidationException::withMessages([
                    'amount' => 'Số tiền thanh toán không hợp lệ.'
                ]);
            }

            // Sử dụng yêu cầu cũ nếu đã tạo QR
            $existing = DB::table('payment_requests')
                ->where('order_id', $orderId)
                ->where('status', 'pending')
                ->lockForUpdate()
                ->first();

            if ($existing) {

                if ((float) $existing->amount !== $amount) {
                    throw ValidationException::withMessages([
                        'amount' => 'Số tiền đơn hàng đã thay đổi. Cần đối soát QR cũ.'
                    ]);
                }

                return $existing;
            }

            // Lấy tài khoản đang bật từ cấu hình Admin
            $bank = app(VietQrSettings::class)->get(true);

            if (
                empty($bank['qr_enabled']) ||
                !isset(config('vietqr.banks', [])[$bank['bank_bin']]) ||
                !preg_match('/^[0-9]{4,30}$/', $bank['account_number']) ||
                trim($bank['account_name']) === ''
            ) {

                throw ValidationException::withMessages([
                    'payment_method' => 'Thanh toán QR chưa được bật hoặc cấu hình không hợp lệ.'
                ]);
            }

            $hasPreviousRequest = DB::table('payment_requests')
    ->where('order_id', $orderId)
    ->exists();

$reference = $hasPreviousRequest
    ? $order->order_code . '-' . Str::upper(Str::random(6))
    : $order->order_code;

            $id = DB::table('payment_requests')->insertGetId([
                'order_id' => $orderId,
                'payment_setting_id' => $bank['id'],
                'bank_name' => $bank['bank_name'],
                'bank_bin' => $bank['bank_bin'],
                'account_number' => $bank['account_number'],
                'account_name' => $bank['account_name'],
                'reference_code' => $reference,
                'amount' => $amount,
                'status' => 'pending',
                'created_at' => now(),
                'updated_at' => now()
            ]);

            return DB::table('payment_requests')
                ->where('id', $id)
                ->first();

        }, 3);
    }

    public function pending(int $orderId)
    {
        return DB::table('payment_requests')
            ->where('order_id', $orderId)
            ->where('status', 'pending')
            ->first();
    }

    public function imageUrl(object $payment): string
    {
        return 'https://img.vietqr.io/image/'
            . $payment->bank_bin . '-'
            . $payment->account_number
            . '-compact2.svg?'
            . http_build_query([
                'amount' => number_format(
                    $payment->amount, 0, '.', ''
                ),
                'addInfo' => $payment->reference_code,
                'accountName' => $payment->account_name
            ]);
    }

    // Gọi sau khi đã khóa bản ghi order trong transaction
    public function assertNoPending(int $orderId): void
    {
        $pending = DB::table('payment_requests')
            ->where('order_id', $orderId)
            ->where('status', 'pending')
            ->lockForUpdate()
            ->first();

        if ($pending) {
            throw ValidationException::withMessages([
                'order' =>
                    'Đơn đang chờ chuyển khoản. Hãy đối soát và hủy yêu cầu QR trước khi thay đổi đơn.'
            ]);
        }
    }
}
