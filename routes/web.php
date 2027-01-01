<?php
use App\Http\Controllers\SePayWebhookController;
use App\Http\Controllers\CafeTableController;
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
    Route::post('/pos/quote', [IntegratedCashierController::class, 'quote'])
        ->name('pos.quote');
    Route::post('/pos', [IntegratedCashierController::class, 'store'])->name('pos.store');
    Route::get('/orders', [IntegratedCashierController::class, 'orders'])->name('orders');
    Route::get('/payment', [IntegratedCashierController::class, 'payment'])->name('payment');
    Route::get('/payment/{id}/status', [
    IntegratedCashierController::class,
    'paymentStatus'
])
    ->whereNumber('id')
    ->name('payment.status');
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
    Route::get(
        '/payment/settings',
        [IntegratedCashierController::class, 'paymentSettings']
    )->name('payment.settings');
    Route::post(
        '/payment/{id}/qr',
        [IntegratedCashierController::class, 'createQr']
    )
        ->whereNumber('id')
        ->name('payment.qr');

    Route::post(
        '/payment/{id}/qr/cancel',
        [IntegratedCashierController::class, 'cancelQr']
    )
        ->whereNumber('id')
        ->name('payment.qr.cancel');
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
Route::post('/webhooks/sepay', [
    SePayWebhookController::class,
    'receive'
])->name('sepay.webhook');
Route::post('/webhooks/sepay/test', [
    SePayWebhookController::class,
    'test'
])->name('sepay.webhook.test');
Route::prefix('order')->name('customer.')->group(function () {

    // Giao diện đặt món
    Route::get('/table/{token}',
        [CustomerOrderController::class, 'page'])
        ->block(30, 30)
        ->name('page');

    // Tải dữ liệu thực đơn
    Route::get('/table/{token}/bootstrap',
        [CustomerOrderController::class, 'bootstrap'])
        ->block(30, 30)
        ->name('bootstrap');

    // Bắt đầu phiên gọi món
    Route::post('/table/{token}/session',
        [CustomerOrderController::class, 'startSession'])
        ->middleware('throttle:20,1')
        ->block(30, 30)
        ->name('session.start');

    // Tính tiền và khuyến mãi
    Route::post('/table/{token}/quote',
        [CustomerOrderController::class, 'quote'])
        ->middleware('throttle:120,1')
        ->block(30, 30)
        ->name('quote');

    // Xác nhận đặt món
    Route::post('/table/{token}/orders',
        [CustomerOrderController::class, 'store'])
        ->middleware('throttle:10,1')
        ->block(30, 30)
        ->name('store');

    // Theo dõi trạng thái đơn hàng
    Route::get('/orders/{orderId}/status',
        [CustomerOrderController::class, 'status'])
        ->whereNumber('orderId')
        ->block(30, 30)
        ->name('status');

    // Tạo QR thanh toán
    Route::post('/orders/{orderId}/payment/qr',
        [CustomerOrderController::class, 'createQr'])
        ->whereNumber('orderId')
        ->middleware('throttle:10,1')
        ->block(30, 30)
        ->name('payment.qr');
        Route::get('/table/{token}/orders',
    [CustomerOrderController::class, 'sessionOrders'])
    ->block(30, 30)
    ->name('orders.index');

});
// Dashboard
Route::middleware(['auth', 'can:access-admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        // Quản lý bàn và QR
        Route::get(
            '/management/tables',
            [CafeTableController::class, 'index']
        );

        Route::post(
            '/management/tables',
            [CafeTableController::class, 'store']
        );

        Route::patch(
            '/management/tables/{id}',
            [CafeTableController::class, 'update']
        )
            ->whereNumber('id');

        Route::patch(
            '/management/tables/{id}/toggle',
            [CafeTableController::class, 'toggle']
        )
            ->whereNumber('id');
        // Quản lý cấu hình thanh toán

        Route::get(
            '/management/payment',
            [
                \App\Http\Controllers\AdminManagementController::class,
                'paymentSettings'
            ]
        );

        Route::post(
            '/management/payment',
            [
                \App\Http\Controllers\AdminManagementController::class,
                'savePaymentSettings'
            ]
        );

        Route::patch(
            '/management/payment/{id}/toggle',
            [
                \App\Http\Controllers\AdminManagementController::class,
                'togglePaymentSettings'
            ]
        )
            ->whereNumber('id');

        Route::delete(
            '/management/payment/{id}',
            [
                \App\Http\Controllers\AdminManagementController::class,
                'deletePaymentSettings'
            ]
        )
            ->whereNumber('id');
        Route::post(
            '/management/tables/{id}/qr',
            [CafeTableController::class, 'qr']
        )
            ->whereNumber('id');
        Route::get('/kpi', [RevenueTargetController::class, 'index']);
        Route::post('/kpi', [RevenueTargetController::class, 'store']);
        Route::put('/kpi/{id}', [RevenueTargetController::class, 'update'])->whereNumber('id');
        Route::delete('/kpi/{id}', [RevenueTargetController::class, 'destroy'])->whereNumber('id');
        Route::get('/management', [\App\Http\Controllers\AdminManagementController::class, 'index'])->name('management');
        Route::post('/management/accounts', [\App\Http\Controllers\AdminManagementController::class, 'account'])->name('accounts');
        Route::patch(
            '/management/staff/{id}',
            [\App\Http\Controllers\AdminManagementController::class, 'staffAccount']
        )
            ->whereNumber('id');
        // Dashboard
        Route::get('/dashboard', [A::class, 'index'])
            ->name('dashboard');

        Route::get('/data', [A::class, 'data'])
            ->name('data');

        // Sản phẩm
        Route::post('/promotions', [A::class, 'promotionCreate']);

        Route::patch('/promotions/{id}', [A::class, 'promotionUpdate'])
            ->whereNumber('id');

        Route::patch('/promotions/{id}/status', [A::class, 'promotionStatus'])
            ->whereNumber('id');
        // Quản lý sản phẩm
        Route::post('/products', [A::class, 'productCreate']);

        Route::get('/products/{id}', [A::class, 'productDetail'])
            ->whereNumber('id');

        Route::put('/products/{id}', [A::class, 'productUpdate'])
            ->whereNumber('id');

        Route::delete('/products/{id}', [A::class, 'productDelete'])
            ->whereNumber('id');

        // Bật / tắt mở bán
        Route::patch('/products/{id}', [A::class, 'product'])
            ->whereNumber('id');

        // Quản lý biến thể sản phẩm
        Route::post('/products/{id}/variants', [A::class, 'variantCreate'])
            ->whereNumber('id');

        Route::put('/variants/{id}', [A::class, 'variantUpdate'])
            ->whereNumber('id');

        Route::delete('/variants/{id}', [A::class, 'variantDelete'])
            ->whereNumber('id');
        Route::post('/products/{id}/image', [A::class, 'uploadProductImage'])
            ->whereNumber('id');
        // Cập nhật định mức theo từng biến thể
        Route::put('/variants/{id}/recipes', [A::class, 'recipeUpdate'])
            ->whereNumber('id');
        Route::get('/products/options', [A::class, 'productOptions']);
        // Quản lý kho
        Route::post('/inventory/transactions', [A::class, 'inventory']);

        Route::post('/purchases/{id}/receive', [A::class, 'receive'])
            ->whereNumber('id');
        // Quản lý nguyên liệu
        Route::post('/ingredients', [A::class, 'ingredientCreate']);

        Route::patch('/ingredients/{id}', [A::class, 'ingredientUpdate'])
            ->whereNumber('id');

        Route::delete('/ingredients/{id}', [A::class, 'ingredientDelete'])
            ->whereNumber('id');        // Đơn hàng
        Route::get('/orders/{id}', [A::class, 'detail'])
            ->whereNumber('id');

        // Quản lý nhân viên
        Route::post('/staff', [A::class, 'staffCreate']);

        Route::patch('/staff/{id}', [A::class, 'staffUpdate'])
            ->whereNumber('id');

        Route::delete('/staff/{id}', [A::class, 'staffDelete'])
            ->whereNumber('id');

        // Phân ca làm việc
        // Phân ca làm việc
        Route::post('/assignments', [A::class, 'assign']);

        Route::post('/assignments/replace', [A::class, 'replaceShift']);

        Route::post('/assignments/import', [A::class, 'importSchedule']);

        // Chấm công
        Route::patch('/attendance/{id}', [A::class, 'approveAttendance'])
            ->whereNumber('id');

        // Bảng lương
        Route::post('/payrolls', [A::class, 'payroll']);

        Route::get('/payrolls/{id}', [A::class, 'payrollDetail'])
            ->whereNumber('id');
    });
