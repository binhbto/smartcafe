<?php

namespace App\Services;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class InventoryService
{
    // Phải gọi trong transaction đã khóa đơn hàng.
    public function deductLocked(int $orderId): void
    {
        $items = DB::table('order_items')
            ->where('order_id', $orderId)
            ->where('status', '!=', 'cancelled')
            ->whereNull('stock_deducted_at')
            ->orderBy('id')
            ->lockForUpdate()
            ->get();

        if ($items->isEmpty()) {
            return;
        }

        $movements = [];
        $required = [];

        // Tính tổng nguyên liệu cần sử dụng
        foreach ($items as $item) {

            $recipes = DB::table('recipes')
                ->where(
                    'product_variant_id',
                    $item->product_variant_id
                )
                ->get();

            if ($recipes->isEmpty()) {

                throw ValidationException::withMessages([
                    'stock' => 'Chưa có định mức cho món: '
                        . $item->product_name
                ]);
            }

            foreach ($recipes as $recipe) {

                $ingredientId = (int) $recipe->ingredient_id;

                // Quy đổi sang số nguyên để tránh sai số thập phân
                $quantity = (int) round(
                    (float) $recipe->quantity * 1000
                ) * (int) $item->quantity;

                if ($quantity <= 0) {

                    throw ValidationException::withMessages([
                        'stock' => 'Định mức nguyên liệu không hợp lệ.'
                    ]);
                }

                $movements[] = [
                    'ingredient_id' => $ingredientId,
                    'order_item_id' => $item->id,
                    'quantity' => $quantity
                ];

                $required[$ingredientId] =
                    ($required[$ingredientId] ?? 0)
                    + $quantity;
            }
        }

        ksort($required);

        $stocks = [];

        // Khóa và kiểm tra toàn bộ nguyên liệu trước khi trừ
        foreach ($required as $ingredientId => $quantity) {

            $ingredient = DB::table('ingredients')
                ->where('id', $ingredientId)
                ->where('is_active', 1)
                ->lockForUpdate()
                ->first();

            if (!$ingredient) {

                throw ValidationException::withMessages([
                    'stock' => 'Nguyên liệu không còn khả dụng.'
                ]);
            }

            $stock = DB::table('inventory')
                ->where('ingredient_id', $ingredientId)
                ->lockForUpdate()
                ->first();

            if (
                !$stock ||
                (int) round($stock->stock_quantity * 1000)
                    < $quantity
            ) {

                throw ValidationException::withMessages([
                    'stock' => 'Không đủ nguyên liệu: '
                        . $ingredient->name
                ]);
            }

            $stocks[$ingredientId] = [
                'id' => $stock->id,
                'quantity' => (int) round(
                    $stock->stock_quantity * 1000
                )
            ];
        }

        // Trừ tồn kho và ghi lịch sử xuất kho
        foreach ($movements as $movement) {

            $ingredientId = $movement['ingredient_id'];

            $before = $stocks[$ingredientId]['quantity'];

            $after = $before - $movement['quantity'];

            DB::table('inventory')
                ->where('id', $stocks[$ingredientId]['id'])
                ->update([
                    'stock_quantity' => $after / 1000,
                    'updated_at' => now()
                ]);

            DB::table('inventory_transactions')->insert([
                'ingredient_id' => $ingredientId,
                'order_item_id' => $movement['order_item_id'],
               'user_id' => Auth::id(),
                'type' => 'export',
                'quantity_change' =>
                    -$movement['quantity'] / 1000,
                'stock_before' => $before / 1000,
                'stock_after' => $after / 1000,
                'note' => 'Xuất kho theo đơn hàng #' . $orderId,
                'created_at' => now()
            ]);

            $stocks[$ingredientId]['quantity'] = $after;
        }

        // Đánh dấu món đã được trừ kho
        DB::table('order_items')
            ->whereIn('id', $items->pluck('id'))
            ->update([
                'stock_deducted_at' => now(),
                'updated_at' => now()
            ]);
    }
}
