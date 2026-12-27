<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\{DB, Hash};
use Carbon\CarbonImmutable as C;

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
        $week = $now->startOfWeek();
        $periods = [];
        foreach (['today' => [$now->startOfDay(), $now->startOfDay()->addDay(), 'HOUR(p.paid_at)'], 'week' => [$week, $week->addWeek(), 'DATE(p.paid_at)'], 'month' => [$month, $month->addMonth(), 'DATE(p.paid_at)']] as $key => [$from, $to, $group]) {
            $q = $this->paid($from, $now->lt($to) ? $now : $to);
            $revenue = (float)(clone $q)->sum('p.amount');
            $count = (clone $q)->distinct()->count('o.id');
            $series = (clone $q)->selectRaw("$group as label, SUM(p.amount) as value")->groupByRaw($group)->orderBy('label')->get();
            $periods[$key] = compact('revenue', 'count', 'series') + ['aov' => $count ? $revenue / $count : 0];
        }
        $targets = DB::table('revenue_targets')->whereIn('status', ['active', 'closed'])->selectRaw('start_date,end_date,status,SUM(target_amount) as target_amount')->groupBy('start_date','end_date','status')->orderByDesc('start_date')->get();
        foreach ($targets as $t) {
            $end = C::parse($t->end_date)->addDay();
            $t->actual_amount = (float)$this->paid($t->start_date, $end->lt($now) ? $end : $now)->sum('p.amount');
        }
        $target = $targets->first(fn($t) => $t->status === 'active' && $t->start_date <= $now->toDateString() && $t->end_date >= $now->toDateString());
        if ($target) {
            $target = clone $target;
            $target->target_amount = $targets->where('status','active')->where('start_date',$target->start_date)->where('end_date',$target->end_date)->sum('target_amount');
        }
        $targetActual = $target ? $target->actual_amount : null;
        $categoryPeriods = [];
        foreach (['today' => [$now->startOfDay(), $now], 'week' => [$week, $now], 'month' => [$month, $now]] as $key => [$from, $to]) {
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
        $staff = $this->staff()->get();
        $shifts = DB::table('shifts')->where('is_active', 1)->get();
        $assignments = DB::table('shift_assignments')->where('status', 'scheduled')->whereBetween('work_date', [$week->toDateString(), $week->addDays(13)->toDateString()])->get();
        $preferences = DB::table('shift_preferences')->whereBetween('work_date', [$week->toDateString(), $week->addDays(13)->toDateString()])->get();
        $attendance = DB::table('attendance as a')->join('users as u', 'u.id', '=', 'a.user_id')->whereBetween('a.work_date', [$month->toDateString(), $month->endOfMonth()->toDateString()])->select('a.*', 'u.name')->get();
        $payrolls = DB::table('payrolls')->orderByDesc('period_start')->get();
        $purchases = DB::table('purchase_invoices as p')->join('suppliers as s', 's.id', '=', 'p.supplier_id')->select('p.*', 's.name as supplier')->orderByDesc('p.id')->limit(200)->get();
        $orders = DB::table('orders as o')->leftJoin('users as u', 'u.id', '=', 'o.user_id')->select('o.*', 'u.name as cashier')->orderByDesc('o.created_at')->limit(200)->get();
        $transactions = DB::table('inventory_transactions as t')->join('ingredients as i', 'i.id', '=', 't.ingredient_id')->select('t.*', 'i.name')->orderByDesc('t.id')->limit(100)->get();
        $plannedMinutes = 0;
        $planned = DB::table('shift_assignments as a')->join('shifts as s', 's.id', '=', 'a.shift_id')->where('a.status', 'scheduled')->whereBetween('a.work_date', [$month->toDateString(), $month->endOfMonth()->toDateString()])->get(['s.start_time', 's.end_time']);
        foreach ($planned as $shift) {
            $start = C::parse($shift->start_time);
            $end = C::parse($shift->end_time);
            if ($end->lt($start)) $end = $end->addDay();
            $plannedMinutes += $start->diffInMinutes($end);
        }
        $labor = ['planned_minutes' => $plannedMinutes, 'planned_amount' => round($plannedMinutes * 25000 / 60, 2), 'actual_amount' => round($attendance->where('status', 'approved')->sum('approved_minutes') * 25000 / 60, 2)];
        return response()->json(compact('periods', 'targets', 'categoryPeriods', 'labor', 'target', 'targetActual', 'categories', 'sales', 'inventory', 'products', 'staff', 'staffRoles', 'shifts', 'assignments', 'preferences', 'attendance', 'payrolls', 'purchases', 'orders', 'transactions') + ['week' => $week->toDateString(), 'today' => $now->toDateString()]);
    }
    public function product(Request $r, $id)
    {
        $d = $r->validate(['is_active' => 'required|boolean']);
        abort_unless(DB::table('products')->where('id', $id)->exists(), 404);
        DB::table('products')->where('id', $id)->update(['is_available' => $d['is_active'], 'stop_reason' => null, 'updated_at' => now()]);
        return response()->json(['ok' => true]);
    }
    private function stock($ingredient, $delta, $user, $note)
    {
        $i = DB::table('ingredients')->where('id', $ingredient)->first();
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
        $d = $r->validate(['name' => 'required|string|max:255', 'email' => 'required|email|max:255|unique:users,email', 'password' => 'required|string|min:8|max:100', 'pin' => 'required|digits:4', 'role' => 'required|in:cashier,barista']);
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
        $d = $r->validate(['name' => 'required|string|max:255', 'email' => 'required|email|max:255|unique:users,email,' . $id, 'phone' => 'nullable|string|max:20', 'role' => 'required|in:cashier,barista']);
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
}
