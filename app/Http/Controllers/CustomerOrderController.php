<?php

namespace App\Http\Controllers;

use App\Services\PromotionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use App\Services\VietQrSettings;
use App\Services\VietQrPaymentService;

class CustomerOrderController extends Controller
{
    private function table(string $token)
    {
        return DB::table('cafe_tables as t')
            ->where('t.qr_token', $token)
            ->where('t.status', '!=', 'inactive')
            ->select('t.id', 't.table_number')->first();
    }
    private function activeCustomerSession(): ?array
    {
        $session = session('customer_session');

        if (!$session) {
            return null;
        }

        $now = now()->timestamp;

        // Phiên tối đa 6 giờ
        if ($now - $session['started_at'] >= 21600) {
            return null;
        }

        $owned = session('customer_order_ids', []);

        // Chưa đặt món: hết hạn sau 30 phút không hoạt động
        if (empty($owned)) {
            return $now - $session['last_activity'] >= 1800
                ? null
                : $session;
        }

        $orders = DB::table('orders as o')
            ->leftJoin(
                'barista_order_state as b',
                'b.order_id',
                '=',
                'o.id'
            )
            ->whereIn('o.id', $owned)
            ->where('o.table_id', $session['table_id'])
            ->where('o.source', 'qr')
            ->get([
                'o.status',
                'o.updated_at',
                'b.served_at'
            ]);

        $finished = $orders->isNotEmpty()
            && $orders->every(
                fn($order) =>
                $order->status === 'cancelled'
                    || !empty($order->served_at)
            );

        if ($finished) {
            $lastActivity = $session['last_activity'];

            foreach ($orders as $order) {
                $finishedAt = $order->status === 'cancelled'
                    ? $order->updated_at
                    : $order->served_at;

                $lastActivity = max(
                    $lastActivity,
                    strtotime($finishedAt)
                );
            }

            if ($now - $lastActivity >= 3600) {
                return null;
            }
        }

        return $session;
    }

    private function requireCustomerSession(
        ?int $tableId = null
    ): array {
        $session = $this->activeCustomerSession();

        abort_unless(
            $session,
            403,
            'Phiên gọi món đã hết hạn.'
        );

        if ($tableId !== null) {
            abort_unless(
                (int) $session['table_id'] === $tableId,
                403,
                'Phiên gọi món không thuộc bàn này.'
            );
        }

        return $session;
    }

    private function touchCustomerSession(): void
    {
        session([
            'customer_session.last_activity' => now()->timestamp
        ]);
    }
    public function startSession(Request $request, string $token)
    {
        $table = $this->table($token);

        abort_unless($table, 404);

        $session = $this->activeCustomerSession();

        // Cùng phiên, cùng bàn thì tiếp tục sử dụng
        if (
            $session &&
            (int) $session['table_id'] === (int) $table->id
        ) {
            $this->touchCustomerSession();

            return response()->json([
                'customer_name' => $session['customer_name'],
                'order_ids' => session('customer_order_ids', [])
            ]);
        }

        // Chỉ yêu cầu tên khi tạo phiên mới
        $data = $request->validate([
            'customer_name' => 'required|string|max:100'
        ], [
            'customer_name.required' => 'Vui lòng nhập tên khách hàng.',
            'customer_name.max' => 'Tên khách hàng quá dài.'
        ]);

        // Xóa thông tin phiên cũ
        session()->forget([
            'customer_session',
            'customer_order_ids'
        ]);

        // Tạo phiên mới
        session([
            'customer_session' => [
                'id' => (string) Str::uuid(),
                'table_id' => $table->id,
                'customer_name' => trim($data['customer_name']),
                'started_at' => now()->timestamp,
                'last_activity' => now()->timestamp,
            ],

            'customer_order_ids' => []
        ]);

        return response()->json([
            'customer_name' => trim($data['customer_name']),
            'order_ids' => []
        ], 201);
    }

    public function page(string $token)
    {
        abort_unless($this->table($token), 404, 'Mã QR chưa được gán với bàn hợp lệ.');
        return view('customer.order', compact('token'));
    }
    public function createQr(int $orderId)
    {
        $customerSession = $this->requireCustomerSession();
        $owned = array_map(
            'intval',
            session('customer_order_ids', [])
        );

        abort_unless(in_array($orderId, $owned, true), 403);

        $order = DB::table('orders')
            ->where('id', $orderId)
            ->where('table_id', $customerSession['table_id'])
            ->where('source', 'qr')
            ->first();

        abort_unless($order, 404);

        app(VietQrPaymentService::class)->create($orderId);

        return $this->status($orderId);
    }
    public function bootstrap(string $token)
    {
        $table = $this->table($token);
        abort_unless($table, 404);
        $categories = DB::table('categories')->where('is_active', 1)->orderBy('name')->get(['id', 'name']);
        $products = DB::table('products as p')
            ->join('categories as c', 'c.id', '=', 'p.category_id')

            ->where('p.is_active', 1)->where('c.is_active', 1)
            ->select(
                'p.id',
                'p.category_id',
                'p.name',
                'p.description',
                'p.image',
                'p.base_price',
                'p.is_available as available'
            )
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
        $lines = [];
        $subtotal = 0;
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
                if ($n < $min || $n > $max) throw ValidationException::withMessages(['items' => 'Số lựa chọn cho ' . $group->name . ' không hợp lệ.']);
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
    private function promotionItems(array $lines): array
    {
        return array_map(fn($line) => [
            'product_id' => $line['product']->id,
            'quantity' => $line['input']['quantity'],
            'line_total' => $line['lineTotal'],
        ], $lines);
    }
    private function findMergeOrder(
        int $tableId,
        bool $lock = false
    ): ?array {

        $owned = session('customer_order_ids', []);

        if (empty($owned)) {
            return null;
        }

        // Chỉ xét đơn gần nhất thuộc phiên hiện tại
        $order = DB::table('orders')
            ->whereIn('id', $owned)
            ->where('table_id', $tableId)
            ->where('source', 'qr')
            ->orderByDesc('id')
            ->when($lock, fn($q) => $q->lockForUpdate())
            ->first();

        if (!$order || $order->status !== 'pending') {
            return null;
        }

        // Đã có giao dịch thanh toán
        $payment = DB::table('payments')
            ->where('order_id', $order->id)
            ->when($lock, fn($q) => $q->lockForUpdate())
            ->first();

        if ($payment) {
            return null;
        }

        // Đã từng phát hành mã QR thanh toán
        $qrRequest = DB::table('payment_requests')
            ->where('order_id', $order->id)
            ->when($lock, fn($q) => $q->lockForUpdate())
            ->first();

        if ($qrRequest) {
            return null;
        }

        // Đã được chuyển sang bộ phận pha chế
        $barista = DB::table('barista_order_state')
            ->where('order_id', $order->id)
            ->when($lock, fn($q) => $q->lockForUpdate())
            ->first();

        if ($barista) {
            return null;
        }

        // Kiểm tra giảm giá đã được ghi nhận
        $discounts = DB::table('order_discounts')
            ->where('order_id', $order->id)
            ->whereIn('status', ['reserved', 'applied'])
            ->when($lock, fn($q) => $q->lockForUpdate())
            ->get();

        if (
            $discounts->contains('status', 'applied') ||
            (
                (float) $order->discount_total > 0 &&
                $discounts->isEmpty()
            )
        ) {
            return null;
        }

        // Lấy toàn bộ món của đơn cũ
        $items = DB::table('order_items as i')
            ->leftJoin(
                'product_variants as v',
                'v.id',
                '=',
                'i.product_variant_id'
            )
            ->where('i.order_id', $order->id)
            ->orderBy('i.id')
            ->when($lock, fn($q) => $q->lockForUpdate())
            ->get([
                'i.id',
                'v.product_id',
                'i.quantity',
                'i.line_total',
                'i.discount_amount',
                'i.status',
                'i.updated_at'
            ]);

        if (
            $items->isEmpty() ||
            $items->contains(
                fn($item) =>
                !$item->product_id ||
                    $item->status !== 'pending' ||
                    (float) $item->discount_amount > 0
            )
        ) {
            return null;
        }

        // Xác định phiên bản hiện tại của đơn cũ
        $revision = hash('sha256', json_encode([
            $order->id,
            $order->subtotal,
            $order->discount_total,
            $order->total_amount,
            $items->all()
        ]));

        return [
            'order' => $order,

            'items' => $items->map(fn($item) => [
                'product_id' => $item->product_id,
                'quantity' => $item->quantity,
                'line_total' => $item->line_total
            ])->all(),

            'revision' => $revision
        ];
    }
    public function quote(Request $request, string $token)
    {
        $table = $this->table($token);

        abort_unless($table, 404);

        $this->requireCustomerSession((int) $table->id);

        $data = $request->validate([
            'items' => 'required|array|min:1|max:40',
            'items.*.product_id' => 'required|integer',
            'items.*.variant_id' => 'nullable|integer',
            'items.*.option_value_ids' => 'sometimes|array|max:30',
            'items.*.option_value_ids.*' => 'integer|distinct',
            'items.*.quantity' => 'required|integer|min:1|max:30',
            'items.*.note' => 'nullable|string|max:500',
        ]);

        $priced = $this->priceItems($data);

        // Các món khách vừa chọn
        $newItems = $this->promotionItems(
            $priced['lines']
        );

        // Tìm đơn cũ có thể gộp
        $merge = $this->findMergeOrder(
            (int) $table->id
        );

        // Tính khuyến mãi trên toàn bộ món cũ và mới
        $allItems = $merge
            ? array_merge($merge['items'], $newItems)
            : $newItems;

        $result = app(PromotionService::class)->calculate(
            $allItems,
            false,
            $merge ? (int) $merge['order']->id : null
        );

        $result['merge_order_id'] =
            $merge['order']->id ?? null;

        $result['merge_order_code'] =
            $merge['order']->order_code ?? null;

        $result['merge_revision'] =
            $merge['revision'] ?? null;

        $result['existing_total'] =
            (float) ($merge['order']->total_amount ?? 0);

        $result['cart_subtotal'] =
            $priced['subtotal'];

        $this->touchCustomerSession();

        return response()
            ->json($result)
            ->header('Cache-Control', 'no-store');
    }
    public function store(Request $request, string $token)
    {
        $table = $this->table($token);
        abort_unless($table, 404);
        $customerSession = $this->requireCustomerSession(
            (int) $table->id
        );
        $data = $request->validate([

            'expected_total' => 'required|numeric|gt:0',
            'expected_merge_revision' => [
                'present',
                'nullable',
                'string',
                'size:64'
            ],
            'customer_name' => 'required|string|min:1|max:100',
            'items' => 'required|array|min:1|max:40',
            'items.*.product_id' => 'required|integer',
            'items.*.variant_id' => 'nullable|integer',
            'items.*.option_value_ids' => 'sometimes|array|max:30',
            'items.*.option_value_ids.*' => 'integer|distinct',
            'items.*.quantity' => 'required|integer|min:1|max:30',
            'items.*.note' => 'nullable|string|max:500',
        ]);
        $data['customer_name'] = $customerSession['customer_name'];
        $result = DB::transaction(function () use ($data, $table) {

            $activeTable = DB::table('cafe_tables')
                ->where('id', $table->id)
                ->lockForUpdate()
                ->first();

            if (!$activeTable || $activeTable->status === 'inactive') {
                throw ValidationException::withMessages([
                    'table' => 'Bàn đã ngừng nhận đơn hàng.'
                ]);
            }
            $merge = $this->findMergeOrder(
                (int) $table->id,
                true
            );

            if (
                ($merge['revision'] ?? null)
                !== $data['expected_merge_revision']
            ) {
                throw ValidationException::withMessages([
                    'items' =>
                    'Đơn hàng đã thay đổi. Vui lòng kiểm tra lại giỏ hàng.'
                ]);
            }

            $priced = $this->priceItems($data);

            $lines = $priced['lines'];

            $subtotal = $priced['subtotal'];

            $now = now();

            $newItems = $this->promotionItems($lines);

            $allItems = $merge
                ? array_merge($merge['items'], $newItems)
                : $newItems;
            if ($merge) {

                // Gộp món vào hóa đơn cũ
                $orderId = (int) $merge['order']->id;
            } else {

                // Tạo hóa đơn mới
                $orderId = DB::table('orders')->insertGetId([
                    'order_code' => 'QR-' . Str::upper(Str::random(12)),
                    'table_id' => $table->id,
                    'user_id' => null,
                    'order_type' => 'dine_in',
                    'source' => 'qr',
                    'status' => 'pending',

                    'subtotal' => $subtotal,
                    'discount_total' => 0,
                    'total_amount' => $subtotal,

                    'customer_name' => $data['customer_name'],
                    'note' => 'Khách: ' . $data['customer_name'],

                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
            foreach ($lines as $line) {
                $itemId = DB::table('order_items')->insertGetId([
                    'order_id' => $orderId,
                    'product_variant_id' => $line['variant']->id ?? null,
                    'product_name' => $line['product']->name,
                    'variant_name' => $line['variant']->name ?? null,
                    'quantity' => $line['input']['quantity'],
                    'unit_price' => $line['unit'],
                    'options_total' => $line['optionsTotal'],
                    'discount_amount' => 0,
                    'line_total' => $line['lineTotal'],
                    'status' => 'pending',
                    'note' => $line['input']['note'] ?? null,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
                foreach ($line['selected'] as $v) DB::table('order_item_options')->insert([
                    'order_item_id' => $itemId,
                    'option_value_id' => $v['id'],
                    'option_group_name' => $v['group'],
                    'option_name' => $v['name'],
                    'extra_price' => $v['price'],
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
            $promotion = app(PromotionService::class)
                ->applyToOrder(
                    $orderId,
                    null,
                    $allItems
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
                'merged' => $merge !== null,
            ];
        });
        $owned = session('customer_order_ids', []);
        $owned[] = $result['id'];
        session([
            'customer_order_ids' => array_values(
                array_unique($owned)
            )
        ]);
        $this->touchCustomerSession();
        return response()->json([
            'order_id' => $result['id'],
            'subtotal' => $result['subtotal'],
            'discount_amount' => $result['discount'],
            'promotion_name' => $result['promotion_name'],
            'total_amount' => $result['total'],
            'payment_status' => 'pending',
            'merged' => $result['merged'],
        ], $result['merged'] ? 200 : 201);
    }

    public function status(int $orderId)
{
    $customerSession = $this->requireCustomerSession();

    $owned = array_map(
        'intval',
        session('customer_order_ids', [])
    );

    abort_unless(in_array($orderId, $owned, true), 403);

    $order = DB::table('orders')
        ->where('id', $orderId)
        ->where('table_id', $customerSession['table_id'])
        ->where('source', 'qr')
        ->first();

    abort_unless($order, 404);

    return response()
        ->json($this->orderStatusData($order))
        ->header('Cache-Control', 'no-store');
}
private function orderStatusData(object $order): array
{
    $orderId = (int) $order->id;

    $paid = (float) DB::table('payments')
        ->where('order_id', $orderId)
        ->where('status', 'completed')
        ->sum('amount');

    $due = max(0, round(
        (float) $order->total_amount - $paid,
        2
    ));

    $state = DB::table('barista_order_state')
        ->where('order_id', $orderId)
        ->first();

    $service = app(VietQrPaymentService::class);

    $qrRequest = $service->pending($orderId);

    $isPaid = $paid >= (float) $order->total_amount
        && $order->status !== 'cancelled';

    $canPay = !$isPaid
        && $due > 0
        && in_array($order->status, [
            'pending',
            'confirmed',
            'preparing',
            'ready'
        ], true);

    $payment = null;

    if (
        $canPay &&
        $qrRequest &&
        (float) $qrRequest->amount === $due
    ) {
        $payment = [
            'bank_name' => $qrRequest->bank_name,
            'account_number' => $qrRequest->account_number,
            'account_name' => $qrRequest->account_name,
            'amount' => $qrRequest->amount,
            'reference_code' => $qrRequest->reference_code,
            'qr_url' => $service->imageUrl($qrRequest),
            'status' => $qrRequest->status
        ];
    }

    $items = DB::table('order_items')
        ->where('order_id', $orderId)
        ->orderBy('id')
        ->get([
            'product_name',
            'variant_name',
            'quantity',
            'line_total',
            'status',
            'note'
        ]);

    return [
        'order_id' => $orderId,

        'created_at' => $order->created_at,

        'items' => $items,

        'subtotal' => $order->subtotal,

        'discount_total' => $order->discount_total,

        'order_code' => $order->order_code,

        'order_status' => $order->status,

        'total_amount' => $order->total_amount,

        'paid' => $isPaid,

        'remaining_amount' => $due,

        'qr_enabled' => $canPay
            && !$qrRequest
            && floor($due) == $due
            && app(VietQrSettings::class)->isEnabled(),

        'has_pending_qr' => (bool) $qrRequest,

        'payment_request' => $payment,

        'preparation_status' =>
            $state->preparation_status ?? 'queue',

        'served' => !empty($state->served_at)
    ];
}
public function sessionOrders(string $token)
{
    $table = $this->table($token);

    abort_unless($table, 404);

    $customerSession = $this->activeCustomerSession();

    if (
        !$customerSession ||
        (int) $customerSession['table_id'] !== (int) $table->id
    ) {
        return response()->json([
            'active' => false,
            'orders' => [],
            'table_number' => $table->table_number,
        ])->header('Cache-Control', 'no-store');
    }

    $owned = session('customer_order_ids', []);

    $orders = DB::table('orders')
        ->whereIn('id', $owned)
        ->where('table_id', $table->id)
        ->where('source', 'qr')
        ->orderByDesc('id')
        ->get()
        ->map(fn ($order) =>
            $this->orderStatusData($order)
        );

    return response()->json([
        'active' => true,
        'table_number' => $table->table_number,
        'customer_name' => $customerSession['customer_name'],
        'orders' => $orders
    ])->header('Cache-Control', 'no-store');
}
}
