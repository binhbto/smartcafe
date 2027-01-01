<?php

namespace App\Http\Controllers;
use App\Services\PromotionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use App\Services\VietQrPaymentService;
use App\Services\VietQrSettings;
use App\Services\PaymentService;

class IntegratedCashierController extends Controller
{
    private const OPEN = ['pending','confirmed','preparing','ready'];

    public function pos(Request $request, CashierController $cashier)
    {
        $data = $cashier->bootstrap()->getData(true);
        $categories = collect($data['categories'])->map(fn ($row) => (object)$row);
        $groups = collect($data['option_groups'])->map(function ($row) use ($data) {
            $group = (object)$row;
            $group->values = collect($data['option_values'])->where('option_group_id',$group->id)->values();
            return $group;
        });
        $products = collect($data['products'])->groupBy('id')->map(function ($rows) use ($categories,$groups) {
            $product = (object)$rows->first();
            $product->category = $categories->firstWhere('id',$product->category_id);
            $product->variants = $rows->map(fn ($row) => (object)['id'=>$row['variant_id'],'name'=>$row['variant_name'],'extra_price'=>$row['extra_price']])->values();
            $product->optionGroups = $groups->where('product_id',$product->id)->values();
            return $product;
        })->values();
        $tables = DB::table('cafe_tables')->whereNotIn('status',['inactive','reserved'])->orderBy('table_number')->get(['id','table_number','status']);
        $recentOrders = DB::table('orders as o')->leftJoin('cafe_tables as t','t.id','=','o.table_id')->whereDate('o.created_at',today())->latest('o.created_at')->limit(6)->get(['o.order_code','o.total_amount','t.table_number']);
        $editing = null;
        if ($request->filled('order_id')) {
            $editing = DB::table('orders')->where('id',$request->integer('order_id'))->first();
            abort_unless($editing && in_array($editing->status,['pending','confirmed'],true) && in_array($editing->order_type,['dine_in','takeaway'],true),404);
        }
        $promotionService = app(PromotionService::class);

foreach ($products as $product) {

    $variant = $product->variants->first();

    $price = (float) $product->base_price
        + (float) ($variant->extra_price ?? 0);

    $product->promotion = $promotionService->calculate([
        [
            'product_id' => $product->id,
            'quantity' => 1,
            'line_total' => $price,
        ],
    ], false, null, 'product', true);
}
        return view('cashier.pos',compact('categories','products','tables','recentOrders','editing'));
    }
public function quote(
    Request $request,
    CashierController $cashier
) {
    $data = $request->validate([
        'order_id' => 'nullable|integer|exists:orders,id',
        'items' => 'required|array|min:1|max:50',
        'items.*.variant_id' => 'required|integer',
        'items.*.quantity' => 'required|integer|min:1|max:99',
        'items.*.options' => 'nullable|array|max:20',
        'items.*.options.*' => 'integer',
    ]);

    $catalog = $cashier->bootstrap()->getData(true);

    $variants = collect($catalog['products'])
        ->keyBy('variant_id');

    $groups = collect($catalog['option_groups']);

    $options = collect($catalog['option_values'])
        ->keyBy('id');

    $items = [];

    // Nếu thêm món vào đơn cũ, tính trên toàn bộ đơn.
    if (!empty($data['order_id'])) {

        $order = DB::table('orders')
            ->where('id', $data['order_id'])
            ->first();

        if (!$order || !in_array(
            $order->status,
            ['pending', 'confirmed']
        ) || DB::table('payments')
            ->where('order_id', $order->id)
            ->where('status', 'completed')
            ->exists()) {

            throw ValidationException::withMessages([
                'order' => 'Đơn không còn được chỉnh sửa.',
            ]);
        }

        $items = DB::table('order_items as i')
            ->leftJoin(
                'product_variants as v',
                'v.id',
                '=',
                'i.product_variant_id'
            )
            ->where('i.order_id', $order->id)
            ->where('i.status', '!=', 'cancelled')
            ->get([
                'v.product_id',
                'i.quantity',
                'i.line_total',
            ])
            ->map(fn ($item) => (array) $item)
            ->all();
    }

    foreach ($data['items'] as $item) {

        $variant = $variants->get($item['variant_id']);

        if (!$variant) {
            throw ValidationException::withMessages([
                'items' => 'Sản phẩm không còn khả dụng.',
            ]);
        }

        $productGroups = $groups->where(
            'product_id',
            $variant['id']
        );

        $selectedIds = array_map(
            'intval',
            $item['options'] ?? []
        );

        if (count($selectedIds) !== count(array_unique($selectedIds))) {
            throw ValidationException::withMessages([
                'items' => 'Tùy chọn bị trùng.',
            ]);
        }

        $optionsTotal = 0;
        $selectedCounts = [];

        foreach ($selectedIds as $optionId) {

            $option = $options->get($optionId);

            if (!$option || !$productGroups->contains(
                'id',
                $option['option_group_id']
            )) {
                throw ValidationException::withMessages([
                    'items' => 'Tùy chọn không hợp lệ.',
                ]);
            }

            $groupId = $option['option_group_id'];

            $selectedCounts[$groupId] =
                ($selectedCounts[$groupId] ?? 0) + 1;

            $optionsTotal += (float) $option['extra_price'];
        }

        foreach ($productGroups as $group) {

            $count = $selectedCounts[$group['id']] ?? 0;

            $min = max(
                (int) $group['min_select'],
                (int) $group['is_required']
            );

            $max = $group['selection_type'] === 'single'
                ? 1
                : ($group['max_select'] ?? 999);

            if ($count < $min || $count > $max) {
                throw ValidationException::withMessages([
                    'items' => 'Số tùy chọn không hợp lệ.',
                ]);
            }
        }

        $price = (float) $variant['base_price']
            + (float) $variant['extra_price']
            + $optionsTotal;

        $items[] = [
            'product_id' => $variant['id'],
            'quantity' => $item['quantity'],
            'line_total' => round(
                $price * $item['quantity'],
                2
            ),
        ];
    }

    $result = app(PromotionService::class)
        ->calculate(
            $items,
            false,
            $data['order_id'] ?? null
        );

    return response()->json($result);
}
    public function store(Request $request, CashierController $cashier)
    {
        $data = $request->validate([
            'expected_total' => 'required|numeric|gt:0',
            'action'=>'required|in:send_barista,pay_now',
            'checkout_key'=>'required|uuid',
            'order_id'=>'nullable|integer|exists:orders,id',
            'payment_method'=>'nullable|required_if:action,pay_now|in:cash,vietqr',
            'order_type'=>'required|in:dine_in,takeaway',
            'table_id'=>'nullable|required_if:order_type,dine_in|integer|exists:cafe_tables,id',
            'cash_received'=>'nullable|numeric|min:0|max:9999999999',
            'order_note'=>'nullable|string|max:500',
            'items'=>'required|array|min:1|max:50',
            'items.*.variant_id'=>'required|integer|exists:product_variants,id',
            'items.*.quantity'=>'required|integer|min:1|max:99',
            'items.*.options'=>'nullable|array|max:20',
            'items.*.options.*'=>'integer|exists:option_values,id',
            'items.*.note'=>'nullable|string|max:500',
        ]);
        return DB::transaction(function () use ($request,$cashier,$data) {
            // Serialize retries from the same cashier for a new checkout.
            DB::table('users')->where('id',$request->user()->id)->lockForUpdate()->first();
            $code = 'POS-'.strtoupper(substr(hash('sha256',$request->user()->id.'|'.$data['checkout_key']),0,16));
            $existing = DB::table('orders')->where('order_code',$code)->first();
            if ($existing) return response()->json(['success'=>true,'payment_url'=>route('cashier.payment',['order_id'=>$existing->id])]);
            $editing = null;
            if (!empty($data['order_id'])) {
                $editing = DB::table('orders')->where('id',$data['order_id'])->lockForUpdate()->first();
                if (DB::table('audit_logs')->where('user_id',$request->user()->id)->where('entity_id',$data['order_id'])->where('action','cashier_add_items')->where('reason',$code)->exists()) return response()->json(['success'=>true,'payment_url'=>route('cashier.payment',['order_id'=>$data['order_id']])]);
                if (!$editing || !in_array($editing->status,['pending','confirmed'],true) || DB::table('payments')->where('order_id',$editing->id)->where('status','completed')->exists()) {
                    throw ValidationException::withMessages(['order_id'=>'Chỉ thêm món cho đơn chưa thanh toán và chưa pha chế.']);
                }
            }
            if (
    $data['action'] === 'pay_now'
    && ($data['payment_method'] ?? null) === 'vietqr'
    && !app(VietQrSettings::class)->isEnabled()
) {
    throw ValidationException::withMessages([
        'payment_method' =>
            'Thanh toán QR đang bị tắt bởi quản trị viên.'
    ]);
}
            $request->merge([
                'customer_name'=>'Khách tại quầy',
                'order_id'=>$editing?->id,
                'table_id'=>$editing ? $editing->table_id : ($data['table_id']??null),
                'order_type'=>$editing ? $editing->order_type : $data['order_type'],
                'items'=>array_map(fn ($item) => [
                    'variant_id'=>$item['variant_id'],'quantity'=>$item['quantity'],
                    'option_value_ids'=>$item['options']??[],'note'=>$item['note']??null
                ],$data['items'])
            ]);
            $created = $cashier->addItems($request,$code)->getData(true);
            if (abs(
    (float) $created['total_amount']
    - (float) $data['expected_total']
) > 0.001) {

    throw ValidationException::withMessages([
        'items' => 'Giá hoặc khuyến mãi đã thay đổi. Vui lòng cập nhật lại giỏ hàng.',
    ]);
}
            $id = $created['order_id'];
            if ($editing) $this->audit($request,$id,'cashier_add_items',$code);
            if (!$editing &&
    $data['action'] === 'pay_now' &&
    $data['payment_method'] === 'cash' &&
    empty($created['promotion_id'])) {
                $request->merge(['amount'=>$created['total_amount'],'cash_received'=>$data['cash_received']??null]);
                $cashier->cashPayment($request,$id);
                $order = DB::table('orders')->where('id',$id)->first();
                $order->table = $order->table_id ? DB::table('cafe_tables')->where('id',$order->table_id)->first(['table_number']) : null;
                $order->items = DB::table('order_items')->where('order_id',$id)->get();
                $payment = DB::table('payments')->where('order_id',$id)->latest('id')->first();
                return response()->json(['success'=>true,'order'=>$order,'payment'=>$payment],201);
            }
            if (
    !$editing &&
    $data['action'] === 'pay_now' &&
    ($data['payment_method'] ?? null) === 'vietqr'
) {
    app(VietQrPaymentService::class)->create($id);
}
            return response()->json(['success'=>true,'message'=>'Đã lưu đơn. Pha chế nhận đơn sau khi thanh toán.','payment_url'=>route('cashier.payment',['order_id'=>$id])],201);
        },3);
    }

    private function orderQuery()
    {
        return DB::table('orders as o')->leftJoin('cafe_tables as t','t.id','=','o.table_id')
            ->leftJoin('barista_order_state as b','b.order_id','=','o.id')
            ->select('o.*','t.table_number','b.preparation_status')
            ->selectSub(fn ($q) => $q->from('payments')->selectRaw('COALESCE(SUM(amount),0)')->whereColumn('order_id','o.id')->where('status','completed'),'paid');
    }

    public function orders(Request $request)
    {
        $data = $request->validate(['q'=>'nullable|string|max:100','status'=>'nullable|in:pending,confirmed,preparing,ready,completed,cancelled']);
        $query = $this->orderQuery();
        if (!empty($data['q'])) $query->where(fn ($q) => $q->where('o.order_code','like','%'.$data['q'].'%')->orWhere('o.customer_name','like','%'.$data['q'].'%')->orWhere('t.table_number','like','%'.$data['q'].'%'));
        if (!empty($data['status'])) $query->where('o.status',$data['status']);
        $orders = $query->latest('o.id')->paginate(20)->withQueryString();
        return view('cashier.orders',compact('orders'));
    }

    public function payment(Request $request)
    {
        $data = $request->validate(['order_id'=>'nullable|integer']);
        $unpaid = $this->orderQuery()->whereIn('o.status',self::OPEN)
            ->whereRaw("o.total_amount > (SELECT COALESCE(SUM(p.amount),0) FROM payments p WHERE p.order_id=o.id AND p.status='completed')")
            ->latest('o.id')->paginate(20)->withQueryString();
        $order = isset($data['order_id']) ? $this->orderQuery()->where('o.id',$data['order_id'])->first() : null;
        abort_if(isset($data['order_id']) && !$order,404);
        $items = $order ? DB::table('order_items')->where('order_id',$order->id)->get() : collect();
        $options = DB::table('order_item_options')->whereIn('order_item_id',$items->pluck('id'))->get()->groupBy('order_item_id');
        $payments = $order ? DB::table('payments')->where('order_id',$order->id)->orderBy('id')->get() : collect();
        $due = $order ? max(0,round((float)$order->total_amount-(float)$order->paid,2)) : 0;
        $bank = config('vietqr');
        $service = app(VietQrPaymentService::class);

$qrRequest = $order
    ? $service->pending($order->id)
    : null;

$bank = $qrRequest
    ? (array) $qrRequest
    : [];

$qr = null;

if (
    $qrRequest &&
    $due > 0 &&
    (float) $qrRequest->amount === (float) $due &&
    in_array($order->status, self::OPEN, true)
) {
    $qr = $service->imageUrl($qrRequest);
}

$qrEnabled = app(VietQrSettings::class)->isEnabled();
        // VietQR works with integer VND amounts only.
        if (floor($due) != $due) $qr = null;
        return view('cashier.payment', compact(
    'unpaid',
    'order',
    'items',
    'options',
    'payments',
    'due',
    'qr',
    'bank',
    'qrRequest',
    'qrEnabled'
));
    }
public function createQr(int $id)
{
    app(VietQrPaymentService::class)->create($id);

    return redirect()->route('cashier.payment', [
        'order_id' => $id,
        'open_qr' => 1
    ]);
}

public function cancelQr(Request $request, int $id)
{
    $request->validate([
    'payment_request_id' => 'required|integer'
]);

    DB::transaction(function () use ($request, $id) {

        $order = DB::table('orders')
            ->where('id', $id)
            ->lockForUpdate()
            ->first();

        abort_unless($order, 404);

        $payment = DB::table('payment_requests')
            ->where('order_id', $id)
            ->where('id', $request->payment_request_id)
            ->where('status', 'pending')
            ->lockForUpdate()
            ->first();

        abort_unless($payment, 404);

        DB::table('payment_requests')
            ->where('id', $payment->id)
            ->update([
                'status' => 'cancelled',
                'updated_at' => now()
            ]);

        $this->audit(
            $request,
            $id,
            'vietqr_cancel',
            $payment->reference_code
        );

    }, 3);

    return back()->with('success', 'Đã hủy yêu cầu QR.');
}
    private function bankReady(): bool
    {
        return preg_match('/^[0-9]{6}$/',(string)config('vietqr.bank_bin')) === 1
            && preg_match('/^[0-9]{4,30}$/',(string)config('vietqr.account_number')) === 1
            && trim((string)config('vietqr.account_name')) !== '';
    }

    public function process(
    Request $request,
    int $id,
    CashierController $cashier
) {
    $data = $request->validate([
        'method' => 'required|in:cash',

        'cash_received' =>
            'required|numeric|min:0|max:9999999999',

        'expected_due' => 'required|numeric|min:0'
    ]);

    DB::transaction(function () use (
        $request,
        $id,
        $cashier,
        $data
    ) {

        $order = DB::table('orders')
            ->where('id', $id)
            ->lockForUpdate()
            ->first();

        abort_unless($order, 404);

        if (!in_array($order->status, self::OPEN, true)) {

            throw ValidationException::withMessages([
                'method' => 'Đơn hàng đã đóng.'
            ]);
        }

        $paid = (float) DB::table('payments')
            ->where('order_id', $id)
            ->where('status', 'completed')
            ->sum('amount');

        $due = round(
            (float) $order->total_amount - $paid,
            2
        );

        if (
            $due <= 0 ||
            abs($due - (float) $data['expected_due']) > 0.001
        ) {

            throw ValidationException::withMessages([
                'method' => 'Số tiền đã thay đổi. Hãy tải lại trang.'
            ]);
        }

        app(VietQrPaymentService::class)
            ->assertNoPending($id);

        $request->merge([
            'amount' => $due
        ]);

        $cashier->cashPayment($request, $id);

    }, 3);

    return redirect()
        ->route('cashier.payment', [
            'order_id' => $id
        ])
        ->with('success', 'Đã ghi nhận thanh toán.');
}
public function paymentStatus(int $id)
{
    $order = DB::table('orders')
        ->where('id', $id)
        ->first();

    abort_unless($order, 404);

    $paid = (float) DB::table('payments')
        ->where('order_id', $id)
        ->where('status', 'completed')
        ->sum('amount');

    $due = max(0, round(
        (float) $order->total_amount - $paid,
        2
    ));

    $isPaid =
        $due <= 0 &&
        $order->status === 'completed';

    $qrRequest = DB::table('payment_requests')
        ->where('order_id', $id)
        ->orderByDesc('id')
        ->first();

    return response()->json([
        'order_id' => $order->id,
        'order_code' => $order->order_code,
        'order_status' => $order->status,
        'paid' => $isPaid,
        'total_amount' => (float) $order->total_amount,
        'paid_amount' => $paid,
        'remaining_amount' => $due,
        'qr_request_id' => $qrRequest->id ?? null,
        'qr_status' => $qrRequest->status ?? null,
        'stock_pending' =>
            !empty($order->stock_deduction_error),
    ])->header('Cache-Control', 'no-store');
}
    public function cancel(Request $request, int $id)
    {
        $data = $request->validate(['reason'=>'required|string|max:500','item_id'=>'nullable|integer']);
        DB::transaction(function () use ($request,$id,$data) {
            $order = DB::table('orders')->where('id',$id)->lockForUpdate()->first();
            abort_unless($order,404);
            app(VietQrPaymentService::class)->assertNoPending($id);
            if (!in_array($order->status,['pending','confirmed'],true) || DB::table('payments')->where('order_id',$id)->where('status','completed')->exists()
                || DB::table('order_items')->where('order_id',$id)->whereNotNull('stock_deducted_at')->exists()
                || DB::table('order_items')->where('order_id',$id)->whereNotIn('status',['pending','cancelled'])->exists()
            ) throw ValidationException::withMessages(['reason'=>'Chỉ được hủy đơn chưa thanh toán/chưa pha chế/chưa trừ kho.']);
            $items = DB::table('order_items')->where('order_id',$id)->where('status','pending');
            if (!empty($data['item_id'])) $items->where('id',$data['item_id']);
            abort_unless($items->update(['status'=>'cancelled','updated_at'=>now()]) > 0,404);
            $remaining = DB::table('order_items')->where('order_id',$id)->where('status','!=','cancelled');
            if (!$remaining->exists()) {
                app(PromotionService::class)->reverse($id);
                DB::table('orders')->where('id',$id)->update(['status'=>'cancelled','subtotal'=>0,'discount_total'=>0,'total_amount'=>0,'cancelled_at'=>now(),'cancellation_reason'=>$data['reason'],'updated_at'=>now()]);
                $this->releaseTable($order);
            } else {
                // Do not recalculate an existing promotion inaccurately.
                if ((float)$order->discount_total > 0) throw ValidationException::withMessages(['reason'=>'Đơn có khuyến mãi: không hủy riêng món.']);
                $subtotal = $remaining->sum('line_total');
                DB::table('orders')->where('id',$id)->update(['subtotal'=>$subtotal,'total_amount'=>$subtotal,'updated_at'=>now()]);
            }
            $this->audit($request,$id,'cashier_cancel',$data['reason']);
        },3);
        return back()->with('success','Đã cập nhật đơn.');
    }

    private function releaseTable(object $order): void
    {
        if ($order->table_id && !DB::table('orders')->where('table_id',$order->table_id)->where('id','!=',$order->id)->whereIn('status',self::OPEN)->exists()) {
            DB::table('cafe_tables')->where('id',$order->table_id)->where('status','occupied')->update(['status'=>'available','updated_at'=>now()]);
        }
    }
    public function paymentSettings()
{
    $settings = app(VietQrSettings::class);

    return response()->json([
        'qr_enabled' => $settings->isEnabled(),
    ])->header('Cache-Control', 'no-store');
}

    private function audit(Request $request,int $id,string $action,string $reason): void
    {
        DB::table('audit_logs')->insert(['user_id'=>$request->user()->id,'action'=>$action,'entity_type'=>'order','entity_id'=>$id,'reason'=>$reason,'ip_address'=>$request->ip(),'created_at'=>now()]);
    }
}
