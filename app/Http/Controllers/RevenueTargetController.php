<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class RevenueTargetController extends Controller
{
    public function index(Request $request)
    {
        $data = $request->validate([
            'from' => ['required', 'date_format:Y-m-d'],
            'to' => ['required', 'date_format:Y-m-d', 'after_or_equal:from'],
        ]);

        $targets = DB::table('revenue_targets as t')
            ->whereDate('t.start_date', '<=', $data['to'])
            ->whereDate('t.end_date', '>=', $data['from'])
            ->select('t.id','t.start_date','t.end_date','t.target_amount')->orderBy('t.start_date')->get();

        foreach ($targets as $target) {
            // Chỉ tính thanh toán hoàn tất; cắt ở thời điểm hiện tại để không tính tương lai.
            $endExclusive = \Carbon\Carbon::parse($target->end_date)->addDay()->startOfDay();
            $cutoff = now()->lt($endExclusive) ? now() : $endExclusive;
            $actual = DB::table('payments as p')
                ->join('orders as o', 'o.id', '=', 'p.order_id')
                ->where('p.status', 'completed')
                ->where('p.paid_at', '>=', $target->start_date . ' 00:00:00')
                ->where('p.paid_at', '<', $cutoff->toDateTimeString())
                ->sum('p.amount');
            $target->actual_amount = (float) $actual;
            $target->target_amount = (float) $target->target_amount;
            $target->completion_pct = $target->target_amount > 0
                ? round($target->actual_amount / $target->target_amount * 100, 2) : null;
        }

        return response()->json(['targets' => $targets]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $id = DB::transaction(function () use ($data) {
            DB::table('roles')->where('name','admin')->lockForUpdate()->first();
            $this->rejectOverlap($data);
            return DB::table('revenue_targets')->insertGetId([
            ...$data, 'status' => 'active', 'created_at' => now(), 'updated_at' => now(),
        ]);
        });
        return response()->json(['id' => $id, 'message' => 'Đã tạo KPI'], 201);
    }

    public function update(Request $request, int $id)
    {
        abort_unless(DB::table('revenue_targets')->where('id', $id)->exists(), 404);
        $data = $this->validated($request);
        DB::transaction(function () use ($data, $id) {
        DB::table('roles')->where('name','admin')->lockForUpdate()->first();
        $current = DB::table('revenue_targets')->where('id',$id)->lockForUpdate()->first();
        abort_unless($current,404);
        if ($current->start_date !== $data['start_date'] || $current->end_date !== $data['end_date']) $this->rejectOverlap($data, $id);
        DB::table('revenue_targets')->where('id', $id)->update([
            ...$data, 'updated_at' => now(),
        ]);
        });
        return response()->json(['message' => 'Đã cập nhật KPI']);
    }

    public function destroy(int $id)
    {
        abort_unless(DB::table('revenue_targets')->where('id', $id)->delete(), 404);
        return response()->json(['message' => 'Đã xóa KPI']);
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'start_date' => ['required', 'date_format:Y-m-d'],
            'end_date' => ['required', 'date_format:Y-m-d', 'after_or_equal:start_date'],
            'target_amount' => ['required', 'numeric', 'gt:0', 'max:999999999999.99'],
        ]);
    }

    private function rejectOverlap(array $data, ?int $excludeId = null): void
    {
        $query = DB::table('revenue_targets')
            ->where('start_date', '<=', $data['end_date'])
            ->where('end_date', '>=', $data['start_date']);
        if ($excludeId !== null) $query->where('id', '!=', $excludeId);
        if ($query->exists()) {
            throw ValidationException::withMessages([
                'start_date' => 'Cơ sở đã có KPI giao với khoảng thời gian này.',
            ]);
        }
    }
}
