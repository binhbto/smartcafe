<?php

namespace App\Http\Controllers;
use App\Services\PromotionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CustomerOrderController extends Controller
{
    private function table(string $token)
    {
        return DB::table('cafe_tables as t')
            ->where('t.qr_token', $token)
            ->where('t.status', '!=', 'inactive')
            ->select('t.id', 't.table_number')->first();
    }

    public function page(string $token)
    {
        abort_unless($this->table($token), 404, 'Mã QR chưa được gán với bàn hợp lệ.');
        return view('customer.order', compact('token'));
    }

    public function bootstrap(string $token)
    {
        $table = $this->table($token);
        abort_unless($table, 404);
        $categories = DB::table('categories')->where('is_active', 1)->orderBy('name')->get(['id', 'name']);
        $products = DB::table('products as p')
            ->join('categories as c', 'c.id', '=', 'p.category_id')

            ->where('p.is_active', 1)->where('c.is_active', 1)
            ->select('p.id', 'p.category_id', 'p.name', 'p.description', 'p.image', 'p.base_price',
                'p.is_available as available')
            ->orderBy('p.name')->get();
        $ids = $products->pluck('id')->all();
        $variants = DB::table('product_variants')->whereIn('product_id', $ids)->where('is_active', 1)
            ->get(['id', 'product_id', 'name', 'extra_price'])->groupBy('product_id');
        $groups = DB::table('product_option_groups as pog')
            ->join('option_groups as g', 'g.id', '=', 'pog.option_group_id')
            ->whereIn('pog.product_id', $ids)->where('g.is_active', 1)
            ->select('pog.product_id', 'g.id', 'g.name', 'g.selection_type', 'g.is_required', 'g.min_select', 'g.max_select')
            ->get()->groupBy('product_id');
        $groupIds = $groups->flatten()->pluck('id')->unique()->all();
        $values = DB::table('option_values')->whereIn('option_group_id', $groupIds)->where('is_active', 1)
            ->get(['id', 'option_group_id', 'name', 'extra_price'])->groupBy('option_group_id');
        foreach ($products as $product) {
            $product->variants = $variants->get($product->id, collect())->values();
            $product->groups = $groups->get($product->id, collect())->map(function ($g) use ($values) {
                $g->values = $values->get($g->id, collect())->values();
                return $g;
            })->values();
        }
        $promotionService = app(PromotionService::class);

foreach ($products as $product) {

    $variant = $product->variants->first();

    $price = (float) $product->base_price
        + (float) ($variant->extra_price ?? 0);

    $product->promotion = $product->available
        ? $promotionService->calculate([
            [
                'product_id' => $product->id,
                'quantity' => 1,
                'line_total' => $price,
            ],
        ], false, null, 'product', true)
        : null;
}
        return response()->json(['table' => $table, 'categories' => $categories, 'products' => $products]);
    }
    private function priceItems(array $data): array
{
    $lines = []; $subtotal = 0;
            foreach ($data['items'] as $input) {
                $product = DB::table('products as p')->join('categories as c', 'c.id', '=', 'p.category_id')
                    ->where('p.id', $input['product_id'])->where('p.is_active', 1)
                    ->where('c.is_active', 1)->where('p.is_available', 1)
                    ->select('p.id', 'p.name', 'p.base_price')->first();
                if (!$product) throw ValidationException::withMessages(['items' => 'Một món không còn bán.']);
                $variant = null;
                if (!empty($input['variant_id'])) {
                    $variant = DB::table('product_variants')->where('id', $input['variant_id'])
                        ->where('product_id', $product->id)->where('is_active', 1)->first();
                    if (!$variant) throw ValidationException::withMessages(['items' => 'Size sản phẩm không hợp lệ.']);
                }
                $variantCount = DB::table('product_variants')->where('product_id', $product->id)->where('is_active', 1)->count();
                if ($variantCount && !$variant) throw ValidationException::withMessages(['items' => 'Vui lòng chọn size sản phẩm.']);
                $selectedIds = $input['option_value_ids'] ?? [];
                $groups = DB::table('product_option_groups as pg')->join('option_groups as g', 'g.id', '=', 'pg.option_group_id')
                    ->where('pg.product_id', $product->id)->where('g.is_active', 1)->get(['g.*']);
                $selected = collect();
                foreach ($groups as $group) {
                    $chosen = DB::table('option_values')->where('option_group_id', $group->id)
                        ->where('is_active', 1)->whereIn('id', $selectedIds)->get();
                    $n = $chosen->count();
                    $min = max((int) $group->min_select, $group->is_required ? 1 : 0);
                    $max = $group->selection_type === 'single' ? 1 : ($group->max_select ?? 999);
                    if ($n < $min || $n > $max) throw ValidationException::withMessages(['items' => 'Số lựa chọn cho '.$group->name.' không hợp lệ.']);
                    foreach ($chosen as $v) $selected->push(['id' => $v->id, 'group' => $group->name, 'name' => $v->name, 'price' => (float) $v->extra_price]);
                }
                if ($selected->count() !== count($selectedIds)) throw ValidationException::withMessages(['items' => 'Có tùy chọn không thuộc sản phẩm.']);
                $unit = (float) $product->base_price + (float) ($variant->extra_price ?? 0);
                $optionsTotal = $selected->sum('price');
                $lineTotal = ($unit + $optionsTotal) * $input['quantity'];
                $subtotal += $lineTotal;
                $lines[] = compact('product', 'variant', 'unit', 'optionsTotal', 'lineTotal', 'selected', 'input');
            }

    return [
        'lines' => $lines,
        'subtotal' => $subtotal,
    ];
}
public function quote(Request $request, string $token)
{
    abort_unless($this->table($token), 404);

    $data = $request->validate([
        'items' => 'required|array|min:1|max:40',
        'items.*.product_id' => 'required|integer',
        'items.*.variant_id' => 'nullable|integer',
        'items.*.option_value_ids' => 'sometimes|array|max:30',
        'items.*.option_value_ids.*' => 'integer',
        'items.*.quantity' => 'required|integer|min:1|max:30',
        'items.*.note' => 'nullable|string|max:500',
    ]);

    $priced = $this->priceItems($data);

    $items = array_map(fn ($line) => [
        'product_id' => $line['product']->id,
        'quantity' => $line['input']['quantity'],
        'line_total' => $line['lineTotal'],
    ], $priced['lines']);

    $result = app(PromotionService::class)
        ->calculate($items);

    return response()->json($result);
}
    public function store(Request $request, string $token)
    {
        $table = $this->table($token);
        abort_unless($table, 404);
        $data = $request->validate([
            'expected_total' => 'required|numeric|gt:0',
            'customer_name' => 'required|string|min:1|max:100',
            'items' => 'required|array|min:1|max:40',
            'items.*.product_id' => 'required|integer',
            'items.*.variant_id' => 'nullable|integer',
            'items.*.option_value_ids' => 'sometimes|array|max:30',
            'items.*.option_value_ids.*' => 'integer|distinct',
            'items.*.quantity' => 'required|integer|min:1|max:30',
            'items.*.note' => 'nullable|string|max:500',
        ]);
        $result = DB::transaction(function () use ($data, $table) {
            $priced = $this->priceItems($data);

$lines = $priced['lines'];
$subtotal = $priced['subtotal'];
            $now = now();
            $activeTable = DB::table('cafe_tables')
    ->where('id', $table->id)
    ->lockForUpdate()
    ->first();

if (!$activeTable || $activeTable->status === 'inactive') {
    throw ValidationException::withMessages([
        'table' => 'Bàn đã ngừng nhận đơn hàng.'
    ]);
}
            $orderId = DB::table('orders')->insertGetId([
                'order_code' => 'QR-'.Str::upper(Str::random(12)), 'table_id' => $table->id,
                'user_id' => null,
                'order_type' => 'dine_in', 'source' => 'qr', 'status' => 'pending',
                'subtotal' => $subtotal, 'discount_total' => 0, 'total_amount' => $subtotal,
                'customer_name' => $data['customer_name'],
                'note' => 'Khách: '.$data['customer_name'], 'created_at' => $now, 'updated_at' => $now,
            ]);
            foreach ($lines as $line) {
                $itemId = DB::table('order_items')->insertGetId([
                    'order_id' => $orderId, 'product_variant_id' => $line['variant']->id ?? null,
                    'product_name' => $line['product']->name, 'variant_name' => $line['variant']->name ?? null,
                    'quantity' => $line['input']['quantity'], 'unit_price' => $line['unit'],
                    'options_total' => $line['optionsTotal'], 'discount_amount' => 0,
                    'line_total' => $line['lineTotal'], 'status' => 'pending',
                    'note' => $line['input']['note'] ?? null, 'created_at' => $now, 'updated_at' => $now,
                ]);
                foreach ($line['selected'] as $v) DB::table('order_item_options')->insert([
                    'order_item_id' => $itemId, 'option_value_id' => $v['id'],
                    'option_group_name' => $v['group'], 'option_name' => $v['name'],
                    'extra_price' => $v['price'], 'created_at' => $now, 'updated_at' => $now,
                ]);
            }
            $promotion = app(PromotionService::class)
    ->applyToOrder(
        $orderId,
        null,
        array_map(fn ($line) => [
            'product_id' => $line['product']->id,
            'quantity' => $line['input']['quantity'],
            'line_total' => $line['lineTotal'],
        ], $lines)
    );

// Kiểm tra giá không thay đổi so với lúc khách xác nhận.
if (abs(
    (float) $promotion['total_amount']
    - (float) $data['expected_total']
) > 0.001) {
    throw ValidationException::withMessages([
        'items' => 'Giá hoặc khuyến mãi đã thay đổi. Vui lòng kiểm tra lại giỏ hàng.',
    ]);
}

return [
    'id' => $orderId,
    'subtotal' => $promotion['subtotal'],
    'discount' => $promotion['discount_amount'],
    'promotion_name' => $promotion['promotion_name'],
    'total' => $promotion['total_amount'],
];
        });
        $owned = session('customer_order_ids', []);
        $owned[] = $result['id'];
        session(['customer_order_ids' => array_slice(array_unique($owned), -30)]);
        return response()->json([
    'order_id' => $result['id'],
    'subtotal' => $result['subtotal'],
    'discount_amount' => $result['discount'],
    'promotion_name' => $result['promotion_name'],
    'total_amount' => $result['total'],
    'payment_status' => 'pending',
], 201);
    }

    public function status(int $orderId)
    {
        abort_unless(in_array($orderId, session('customer_order_ids', [])), 403);
        $order = DB::table('orders')->where('id', $orderId)->first();
        abort_unless($order && $order->source === 'qr', 404);
        $paid = DB::table('payments')->where('order_id', $orderId)->where('status', 'completed')->sum('amount');
        $state = DB::table('barista_order_state')->where('order_id', $orderId)->first();
        return response()->json([
            'order_code' => $order->order_code, 'order_status' => $order->status,
            'paid' => (float) $paid >= (float) $order->total_amount,
            'preparation_status' => $state->preparation_status ?? 'queue',
            'served' => !empty($state->served_at),
        ]);
    }
}
