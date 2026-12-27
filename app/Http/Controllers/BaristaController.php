<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BaristaController extends Controller
{

    public function index(Request $request)
    {
        return view('barista.dashboard');
    }

    private function paidOrders()
    {
        return DB::table('orders')
            ->whereIn('source', ['cashier', 'qr'])
            ->whereIn('status', ['pending', 'completed'])
            ->where('total_amount', '>', 0)
            ->whereRaw("(SELECT COALESCE(SUM(p.amount),0) FROM payments p WHERE p.order_id = orders.id AND p.status = 'completed') >= orders.total_amount")
            ->whereExists(function ($q) {
                $q->selectRaw('1')->from('order_items as oi')
                    ->whereColumn('oi.order_id', 'orders.id')->where('oi.status', '!=', 'cancelled');
            });
    }

    private function lockedOrder(int $orderId)
    {
        $order = $this->paidOrders()->where('orders.id', $orderId)->lockForUpdate()->first();
        abort_unless($order, 404, 'Không tìm thấy đơn đã thanh toán hợp lệ.');
        return $order;
    }

    private function ensureState(int $orderId): object
    {
        DB::table('barista_order_state')->insertOrIgnore([
            'order_id' => $orderId, 'preparation_status' => 'queue',
            'created_at' => now(), 'updated_at' => now(),
        ]);
        return DB::table('barista_order_state')->where('order_id', $orderId)->lockForUpdate()->first();
    }

    public function board(Request $request): JsonResponse
    {
        $orders = $this->paidOrders()
            ->where(function ($q) {
                $q->where('orders.status', 'pending')
                  ->orWhereExists(function ($sq) {
                      $sq->selectRaw('1')->from('barista_order_state as bs')
                          ->whereColumn('bs.order_id', 'orders.id')
                          ->whereNull('bs.served_at');
                  });
            })
            ->orderBy('orders.created_at')->orderBy('orders.id')->limit(200)->get();
        $ids = $orders->pluck('id')->all();
        $items = count($ids) ? DB::table('order_items')->whereIn('order_id', $ids)
            ->where('status', '!=', 'cancelled')->orderBy('id')->get() : collect();
        $itemIds = $items->pluck('id')->all();
        $options = count($itemIds) ? DB::table('order_item_options')->whereIn('order_item_id', $itemIds)
            ->get()->groupBy('order_item_id') : collect();
        $states = count($ids) ? DB::table('barista_order_state')->whereIn('order_id', $ids)
            ->get()->keyBy('order_id') : collect();
        $tableIds = $orders->pluck('table_id')->filter()->all();
        $tables = count($tableIds) ? DB::table('cafe_tables')->whereIn('id', $tableIds)
            ->pluck('table_number', 'id') : collect();
        $byOrder = $items->groupBy('order_id');
        $result = [];
        foreach ($orders as $order) {
            $state = $states->get($order->id);
            // Do not treat historical completed orders without a KDS state as new orders.
            if ($order->status === 'completed' && (!$state || $state->served_at)) continue;
            if ($state && $state->served_at) continue;
            $status = $state->preparation_status ?? 'queue';
            $expanded = [];
            foreach ($byOrder->get($order->id, collect()) as $item) {
                $opts = $options->get($item->id, collect());
                $extract = fn($keyword, $fallback) => optional($opts->first(fn($o) => mb_stripos($o->option_group_name, $keyword) !== false))->option_name ?: $fallback;
                $toppings = $opts->filter(fn($o) => mb_stripos($o->option_group_name, 'topping') !== false)->pluck('option_name')->values()->all();
                $expanded[] = [
                    'uid' => (string)$item->id, 'name' => $item->product_name,
                    'quantity' => (int)$item->quantity,
                    'size' => $item->variant_name ?: $extract('Kích cỡ', 'M'),
                    'sugar' => $extract('đường', 'Mặc định'), 'ice' => $extract('đá', 'Mặc định'),
                    'toppings' => $toppings, 'note' => $item->note ?: '',
                    'done' => $status === 'ready',
                ];
            }
            if (!$expanded) continue;
            $channel = $order->order_type === 'dine_in'
                ? 'Tại quán • ' . ($tables->get($order->table_id) ?? 'Không rõ bàn')
                : ($order->order_type === 'takeaway' ? 'Mang đi' : 'Giao hàng');
            $result[] = [
                'id' => (string)$order->id, 'code' => $order->order_code,
                'seq' => (int)$order->id, 'channel' => $channel, 'status' => $status,
                'elapsedSeconds' => max(0, now()->timestamp - \Carbon\Carbon::parse($order->created_at)->timestamp),
                'notifiedCashier' => (bool)($state->notified_at ?? false),
                'items' => $expanded,
            ];
        }
        $stock = DB::table('products as p')->select('p.id', 'p.name', 'p.is_active as product_active', 'p.is_available')
            ->orderBy('p.name')->get()->map(fn($p) => [
                'id' => $p->id, 'name' => $p->name, 'group' => 'Sản phẩm',
                'outOfStock' => !(bool)$p->product_active || !(bool)$p->is_available,
            ]);
        $prepTimes = DB::table('barista_order_state')->join('orders', 'orders.id', '=', 'barista_order_state.order_id')
            ->whereNotNull('barista_order_state.started_at')
            ->whereNotNull('barista_order_state.completed_at')->orderByDesc('barista_order_state.completed_at')
            ->limit(50)->get(['barista_order_state.started_at', 'barista_order_state.completed_at'])
            ->map(fn($r) => max(0, \Carbon\Carbon::parse($r->started_at)->diffInSeconds(\Carbon\Carbon::parse($r->completed_at))))->all();
        return response()->json(['orders' => $result, 'stock' => $stock, 'prepTimes' => $prepTimes]);
    }

    public function accept(Request $request, int $orderId): JsonResponse
    {
        DB::transaction(function () use ($orderId) {
            $order = $this->lockedOrder($orderId);
            abort_unless($order->status === 'pending' || DB::table('barista_order_state')->where('order_id', $orderId)->exists(), 409, 'Đơn không còn chờ pha.');
            $state = $this->ensureState($orderId);
            abort_unless($state->preparation_status === 'queue' && !$state->served_at, 409, 'Đơn đã được nhận.');
            DB::table('barista_order_state')->where('order_id', $orderId)->update([
                'preparation_status' => 'brewing', 'started_at' => now(), 'updated_at' => now(),
            ]);
            DB::table('order_items')->where('order_id', $orderId)->where('status', 'pending')
                ->update(['status' => 'preparing', 'prepared_at' => now(), 'updated_at' => now()]);
        });
        return response()->json(['ok' => true]);
    }

    public function acceptBatch(Request $request): JsonResponse
    {
        $accepted = DB::transaction(function ()  {
            $orders = $this->paidOrders()->where(function ($q) { $q->where('orders.status', 'pending')->orWhereExists(fn($sq) => $sq->selectRaw('1')->from('barista_order_state as bs')->whereColumn('bs.order_id', 'orders.id')->where('bs.preparation_status', 'queue')->whereNull('bs.served_at')); })
                ->orderBy('orders.created_at')->orderBy('orders.id')->lockForUpdate()->limit(200)->get();
            $ids = [];
            foreach ($orders as $order) {
                $state = $this->ensureState((int)$order->id);
                if ($state->preparation_status !== 'queue' || $state->served_at) continue;
                DB::table('barista_order_state')->where('order_id', $order->id)->update([
                    'preparation_status' => 'brewing', 'started_at' => now(), 'updated_at' => now(),
                ]);
                DB::table('order_items')->where('order_id', $order->id)->where('status', 'pending')
                    ->update(['status' => 'preparing', 'prepared_at' => now(), 'updated_at' => now()]);
                $ids[] = $order->id;
                if (count($ids) === 3) break;
            }
            return $ids;
        });
        return response()->json(['ok' => true, 'accepted' => $accepted]);
    }

    public function complete(Request $request, int $orderId): JsonResponse
    {
        DB::transaction(function () use ($orderId) {
            $order = $this->lockedOrder($orderId);
            abort_unless($order->status === 'pending' || DB::table('barista_order_state')->where('order_id', $orderId)->exists(), 409);
            $state = $this->ensureState($orderId);
            abort_unless($state->preparation_status === 'brewing', 409, 'Đơn chưa được nhận pha.');
            DB::table('barista_order_state')->where('order_id', $orderId)->update([
                'preparation_status' => 'ready', 'completed_at' => now(), 'updated_at' => now(),
            ]);
            DB::table('order_items')->where('order_id', $orderId)->where('status', '!=', 'cancelled')
                ->update(['status' => 'ready', 'completed_at' => now(), 'updated_at' => now()]);
            DB::table('orders')->where('id', $orderId)->update([
                'status' => 'completed', 'completed_at' => now(), 'updated_at' => now(),
            ]);
        });
        return response()->json(['ok' => true]);
    }

    public function notify(Request $request, int $orderId): JsonResponse
    {
        DB::transaction(function () use ($orderId) {
            $this->lockedOrder($orderId);
            $state = $this->ensureState($orderId);
            abort_unless($state->preparation_status === 'ready' && !$state->served_at, 409);
            DB::table('barista_order_state')->where('order_id', $orderId)
                ->update(['notified_at' => now(), 'updated_at' => now()]);
        });
        return response()->json(['ok' => true]);
    }

    public function served(Request $request, int $orderId): JsonResponse
    {
        DB::transaction(function () use ($orderId) {
            $order = $this->lockedOrder($orderId);
            abort_unless($order->status === 'completed', 409);
            $state = $this->ensureState($orderId);
            abort_unless($state->preparation_status === 'ready' && !$state->served_at, 409, 'Đơn chưa sẵn sàng hoặc đã trả.');
            DB::table('barista_order_state')->where('order_id', $orderId)
                ->update(['served_at' => now(), 'updated_at' => now()]);
            DB::table('order_items')->where('order_id', $orderId)->where('status', 'ready')
                ->update(['status' => 'served', 'updated_at' => now()]);
        });
        return response()->json(['ok' => true]);
    }

    public function toggleStock(Request $request, int $productId): JsonResponse
    {
        DB::transaction(function () use ($productId) {
            $row = DB::table('products')->where('id', $productId)->lockForUpdate()->first();
            abort_unless($row, 404);
            abort_unless($row->is_active, 422, 'Món đã ngừng kinh doanh.');
            DB::table('products')->where('id', $productId)->update([
                'is_available' => !$row->is_available, 'stop_reason' => $row->is_available ? 'Barista báo hết món' : null, 'updated_at' => now(),
            ]);
        });
        return response()->json(['ok'=>true]);
    }
}
