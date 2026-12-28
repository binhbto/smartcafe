<?php

namespace App\Http\Controllers;

use Illuminate\Validation\Rule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{DB, Hash};
use Carbon\CarbonImmutable as C;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    private function staff()
    {
        return DB::table('users as u')->join('user_roles as ur', 'u.id', '=', 'ur.user_id')->join('roles as r', 'r.id', '=', 'ur.role_id')->whereIn('r.name', ['cashier', 'barista'])->select('u.id', 'u.name', 'u.email', 'u.phone', 'u.status', 'r.name as role')->distinct();
    }
    private function paid($from, $to)
    {
        return DB::table('payments as p')->join('orders as o', 'o.id', '=', 'p.order_id')->where('p.status', 'completed')->where('p.paid_at', '>=', $from)->where('p.paid_at', '<', $to);
    }
    public function index(Request $r)
    {
        return view('admin.dashboard');
    }
    public function data(Request $r)
    {
        $now = C::now();
        $month = $now->startOfMonth();
        $validated = $r->validate([
            'month' => 'nullable|date_format:Y-m',
        ]);

        $reportMonth = !empty($validated['month'])
            ? C::createFromFormat('!Y-m', $validated['month'])->startOfMonth()
            : $month;
        $week = $now->startOfWeek();
        $periods = [];
        foreach (
            ['today' => [$now->startOfDay(), $now->startOfDay()->addDay(), 'HOUR(p.paid_at)'], 'week' => [$week, $week->addWeek(), 'DATE(p.paid_at)'], 'month' => [
                $reportMonth,
                $reportMonth->addMonth(),
                'DATE(p.paid_at)'
            ]] as $key => [$from, $to, $group]
        ) {
            $q = $this->paid($from, $now->lt($to) ? $now : $to);
            $revenue = (float)(clone $q)->sum('p.amount');
            $count = (clone $q)->distinct()->count('o.id');
            $series = (clone $q)->selectRaw("$group as label, SUM(p.amount) as value")->groupByRaw($group)->orderBy('label')->get();
            $periods[$key] = compact('revenue', 'count', 'series') + ['aov' => $count ? $revenue / $count : 0];
        }
        $targets = DB::table('revenue_targets')->whereIn('status', ['active', 'closed'])->selectRaw('start_date,end_date,status,SUM(target_amount) as target_amount')->groupBy('start_date', 'end_date', 'status')->orderByDesc('start_date')->get();
        foreach ($targets as $t) {
            $end = C::parse($t->end_date)->addDay();
            $t->actual_amount = (float)$this->paid($t->start_date, $end->lt($now) ? $end : $now)->sum('p.amount');
        }
        $target = $targets->first(fn($t) => $t->status === 'active' && $t->start_date <= $now->toDateString() && $t->end_date >= $now->toDateString());
        if ($target) {
            $target = clone $target;
            $target->target_amount = $targets->where('status', 'active')->where('start_date', $target->start_date)->where('end_date', $target->end_date)->sum('target_amount');
        }
        $targetActual = $target ? $target->actual_amount : null;
        $categoryPeriods = [];
        foreach (
            ['today' => [$now->startOfDay(), $now], 'week' => [$week, $now], 'month' => [
                $reportMonth,
                $reportMonth->addMonth()->lt($now)
                    ? $reportMonth->addMonth()
                    : $now
            ]] as $key => [$from, $to]
        ) {
            $items = DB::table('order_items as i')->join('orders as o', 'o.id', '=', 'i.order_id')->leftJoin('product_variants as v', 'v.id', '=', 'i.product_variant_id')->leftJoin('products as p', 'p.id', '=', 'v.product_id')->leftJoin('categories as c', 'c.id', '=', 'p.category_id')->where('i.status', '!=', 'cancelled')->whereExists(fn($q) => $q->selectRaw('1')->from('payments as pay')->whereColumn('pay.order_id', 'o.id')->where('pay.status', 'completed')->where('pay.paid_at', '>=', $from)->where('pay.paid_at', '<', $to));
            $categoryPeriods[$key] = (clone $items)->selectRaw("COALESCE(c.name,'Không xác định') as name,SUM(i.line_total) as value")->groupByRaw("COALESCE(c.name,'Không xác định')")->havingRaw('SUM(i.line_total)>0')->get();
        }
        $categories = $categoryPeriods['month'];
        $sales = (clone $items)->selectRaw('i.product_name as name,SUM(i.quantity) as quantity,SUM(i.line_total) as revenue')->groupBy('i.product_name')->orderByDesc('quantity')->get();
        $inventory = DB::table('ingredients as i')->leftJoin('inventory as bi', fn($j) => $j->on('bi.ingredient_id', '=', 'i.id'))->where('i.is_active', 1)->selectRaw('i.id,i.name,i.unit,COALESCE(bi.stock_quantity,0) as stock,COALESCE(bi.min_stock,i.min_stock) as minimum')->get();
        // Tổng hợp phát sinh kho theo kỳ hiện tại từ giao dịch thực tế của quán.
        $inventoryMovements = DB::table('inventory_transactions')
            ->where('created_at', '>=', $month->startOfDay())
            ->where('created_at', '<=', $now)
            ->selectRaw('ingredient_id, SUM(CASE WHEN quantity_change > 0 THEN quantity_change ELSE 0 END) as imported, SUM(CASE WHEN quantity_change < 0 THEN -quantity_change ELSE 0 END) as exported')
            ->groupBy('ingredient_id')->get()->keyBy('ingredient_id');
        $inventory = $inventory->map(function ($i) use ($inventoryMovements) {
            $m = $inventoryMovements->get($i->id);
            $i->imported = (float)($m->imported ?? 0);
            $i->exported = (float)($m->exported ?? 0);
            $i->opening = (float)$i->stock - $i->imported + $i->exported;
            return $i;
        });
        $recipes = DB::table('recipes as r')->join('ingredients as i', 'i.id', '=', 'r.ingredient_id')->select('r.product_variant_id', 'r.ingredient_id', 'r.quantity', 'i.name', 'i.unit')->get()->groupBy('product_variant_id');
        $variants = DB::table('product_variants')->where('is_active', 1)->get()->groupBy('product_id');
        $stocks = $inventory->keyBy('id');
        $products = DB::table('products as p')->leftJoin('categories as c', 'c.id', '=', 'p.category_id')->selectRaw('p.id,p.name,p.base_price,p.is_active as global_active,c.name as category,p.is_available as local_active')->get()->map(function ($p) use ($variants, $recipes, $stocks) {
            $p->variants = ($variants[$p->id] ?? collect())->map(function ($v) use ($recipes, $stocks) {
                $v->bom = ($recipes[$v->id] ?? collect())->map(function ($r) use ($stocks) {
                    $r->stock = $stocks[$r->ingredient_id]->stock ?? 0;
                    return $r;
                });
                $v->capacity = $v->bom->isEmpty() ? null : $v->bom->min(fn($r) => $r->quantity > 0 ? floor($r->stock / $r->quantity) : 0);
                return $v;
            });
            return $p;
        });
        $staffRoles = DB::table('roles')->whereIn('name', ['cashier', 'barista'])->orderBy('name')->get(['id', 'name', 'description']);
        $staff = $this->staff()
            ->orderByRaw("
        CASE
            WHEN r.name = 'barista' THEN 1
            WHEN r.name = 'cashier' THEN 2
            ELSE 3
        END
    ")
            ->orderBy('u.id', 'asc')
            ->get();
        $shifts = DB::table('shifts')->where('is_active', 1)->get();
        $assignments = DB::table('shift_assignments')->where('status', 'scheduled')->whereBetween('work_date', [$week->toDateString(), $week->addDays(13)->toDateString()])->get();
        $preferences = DB::table('shift_preferences')->whereBetween('work_date', [$week->toDateString(), $week->addDays(13)->toDateString()])->get();
        $attendance = DB::table('attendance as a')->join('users as u', 'u.id', '=', 'a.user_id')->whereBetween('a.work_date', [$month->toDateString(), $month->endOfMonth()->toDateString()])->select('a.*', 'u.name')->get();
        $payrolls = DB::table('payrolls')->orderByDesc('period_start')->get();
        $purchases = DB::table('purchase_invoices as p')->join('suppliers as s', 's.id', '=', 'p.supplier_id')->select('p.*', 's.name as supplier')->orderByDesc('p.id')->limit(200)->get();
        $orders = DB::table('orders as o')->leftJoin('users as u', 'u.id', '=', 'o.user_id')->select('o.*', 'u.name as cashier')->orderByDesc('o.created_at')->limit(200)->get();
        $transactions = DB::table('inventory_transactions as t')->join('ingredients as i', 'i.id', '=', 't.ingredient_id')->select('t.*', 'i.name')->orderByDesc('t.id')->limit(100)->get();
        // ================= QUỸ LƯƠNG THEO KỲ =================

        $laborPeriods = [];

        $laborRanges = [
            'today' => [
                $now->startOfDay(),
                $now->endOfDay()
            ],

            'week' => [
                $week,
                $week->addDays(6)
            ],

            'month' => [
                $reportMonth->startOfMonth(),
                $reportMonth->endOfMonth()
            ],
        ];

        foreach ($laborRanges as $key => [$from, $to]) {

            $plannedMinutes = 0;

            $planned = DB::table('shift_assignments as a')
                ->join('shifts as s', 's.id', '=', 'a.shift_id')
                ->where('a.status', 'scheduled')
                ->whereBetween('a.work_date', [
                    $from->toDateString(),
                    $to->toDateString()
                ])
                ->get([
                    's.start_time',
                    's.end_time'
                ]);

            foreach ($planned as $shift) {

                $start = C::parse($shift->start_time);
                $end = C::parse($shift->end_time);

                if ($end->lt($start)) {
                    $end = $end->addDay();
                }

                $plannedMinutes += $start->diffInMinutes($end);
            }

            $actualMinutes = DB::table('attendance')
                ->where('status', 'approved')
                ->whereBetween('work_date', [
                    $from->toDateString(),
                    $to->toDateString()
                ])
                ->sum('approved_minutes');

            $laborPeriods[$key] = [
                'planned_minutes' => $plannedMinutes,
                'planned_amount' => round($plannedMinutes * 25000 / 60, 2),
                'actual_amount' => round($actualMinutes * 25000 / 60, 2),
            ];
        }

        $labor = $laborPeriods['month'];
        $dailyPayments = DB::table('payments')
            ->where('status', 'completed')
            ->whereDate('paid_at', $now->toDateString())
            ->selectRaw('
        method,
        SUM(amount) as amount,
        COUNT(*) as total
    ')
            ->groupBy('method')
            ->get()
            ->keyBy('method');

        $periods['today']['payment_methods'] = [

            'cash' => [
                'amount' => (float) (
                    $dailyPayments->get('cash')->amount ?? 0
                ),

                'count' => (int) (
                    $dailyPayments->get('cash')->total ?? 0
                ),
            ],

            'vietqr' => [
                'amount' => (float) (
                    $dailyPayments->get('vietqr')->amount ?? 0
                ),

                'count' => (int) (
                    $dailyPayments->get('vietqr')->total ?? 0
                ),
            ],

        ];
        // ================= QUẢN LÝ KHUYẾN MÃI =================

        $campaignPromotions = DB::table('promotions')
            ->orderByDesc('start_at')
            ->orderByDesc('id')
            ->get();

        foreach ($campaignPromotions as $promotion) {

            // Danh sách sản phẩm áp dụng khuyến mãi
            $promotion->product_ids = DB::table('promotion_products')
                ->where('promotion_id', $promotion->id)
                ->pluck('product_id');

            // Xác định trạng thái khuyến mãi
            if (!$promotion->is_active) {

                $promotion->display_status = 'inactive';
            } elseif ($now->lt(C::parse($promotion->start_at))) {

                $promotion->display_status = 'upcoming';
            } elseif ($now->gt(C::parse($promotion->end_at))) {

                $promotion->display_status = 'expired';
            } else {

                $promotion->display_status = 'active';
            }
        }

        // ================= QUẢN LÝ KPI =================

        $campaignTargets = DB::table('revenue_targets')
            ->whereIn('status', ['active', 'closed'])
            ->orderByDesc('start_date')
            ->get();

        foreach ($campaignTargets as $target) {

            $end = C::parse($target->end_date)->addDay();

            $target->actual_amount = (float) $this->paid(
                $target->start_date,
                $end->lt($now) ? $end : $now
            )->sum('p.amount');
        }
        return response()->json(compact(
            'periods',
            'targets',
            'campaignPromotions',
            'campaignTargets',
            'categoryPeriods',
            'labor',
            'laborPeriods',
            'target',
            'targetActual',
            'categories',
            'sales',
            'inventory',
            'products',
            'staff',
            'staffRoles',
            'shifts',
            'assignments',
            'preferences',
            'attendance',
            'payrolls',
            'purchases',
            'orders',
            'transactions'
        ) + [
            'week' => $week->toDateString(),
            'today' => $now->toDateString()
        ]);
    }
    private function validatePromotion(Request $r, $id = null)
    {
        $r->merge([
            'code' => strtoupper(trim((string) $r->input('code')))
        ]);

        $uniqueCode = Rule::unique('promotions', 'code');

        if ($id !== null) {
            $uniqueCode->ignore($id);
        }

        return $r->validate([
            'name' => 'required|string|max:200',

            'code' => [
                'required',
                'string',
                'max:50',
                'alpha_dash',
                $uniqueCode
            ],

            'discount_type' => 'required|in:percentage,fixed',

            'discount_value' => [
                'required',
                'numeric',
                'gt:0',
                'decimal:0,2',
                'max:' . (
                    $r->input('discount_type') === 'percentage'
                    ? 100
                    : 9999999999
                )
            ],

            'scope' => 'required|in:order,product',

            'min_order_amount' => 'required|numeric|min:0|max:9999999999',

            'max_discount_amount' => 'nullable|numeric|gt:0|max:9999999999',

            'usage_limit' => 'nullable|integer|min:1|max:1000000',

            'start_at' => 'required|date',

            'end_at' => 'required|date|after:start_at',

            'product_ids' => 'required_if:scope,product|array',

            'product_ids.*' => [
                'integer',
                'distinct',
                Rule::exists('products', 'id')->where('is_active', 1)
            ]

        ], [
            'required' => 'Vui lòng nhập đầy đủ thông tin.',
            'code.unique' => 'Mã khuyến mãi đã tồn tại.',
            'code.alpha_dash' => 'Mã khuyến mãi không được chứa khoảng trắng.',
            'discount_value.gt' => 'Mức giảm phải lớn hơn 0.',
            'discount_value.max' => 'Mức giảm vượt quá giới hạn cho phép.',
            'discount_value.decimal' => 'Mức giảm chỉ được có tối đa 2 chữ số thập phân.',
            'end_at.after' => 'Thời gian kết thúc phải sau thời gian bắt đầu.',
            'product_ids.required_if' => 'Vui lòng chọn sản phẩm áp dụng.',
            'product_ids.*.exists' => 'Sản phẩm áp dụng không hợp lệ.',
            'usage_limit.min' => 'Giới hạn lượt dùng phải lớn hơn 0.'
        ]);
    }
    public function promotionCreate(Request $r)
    {
        $data = $this->validatePromotion($r);

        DB::transaction(function () use ($data, $r) {

            $productIds = $data['product_ids'] ?? [];

            unset($data['product_ids']);

            $data['start_at'] = C::parse($data['start_at']);
            $data['end_at'] = C::parse($data['end_at']);

            $data['is_active'] = 1;
            $data['created_by'] = $r->user()->id;

            $data['created_at'] = now();
            $data['updated_at'] = now();

            $id = DB::table('promotions')->insertGetId($data);

            if ($data['scope'] === 'product') {

                foreach ($productIds as $productId) {

                    DB::table('promotion_products')->insert([
                        'promotion_id' => $id,
                        'product_id' => $productId,
                        'created_at' => now(),
                    ]);
                }
            }
        });

        return response()->json([
            'message' => 'Tạo khuyến mãi thành công.'
        ], 201);
    }
    public function promotionUpdate(Request $r, $id)
    {
        $data = $this->validatePromotion($r, $id);

        DB::transaction(function () use ($data, $id) {

            $promotion = DB::table('promotions')
                ->where('id', $id)
                ->lockForUpdate()
                ->first();

            abort_unless($promotion, 404);

            $productIds = $data['product_ids'] ?? [];

            unset($data['product_ids']);

            $data['start_at'] = C::parse($data['start_at']);
            $data['end_at'] = C::parse($data['end_at']);
            $data['updated_at'] = now();

            DB::table('promotions')
                ->where('id', $id)
                ->update($data);

            DB::table('promotion_products')
                ->where('promotion_id', $id)
                ->delete();

            if ($data['scope'] === 'product') {

                foreach ($productIds as $productId) {

                    DB::table('promotion_products')->insert([
                        'promotion_id' => $id,
                        'product_id' => $productId,
                        'created_at' => now(),
                    ]);
                }
            }
        });

        return response()->json([
            'message' => 'Cập nhật khuyến mãi thành công.'
        ]);
    }
    public function promotionStatus(Request $r, $id)
    {
        $data = $r->validate([
            'is_active' => 'required|boolean'
        ]);

        abort_unless(
            DB::table('promotions')->where('id', $id)->exists(),
            404
        );

        DB::table('promotions')
            ->where('id', $id)
            ->update([
                'is_active' => $data['is_active'],
                'updated_at' => now()
            ]);

        return response()->json([
            'message' => $data['is_active']
                ? 'Đã bật chương trình khuyến mãi.'
                : 'Đã ngừng chương trình khuyến mãi.'
        ]);
    }
    public function productCreate(Request $r)
    {
        $data = $r->validate([
            'name' => ['required', 'string', 'max:200'],
            'option_group_ids' => ['sometimes', 'array'],

            'option_group_ids.*' => [
                'integer',
                'distinct',
                Rule::exists('option_groups', 'id')
                    ->where('is_active', 1)
            ],
            'category_id' => [
                'required',
                'integer',
                Rule::exists('categories', 'id')
                    ->where('is_active', 1)
            ],

            'base_price' => [
                'required',
                'numeric',
                'decimal:0,2',
                'min:1',
                'max:100000000'
            ],

            'description' => ['nullable', 'string'],

            'variants' => ['required', 'array', 'min:1', 'max:3'],

            'variants.*.name' => [
                'required',
                'distinct',
                Rule::in(['Size S', 'Size M', 'Size L'])
            ],

            'variants.*.extra_price' => [
                'required',
                'numeric',
                'decimal:0,2',
                'between:-100000000,100000000'
            ],

            'variants.*.recipes' => [
                'required',
                'array',
                'min:1'
            ],

            'variants.*.recipes.*.ingredient_id' => [
                'required',
                'integer',
                Rule::exists('ingredients', 'id')
                    ->where('is_active', 1)
            ],

            'variants.*.recipes.*.quantity' => [
                'required',
                'numeric',
                'decimal:0,3',
                'min:0.001',
                'max:999999'
            ]

        ], [
            'name.required' => 'Vui lòng nhập tên sản phẩm.',
            'category_id.required' => 'Vui lòng chọn danh mục.',
            'category_id.exists' => 'Danh mục không hợp lệ.',
            'base_price.required' => 'Vui lòng nhập giá cơ sở.',
            'base_price.min' => 'Giá bán phải lớn hơn 0.',
            'variants.required' => 'Vui lòng thêm kích cỡ.',
            'variants.*.name.distinct' => 'Kích cỡ không được trùng lặp.',
            'variants.*.name.in' => 'Kích cỡ không hợp lệ.',
            'variants.*.extra_price.numeric' => 'Chênh lệch giá phải là số.',
            'variants.*.recipes.required' => 'Vui lòng nhập định mức.',
            'variants.*.recipes.min' => 'Mỗi size cần ít nhất một nguyên liệu.',
            'variants.*.recipes.*.ingredient_id.required' =>
            'Vui lòng chọn nguyên liệu.',
            'variants.*.recipes.*.ingredient_id.exists' =>
            'Nguyên liệu không hợp lệ.',
            'variants.*.recipes.*.quantity.min' =>
            'Định lượng nguyên liệu phải lớn hơn 0.',
        ]);

        // Size M được dùng làm giá cơ sở
        $sizeM = collect($data['variants'])
            ->firstWhere('name', 'Size M');

        if (!$sizeM || (float) $sizeM['extra_price'] !== 0.0) {
            throw ValidationException::withMessages([
                'variants' =>
                'Phải có Size M với chênh lệch giá bằng 0.'
            ]);
        }

        // Kiểm tra giá bán và nguyên liệu trùng trong từng size
        foreach ($data['variants'] as $index => $variant) {

            $sellingPrice = $data['base_price']
                + $variant['extra_price'];

            if ($sellingPrice <= 0 || $sellingPrice > 100000000) {
                throw ValidationException::withMessages([
                    "variants.$index.extra_price" =>
                    'Giá bán của ' . $variant['name']
                        . ' không hợp lệ.'
                ]);
            }

            $ingredientIds = array_map(
                'intval',
                array_column(
                    $variant['recipes'],
                    'ingredient_id'
                )
            );

            if (
                count($ingredientIds)
                !== count(array_unique($ingredientIds))
            ) {

                throw ValidationException::withMessages([
                    "variants.$index.recipes" =>
                    'Nguyên liệu trong '
                        . $variant['name']
                        . ' không được trùng lặp.'
                ]);
            }
        }

        $productId = DB::transaction(function () use ($data) {

            $productId = DB::table('products')->insertGetId([
                'name' => $data['name'],
                'category_id' => $data['category_id'],
                'base_price' => $data['base_price'],
                'description' => $data['description'] ?? null,
                'is_active' => 1,
                'is_available' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            foreach ($data['variants'] as $variant) {

                $variantId = DB::table('product_variants')
                    ->insertGetId([
                        'product_id' => $productId,
                        'name' => $variant['name'],
                        'extra_price' => $variant['extra_price'],
                        'is_active' => 1,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);

                foreach ($variant['recipes'] as $recipe) {

                    DB::table('recipes')->insert([
                        'product_variant_id' => $variantId,
                        'ingredient_id' => $recipe['ingredient_id'],
                        'quantity' => $recipe['quantity'],
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
            if (array_key_exists('option_group_ids', $data)) {

                $this->syncProductOptionGroups(
                    $productId,
                    $data['option_group_ids']
                );
            }
            return $productId;
        });

        return response()->json([
            'message' => 'Thêm sản phẩm thành công.',
            'id' => $productId,
        ], 201);
    }
    public function productDetail($id)
    {
        $product = DB::table('products')
            ->where('id', $id)
            ->where('is_active', 1)
            ->first();

        abort_unless($product, 404, 'Không tìm thấy sản phẩm.');

        $variants = DB::table('product_variants')
            ->where('product_id', $id)
            ->orderByRaw("FIELD(name, 'Size S', 'Size M', 'Size L')")
            ->get();

        foreach ($variants as $variant) {
            $variant->recipes = DB::table('recipes as r')
                ->join(
                    'ingredients as i',
                    'i.id',
                    '=',
                    'r.ingredient_id'
                )
                ->where('r.product_variant_id', $variant->id)
                ->select(
                    'r.ingredient_id',
                    'r.quantity',
                    'i.name',
                    'i.unit'
                )
                ->get();
        }

        $optionGroupIds = DB::table('product_option_groups')
            ->where('product_id', $id)
            ->pluck('option_group_id');

        return response()->json([
            'product' => $product,
            'variants' => $variants,
            'option_group_ids' => $optionGroupIds,
        ]);
    }
    private function syncProductOptionGroups($productId, array $groupIds)
    {
        $groupIds = array_unique(
            array_map('intval', $groupIds)
        );

        $availableIds = DB::table('option_groups as g')
            ->where('g.is_active', 1)
            ->whereExists(function ($q) {
                $q->selectRaw('1')
                    ->from('option_values as v')
                    ->whereColumn('v.option_group_id', 'g.id')
                    ->where('v.is_active', 1);
            })
            ->pluck('g.id')
            ->map(fn($id) => (int) $id)
            ->all();

        if (array_diff($groupIds, $availableIds)) {

            throw ValidationException::withMessages([
                'option_group_ids' => 'Nhóm tùy chọn không hợp lệ.'
            ]);
        }

        // Xóa các liên kết đang hoạt động mà Admin đã bỏ chọn
        DB::table('product_option_groups')
            ->where('product_id', $productId)
            ->whereIn('option_group_id', $availableIds)
            ->whereNotIn('option_group_id', $groupIds)
            ->delete();

        // Lấy những liên kết đã tồn tại
        $existingIds = DB::table('product_option_groups')
            ->where('product_id', $productId)
            ->pluck('option_group_id')
            ->map(fn($id) => (int) $id)
            ->all();

        // Chỉ thêm những liên kết mới
        foreach (array_diff($groupIds, $existingIds) as $groupId) {

            DB::table('product_option_groups')->insert([
                'product_id' => $productId,
                'option_group_id' => $groupId,
                'created_at' => now(),
            ]);
        }
    }
    public function productUpdate(Request $r, $id)
    {
        $data = $r->validate([
            'name' => ['required', 'string', 'max:200'],
            'option_group_ids' => ['sometimes', 'array'],

            'option_group_ids.*' => [
                'integer',
                'distinct',
                Rule::exists('option_groups', 'id')
                    ->where('is_active', 1)
            ],
            'category_id' => [
                'required',
                'integer',
                Rule::exists('categories', 'id')
                    ->where('is_active', 1)
            ],

            'base_price' => [
                'required',
                'numeric',
                'decimal:0,2',
                'min:1',
                'max:100000000'
            ],

            'description' => ['nullable', 'string', 'max:2000'],

            'variants' => ['required', 'array', 'min:1', 'max:3'],

            'variants.*.name' => [
                'required',
                'distinct',
                Rule::in(['Size S', 'Size M', 'Size L'])
            ],

            'variants.*.extra_price' => [
                'required',
                'numeric',
                'decimal:0,2',
                'between:-100000000,100000000'
            ],

            'variants.*.is_active' => ['required', 'boolean'],

            'variants.*.recipes' => ['required', 'array', 'min:1'],

            'variants.*.recipes.*.ingredient_id' => [
                'required',
                'integer',
                Rule::exists('ingredients', 'id')
                    ->where('is_active', 1)
            ],

            'variants.*.recipes.*.quantity' => [
                'required',
                'numeric',
                'decimal:0,3',
                'min:0.001',
                'max:999999'
            ]

        ], [
            'name.required' => 'Vui lòng nhập tên sản phẩm.',
            'category_id.required' => 'Vui lòng chọn danh mục.',
            'category_id.exists' => 'Danh mục không hợp lệ.',
            'base_price.min' => 'Giá bán phải lớn hơn 0.',
            'variants.required' => 'Vui lòng thêm kích cỡ.',
            'variants.*.name.distinct' => 'Kích cỡ không được trùng.',
            'variants.*.recipes.required' =>
            'Mỗi kích cỡ phải có công thức định mức.',
            'variants.*.recipes.*.ingredient_id.exists' =>
            'Nguyên liệu không hợp lệ.',
            'variants.*.recipes.*.quantity.min' =>
            'Định lượng phải lớn hơn 0.',
        ]);

        // Kiểm tra Size M
        $sizeM = collect($data['variants'])
            ->firstWhere('name', 'Size M');

        if (!$sizeM || (float) $sizeM['extra_price'] !== 0.0) {
            throw ValidationException::withMessages([
                'variants' => 'Size M phải có chênh lệch giá bằng 0.'
            ]);
        }

        // Kiểm tra từng size
        foreach ($data['variants'] as $index => $variant) {

            $price = $data['base_price']
                + $variant['extra_price'];

            if ($price <= 0 || $price > 100000000) {

                throw ValidationException::withMessages([
                    "variants.$index.extra_price" =>
                    'Giá bán của ' . $variant['name']
                        . ' không hợp lệ.'
                ]);
            }

            $ingredients = array_map(
                'intval',
                array_column($variant['recipes'], 'ingredient_id')
            );

            if (count($ingredients) !== count(array_unique($ingredients))) {
                throw ValidationException::withMessages([
                    "variants.$index.recipes" =>
                    'Nguyên liệu trong '
                        . $variant['name']
                        . ' không được trùng lặp.'
                ]);
            }
        }

        DB::transaction(function () use ($data, $id) {

            $product = DB::table('products')
                ->where('id', $id)
                ->where('is_active', 1)
                ->lockForUpdate()
                ->first();

            abort_unless($product, 404, 'Không tìm thấy sản phẩm.');

            $existing = DB::table('product_variants')
                ->where('product_id', $id)
                ->lockForUpdate()
                ->get()
                ->keyBy('name');

            $submittedNames = collect($data['variants'])
                ->pluck('name');

            // Không cho xóa cứng biến thể đã tồn tại
            if ($existing->keys()->diff($submittedNames)->isNotEmpty()) {

                throw ValidationException::withMessages([
                    'variants' =>
                    'Không được xóa size đã tồn tại. '
                        . 'Vui lòng sử dụng trạng thái ngừng bán.'
                ]);
            }

            $plans = [];
            $formulaChanged = false;

            foreach ($data['variants'] as $variant) {

                $old = $existing->get($variant['name']);

                $newRecipes = [];

                foreach ($variant['recipes'] as $recipe) {

                    $newRecipes[(int) $recipe['ingredient_id']] =
                        round((float) $recipe['quantity'], 3);
                }

                $oldRecipes = $old
                    ? DB::table('recipes')
                    ->where('product_variant_id', $old->id)
                    ->pluck('quantity', 'ingredient_id')
                    ->map(fn($qty) => round((float) $qty, 3))
                    ->all()
                    : [];

                $changed = !$old || $oldRecipes != $newRecipes;

                if ($changed) {
                    $formulaChanged = true;
                }

                $plans[] = [
                    'variant' => $variant,
                    'old' => $old,
                    'recipes' => $newRecipes,
                    'changed' => $changed,
                ];
            }

            // Phải tạm ngừng bán trước khi thay đổi công thức
            if ($formulaChanged) {

                if ((int) $product->is_available === 1) {

                    throw ValidationException::withMessages([
                        'variants' =>
                        'Vui lòng tạm ngừng bán sản phẩm '
                            . 'trước khi thay đổi định mức hoặc thêm size.'
                    ]);
                }

                $hasPendingOrders = DB::table('order_items as oi')
                    ->join('orders as o', 'o.id', '=', 'oi.order_id')
                    ->whereIn(
                        'oi.product_variant_id',
                        $existing->pluck('id')->all()
                    )
                    ->where('o.status', '!=', 'cancelled')
                    ->where('oi.status', '!=', 'cancelled')
                    ->where(function ($q) {
                        $q->whereIn('o.status', [
                            'pending',
                            'confirmed',
                            'preparing',
                            'ready'
                        ])->orWhereIn('oi.status', [
                            'pending',
                            'preparing',
                            'ready'
                        ]);
                    })
                    ->exists();

                if ($hasPendingOrders) {

                    throw ValidationException::withMessages([
                        'variants' =>
                        'Sản phẩm vẫn còn đơn hàng chưa xử lý xong.'
                    ]);
                }
            }

            // Cập nhật thông tin sản phẩm
            DB::table('products')
                ->where('id', $id)
                ->update([
                    'name' => $data['name'],
                    'category_id' => $data['category_id'],
                    'base_price' => $data['base_price'],
                    'description' => $data['description'] ?? null,
                    'updated_at' => now(),
                ]);

            foreach ($plans as $plan) {

                $variant = $plan['variant'];

                $values = [
                    'extra_price' => $variant['extra_price'],
                    'is_active' => (int) $variant['is_active'],
                    'updated_at' => now(),
                ];

                if ($plan['old']) {

                    // Giữ nguyên ID của size cũ
                    $variantId = $plan['old']->id;

                    DB::table('product_variants')
                        ->where('id', $variantId)
                        ->where('product_id', $id)
                        ->update($values);
                } else {

                    // Thêm size mới
                    $variantId = DB::table('product_variants')
                        ->insertGetId($values + [
                            'product_id' => $id,
                            'name' => $variant['name'],
                            'created_at' => now(),
                        ]);
                }

                // Chỉ cập nhật nếu công thức thay đổi
                if ($plan['changed']) {

                    DB::table('recipes')
                        ->where('product_variant_id', $variantId)
                        ->whereNotIn(
                            'ingredient_id',
                            array_keys($plan['recipes'])
                        )
                        ->delete();

                    $rows = [];

                    foreach ($plan['recipes'] as $ingredientId => $quantity) {

                        $rows[] = [
                            'product_variant_id' => $variantId,
                            'ingredient_id' => $ingredientId,
                            'quantity' => $quantity,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ];
                    }

                    DB::table('recipes')->upsert(
                        $rows,
                        ['product_variant_id', 'ingredient_id'],
                        ['quantity', 'updated_at']
                    );
                }
            }
            if (array_key_exists('option_group_ids', $data)) {

                $this->syncProductOptionGroups(
                    $id,
                    $data['option_group_ids']
                );
            }
            // Nếu tất cả size đều ngừng bán
            $hasActiveSize = DB::table('product_variants')
                ->where('product_id', $id)
                ->where('is_active', 1)
                ->exists();

            if (!$hasActiveSize) {

                DB::table('products')
                    ->where('id', $id)
                    ->update([
                        'is_available' => 0,
                        'updated_at' => now(),
                    ]);
            }
        });

        return response()->json([
            'message' => 'Cập nhật sản phẩm thành công.'
        ]);
    }
    public function productDelete($id)
    {
        abort_unless(
            DB::table('products')->where('id', $id)->exists(),
            404
        );

        DB::table('products')
            ->where('id', $id)
            ->update([
                'is_active' => 0,
                'is_available' => 0,
                'updated_at' => now(),
            ]);

        return response()->json([
            'ok' => true,
            'message' => 'Đã ngừng kinh doanh sản phẩm.',
        ]);
    }
    public function variantCreate(Request $r, $id)
    {
        abort_unless(
            DB::table('products')
                ->where('id', $id)
                ->where('is_active', 1)
                ->exists(),
            404
        );

        $d = $r->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('product_variants', 'name')
                    ->where('product_id', $id),
            ],
            'extra_price' => 'required|numeric|min:0|max:100000000|decimal:0,2',
        ], [
            'name.required' => 'Vui lòng nhập tên kích cỡ.',
            'name.unique' => 'Kích cỡ này đã tồn tại.',
            'extra_price.required' => 'Vui lòng nhập giá phụ thu.',
            'extra_price.numeric' => 'Giá phụ thu phải là số.',
            'extra_price.min' => 'Giá phụ thu không được âm.',
        ]);

        $variantId = DB::table('product_variants')->insertGetId([
            'product_id' => $id,
            'name' => trim($d['name']),
            'extra_price' => $d['extra_price'],
            'is_active' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json([
            'ok' => true,
            'id' => $variantId,
            'message' => 'Thêm kích cỡ thành công.',
        ], 201);
    }
    public function variantUpdate(Request $r, $id)
    {
        $variant = DB::table('product_variants')
            ->where('id', $id)
            ->first();

        abort_unless($variant, 404);

        $d = $r->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('product_variants', 'name')
                    ->where('product_id', $variant->product_id)
                    ->ignore($id),
            ],
            'extra_price' => 'required|numeric|min:0|max:100000000|decimal:0,2',
            'is_active' => 'required|boolean',
        ], [
            'name.required' => 'Vui lòng nhập tên kích cỡ.',
            'name.unique' => 'Kích cỡ này đã tồn tại.',
            'extra_price.numeric' => 'Giá phụ thu phải là số.',
            'extra_price.min' => 'Giá phụ thu không được âm.',
        ]);

        DB::transaction(function () use ($variant, $id, $d) {
            DB::table('products')
                ->where('id', $variant->product_id)
                ->lockForUpdate()
                ->first();

            if ($d['is_active']) {
                abort_unless(
                    DB::table('recipes')
                        ->where('product_variant_id', $id)
                        ->exists(),
                    422,
                    'Vui lòng thiết lập định mức trước khi kích hoạt kích cỡ.'
                );
            }

            DB::table('product_variants')
                ->where('id', $id)
                ->update([
                    'name' => trim($d['name']),
                    'extra_price' => $d['extra_price'],
                    'is_active' => $d['is_active'],
                    'updated_at' => now(),
                ]);

            $hasActiveVariant = DB::table('product_variants')
                ->where('product_id', $variant->product_id)
                ->where('is_active', 1)
                ->exists();

            if (!$hasActiveVariant) {
                DB::table('products')
                    ->where('id', $variant->product_id)
                    ->update([
                        'is_available' => 0,
                        'updated_at' => now(),
                    ]);
            }
        });

        return response()->json(['ok' => true]);
    }
    public function variantDelete($id)
    {
        $variant = DB::table('product_variants')
            ->where('id', $id)
            ->first();

        abort_unless($variant, 404);

        DB::transaction(function () use ($variant, $id) {
            DB::table('products')
                ->where('id', $variant->product_id)
                ->lockForUpdate()
                ->first();

            DB::table('product_variants')
                ->where('id', $id)
                ->update([
                    'is_active' => 0,
                    'updated_at' => now(),
                ]);

            if (!DB::table('product_variants')
                ->where('product_id', $variant->product_id)
                ->where('is_active', 1)
                ->exists()) {

                DB::table('products')
                    ->where('id', $variant->product_id)
                    ->update([
                        'is_available' => 0,
                        'updated_at' => now(),
                    ]);
            }
        });

        return response()->json([
            'ok' => true,
            'message' => 'Đã ngừng bán kích cỡ này.',
        ]);
    }
    public function recipeUpdate(Request $r, $id)
    {
        $variant = DB::table('product_variants')
            ->where('id', $id)
            ->first();

        abort_unless($variant, 404);

        $d = $r->validate([
            'recipes' => 'required|array|min:1|max:100',

            'recipes.*.ingredient_id' => [
                'required',
                'integer',
                'distinct',
                Rule::exists('ingredients', 'id')
                    ->where('is_active', 1),
            ],

            'recipes.*.quantity' =>
            'required|numeric|min:0.001|max:999999|decimal:0,3',
        ], [
            'recipes.required' => 'Vui lòng thêm nguyên liệu.',
            'recipes.min' => 'Công thức phải có ít nhất một nguyên liệu.',
            'recipes.*.ingredient_id.required' => 'Vui lòng chọn nguyên liệu.',
            'recipes.*.ingredient_id.exists' => 'Nguyên liệu không hợp lệ.',
            'recipes.*.ingredient_id.distinct' => 'Nguyên liệu không được trùng.',
            'recipes.*.quantity.required' => 'Vui lòng nhập định lượng.',
            'recipes.*.quantity.numeric' => 'Định lượng phải là số.',
            'recipes.*.quantity.min' => 'Định lượng phải lớn hơn 0.',
            'recipes.*.quantity.decimal' => 'Chỉ cho phép tối đa 3 chữ số thập phân.',
        ]);

        DB::transaction(function () use ($variant, $id, $d) {
            $product = DB::table('products')
                ->where('id', $variant->product_id)
                ->lockForUpdate()
                ->first();

            abort_if(
                $product->is_available,
                422,
                'Vui lòng tạm ngừng bán sản phẩm trước khi sửa định mức.'
            );

            $hasPendingItems = DB::table('order_items')
                ->where('product_variant_id', $id)
                ->whereIn('status', ['pending', 'preparing'])
                ->exists();

            abort_if(
                $hasPendingItems,
                422,
                'Sản phẩm còn đơn đang xử lý. Chưa thể sửa định mức.'
            );

            DB::table('recipes')
                ->where('product_variant_id', $id)
                ->delete();

            foreach ($d['recipes'] as $recipe) {
                DB::table('recipes')->insert([
                    'product_variant_id' => $id,
                    'ingredient_id' => $recipe['ingredient_id'],
                    'quantity' => $recipe['quantity'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        });

        return response()->json([
            'ok' => true,
            'message' => 'Cập nhật định mức thành công.',
        ]);
    }
    public function product(Request $r, $id)
    {
        $d = $r->validate([
            'is_active' => 'required|boolean',
        ]);

        DB::transaction(function () use ($id, $d) {
            $product = DB::table('products')
                ->where('id', $id)
                ->lockForUpdate()
                ->first();

            abort_unless($product, 404);

            if ($d['is_active']) {
                abort_unless(
                    $product->is_active,
                    422,
                    'Sản phẩm đã ngừng kinh doanh.'
                );

                $variants = DB::table('product_variants')
                    ->where('product_id', $id)
                    ->where('is_active', 1)
                    ->get();

                abort_if(
                    $variants->isEmpty(),
                    422,
                    'Sản phẩm chưa có kích cỡ hoạt động.'
                );

                foreach ($variants as $variant) {
                    abort_unless(
                        DB::table('recipes')
                            ->where('product_variant_id', $variant->id)
                            ->exists(),
                        422,
                        'Có kích cỡ chưa được thiết lập định mức.'
                    );
                }
            }

            DB::table('products')
                ->where('id', $id)
                ->update([
                    'is_available' => $d['is_active'],
                    'stop_reason' => null,
                    'updated_at' => now(),
                ]);
        });

        return response()->json(['ok' => true]);
    }
    public function productOptions()
    {
        $categories = DB::table('categories')
            ->where('is_active', 1)
            ->orderBy('name')
            ->get(['id', 'name']);

        $ingredients = DB::table('ingredients')
            ->where('is_active', 1)
            ->orderBy('name')
            ->get(['id', 'name', 'unit']);

        $groups = DB::table('option_groups')
            ->where('is_active', 1)
            ->orderBy('id')
            ->get();

        $values = DB::table('option_values')
            ->where('is_active', 1)
            ->orderBy('id')
            ->get()
            ->groupBy('option_group_id');

        foreach ($groups as $group) {

            $group->values = $values
                ->get($group->id, collect())
                ->values();
        }

        $groups = $groups->filter(function ($group) {
            return $group->values->isNotEmpty();
        })->values();

        return response()->json([
            'categories' => $categories,
            'ingredients' => $ingredients,
            'option_groups' => $groups,
        ]);
    }
    private function stock($ingredient, $delta, $user, $note)
    {
        $i = DB::table('ingredients')
            ->where('id', $ingredient)
            ->where('is_active', 1)
            ->lockForUpdate()
            ->first();
        abort_unless($i, 422, 'Nguyên liệu không tồn tại');
        DB::table('inventory')->insertOrIgnore(['ingredient_id' => $ingredient, 'stock_quantity' => 0, 'min_stock' => $i->min_stock]);
        $row = DB::table('inventory')->where('ingredient_id', $ingredient)->lockForUpdate()->first();
        $after = round($row->stock_quantity + $delta, 3);
        abort_if($after < 0, 422, 'Không đủ tồn kho');
        DB::table('inventory')->where('id', $row->id)->update(['stock_quantity' => $after, 'updated_at' => now()]);
        DB::table('inventory_transactions')->insert(['ingredient_id' => $ingredient, 'user_id' => $user, 'type' => $delta > 0 ? 'import' : 'export', 'quantity_change' => $delta, 'stock_before' => $row->stock_quantity, 'stock_after' => $after, 'note' => $note, 'created_at' => now()]);
    }
    public function inventory(Request $r)
    {
        $d = $r->validate(['ingredient_id' => 'required|integer', 'type' => 'required|in:in,out', 'quantity' => 'required|numeric|min:0.001|max:999999|decimal:0,3', 'note' => 'required|string|max:500']);
        DB::transaction(fn() => $this->stock($d['ingredient_id'], ($d['type'] === 'in' ? 1 : -1) * $d['quantity'], $r->user()->id, $d['note']));
        return response()->json(['ok' => true]);
    }
    public function receive(Request $r, $id)
    {
        DB::transaction(function () use ($r, $id) {
            $p = DB::table('purchase_invoices')->where('id', $id)->lockForUpdate()->first();
            abort_unless($p, 404);
            abort_unless($p->status === 'draft', 422, 'Phiếu không còn ở trạng thái chờ nhận');
            $items = DB::table('purchase_invoice_items')->where('purchase_invoice_id', $id)->orderBy('ingredient_id')->get();
            abort_if($items->isEmpty(), 422, 'Phiếu chưa có chi tiết');
            foreach ($items as $i) {
                abort_if($i->quantity <= 0, 422);
                $this->stock($i->ingredient_id, $i->quantity, $r->user()->id, 'Nhận phiếu ' . $p->invoice_code);
            }
            DB::table('purchase_invoices')->where('id', $id)->update(['status' => 'received', 'received_at' => now(), 'updated_at' => now()]);
        });
        return response()->json(['ok' => true]);
    }
    public function detail(Request $r, $id)
    {
        $o = DB::table('orders')->where('id', $id)->first();
        abort_unless($o, 404);
        return response()->json(['order' => $o, 'items' => DB::table('order_items')->where('order_id', $id)->get(), 'payments' => DB::table('payments')->where('order_id', $id)->get(['method', 'status', 'amount', 'paid_at'])]);
    }
    public function assign(Request $r)
    {
        $d = $r->validate(['user_id' => 'required|integer', 'shift_id' => 'required|integer', 'work_date' => 'required|date_format:Y-m-d', 'remove' => 'required|boolean'], ['required' => 'Vui lòng nhập :attribute.', 'integer' => ':attribute không hợp lệ.', 'date_format' => 'Ngày làm việc không hợp lệ.', 'boolean' => 'Trạng thái không hợp lệ.'], ['user_id' => 'nhân viên', 'shift_id' => 'ca làm việc', 'work_date' => 'ngày làm việc']);
        DB::transaction(function () use ($d, $r) {
            DB::table('users')->where('id', $d['user_id'])->lockForUpdate()->first();
            abort_unless($this->staff()->where('u.id', $d['user_id'])->where('u.status', 'active')->exists(), 403);
            $s = DB::table('shifts')->where('id', $d['shift_id'])->where('is_active', 1)->first();
            abort_unless($s, 422, 'Ca làm việc chưa được thiết lập hoặc đã ngừng hoạt động.');
            $row = ['user_id' => $d['user_id'], 'shift_id' => $s->id, 'work_date' => $d['work_date']];
            $old = DB::table('shift_assignments')->where($row)->first();
            abort_if($old && DB::table('attendance')->where('shift_assignment_id', $old->id)->exists(), 422, 'Ca đã chấm công');
            if (!$d['remove']) {
                abort_if($s->end_time <= $s->start_time, 422, 'Ca qua đêm chưa hỗ trợ');
                $conflict = DB::table('shift_assignments as a')->join('shifts as s', 's.id', '=', 'a.shift_id')->where('a.user_id', $d['user_id'])->where('a.work_date', $d['work_date'])->where('a.status', 'scheduled')->where('a.shift_id', '!=', $s->id)->where('s.start_time', '<', $s->end_time)->where('s.end_time', '>', $s->start_time)->exists();
                abort_if($conflict, 422, 'Trùng giờ làm');
            }
            DB::table('shift_assignments')->updateOrInsert($row, ['status' => $d['remove'] ? 'cancelled' : 'scheduled', 'assigned_by' => $r->user()->id, 'updated_at' => now()]);
        });
        return response()->json(['ok' => true]);
    }
    public function approveAttendance(Request $r, $id)
    {
        $d = $r->validate(['approved_minutes' => 'required|integer|min:0|max:1440', 'overtime_minutes' => 'required|integer|min:0|lte:approved_minutes']);
        DB::transaction(function () use ($id, $d, $r) {
            $a = DB::table('attendance')->where('id', $id)->lockForUpdate()->first();
            abort_unless($a, 404);
            abort_unless($a->status === 'submitted' && $d['approved_minutes'] <= $a->worked_minutes, 422, 'Chấm công chưa hợp lệ');
            DB::table('attendance')->where('id', $id)->update($d + ['status' => 'approved', 'approved_by' => $r->user()->id, 'approved_at' => now()]);
        });
        return response()->json(['ok' => true]);
    }
    public function payroll(Request $r)
    {
        $d = $r->validate(['month' => 'required|date_format:Y-m']);
        $start = C::createFromFormat('!Y-m', $d['month'])->startOfMonth();
        $end = $start->endOfMonth();
        abort_if($end->isFuture(), 422, 'Chỉ tổng hợp tháng đã kết thúc');
        DB::transaction(function () use ($start, $end) {
            DB::table('roles')->where('name', 'admin')->lockForUpdate()->first();
            abort_if(DB::table('payrolls')->where('period_start', '<=', $end->toDateString())->where('period_end', '>=', $start->toDateString())->exists(), 422, 'Kỳ lương đã tồn tại');
            $rows = DB::table('attendance')->whereBetween('work_date', [$start->toDateString(), $end->toDateString()])->where('status', 'approved')->lockForUpdate()->get();
            abort_if($rows->isEmpty(), 422, 'Chưa có chấm công được duyệt');
            $id = DB::table('payrolls')->insertGetId(['period_start' => $start->toDateString(), 'period_end' => $end->toDateString(), 'status' => 'draft', 'total_amount' => 0, 'created_at' => now(), 'updated_at' => now()]);
            $total = 0;
            foreach ($rows->groupBy('user_id') as $uid => $group) {
                $minutes = 0;
                $base = 0;
                $rates = [];
                foreach ($group as $a) {
                    abort_if($a->approved_minutes === null, 422, 'Thiếu số phút đã duyệt');
                    $minutes += $a->approved_minutes;
                    $base += $a->approved_minutes * 25000 / 60;
                    $rates[] = 25000;
                }
                $base = round($base, 2);
                $pi = DB::table('payroll_items')->insertGetId(['payroll_id' => $id, 'user_id' => $uid, 'working_minutes' => $minutes, 'hourly_rate' => count(array_unique($rates)) === 1 ? $rates[0] : null, 'base_salary' => $base, 'total_salary' => $base]);
                foreach ($group as $a) DB::table('payroll_attendance')->insert(['payroll_item_id' => $pi, 'attendance_id' => $a->id]);
                $total += $base;
            }
            DB::table('payrolls')->where('id', $id)->update(['total_amount' => $total]);
        });
        return response()->json(['ok' => true]);
    }
    public function payrollDetail(Request $r, $id)
    {
        abort_unless(DB::table('payrolls')->where('id', $id)->exists(), 404);
        return response()->json(DB::table('payroll_items as p')->join('users as u', 'u.id', '=', 'p.user_id')->where('p.payroll_id', $id)->select('p.*', 'u.name')->get());
    }
    public function staffCreate(Request $r)
    {
        $d = $r->validate([
            'name' => [
                'required',
                'string',
                'min:2',
                'max:100',
                'regex:/\A\p{L}[\p{L}\p{M} .-]*\z/u',
            ],

            'email' => 'required|email|max:255|unique:users,email',

            'password' => 'required|string|min:8|max:100',

            'pin' => 'required|digits:4',

            'role' => 'required|in:cashier,barista',
        ], [
            'name.required' => 'Vui lòng nhập họ và tên.',
            'name.regex' => 'Họ và tên không hợp lệ.',
            'name.min' => 'Họ và tên phải có ít nhất 2 ký tự.',
            'email.required' => 'Vui lòng nhập email.',
            'email.email' => 'Email không đúng định dạng.',
            'email.unique' => 'Email đã được sử dụng.',
            'password.required' => 'Vui lòng nhập mật khẩu.',
            'password.min' => 'Mật khẩu phải có ít nhất 8 ký tự.',
            'pin.required' => 'Vui lòng nhập mã PIN.',
            'pin.digits' => 'Mã PIN phải gồm đúng 4 chữ số.',
            'role.required' => 'Vui lòng chọn chức vụ.',
            'role.in' => 'Chức vụ không hợp lệ.',
        ]);
        DB::transaction(function () use ($d) {
            $role = DB::table('roles')->where('name', $d['role'])->value('id');
            abort_unless($role, 422);
            $id = DB::table('users')->insertGetId(['name' => $d['name'], 'email' => $d['email'], 'password' => Hash::make($d['password']), 'pin_code' => Hash::make($d['pin']), 'status' => 'active', 'created_at' => now(), 'updated_at' => now()]);
            DB::table('user_roles')->insert(['user_id' => $id, 'role_id' => $role, 'created_at' => now(), 'updated_at' => now()]);
        });
        return response()->json(['ok' => true]);
    }
    public function staffUpdate(Request $r, $id)
    {
        $d = $r->validate([
            'name' => [
                'required',
                'string',
                'min:2',
                'max:100',
                'regex:/\A\p{L}[\p{L}\p{M} .-]*\z/u',
            ],

            'email' => [
                'required',
                'email',
                'max:255',
                \Illuminate\Validation\Rule::unique('users', 'email')
                    ->ignore((int) $id),
            ],

            'phone' => [
                'nullable',
                'string',
                'regex:/\A(?:0[0-9]{9}|\+84[0-9]{9})\z/',
            ],

            'role' => [
                'required',
                'in:cashier,barista',
            ],
        ], [
            'name.required' => 'Vui lòng nhập họ và tên.',
            'name.min' => 'Họ và tên phải có ít nhất 2 ký tự.',
            'name.max' => 'Họ và tên không được vượt quá 100 ký tự.',
            'name.regex' => 'Họ và tên không được chứa số hoặc ký tự không hợp lệ.',

            'email.required' => 'Vui lòng nhập email.',
            'email.email' => 'Email không đúng định dạng.',
            'email.unique' => 'Email này đã được sử dụng.',
            'email.max' => 'Email quá dài.',

            'phone.regex' => 'Số điện thoại không đúng định dạng.',

            'role.required' => 'Vui lòng chọn chức vụ.',
            'role.in' => 'Chức vụ không hợp lệ.',
        ]);
        DB::transaction(function () use ($id, $d) {
            $this->localStaff($id);
            DB::table('users')->where('id', $id)->update(['name' => $d['name'], 'email' => $d['email'], 'phone' => $d['phone'] ?? null, 'updated_at' => now()]);
            $roles = DB::table('roles')->whereIn('name', ['cashier', 'barista'])->pluck('id');
            DB::table('user_roles')->where('user_id', $id)->whereIn('role_id', $roles)->delete();
            DB::table('user_roles')->insert(['user_id' => $id, 'role_id' => DB::table('roles')->where('name', $d['role'])->value('id'), 'created_at' => now(), 'updated_at' => now()]);
        });
        return response()->json(['ok' => true]);
    }
    private function localStaff($id)
    {
        DB::table('users')->where('id', $id)->lockForUpdate()->first();
        abort_unless($this->staff()->where('u.id', $id)->exists(), 404);
        abort_if(DB::table('user_roles as ur')->join('roles as r', 'r.id', '=', 'ur.role_id')->where('ur.user_id', $id)->whereNotIn('r.name', ['cashier', 'barista'])->exists(), 403);
    }
    public function staffDelete(Request $r, $id)
    {
        DB::transaction(function () use ($id) {
            $this->localStaff($id);
            abort_if(DB::table('shift_assignments')->where('user_id', $id)->where('status', 'scheduled')->where('work_date', '>=', today()->toDateString())->exists(), 422, 'Hãy hủy lịch tương lai trước khi ngừng hoạt động');
            DB::table('users')->where('id', $id)->update(['status' => 'inactive', 'updated_at' => now()]);
        });
        return response()->json(['ok' => true]);
    }
    public function replaceShift(Request $r)
    {
        $d = $r->validate(['user_id' => 'required|integer', 'work_date' => 'required|date_format:Y-m-d', 'shift_id' => 'nullable|integer'], ['required' => 'Vui lòng nhập :attribute.', 'integer' => ':attribute không hợp lệ.', 'date_format' => 'Ngày làm việc không hợp lệ.'], ['user_id' => 'nhân viên', 'shift_id' => 'ca làm việc', 'work_date' => 'ngày làm việc']);
        DB::transaction(function () use ($d, $r) {
            DB::table('users')->where('id', $d['user_id'])->lockForUpdate()->first();
            abort_unless($this->staff()->where('u.id', $d['user_id'])->where('u.status', 'active')->exists(), 403);
            $q = DB::table('shift_assignments')->where('user_id', $d['user_id'])->where('work_date', $d['work_date'])->where('status', 'scheduled');
            $ids = (clone $q)->pluck('id');
            abort_if(DB::table('attendance')->whereIn('shift_assignment_id', $ids)->exists(), 422, 'Ca đã chấm công');
            $q->update(['status' => 'cancelled', 'updated_at' => now()]);
            if (!empty($d['shift_id'])) {
                $r->merge(['remove' => false]);
                $this->assign($r);
            }
        });
        return response()->json(['ok' => true]);
    }
    public function uploadProductImage(Request $r, $id)
    {
        $r->validate([
            'image' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:4096',
                'dimensions:max_width=4000,max_height=4000'
            ]
        ], [
            'image.required' => 'Vui lòng chọn ảnh sản phẩm.',
            'image.image' => 'File tải lên phải là hình ảnh.',
            'image.mimes' => 'Chỉ hỗ trợ JPG, JPEG, PNG và WEBP.',
            'image.max' => 'Ảnh không được vượt quá 4MB.',
            'image.dimensions' => 'Kích thước ảnh quá lớn.',
        ]);

        $product = DB::table('products')
            ->where('id', $id)
            ->where('is_active', 1)
            ->first();

        abort_unless($product, 404, 'Không tìm thấy sản phẩm.');

        // Lưu ảnh với tên file tự động, tránh trùng tên
        $path = $r->file('image')->store('products', 'public');

        abort_unless($path, 500, 'Không thể lưu hình ảnh.');

        try {

            DB::transaction(function () use ($id, $path) {

                $product = DB::table('products')
                    ->where('id', $id)
                    ->where('is_active', 1)
                    ->lockForUpdate()
                    ->first();

                abort_unless($product, 404);

                DB::table('products')
                    ->where('id', $id)
                    ->update([
                        'image' => 'storage/' . $path,
                        'updated_at' => now(),
                    ]);
            });
        } catch (\Throwable $e) {

            Storage::disk('public')->delete($path);

            throw $e;
        }

        return response()->json([
            'message' => 'Cập nhật ảnh sản phẩm thành công.',
            'image' => 'storage/' . $path
        ]);
    }
    public function ingredientCreate(Request $r)
    {
        $d = $r->validate([
            'name' => [
                'required',
                'string',
                'max:150',
                'unique:ingredients,name'
            ],
            'unit' => 'required|in:g,ml,cái',
            'min_stock' => 'required|numeric|min:0|max:999999|decimal:0,3',
        ], [
            'name.required' => 'Vui lòng nhập tên nguyên liệu.',
            'name.unique' => 'Tên nguyên liệu đã tồn tại.',
            'name.max' => 'Tên nguyên liệu tối đa 150 ký tự.',
            'unit.required' => 'Vui lòng chọn đơn vị tính.',
            'unit.in' => 'Đơn vị tính không hợp lệ.',
            'min_stock.required' => 'Vui lòng nhập mức tồn tối thiểu.',
            'min_stock.numeric' => 'Mức tồn tối thiểu phải là số.',
            'min_stock.min' => 'Mức tồn tối thiểu không được âm.',
            'min_stock.max' => 'Mức tồn tối thiểu quá lớn.',
            'min_stock.decimal' => 'Chỉ được nhập tối đa 3 chữ số thập phân.',
        ]);

        DB::transaction(function () use ($d) {

            $id = DB::table('ingredients')->insertGetId([
                'name' => $d['name'],
                'unit' => $d['unit'],
                'stock_quantity' => 0,
                'min_stock' => $d['min_stock'],
                'is_active' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            DB::table('inventory')->insert([
                'ingredient_id' => $id,
                'stock_quantity' => 0,
                'min_stock' => $d['min_stock'],
                'updated_at' => now(),
            ]);
        });

        return response()->json([
            'ok' => true,
            'message' => 'Thêm nguyên liệu thành công.'
        ]);
    }
    public function ingredientUpdate(Request $r, $id)
    {
        $d = $r->validate([
            'name' => [
                'required',
                'string',
                'max:150',
                Rule::unique('ingredients', 'name')->ignore($id)
            ],
            'min_stock' => 'required|numeric|min:0|max:999999|decimal:0,3',
        ], [
            'name.required' => 'Vui lòng nhập tên nguyên liệu.',
            'name.unique' => 'Tên nguyên liệu đã tồn tại.',
            'name.max' => 'Tên nguyên liệu tối đa 150 ký tự.',
            'min_stock.required' => 'Vui lòng nhập mức tồn tối thiểu.',
            'min_stock.numeric' => 'Mức tồn tối thiểu phải là số.',
            'min_stock.min' => 'Mức tồn tối thiểu không được âm.',
            'min_stock.max' => 'Mức tồn tối thiểu quá lớn.',
            'min_stock.decimal' => 'Chỉ được nhập tối đa 3 chữ số thập phân.',
        ]);

        DB::transaction(function () use ($d, $id) {

            $ingredient = DB::table('ingredients')
                ->where('id', $id)
                ->where('is_active', 1)
                ->lockForUpdate()
                ->first();

            abort_unless($ingredient, 404);

            DB::table('ingredients')
                ->where('id', $id)
                ->update([
                    'name' => $d['name'],
                    'min_stock' => $d['min_stock'],
                    'updated_at' => now(),
                ]);

            DB::table('inventory')->insertOrIgnore([
                'ingredient_id' => $id,
                'stock_quantity' => 0,
                'min_stock' => $d['min_stock'],
            ]);

            DB::table('inventory')
                ->where('ingredient_id', $id)
                ->update([
                    'min_stock' => $d['min_stock'],
                    'updated_at' => now(),
                ]);
        });

        return response()->json([
            'ok' => true,
            'message' => 'Cập nhật nguyên liệu thành công.'
        ]);
    }
    public function ingredientDelete($id)
    {
        DB::transaction(function () use ($id) {

            $ingredient = DB::table('ingredients')
                ->where('id', $id)
                ->where('is_active', 1)
                ->lockForUpdate()
                ->first();

            abort_unless($ingredient, 404);

            $used = DB::table('recipes')
                ->where('ingredient_id', $id)
                ->exists();

            if ($used) {
                throw ValidationException::withMessages([
                    'ingredient' =>
                    'Nguyên liệu đang được sử dụng trong công thức sản phẩm.'
                ]);
            }

            $stock = DB::table('inventory')
                ->where('ingredient_id', $id)
                ->lockForUpdate()
                ->first();

            if ((float) ($stock->stock_quantity ?? 0) != 0) {
                throw ValidationException::withMessages([
                    'ingredient' =>
                    'Không thể xóa nguyên liệu vẫn còn tồn kho.'
                ]);
            }

            DB::table('ingredients')
                ->where('id', $id)
                ->update([
                    'is_active' => 0,
                    'updated_at' => now(),
                ]);
        });

        return response()->json([
            'ok' => true,
            'message' => 'Đã xóa nguyên liệu khỏi danh mục.'
        ]);
    }
    public function importSchedule(Request $r)
    {
        $data = $r->validate([
            'week_start' => 'required|date_format:Y-m-d',

            'assignments' => 'required|array|min:1|max:1000',

            'assignments.*.user_id' => 'required|integer',

            'assignments.*.work_date' => 'required|date_format:Y-m-d',

            'assignments.*.shift' => 'required|in:S,C,OFF',
        ]);

        $weekStart = C::parse($data['week_start'])->startOfDay();

        $currentWeek = C::now()->startOfWeek();
        $nextWeek = $currentWeek->addWeek();

        abort_unless(
            $weekStart->equalTo($currentWeek) ||
                $weekStart->equalTo($nextWeek),
            422,
            'Chỉ được import lịch tuần này hoặc tuần sau.'
        );

        $weekEnd = $weekStart->addDays(6);

        $shiftIds = [
            'S' => DB::table('shifts')
                ->where('name', 'Ca sáng')
                ->where('is_active', 1)
                ->orderBy('id')
                ->value('id'),

            'C' => DB::table('shifts')
                ->where('name', 'Ca chiều')
                ->where('is_active', 1)
                ->orderBy('id')
                ->value('id'),

            'OFF' => null,
        ];

        DB::transaction(function () use (
            $data,
            $r,
            $shiftIds,
            $weekStart,
            $weekEnd
        ) {
            $seen = [];

            foreach ($data['assignments'] as $row) {
                $date = C::parse($row['work_date']);

                abort_if(
                    $date->lt($weekStart) ||
                        $date->gt($weekEnd),
                    422,
                    'Ngày làm việc nằm ngoài tuần được chọn.'
                );

                abort_if(
                    $date->lt(C::today()),
                    422,
                    'Không được import lịch của ngày đã qua.'
                );

                $userId = $row['user_id'];

                $key = $userId . '|' . $row['work_date'];

                abort_if(
                    isset($seen[$key]),
                    422,
                    'Nhân viên bị trùng lịch trong file.'
                );

                $seen[$key] = true;

                DB::table('users')
                    ->where('id', $userId)
                    ->lockForUpdate()
                    ->first();

                abort_if(
                    DB::table('attendance')
                        ->where('user_id', $userId)
                        ->where('work_date', $row['work_date'])
                        ->exists(),
                    422,
                    'Không được thay đổi ca đã chấm công.'
                );

                $shiftId = $shiftIds[$row['shift']];

                abort_if(
                    $row['shift'] !== 'OFF' && !$shiftId,
                    422,
                    'Ca làm việc chưa được thiết lập.'
                );

                // Tái sử dụng nghiệp vụ phân ca hiện có
                $request = Request::create('/', 'POST', [
                    'user_id' => $userId,
                    'work_date' => $row['work_date'],
                    'shift_id' => $shiftId,
                ]);

                $request->setUserResolver(fn() => $r->user());

                $this->replaceShift($request);
            }
        }, 3);

        return response()->json([
            'ok' => true,
            'message' => 'Import lịch làm việc thành công.',
        ]);
    }
}
