
<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\StockMovementController;
use App\Http\Controllers\SalesReportController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\SystemResetController;

use App\Models\Product;
use App\Models\Sale;
use App\Models\Setting;

use Illuminate\Support\Facades\Route;

// Home page: redirect users to the correct page
Route::get('/', function () {

    if (auth()->check()) {
        return redirect()->route('dashboard');
    }

    return redirect()->route('login');

});

// Routes available to active, authenticated Admins and Cashiers
Route::middleware(['auth', 'role:admin,cashier'])->group(function () {

    // Dashboard
    Route::get('/dashboard', function () {

        $totalProducts = Product::count();

        $totalStock = Product::sum('stock_quantity');

        // Today's revenue - exclude cancelled sales
        $todaySales = Sale::whereNull('cancelled_at')
            ->whereDate('created_at', now()->toDateString())
            ->sum('total_amount');

        // Today's transactions - exclude cancelled sales
        $todayTransactions = Sale::whereNull('cancelled_at')
            ->whereDate('created_at', now()->toDateString())
            ->count();

        $setting = Setting::first();

        $lowStockThreshold = $setting?->low_stock_threshold ?? 5;

        $lowStock = Product::where('stock_quantity', '<=', $lowStockThreshold)
            ->where('stock_quantity', '>', 0)
            ->count();

        $outOfStock = Product::where('stock_quantity', '<=', 0)
            ->count();

        return view('dashboard', compact(
            'totalProducts',
            'totalStock',
            'todaySales',
            'todayTransactions',
            'lowStock',
            'outOfStock',
            'setting'
        ));

    })->middleware('verified')->name('dashboard');

    // Sales
    Route::get('/sales', [SaleController::class, 'index'])
        ->name('sales.index');

    Route::post('/sales', [SaleController::class, 'store'])
        ->name('sales.store');

    Route::get('/sales/history', [SaleController::class, 'history'])
        ->name('sales.history');

    Route::get('/sales/{id}/receipt', [SaleController::class, 'receipt'])
        ->name('sales.receipt');

    // Customer registration during sales
    Route::post('/customers', [CustomerController::class, 'store'])
        ->name('customers.store');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

});

// Admin-only routes
Route::middleware(['auth', 'role:admin'])->group(function () {

    // Protected System Reset and Backup
    Route::get('/system-reset', [SystemResetController::class, 'index'])
        ->name('system-reset.index');

    Route::post('/system-reset/verify-pin', [SystemResetController::class, 'verifyPin'])
        ->middleware('throttle:10,1')
        ->name('system-reset.verify-pin');

    Route::post('/system-reset/backup', [SystemResetController::class, 'createBackup'])
        ->name('system-reset.backup');

        Route::post('/system-reset/perform', [SystemResetController::class, 'performReset'])
    ->middleware('throttle:3,10')
    ->name('system-reset.perform');

    // Product Management
    Route::get('/products', [ProductController::class, 'index']);

    Route::post('/products', [ProductController::class, 'store']);

    Route::get('/products/{id}/edit', [ProductController::class, 'edit']);

    Route::put('/products/{id}', [ProductController::class, 'update']);

    Route::delete('/products/{id}', [ProductController::class, 'destroy']);

    // Cancel Sale
    Route::post('/sales/{id}/cancel', [SaleController::class, 'cancel'])
        ->whereNumber('id')
        ->name('sales.cancel');

    // Sales Reports
    Route::get('/reports', [SalesReportController::class, 'index'])
        ->name('reports.index');

    // Settings
    Route::get('/settings', [SettingController::class, 'index'])
        ->name('settings.index');

    Route::post('/settings', [SettingController::class, 'update'])
        ->name('settings.update');
        // Secure System Reset PIN
Route::post('/settings/reset-pin', [SettingController::class, 'saveResetPin'])
    ->name('settings.reset-pin');

    // Stock Management
    Route::get('/stock', [StockMovementController::class, 'index'])
        ->name('stock.index');

    Route::post('/stock', [StockMovementController::class, 'store'])
        ->name('stock.store');

    // User Management
    Route::get('/users', [UserController::class, 'index'])
        ->name('users.index');

    Route::post('/users', [UserController::class, 'store'])
        ->name('users.store');

    Route::put('/users/{user}', [UserController::class, 'update'])
        ->name('users.update');

    Route::patch('/users/{user}/toggle-status', [UserController::class, 'toggleStatus'])
        ->name('users.toggleStatus');

    Route::put('/users/{user}/reset-password', [UserController::class, 'resetPassword'])
        ->name('users.resetPassword');

});

// Authentication routes
require __DIR__.'/auth.php';
