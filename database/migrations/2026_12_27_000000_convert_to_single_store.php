<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('branches')) {
            if (!Schema::hasTable('inventory') || !Schema::hasColumn('products', 'is_available') || !Schema::hasTable('revenue_targets')) {
                throw new RuntimeException('Import smartcafe.sql before migrating.');
            }
            return;
        }
        if (DB::getDriverName() !== 'mysql') {
            throw new RuntimeException('This conversion requires MySQL/MariaDB.');
        }
        // DDL autocommits on MySQL. Run only on a verified backup in maintenance mode.
        $required = ['branch_inventory','branch_products','branch_revenue_targets','user_branches','roles','user_roles','users','products'];
        foreach ($required as $table) {
            if (!Schema::hasTable($table)) {
                throw new RuntimeException('Incomplete legacy schema; restore the backup: '.$table);
            }
        }
        if (Schema::hasTable('inventory') || Schema::hasTable('revenue_targets') || Schema::hasColumn('products','is_available')) {
            throw new RuntimeException('Partial conversion detected; restore the backup before retrying.');
        }
        $admin = DB::table('roles')->where('name','admin')->value('id');
        $old = DB::table('roles')->where('name','super_admin')->value('id');
        if (!$admin || !$old || DB::table('roles')->whereNotIn('name',['admin','super_admin','cashier','barista'])->exists()) {
            throw new RuntimeException('Unexpected role definitions.');
        }
        $activeAdmin = DB::table('users as u')->join('user_roles as ur','ur.user_id','=','u.id')
            ->where('u.status','active')->whereIn('ur.role_id',[$admin,$old])
            ->orderByRaw('CASE WHEN ur.role_id = ? THEN 0 ELSE 1 END',[$old])->orderBy('u.id')->value('u.id');
        if (!$activeAdmin) {
            throw new RuntimeException('No active administrator; resolve before conversion.');
        }
        if (DB::table('role_hourly_rates as a')->join('role_hourly_rates as b','a.effective_from','=','b.effective_from')->where('a.role_id',$admin)->where('b.role_id',$old)->exists()) {
            throw new RuntimeException('Conflicting legacy administrator pay rates; resolve before conversion.');
        }
        Schema::table('products', function (Blueprint $table): void {
            $table->boolean('is_available')->default(true);
            $table->string('stop_reason')->nullable();
        });
        DB::statement('ALTER TABLE users MODIFY pin_code VARCHAR(255) NOT NULL');
        DB::statement('ALTER TABLE branch_inventory MODIFY stock_quantity DECIMAL(18,3) NOT NULL DEFAULT 0, MODIFY min_stock DECIMAL(18,3) NOT NULL DEFAULT 0');
        DB::transaction(function () use ($admin, $old, $activeAdmin): void {
            $adminIds = DB::table('user_roles')->whereIn('role_id',[$admin,$old])->pluck('user_id');
            DB::table('users')->whereIn('id',$adminIds)->where('id','!=',$activeAdmin)->update(['status'=>'inactive','remember_token'=>null]);
            DB::table('users')->where('id',$activeAdmin)->update(['remember_token'=>null]);
            foreach (DB::table('user_roles')->where('role_id',$old)->get() as $assignment) {
                if (DB::table('user_roles')->where('user_id',$assignment->user_id)->where('role_id',$admin)->exists()) {
                    DB::table('user_roles')->where('id',$assignment->id)->delete();
                } else {
                    DB::table('user_roles')->where('id',$assignment->id)->update(['role_id'=>$admin]);
                }
            }
            DB::table('role_hourly_rates')->where('role_id',$old)->update(['role_id'=>$admin]);
            DB::table('roles')->where('id',$old)->delete();
            DB::table('roles')->where('id',$admin)->update(['description'=>'Quản trị quán']);
            $groups = DB::table('branch_inventory')->selectRaw('ingredient_id, MIN(id) AS keep_id, SUM(stock_quantity) AS stock, SUM(min_stock) AS minimum, MAX(updated_at) AS last_update')->groupBy('ingredient_id')->get();
            foreach ($groups as $group) {
                DB::table('branch_inventory')->where('id',$group->keep_id)->update(['stock_quantity'=>$group->stock,'min_stock'=>$group->minimum,'updated_at'=>$group->last_update]);
                DB::table('branch_inventory')->where('ingredient_id',$group->ingredient_id)->where('id','!=',$group->keep_id)->delete();
            }
            foreach (DB::table('branch_products')->orderBy('id')->get()->groupBy('product_id') as $id => $group) {
                DB::table('products')->where('id',$id)->update([
                    'is_available'=>!$group->contains(fn ($row) => !(bool)$row->is_active),
                    'stop_reason'=>$group->pluck('stop_reason')->filter()->first(),
                ]);
            }
        });
        $remove = ['user_branches','branch_products','admin_login_challenges'];
        foreach ($remove as $table) {
            Schema::dropIfExists($table);
        }
        // Discover actual FK and index names instead of assuming names from the sample.
        $tables = DB::table('information_schema.COLUMNS')->where('TABLE_SCHEMA', DB::getDatabaseName())->where('COLUMN_NAME','branch_id')->pluck('TABLE_NAME');
        foreach ($tables as $table) {
            foreach (Schema::getForeignKeys($table) as $fk) {
                if (in_array('branch_id',$fk['columns'],true)) {
                    Schema::table($table, function (Blueprint $blueprint) use ($fk): void { $blueprint->dropForeign($fk['name']); });
                }
            }
            foreach (Schema::getIndexes($table) as $index) {
                if (in_array('branch_id',$index['columns'],true)) {
                    Schema::table($table, function (Blueprint $blueprint) use ($index): void { $blueprint->dropIndex($index['name']); });
                }
            }
            Schema::table($table, function (Blueprint $blueprint): void { $blueprint->dropColumn('branch_id'); });
        }
        Schema::drop('branches');
        Schema::rename('branch_inventory','inventory');
        Schema::rename('branch_revenue_targets','revenue_targets');
        Schema::table('inventory', function (Blueprint $table): void { $table->unique('ingredient_id','uq_inventory_ingredient'); });
        Schema::table('revenue_targets', function (Blueprint $table): void { $table->index(['start_date','end_date'],'idx_kpi_period'); });
        Schema::table('payrolls', function (Blueprint $table): void { $table->index(['period_start','period_end'],'idx_payroll_period'); });
        Schema::table('shift_preferences', function (Blueprint $table): void { $table->index(['user_id','shift_id','work_date'],'idx_pref'); });
    }

    public function down(): void
    {
        throw new RuntimeException('Irreversible data merge. Restore the verified pre-migration database backup.');
    }
};
