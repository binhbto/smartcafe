<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Services\PaymentService;
class SePayWebhookController extends Controller
{
    public function test(Request $request)
    {
        abort_unless(app()->isLocal(), 404);

        $key = (string) config('sepay.webhook_key');

        $authorization = (string) $request->header(
            'Authorization'
        );

        if (
            $key === '' ||
            !hash_equals('Apikey ' . $key, $authorization)
        ) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 401);
        }

        return response()->json([
            'success' => true,
            'message' => 'Kết nối thử nghiệm thành công'
        ]);
    }
    public function receive(Request $request)
{
    // Chỉ cho phép chạy trên môi trường Sandbox
    abort_unless(
        config('sepay.enabled') &&
        config('sepay.mode') === 'sandbox' &&
        config('sepay.sandbox_database') &&
        DB::connection()->getDatabaseName()
            === config('sepay.sandbox_database'),
        503
    );

    // Xác thực Webhook
    $key = (string) config('sepay.webhook_key');

    if (
        $key === '' ||
        !hash_equals(
            'Apikey ' . $key,
            (string) $request->header('Authorization')
        )
    ) {
        return response()->json([
            'success' => false,
            'message' => 'Unauthorized'
        ], 401);
    }

    $validator = \Illuminate\Support\Facades\Validator::make(
        $request->all(),
        [
            'id' => 'required|integer|min:1',
            'gateway' => 'required|string|max:100',
            'accountNumber' => 'required|string|max:30',
            'transferType' => 'required|in:in,out',
            'transferAmount' =>
                'required|integer|min:1|max:9999999999',
            'content' => 'required|string|max:1000',
            'referenceCode' => 'required|string|max:100',
            'subAccount' => 'nullable|string|max:100',
        ]
    );

    if ($validator->fails()) {
        return response()->json([
            'success' => false,
            'errors' => $validator->errors()
        ], 422);
    }

    $data = $validator->validated();

    $provider = 'sepay-sandbox';
    $eventId = (string) $data['id'];

    $result = DB::transaction(function () use (
        $data,
        $provider,
        $eventId
    ) {

        // 1. Lưu sự kiện và chống trùng Webhook
        $inserted = DB::table('payment_events')
            ->insertOrIgnore([
                'provider' => $provider,
                'event_id' => $eventId,
                'event_type' => 'received',
                'payload' => json_encode(
                    $data,
                    JSON_THROW_ON_ERROR
                ),
                'is_verified' => 1,
                'created_at' => now(),
            ]);

        if ($inserted !== 1) {

            $existing = DB::table('payment_events')
                ->where('provider', $provider)
                ->where('event_id', $eventId)
                ->lockForUpdate()
                ->first();

            if (!$existing) {
                throw new \RuntimeException(
                    'Không thể lưu sự kiện Webhook.'
                );
            }

            return 'duplicate_event';
        }

        // Cập nhật kết quả xử lý sự kiện
        $finish = function (
            string $status,
            ?int $paymentId = null
        ) use ($provider, $eventId) {

            DB::table('payment_events')
                ->where('provider', $provider)
                ->where('event_id', $eventId)
                ->update([
                    'event_type' => $status,
                    'payment_id' => $paymentId,
                    'processed_at' => now(),
                ]);

            return $status;
        };

        // 2. Chỉ xử lý giao dịch tiền vào
        if ($data['transferType'] !== 'in') {
            return $finish('ignored_transfer_out');
        }

        // 3. Kiểm tra tài khoản nhận tiền Sandbox
        if (
            strcasecmp(
                $data['gateway'],
                (string) config('sepay.sandbox_gateway')
            ) !== 0 ||

            $data['accountNumber'] !==
                (string) config('sepay.sandbox_account') ||

            !empty($data['subAccount'])
        ) {
            return $finish('invalid_bank_account');
        }

        // 4. Tìm yêu cầu QR theo nội dung chuyển khoản
        $reference = strtoupper(trim($data['content']));

        $candidate = DB::table('payment_requests')
            ->where('reference_code', $reference)
            ->first();

        if (
            !$candidate ||
            strtoupper($candidate->reference_code)
                !== $reference
        ) {
            return $finish('unmatched_reference');
        }

        // 5. Khóa đơn hàng trước
        $order = DB::table('orders')
            ->where('id', $candidate->order_id)
            ->lockForUpdate()
            ->first();

        if (!$order) {
            return $finish('order_not_found');
        }

        // Sau đó khóa yêu cầu thanh toán QR
        $qr = DB::table('payment_requests')
            ->where('id', $candidate->id)
            ->lockForUpdate()
            ->first();

        if (!$qr) {
            return $finish('request_not_found');
        }

        // 6. Kiểm tra thông tin ngân hàng
        if (
            $qr->bank_bin !==
                (string) config('sepay.sandbox_bank_bin') ||

            $qr->account_number !== $data['accountNumber']
        ) {
            return $finish('bank_mismatch');
        }

        // Dùng cùng quy tắc với xác nhận thủ công
        $bankRef = trim($data['referenceCode']);

        if ($bankRef === '') {
            return $finish('invalid_bank_reference');
        }

        $paymentCode = 'QR-' . hash(
            'sha256',
            strtoupper($bankRef)
        );

        $existingPayment = DB::table('payments')
            ->where('payment_code', $paymentCode)
            ->first();

        if ($existingPayment) {

            if (
                (int) $existingPayment->order_id
                    === (int) $order->id &&
                $existingPayment->status === 'completed' &&
                (float) $existingPayment->amount
                    === (float) $data['transferAmount'] &&
                $existingPayment->qr_content
                    === $qr->reference_code
            ) {
                return $finish(
                    'already_paid',
                    $existingPayment->id
                );
            }

            return $finish('duplicate_bank_reference');
        }

        // 7. Kiểm tra trạng thái đơn và QR
        if (
            $qr->status !== 'pending' ||
            !in_array($order->status, [
                'pending',
                'confirmed',
                'preparing',
                'ready'
            ], true)
        ) {
            return $finish('payment_requires_review');
        }

        // 8. Kiểm tra số tiền thực tế còn phải thu
        $paid = DB::table('payments')
            ->where('order_id', $order->id)
            ->where('status', 'completed')
            ->lockForUpdate()
            ->get(['amount'])
            ->sum('amount');

        $due = round(
            (float) $order->total_amount - (float) $paid,
            2
        );

        $amount = (float) $data['transferAmount'];

        if (
            $due <= 0 ||
            $due !== $amount ||
            (float) $qr->amount !== $amount
        ) {
            return $finish('amount_mismatch');
        }

        // 9. Ghi nhận thanh toán
        $paymentId = DB::table('payments')->insertGetId([
            'order_id' => $order->id,
            'payment_code' => $paymentCode,
            'method' => 'vietqr',
            'status' => 'completed',
            'amount' => $amount,
            'provider' => $provider,
            'provider_transaction_id' => $eventId,
            'qr_content' => $qr->reference_code,
            'paid_at' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 10. Cập nhật yêu cầu QR
        DB::table('payment_requests')
            ->where('id', $qr->id)
            ->update([
                'status' => 'paid',
                'paid_at' => now(),
                'updated_at' => now(),
            ]);

        // 11. Trừ kho và chuyển đơn sang pha chế
        app(PaymentService::class)->completeLocked(
            $order,
            true
        );

        return $finish('payment_completed', $paymentId);

    }, 3);

    return response()->json([
        'success' => true,
        'result' => $result
    ]);
}
}
