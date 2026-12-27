<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CashierController extends Controller
{
    private const OPEN = ['pending', 'confirmed', 'preparing', 'ready'];

    public function index() { return view('cashier.dashboard'); }

    public function bootstrap()
    {
        return response()->json([
            'categories' => DB::table('categories')->where('is_active', 1)->select('id','name')->orderBy('id')->get(),
            'products' => DB::table('products as p')->join('product_variants as v','v.product_id','=','p.id')
                ->where('p.is_active',1)->where('p.is_available', 1)->whereExists(fn ($q) => $q->selectRaw('1')->from('categories as c')->whereColumn('c.id','p.category_id')->where('c.is_active',1))->where('v.is_active',1)
                ->select('p.id','p.category_id','p.name','p.image','p.base_price','v.id as variant_id','v.name as variant_name','v.extra_price')
                ->orderBy('p.id')->get(),
            'tables' => $this->tablesPayload(),
            'option_groups' => DB::table('product_option_groups as pog')->join('option_groups as g','g.id','=','pog.option_group_id')->where('g.is_active',1)->select('pog.product_id','g.id','g.name','g.selection_type','g.is_required','g.min_select','g.max_select')->get(),
            'option_values' => DB::table('option_values')->where('is_active',1)->select('id','option_group_id','name','extra_price')->get(),
        ]);
    }

    private function tablesPayload()
    {
        $tables = DB::table('cafe_tables')->select('id','table_number','capacity','status')->orderBy('table_number')->get();
        $counts = DB::table('orders')->whereIn('status',self::OPEN)->whereNotNull('table_id')
            ->select('table_id')->selectRaw('COUNT(*) as open_count')->groupBy('table_id')->pluck('open_count','table_id');
        return $tables->map(function ($table) use ($counts) {
            $table->open_count = (int) ($counts[$table->id] ?? 0);
            return $table;
        });
    }

    // Lịch sử hóa đơn: chỉ đọc, không thay đổi trạng thái đơn hàng.
    public function invoices(Request $request)
    {
        $data = $request->validate([
            'search' => 'nullable|string|max:100',
            'status' => 'nullable|in:all,pending,confirmed,preparing,ready,completed,cancelled',
            'date_from' => 'nullable|date_format:Y-m-d',
            'date_to' => 'nullable|date_format:Y-m-d|after_or_equal:date_from',
            'page' => 'nullable|integer|min:1',
        ]);
        $query = DB::table('orders as o')->leftJoin('cafe_tables as t', 't.id', '=', 'o.table_id')
            ->select('o.id', 'o.order_code', 'o.customer_name',
                'o.order_type', 'o.source', 'o.status', 'o.total_amount', 'o.created_at', 'o.completed_at',
                't.table_number')
            ->selectSub(function ($q) {
                $q->from('payments as pay')->selectRaw('COALESCE(SUM(pay.amount), 0)')
                    ->whereColumn('pay.order_id', 'o.id')->where('pay.status', 'completed');
            }, 'paid_amount');
        if (!empty($data['search'])) {
            $search = $data['search'];
            $query->where(function ($q) use ($search) {
                $q->where('o.order_code', 'like', '%'.$search.'%')
                    ->orWhere('o.customer_name', 'like', '%'.$search.'%')
                    ->orWhere('t.table_number', 'like', '%'.$search.'%');
            });
        }
        if (!empty($data['status']) && $data['status'] !== 'all') $query->where('o.status', $data['status']);
        if (!empty($data['date_from'])) $query->whereDate('o.created_at', '>=', $data['date_from']);
        if (!empty($data['date_to'])) $query->whereDate('o.created_at', '<=', $data['date_to']);
        return response()->json($query->orderByDesc('o.id')->paginate(15));
    }

    public function invoice(int $orderId)
    {
        $order = DB::table('orders as o')->leftJoin('cafe_tables as t', 't.id', '=', 'o.table_id')
            ->where('o.id', $orderId)
            ->select('o.id','o.order_code','o.customer_name',
                'o.order_type','o.source','o.status','o.subtotal','o.discount_total','o.total_amount',
                'o.note','o.created_at','o.completed_at','t.table_number')->first();
        abort_unless($order, 404);
        $items = DB::table('order_items')->where('order_id', $orderId)->orderBy('id')
            ->select('id','product_name','variant_name','quantity','unit_price','options_total',
                'discount_amount','line_total','status','note')->get();
        $options = DB::table('order_item_options')->whereIn('order_item_id', $items->pluck('id'))
            ->select('order_item_id','option_group_name','option_name')->get()->groupBy('order_item_id');
        foreach ($items as $item) $item->options = $options->get($item->id, collect())->values();
        $payments = DB::table('payments')->where('order_id', $orderId)->orderBy('id')
            ->select('id','payment_code','method','status','amount','cash_received','change_amount','paid_at')->get();
        $paid = $payments->where('status', 'completed')->sum('amount');
        return response()->json(['order'=>$order,'items'=>$items,'payments'=>$payments,
            'paid_amount'=>$paid,'due_amount'=>max(0, round((float)$order->total_amount - $paid, 2))]);
    }

    public function tables() { return response()->json(['tables'=>$this->tablesPayload()]); }

    public function table(int $tableId)
    {
        abort_unless(DB::table('cafe_tables')->where('id',$tableId)->exists(),404);
        $orders = DB::table('orders')->where('table_id',$tableId)->whereIn('status',self::OPEN)
            ->select('id','order_code','customer_name','subtotal','discount_total','total_amount','status','created_at')
            ->orderBy('id')->get();
        foreach ($orders as $order) {
            $order->items = DB::table('order_items')->where('order_id',$order->id)->where('status','!=','cancelled')
                ->select('id','product_name','variant_name','quantity','unit_price','options_total','line_total','status','note')->orderBy('id')->get();
            foreach ($order->items as $savedItem) {
                $savedItem->options = DB::table('order_item_options')->where('order_item_id',$savedItem->id)->select('option_name','option_group_name')->get();
            }
            $order->paid = (float) DB::table('payments')->where('order_id',$order->id)->where('status','completed')->sum('amount');
            $order->due = max(0, round((float)$order->total_amount - $order->paid,2));
        }
        return response()->json(['orders'=>$orders]);
    }


    public function addItems(Request $request, ?string $internalOrderCode = null)
    {
        $data = $request->validate([
            'order_type'=>'sometimes|in:dine_in,takeaway',
            'table_id'=>'nullable|required_unless:order_type,takeaway|integer|exists:cafe_tables,id',
            'order_id'=>'nullable|integer|exists:orders,id',
            'customer_name'=>'required_without:order_id|nullable|string|max:100',
            'items'=>'required|array|min:1|max:50',
            'items.*.variant_id'=>'required|integer|exists:product_variants,id',
            'items.*.quantity'=>'required|integer|min:1|max:99',
            'items.*.note'=>'nullable|string|max:500',
            'items.*.option_value_ids'=>'sometimes|array|max:20',
            'items.*.option_value_ids.*'=>'integer|exists:option_values,id',
            'order_note'=>'nullable|string|max:500',
        ]);
        return DB::transaction(function () use ($request,$data,$internalOrderCode) {
            $type = $data['order_type'] ?? 'dine_in';
            $table = $type === 'dine_in' ? DB::table('cafe_tables')->where('id',$data['table_id'])->lockForUpdate()->first() : null;
            if ($type === 'dine_in' && (!$table || in_array($table->status,['inactive','reserved'],true))) {
                throw ValidationException::withMessages(['table_id'=>'Bàn không nhận đơn mới.']);
            }
            if (!empty($data['order_id'])) {
                $order = DB::table('orders')->where('id',$data['order_id'])->lockForUpdate()->first();
                if (!$order || (int)$order->table_id !== (int)($table?->id) || $order->order_type !== $type || !in_array($order->status,self::OPEN,true)) {
                    throw ValidationException::withMessages(['order_id'=>'Hóa đơn không còn khả dụng tại bàn này.']);
                }
                $orderId = $order->id;
            } else {

                $orderId = DB::table('orders')->insertGetId([
                    'order_code'=>$internalOrderCode ?? ('POS-'.Str::upper(Str::random(16))), 'table_id'=>$table?->id,
                    'user_id'=>$request->user()?->id,
                    'customer_name'=>trim($data['customer_name']),
                    'order_type'=>$type,'source'=>'cashier','status'=>'confirmed','note'=>$data['order_note']??null,
                    'subtotal'=>0,'discount_total'=>0,'total_amount'=>0,'created_at'=>now(),'updated_at'=>now(),
                ]);
            }
            $newIds = [];
            foreach ($data['items'] as $item) {
                $variant = DB::table('product_variants as v')->join('products as p','p.id','=','v.product_id')
                    ->where('v.id',$item['variant_id'])->where('v.is_active',1)->where('p.is_active',1)->where('p.is_available', 1)->whereExists(fn ($q) => $q->selectRaw('1')->from('categories as c')->whereColumn('c.id','p.category_id')->where('c.is_active',1))
                    ->select('p.name','p.base_price','v.name as variant_name','v.extra_price')->first();
                if (!$variant) throw ValidationException::withMessages(['items'=>'Có món đã ngừng bán.']);
                // Chỉ nhận các tùy chọn được liên kết với sản phẩm; giá lấy từ DB.
                $productId = DB::table('product_variants')->where('id',$item['variant_id'])->value('product_id');
                $selectedIds = $item['option_value_ids'] ?? [];
                if (count(array_unique($selectedIds)) !== count($selectedIds)) throw ValidationException::withMessages(['items'=>'Tùy chọn bị trùng.']);
                $allowed = DB::table('product_option_groups as pog')
                    ->join('option_groups as g','g.id','=','pog.option_group_id')
                    ->join('option_values as ov','ov.option_group_id','=','g.id')
                    ->where('pog.product_id',$productId)->where('g.is_active',1)->where('ov.is_active',1)
                    ->whereIn('ov.id',$selectedIds)
                    ->select('ov.id','ov.name','ov.extra_price','g.id as group_id','g.name as group_name','g.selection_type','g.max_select')->get();
                if ($allowed->count() !== count($selectedIds)) {
                    throw ValidationException::withMessages(['items'=>'Tùy chọn không hợp lệ với món này.']);
                }
                foreach ($allowed->groupBy('group_id') as $chosen) {
                    $group = $chosen->first();
                    $max = $group->selection_type === 'single' ? 1 : ($group->max_select ?? 999);
                    if ($chosen->count() > $max) {
                        throw ValidationException::withMessages(['items'=>'Vượt quá số tùy chọn cho phép: '.$group->group_name]);
                    }
                }
                $requiredGroups = DB::table('product_option_groups as pog')
                    ->join('option_groups as g','g.id','=','pog.option_group_id')
                    ->where('pog.product_id',$productId)->where('g.is_active',1)
                    ->where(function ($q) { $q->where('g.is_required',1)->orWhere('g.min_select','>',0); })
                    ->select('g.id','g.name','g.min_select')->get();
                foreach ($requiredGroups as $requiredGroup) {
                    $chosen = $allowed->where('group_id',$requiredGroup->id)->count();
                    if ($chosen < max((int)$requiredGroup->min_select,1)) {
                        throw ValidationException::withMessages(['items'=>'Thiếu tùy chọn bắt buộc: '.$requiredGroup->name]);
                    }
                }

                $optionsCents = (int)round($allowed->sum('extra_price') * 100);
                $unitCents = (int)round(((float)$variant->base_price + (float)$variant->extra_price)*100);
                $qty = (int)$item['quantity'];
                $itemId = DB::table('order_items')->insertGetId([
                    'order_id'=>$orderId,'product_variant_id'=>$item['variant_id'],
                    'product_name'=>$variant->name,'variant_name'=>$variant->variant_name,
                    'quantity'=>$qty,'unit_price'=>$unitCents/100,'options_total'=>$optionsCents/100,'discount_amount'=>0,
                    'line_total'=>(($unitCents+$optionsCents)*$qty)/100,'status'=>'pending','note'=>$item['note']??null,
                    'created_at'=>now(),'updated_at'=>now(),
                ]);
                $newIds[] = $itemId;
                foreach ($allowed as $option) {
                    DB::table('order_item_options')->insert([
                        'order_item_id'=>$itemId,'option_value_id'=>$option->id,
                        'option_group_name'=>$option->group_name,'option_name'=>$option->name,
                        'extra_price'=>$option->extra_price,'created_at'=>now(),'updated_at'=>now(),
                    ]);
                }
            }
            $subtotal = (float)DB::table('order_items')->where('order_id',$orderId)->where('status','!=','cancelled')->sum('line_total');
            $discount = (float)DB::table('orders')->where('id',$orderId)->value('discount_total');
            $total = max(0,round($subtotal-$discount,2));
            $paid = (float)DB::table('payments')->where('order_id',$orderId)->where('status','completed')->sum('amount');
            if ($total < $paid) throw ValidationException::withMessages(['items'=>'Tổng tiền thấp hơn số tiền đã thu.']);
            DB::table('orders')->where('id',$orderId)->update(['subtotal'=>$subtotal,'total_amount'=>$total,'updated_at'=>now()]);
            if ($table) DB::table('cafe_tables')->where('id',$table->id)->update(['status'=>'occupied','updated_at'=>now()]);
            return response()->json(['order_id'=>$orderId,'new_item_ids'=>$newIds,'total_amount'=>$total],201);
        },3);
    }

    /**
     * Cashier-only checkout: persist unsaved items and receive cash in ONE DB transaction.
     * The new order_items have status=pending, ready for Barista KDS.
     * A stable checkout_key makes retries safe even after a lost HTTP response.
     */
    public function checkout(Request $request)
    {
        $data = $request->validate([
            'checkout_key' => 'required|uuid',
            'table_id' => 'required|integer|exists:cafe_tables,id',
            'order_id' => 'nullable|integer|exists:orders,id',
            'customer_name' => 'required_without:order_id|nullable|string|max:100',
            'items' => 'present|array|max:50',
            'items.*.variant_id' => 'required|integer|exists:product_variants,id',
            'items.*.quantity' => 'required|integer|min:1|max:99',
            'items.*.option_value_ids' => 'sometimes|array|max:20',
            'items.*.option_value_ids.*' => 'integer|exists:option_values,id',
            'cash_received' => 'required|numeric|gt:0',
        ]);
        if (empty($data['items']) && empty($data['order_id'])) {
            throw ValidationException::withMessages(['items' => 'Chưa chọn món để thanh toán.']);
        }
        $paymentCode = 'POS-' . str_replace('-', '', $data['checkout_key']);
        return DB::transaction(function () use ($request, $data, $paymentCode) {
            // Lock table first to serialize simultaneous checkout attempts at this table.
            DB::table('cafe_tables')->where('id', $data['table_id'])->lockForUpdate()->first();
            $previous = DB::table('payments')->where('payment_code', $paymentCode)->first();
            if ($previous) {
                return response()->json([
                    'order_id' => $previous->order_id, 'payment_id' => $previous->id,
                    'completed' => true, 'duplicate' => true,
                    'change' => (float)$previous->change_amount,
                ]);
            }
            $orderId = $data['order_id'] ?? null;
            $newIds = [];
            if (!empty($data['items'])) {
                // addItems uses the existing server-side product/option validation and pricing.
                // Its nested transaction is part of the enclosing checkout transaction.
                $itemRequest = Request::create('/cashier/api/orders/items', 'POST', [
                    'table_id' => $data['table_id'],
                    'order_id' => $orderId,
                    'customer_name' => $data['customer_name'] ?? null,

                    'items' => $data['items'],
                ]);
                $itemRequest->setUserResolver(fn () => $request->user());
                $result = $this->addItems($itemRequest)->getData(true);
                $orderId = $result['order_id'];
                $newIds = $result['new_item_ids'];
            }
            $order = DB::table('orders')->where('id', $orderId)->lockForUpdate()->first();
            if (!$order || (int)$order->table_id !== (int)$data['table_id'] || !in_array($order->status, self::OPEN, true)) {
                throw ValidationException::withMessages(['order_id' => 'Hóa đơn không còn hợp lệ.']);
            }
            $paid = (int)round((float)DB::table('payments')->where('order_id', $orderId)
                ->where('status', 'completed')->sum('amount') * 100);
            $due = (int)round((float)$order->total_amount * 100) - $paid;
            $received = (int)round((float)$data['cash_received'] * 100);
            if ($due <= 0 || $received < $due) {
                throw ValidationException::withMessages(['cash_received' => 'Tiền khách đưa chưa đủ thanh toán toàn bộ hóa đơn.']);
            }
            $paymentId = DB::table('payments')->insertGetId([
                'order_id' => $orderId, 'payment_code' => $paymentCode,
                'method' => 'cash', 'status' => 'completed', 'amount' => $due / 100,
                'cash_received' => $received / 100, 'change_amount' => ($received - $due) / 100,
                'paid_at' => now(), 'created_at' => now(), 'updated_at' => now(),
            ]);
            DB::table('barista_order_state')->insertOrIgnore(['order_id'=>$orderId,'preparation_status'=>'queue','created_at'=>now(),'updated_at'=>now()]);
            DB::table('orders')->where('id', $orderId)->update([
                'status' => 'completed', 'completed_at' => now(), 'updated_at' => now(),
            ]);
            $others = DB::table('orders')->where('table_id', $data['table_id'])
                ->where('id', '!=', $orderId)->whereIn('status', self::OPEN)->exists();
            if (!$others) {
                DB::table('cafe_tables')->where('id', $data['table_id'])
                    ->update(['status' => 'available', 'updated_at' => now()]);
            }
            return response()->json([
                'order_id' => $orderId, 'payment_id' => $paymentId,
                'new_item_ids' => $newIds, 'completed' => true,
                'change' => ($received - $due) / 100,
            ], 201);
        }, 3);
    }

    public function cashPayment(Request $request, int $orderId)
    {
        $data = $request->validate(['amount'=>'required|numeric|gt:0','cash_received'=>'required|numeric|gte:amount']);
        return DB::transaction(function () use ($orderId,$data) {
            $order = DB::table('orders')->where('id',$orderId)->lockForUpdate()->first();
            if (!$order || !in_array($order->status,self::OPEN,true)) {
                throw ValidationException::withMessages(['order'=>'Hóa đơn đã đóng hoặc không tồn tại.']);
            }
            $paid = (int)round((float)DB::table('payments')->where('order_id',$orderId)->where('status','completed')->sum('amount')*100);
            $due = max(0,(int)round((float)$order->total_amount*100)-$paid);
            $amount = (int)round((float)$data['amount']*100);
            $received = (int)round((float)$data['cash_received']*100);
            if ($due <= 0 || $amount > $due || $received < $amount) {
                throw ValidationException::withMessages(['amount'=>'Số tiền thu không hợp lệ hoặc vượt số dư còn lại.']);
            }
            DB::table('payments')->insert([
                'order_id'=>$orderId,'payment_code'=>'PAY-'.Str::upper(Str::random(16)),
                'method'=>'cash','status'=>'completed','amount'=>$amount/100,
                'cash_received'=>$received/100,'change_amount'=>($received-$amount)/100,
                'paid_at'=>now(),'created_at'=>now(),'updated_at'=>now(),
            ]);
            $remaining = ($due-$amount)/100;
            if ($remaining == 0) {
                DB::table('barista_order_state')->insertOrIgnore(['order_id'=>$orderId,'preparation_status'=>'queue','created_at'=>now(),'updated_at'=>now()]);
                DB::table('orders')->where('id',$orderId)->update(['status'=>'completed','completed_at'=>now(),'updated_at'=>now()]);
                if ($order->table_id) {
                    $others = DB::table('orders')->where('table_id',$order->table_id)->where('id','!=',$orderId)
                        ->whereIn('status',self::OPEN)->exists();
                    if (!$others) DB::table('cafe_tables')->where('id',$order->table_id)->update(['status'=>'available','updated_at'=>now()]);
                }
            }
            return response()->json(['remaining'=>$remaining,'completed'=>$remaining==0,'change'=>($received-$amount)/100]);
        },3);
    }
}
