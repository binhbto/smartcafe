<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class PromotionService
{
    public function calculate(
        array $items,
        bool $lock = false,
        ?int $excludeOrderId = null,
        ?string $scope = null,
        bool $previewProduct = false
    ): array {
        if ($lock && DB::transactionLevel() === 0) {
            throw new \LogicException(
                'Phải tính khuyến mãi trong transaction.'
            );
        }

        $now = now();

        $subtotal = round(
            array_sum(array_column($items, 'line_total')),
            2
        );

        $result = [
            'promotion_id' => null,
            'promotion_name' => null,
            'promotion_code' => null,
            'subtotal' => $subtotal,
            'discount_amount' => 0,
            'total_amount' => $subtotal,
        ];

        // Đơn hàng không có sản phẩm.
        if ($subtotal <= 0) {
            return $result;
        }

        // Lấy chương trình khuyến mãi còn hiệu lực.
        $query = DB::table('promotions')
            ->where('is_active', 1)
            ->where('start_at', '<=', $now)
            ->where('end_at', '>=', $now)
            ->orderBy('id');
        if ($scope !== null) {
            $query->where('scope', $scope);
        }
        if ($lock) {
            $query->lockForUpdate();
        }

        $promotions = $query->get();

        foreach ($promotions as $promotion) {

            // Kiểm tra giá trị đơn hàng tối thiểu.
            if (
                !$previewProduct &&
                $subtotal < $promotion->min_order_amount
            ) {
                continue;
            }

            // Kiểm tra khung giờ áp dụng.
            $time = $now->format('H:i:s');
            $start = $promotion->daily_start_time;
            $end = $promotion->daily_end_time;

            if ($start && $end) {

                $validTime = $start <= $end
                    ? ($time >= $start && $time <= $end)
                    : ($time >= $start || $time <= $end);

                if (!$validTime) {
                    continue;
                }
            } elseif (
                ($start && $time < $start) ||
                ($end && $time > $end)
            ) {
                continue;
            }

            // Chưa hỗ trợ giới hạn theo từng khách hàng.
            if ($promotion->per_customer_limit !== null) {
                continue;
            }

            // Kiểm tra giới hạn lượt sử dụng.
            if ($promotion->usage_limit !== null) {

                $usageQuery = DB::table('order_discounts')
                    ->where('promotion_id', $promotion->id)
                    ->whereIn('status', ['reserved', 'applied']);

                if ($excludeOrderId !== null) {
                    $usageQuery->where(
                        'order_id',
                        '!=',
                        $excludeOrderId
                    );
                }

                if ($lock) {
                    $usageQuery->lockForUpdate();
                }

                $used = $usageQuery
                    ->pluck('order_id')
                    ->unique()
                    ->count();

                if ($used >= $promotion->usage_limit) {
                    continue;
                }
            }

            // Mặc định áp dụng trên toàn bộ đơn hàng.
            $eligibleItems = $items;
            $eligibleAmount = $subtotal;

            // Khuyến mãi theo sản phẩm.
            if ($promotion->scope === 'product') {

                $productQuery = DB::table('promotion_products')
                    ->where('promotion_id', $promotion->id);

                if ($lock) {
                    $productQuery->lockForUpdate();
                }

                $productIds = $productQuery
                    ->pluck('product_id')
                    ->map(fn($id) => (int) $id)
                    ->toArray();

                $eligibleItems = array_filter(
                    $items,
                    fn($item) => in_array(
                        (int) $item['product_id'],
                        $productIds,
                        true
                    )
                );

                $eligibleAmount = array_sum(
                    array_column($eligibleItems, 'line_total')
                );

                if ($eligibleAmount <= 0) {
                    continue;
                }
            }

            $discount = 0;

            // Giảm theo phần trăm.
            if ($promotion->discount_type === 'percentage') {

                $discount = $eligibleAmount
                    * min(100, max(0, $promotion->discount_value))
                    / 100;
            }

            // Giảm số tiền cố định.
            elseif ($promotion->discount_type === 'fixed') {

                if ($promotion->scope === 'product') {

                    foreach ($eligibleItems as $item) {

                        $discount += min(
                            $item['line_total'],
                            $promotion->discount_value
                                * $item['quantity']
                        );
                    }
                } else {

                    $discount = $promotion->discount_value;
                }
            }

            // Kiểm tra giới hạn giảm giá tối đa.
            if ($promotion->max_discount_amount !== null) {

                $discount = min(
                    $discount,
                    $promotion->max_discount_amount
                );
            }

            // Làm tròn theo đơn vị VNĐ.
            $discount = min(
                floor($eligibleAmount),
                floor($subtotal),
                round(max(0, $discount))
            );

            // Quy trình thanh toán hiện tại chưa hỗ trợ đơn 0đ.
            if ($subtotal - $discount <= 0) {
                continue;
            }

            // Tự động chọn khuyến mãi có lợi nhất.
            if ($discount > $result['discount_amount']) {

                $result = [
                    'min_order_amount' => $promotion->min_order_amount,
                    'promotion_id' => $promotion->id,
                    'promotion_name' => $promotion->name,
                    'promotion_code' => $promotion->code,
                    'subtotal' => $subtotal,
                    'discount_amount' => $discount,
                    'total_amount' => round(
                        $subtotal - $discount,
                        2
                    ),
                ];
            }
        }

        return $result;
    }
    public function applyToOrder(
        int $orderId,
        ?int $userId = null,
        ?array $trustedItems = null
    ): array {
        if (DB::transactionLevel() === 0) {
            throw new \LogicException(
                'Phải áp dụng khuyến mãi trong transaction.'
            );
        }

        $order = DB::table('orders')
            ->where('id', $orderId)
            ->lockForUpdate()
            ->first();

        if (!$order || !in_array(
            $order->status,
            ['pending', 'confirmed'],
            true
        )) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'order' => 'Đơn hàng không còn được chỉnh sửa.',
            ]);
        }

        // Không tự tính lại khuyến mãi cho đơn đã thu tiền.
        $payment = DB::table('payments')
            ->where('order_id', $orderId)
            ->where('status', 'completed')
            ->lockForUpdate()
            ->first();

        if ($payment) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'order' => 'Đơn đã thanh toán, không thể tính lại khuyến mãi.',
            ]);
        }

        $existingDiscounts = DB::table('order_discounts')
            ->where('order_id', $orderId)
            ->whereIn('status', ['reserved', 'applied'])
            ->lockForUpdate()
            ->get();

        // Bảo vệ các khoản giảm giá từ dữ liệu cũ.
        if (
            $existingDiscounts->contains('status', 'applied') ||
            (
                (float) $order->discount_total > 0 &&
                $existingDiscounts->isEmpty()
            )
        ) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'order' => 'Đơn có giảm giá cũ, không thể tự tính lại.',
            ]);
        }

        // Lấy giá và sản phẩm từ CSDL.
        $items = DB::table('order_items as i')
            ->leftJoin(
                'product_variants as v',
                'v.id',
                '=',
                'i.product_variant_id'
            )
            ->where('i.order_id', $orderId)
            ->where('i.status', '!=', 'cancelled')
            ->select(
                'v.product_id',
                'i.quantity',
                'i.line_total',
                'i.discount_amount'
            )
            ->lockForUpdate()
            ->get();

        if ($items->contains(
            fn($item) => (float) $item->discount_amount > 0
        )) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'order' => 'Đơn có giảm giá riêng từng món từ dữ liệu cũ.',
            ]);
        }

        // Tìm chương trình khuyến mãi phù hợp nhất.
        $result = $this->calculate(
            $trustedItems ?? $items->map(fn($item) => (array) $item)->all(),
            true,
            $orderId
        );

        // Hủy lượt giữ chỗ cũ trước khi ghi nhận mức giảm mới.
        $this->reverse($orderId);

        // Lưu khuyến mãi mới.
        if ($result['promotion_id'] !== null) {

            DB::table('order_discounts')->insert([
                'order_id' => $orderId,
                'promotion_id' => $result['promotion_id'],
                'promotion_name' => $result['promotion_name'],
                'promotion_code' => $result['promotion_code'],
                'discount_amount' => $result['discount_amount'],
                'status' => 'reserved',
                'applied_by' => $userId,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // Cập nhật tổng tiền đơn hàng.
        DB::table('orders')
            ->where('id', $orderId)
            ->update([
                'subtotal' => $result['subtotal'],
                'discount_total' => $result['discount_amount'],
                'total_amount' => $result['total_amount'],
                'updated_at' => now(),
            ]);

        return $result;
    }


    public function confirm(int $orderId): void
    {
        DB::table('order_discounts')
            ->where('order_id', $orderId)
            ->where('status', 'reserved')
            ->update([
                'status' => 'applied',
                'applied_at' => now(),
                'updated_at' => now(),
            ]);
    }


    public function reverse(int $orderId): void
    {
        DB::table('order_discounts')
            ->where('order_id', $orderId)
            ->where('status', 'reserved')
            ->update([
                'status' => 'reversed',
                'reversed_at' => now(),
                'updated_at' => now(),
            ]);
    }
}
