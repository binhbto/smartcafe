<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class RoleAccessTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        // Minimal isolated schema; no production database or migration is touched.
        Schema::create('users', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('password');
            $table->string('status')->default('active');
            $table->timestamp('email_verified_at')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });
        Schema::create('roles', function (Blueprint $table): void {
            $table->id();
            $table->string('name')->unique();
        });
        Schema::create('user_roles', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('role_id');
            $table->unique(['user_id','role_id']);
        });
        foreach (['admin','cashier','barista'] as $role) {
            DB::table('roles')->insert(['name'=>$role]);
        }
    }

    private function userWithRole(string $role, string $status = 'active'): User
    {
        $user = User::factory()->create(['status'=>$status,'password'=>Hash::make('TestPassword123!')]);
        DB::table('user_roles')->insert(['user_id'=>$user->id,'role_id'=>DB::table('roles')->where('name',$role)->value('id')]);
        return $user;
    }

    public function test_guests_cannot_access_staff_areas(): void
    {
        foreach (['/admin/dashboard','/cashier','/barista','/admin/kpi','/cashier/pos','/cashier/orders','/cashier/payment'] as $url) {
            $this->get($url)->assertRedirect('/login');
        }
    }

    public function test_cashier_is_denied_admin_and_barista_routes(): void
    {
        $this->actingAs($this->userWithRole('cashier'));
        $this->get('/admin/dashboard')->assertForbidden();
        $this->postJson('/admin/kpi',[])->assertForbidden();
        $this->get('/barista')->assertForbidden();
        $this->get('/cashier')->assertOk();
    }

    public function test_barista_is_denied_admin_and_cashier_routes(): void
    {
        $this->actingAs($this->userWithRole('barista'));
        $this->get('/admin/dashboard')->assertForbidden();
        $this->get('/cashier')->assertForbidden();
        $this->postJson('/cashier/api/checkout',[])->assertForbidden();
        $this->get('/cashier/pos')->assertForbidden();
        $this->get('/cashier/orders')->assertForbidden();
        $this->get('/cashier/payment')->assertForbidden();
        $this->postJson('/cashier/pos',[])->assertForbidden();
        $this->postJson('/cashier/payment/1',[])->assertForbidden();
        $this->postJson('/cashier/orders/1/cancel',[])->assertForbidden();
        $this->get('/barista')->assertOk();
    }

    public function test_admin_can_open_all_three_dashboards(): void
    {
        $this->actingAs($this->userWithRole('admin'));
        foreach (['/admin/dashboard','/cashier','/barista'] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_inactive_admin_is_denied_even_with_existing_session(): void
    {
        $this->actingAs($this->userWithRole('admin','inactive'));
        $this->get('/admin/dashboard')->assertForbidden();
        $this->get('/cashier')->assertForbidden();
    }

    public function test_admin_login_redirects_directly_to_dashboard(): void
    {
        $admin = $this->userWithRole('admin');
        $this->post('/login',['email'=>$admin->email,'password'=>'TestPassword123!'])->assertRedirect('/admin/dashboard');
        $this->assertAuthenticatedAs($admin);
    }

    public function test_inactive_account_cannot_login(): void
    {
        $admin = $this->userWithRole('admin','inactive');
        $this->post('/login',['email'=>$admin->email,'password'=>'TestPassword123!'])->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_wrong_password_attempts_are_limited(): void
    {
        $user = $this->userWithRole('cashier');
        for ($i=0; $i<5; ++$i) {
            $this->post('/login',['email'=>$user->email,'password'=>'wrong password'])->assertSessionHasErrors('email');
        }
        $this->post('/login',['email'=>$user->email,'password'=>'TestPassword123!'])->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_customer_status_is_private_to_own_session(): void
    {
        $this->getJson('/order/orders/100001/status')->assertForbidden();
    }
}
