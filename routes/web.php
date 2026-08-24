<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ItemsController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/


// =====================================================
// Store
// =====================================================

// الرئيسية
Route::get('/', [ItemsController::class, 'ShowItemGroup'])
    ->name('welcome');

// جميع التصنيفات
Route::get('/categories', [ItemsController::class, 'categories'])
    ->name('categories');

// جميع المنتجات
Route::get('/products', [ItemsController::class, 'showProducts'])
    ->name('products');

// منتجات تصنيف معين
Route::get('/showproduct/{id}', [ItemsController::class, 'getItemsByGroup'])
    ->name('showproduct');

    Route::post('/logout', [DashboardController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// =====================================================
// Authentication
// =====================================================

Auth::routes();

Route::get('/home', [HomeController::class, 'index'])
    ->name('home');


// =====================================================
// Customer - Cart & Orders
// =====================================================

Route::middleware('auth')->group(function () {

    // إضافة منتج للسلة
    Route::get('/addtocart/{id}', [ItemsController::class, 'AddtoCart'])
        ->name('addtocart');

    // عرض السلة
    Route::get('/checkout', [ItemsController::class, 'checkout'])
        ->name('checkout');

    // زيادة الكمية
    Route::post('/cart/{id}/increase', [ItemsController::class, 'increaseCart'])
        ->name('cart.increase');

    // تقليل الكمية
    Route::post('/cart/{id}/decrease', [ItemsController::class, 'decreaseCart'])
        ->name('cart.decrease');

    // حذف منتج من السلة
    Route::delete('/cart/{id}', [ItemsController::class, 'removeFromCart'])
        ->name('cart.remove');

    // إتمام الطلب
    Route::post('/checkout/order', [ItemsController::class, 'placeOrder'])
        ->name('order.store');

    // صفحة نجاح الطلب
    Route::get('/order/success/{id}', [ItemsController::class, 'orderSuccess'])
        ->name('order.success');
});


// =====================================================
// Admin
// =====================================================

Route::middleware(['auth', 'admin'])->group(function () {

    // -------------------------
    // Dashboard
    // -------------------------

    Route::get('/cpanel', [DashboardController::class, 'DisplayItems'])
        ->name('admin.dashboard');


    // -------------------------
    // Products CRUD
    // -------------------------

    // عرض المنتجات
    Route::get('/admin/items', [DashboardController::class, 'additem'])
        ->name('admin.additem');

    // إضافة منتج
    Route::post('/admin/items', [DashboardController::class, 'saveItem'])
        ->name('admin.items.store');

    // صفحة تعديل المنتج
    Route::get('/admin/items/{id}/edit', [DashboardController::class, 'editItem'])
        ->name('admin.items.edit');

    // تحديث المنتج
    Route::put('/admin/items/{id}', [DashboardController::class, 'updateItem'])
        ->name('admin.items.update');
            // تحديث الصنف 

Route::put('/groups/{id}', [DashboardController::class, 'updateGroup'])
    ->name('admin.groups.update');
    // حذف المنتج
    Route::delete('/admin/items/{id}', [DashboardController::class, 'deleteItem'])
        ->name('admin.items.destroy');


    // -------------------------
    // Groups CRUD
    // -------------------------

    // عرض المجموعات
    Route::get('/addgritem', [DashboardController::class, 'displayadditemsgroup'])
        ->name('addgritem');

    // إضافة مجموعة
    Route::post('/groups', [DashboardController::class, 'saveGroup'])
        ->name('admin.groups.store');

    // صفحة تعديل المجموعة
    Route::get('/groups/{id}/edit', [DashboardController::class, 'editGroup'])
        ->name('admin.groups.edit');

    // تحديث المجموعة
    Route::put('/groups/{id}', [DashboardController::class, 'updateGroup'])
        ->name('admin.groups.update');

    // حذف المجموعة
    Route::delete('/groups/{id}', [DashboardController::class, 'deleteGroup'])
        ->name('admin.groups.destroy');


    // -------------------------
    // Orders
    // -------------------------

    // عرض جميع الطلبات
    Route::get('/admin/orders', [DashboardController::class, 'orders'])
        ->name('admin.orders');

    // تفاصيل الطلب
    Route::get('/admin/orders/{id}', [DashboardController::class, 'showOrder'])
        ->name('admin.orders.show');

    // تحديث حالة الطلب
    Route::put('/admin/orders/{id}/status', [DashboardController::class, 'updateOrderStatus'])
        ->name('admin.orders.status');


    // -------------------------
    // Other
    // -------------------------

    Route::get('/bills', [DashboardController::class, 'bills'])
        ->name('bills');

   
});