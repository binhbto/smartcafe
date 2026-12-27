<?php

use App\Http\Controllers\CustomerOrderController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BaristaController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RevenueTargetController;
use App\Http\Controllers\AdminController as A;
use App\Http\Controllers\CashierController;
use App\Http\Controllers\IntegratedCashierController;

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');
Route::redirect('/', '/login');
Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.submit');




Route::middleware(['auth', 'can:access-cashier'])->prefix('cashier')->name('cashier.')->group(function () {
    Route::get('/', [CashierController::class, 'index'])->name('dashboard');
    Route::get('/pos', [IntegratedCashierController::class, 'pos'])->name('pos');
    Route::post('/pos', [IntegratedCashierController::class, 'store'])->name('pos.store');
    Route::get('/orders', [IntegratedCashierController::class, 'orders'])->name('orders');
    Route::get('/payment', [IntegratedCashierController::class, 'payment'])->name('payment');
    Route::post('/payment/{id}', [IntegratedCashierController::class, 'process'])->whereNumber('id')->name('payment.process');
    Route::post('/orders/{id}/cancel', [IntegratedCashierController::class, 'cancel'])->whereNumber('id')->name('orders.cancel');
    Route::get('/api/invoices', [CashierController::class, 'invoices'])->name('invoices');
    Route::get('/api/invoices/{orderId}', [CashierController::class, 'invoice'])->name('invoice');
    Route::get('/api/bootstrap', [CashierController::class, 'bootstrap'])->name('bootstrap');
    Route::get('/api/tables', [CashierController::class, 'tables'])->name('tables');
    Route::get('/api/tables/{tableId}', [CashierController::class, 'table'])->name('table');
    Route::post('/api/checkout', [CashierController::class, 'checkout'])->name('checkout');
    Route::post('/api/orders/items', [CashierController::class, 'addItems'])->name('items');
    Route::post('/api/orders/{orderId}/cash', [CashierController::class, 'cashPayment'])->name('cash');
});
Route::middleware(['auth', 'can:access-barista'])->prefix('barista')->name('barista.')->group(function () {
    Route::get('/', [BaristaController::class, 'index'])->name('dashboard');
    Route::prefix('api')->name('api.')->group(function () {
        Route::get('/board', [BaristaController::class, 'board'])->name('board');
        Route::post('/accept-batch', [BaristaController::class, 'acceptBatch'])->name('accept-batch');
        Route::post('/orders/{orderId}/accept', [BaristaController::class, 'accept'])->name('accept');
        Route::post('/orders/{orderId}/complete', [BaristaController::class, 'complete'])->name('complete');
        Route::post('/orders/{orderId}/notify', [BaristaController::class, 'notify'])->name('notify');
        Route::post('/orders/{orderId}/served', [BaristaController::class, 'served'])->name('served');
        Route::post('/stock/{productId}/toggle', [BaristaController::class, 'toggleStock'])->name('toggle-stock');
    });
});

Route::prefix('order')->name('customer.')->group(function () {
    Route::get('/table/{token}', [CustomerOrderController::class, 'page'])->name('page');
    Route::get('/table/{token}/bootstrap', [CustomerOrderController::class, 'bootstrap'])->name('bootstrap');
    Route::post('/table/{token}/orders', [CustomerOrderController::class, 'store'])->middleware('throttle:10,1')->name('store');
    Route::get('/orders/{orderId}/status', [CustomerOrderController::class, 'status'])->name('status');
});
// Dashboard
Route::middleware(['auth', 'can:access-admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/kpi', [RevenueTargetController::class, 'index']);
        Route::post('/kpi', [RevenueTargetController::class, 'store']);
        Route::put('/kpi/{id}', [RevenueTargetController::class, 'update'])->whereNumber('id');
        Route::delete('/kpi/{id}', [RevenueTargetController::class, 'destroy'])->whereNumber('id');
        Route::get('/management', [\App\Http\Controllers\AdminManagementController::class, 'index'])->name('management');
        Route::post('/management/accounts', [\App\Http\Controllers\AdminManagementController::class, 'account'])->name('accounts');
        // Dashboard
        Route::get('/dashboard', [A::class, 'index'])
            ->name('dashboard');

        Route::get('/data', [A::class, 'data'])
            ->name('data');

        // Sản phẩm
        Route::patch('/products/{id}', [A::class, 'product'])
            ->whereNumber('id');

        // Quản lý kho
        Route::post('/inventory/transactions', [A::class, 'inventory']);

        Route::post('/purchases/{id}/receive', [A::class, 'receive'])
            ->whereNumber('id');

        // Đơn hàng
        Route::get('/orders/{id}', [A::class, 'detail'])
            ->whereNumber('id');

        // Quản lý nhân viên
        Route::post('/staff', [A::class, 'staffCreate']);

        Route::patch('/staff/{id}', [A::class, 'staffUpdate'])
            ->whereNumber('id');

        Route::delete('/staff/{id}', [A::class, 'staffDelete'])
            ->whereNumber('id');

        // Phân ca làm việc
        Route::post('/assignments', [A::class, 'assign']);

        Route::post('/assignments/replace', [A::class, 'replaceShift']);

        // Chấm công
        Route::patch('/attendance/{id}', [A::class, 'approveAttendance'])
            ->whereNumber('id');

        // Bảng lương
        Route::post('/payrolls', [A::class, 'payroll']);

        Route::get('/payrolls/{id}', [A::class, 'payrollDetail'])
            ->whereNumber('id');
    });
