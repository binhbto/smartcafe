<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PaymentService
{
    private const OPEN = [
        'pending',
        'confirmed',
        'preparing',
        'ready'
    ];

    // Gọi trong transaction sau khi đã khóa order
    // và ghi nhận giao dịch thanh toán thành công.
    public function completeLocked(
    object $order,
    bool $allowStockPending = false
): void
    {
        $orderId = $order->id;

        $paid = (float) DB::table('payments')
            ->where('order_id', $orderId)
            ->where('status', 'completed')
            ->sum('amount');

        if (
            !in_array($order->status, self::OPEN, true) ||
            round($paid, 2) !== round(
                (float) $order->total_amount,
                2
            )
        ) {
            throw ValidationException::withMessages([
                'payment' => 'Đơn hàng chưa đủ điều kiện hoàn tất thanh toán.'
            ]);
        }

        $stockError = null;

try {

    DB::transaction(function () use ($orderId) {

        app(InventoryService::class)
            ->deductLocked($orderId);

    });

} catch (ValidationException $e) {

    if (!$allowStockPending) {

        throw $e;
    }

    $stockError = mb_substr(
        collect($e->errors())->flatten()->first()
            ?? 'Không thể xuất kho.',
        0,
        500
    );
}

// Chỉ chuyển sang pha chế khi đã trừ kho thành công
if ($stockError === null) {

    DB::table('barista_order_state')
        ->insertOrIgnore([
            'order_id' => $orderId,
            'preparation_status' => 'queue',
            'created_at' => now(),
            'updated_at' => now()
        ]);
}

        DB::table('orders')
    ->where('id', $orderId)
    ->update([
        'status' => 'completed',
        'stock_deduction_error' => $stockError,
        'completed_at' => now(),
        'updated_at' => now()
    ]);

        // Xác nhận khuyến mãi
        app(PromotionService::class)->confirm($orderId);

        // Giải phóng bàn
        $this->releaseTable($order);
    }

    private function releaseTable(object $order): void
    {
        if (!$order->table_id) {
            return;
        }

        $hasOtherOrders = DB::table('orders')
            ->where('table_id', $order->table_id)
            ->where('id', '!=', $order->id)
            ->whereIn('status', self::OPEN)
            ->exists();

        if (!$hasOtherOrders) {

            DB::table('cafe_tables')
                ->where('id', $order->table_id)
                ->where('status', 'occupied')
                ->update([
                    'status' => 'available',
                    'updated_at' => now()
                ]);
        }
    }
}
