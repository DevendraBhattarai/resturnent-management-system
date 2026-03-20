<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\MenuItemController;
use App\Http\Controllers\Admin\OrderController as aOrderController;
use App\Http\Controllers\Admin\RestaurantTableController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Admin\TableReservationController;
use App\Http\Controllers\Auth\EmailVerificationController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\EsewaController;
use App\Http\Controllers\User\CartController;
use App\Http\Controllers\User\MenuController;
use App\Http\Controllers\User\OrderController;
use App\Http\Controllers\User\ReservationController;
use App\Http\Controllers\User\UserDashboardController;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return view('user.dashboard');
})->middleware('auth');

// esewa
Route::get('/pay/{order_id}', [EsewaController::class, 'pay'])
    ->name('esewa.pay');Route::get('/success', [EsewaController::class, 'success'])->name('esewa.success');
Route::get('/failure', [EsewaController::class, 'failure'])->name('esewa.failure');



Route::get('/admin/dashboard', function () {
    if(auth()->user()->isAdmin()){
    return view('admin.dashboard');
    }
    else{
        return response('user not allowed');
    }
})->name('admin.dashboard');
 Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);

Route::prefix('admin')->name('admin.')->group(function () {
    

    
    // Categories
    Route::resource('categories', CategoryController::class);
    Route::post('categories/{category}/toggle-status', [CategoryController::class, 'toggleStatus'])->name('categories.toggle-status');
    
    // Menu Items
    Route::resource('menu-items', MenuItemController::class);
    Route::patch('menu-items/{menuItem}/toggle-availability', [MenuItemController::class, 'toggleAvailability'])->name('menu-items.toggle-availability');
    Route::patch('menu-items/{menuItem}/toggle-featured', [MenuItemController::class, 'toggleFeatured'])->name('menu-items.toggle-featured');
    
    // Restaurant Tables
    Route::resource('tables', RestaurantTableController::class);
    Route::patch('tables/{table}/update-status', [RestaurantTableController::class, 'updateStatus'])->name('tables.update-status');
    Route::post('tables/{table}/toggle-active', [RestaurantTableController::class, 'toggleActive'])->name('tables.toggle-active');
    Route::get('tables/available', [RestaurantTableController::class, 'getAvailableTables'])->name('tables.available');
    
    // Table Reservations
    Route::resource('reservations', TableReservationController::class);
    Route::post('reservations/{reservation}/confirm', [TableReservationController::class, 'confirm'])->name('reservations.confirm');
    Route::post('reservations/{reservation}/cancel', [TableReservationController::class, 'cancel'])->name('reservations.cancel');
    Route::patch('reservations/{reservation}/complete', [TableReservationController::class, 'complete'])->name('reservations.complete');
    Route::patch('reservations/{reservation}/no-show', [TableReservationController::class, 'noShow'])->name('reservations.no-show');
    Route::get('reservations-calendar', [TableReservationController::class, 'calendar'])->name('reservations.calendar');
    Route::get('reservations-today', [TableReservationController::class, 'today'])->name('reservations.today');
    
    Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');
Route::patch('/settings/profile', [SettingsController::class, 'updateProfile'])->name('settings.update-profile');
Route::patch('/settings/password', [SettingsController::class, 'updatePassword'])->name('settings.update-password');
Route::patch('/settings/theme', [SettingsController::class, 'updateTheme'])->name('settings.update-theme');
    // Orders
    Route::get('orders', [aOrderController::class, 'index'])->name('orders.index');
    Route::get('orders/{order}', [aOrderController::class, 'show'])->name('orders.show');
    Route::post('orders/{order}/update-status', [aOrderController::class, 'updateStatus'])->name('orders.update-status');
    Route::post('orders/{order}/update-payment-status', [aOrderController::class, 'updatePaymentStatus'])->name('orders.update-payment-status');
    Route::post('orders/{order}/cancel', [aOrderController::class, 'cancel'])->name('orders.cancel');
    Route::get('orders/{order}/receipt', [aOrderController::class, 'printReceipt'])->name('orders.receipt');
    Route::get('orders-statistics', [aOrderController::class, 'statistics'])->name('orders.statistics');
    Route::get('orders-today', [aOrderController::class, 'todayOrders'])->name('orders.today');
    //Route::get('show-orders', [aOrderController::class, 'showOrders'])->name('orders.show');
});
Route::middleware(['auth'])->group(function () {
    // Menu
    Route::get('menu', [MenuController::class, 'index'])->name('user.menu.index');
    Route::get('menu/{slug}', [MenuController::class, 'show'])->name('user.menu.show');
    Route::get('menu/category/{slug}', [MenuController::class, 'category'])->name('user.menu.category');
    Route::get('menu/featured', [MenuController::class, 'featured'])->name('user.menu.featured');
    
    // Reservations
    Route::get('reservations', [ReservationController::class, 'index'])->name('user.reservations.index');
    Route::get('reservations/create', [ReservationController::class, 'create'])->name('user.reservations.create');
    Route::post('reservations/check-availability', [ReservationController::class, 'checkAvailability'])->name('user.reservations.check-availability');
    Route::post('reservations', [ReservationController::class, 'store'])->name('user.reservations.store');
    Route::get('reservations/{reservation}', [ReservationController::class, 'show'])->name('user.reservations.show');
    Route::post('reservations/{reservation}/cancel', [ReservationController::class, 'cancel'])->name('user.reservations.cancel');
    Route::get('my-reservations/upcoming', [ReservationController::class, 'upcoming'])->name('user.reservations.upcoming');
    Route::get('my-reservations/history', [ReservationController::class, 'history'])->name('user.reservations.history');
    
    // Orders
    Route::get('orders', [OrderController::class, 'index'])->name('user.orders.index');
    Route::get('checkout', [OrderController::class, 'checkout'])->name('user.orders.checkout');
    Route::post('orders', [OrderController::class, 'store'])->name('user.orders.store');
    Route::get('orders/{order}', [OrderController::class, 'show'])->name('user.orders.show');
    Route::patch('orders/{order}/cancel', [OrderController::class, 'cancel'])->name('user.orders.cancel');
    Route::post('orders/{order}/reorder', [OrderController::class, 'reorder'])->name('user.orders.reorder');
    Route::get('orders/{order}/track', [OrderController::class, 'track'])->name('user.orders.track');
    Route::get('my-orders/active', [OrderController::class, 'active'])->name('user.orders.active');
    Route::get('my-orders/history', [OrderController::class, 'history'])->name('user.orders.history');
});
// Guest Routes (only accessible when not authenticated)
Route::middleware('guest')->group(function () {
    // Registration
    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);

    // Login
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);

    // Password Reset
    Route::get('/forgot-password', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
    Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
    Route::get('/reset-password/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');
    Route::post('/reset-password', [ResetPasswordController::class, 'reset'])->name('password.update');
});

// Authenticated Routes
Route::middleware('auth')->group(function () {
    // Logout
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    // Email Verification
    Route::get('/email/verify', [EmailVerificationController::class, 'notice'])->name('verification.notice');
    Route::get('/email/verify/{id}/{hash}', [EmailVerificationController::class, 'verify'])
        ->middleware(['signed'])
        ->name('verification.verify');
    Route::post('/email/verification-notification', [EmailVerificationController::class, 'resend'])
        ->middleware(['throttle:6,1'])
        ->name('verification.resend');
});

Route::middleware(['auth', 'active'])->prefix('user')->name('user.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [UserDashboardController::class, 'index'])->name('dashboard');
    
    // Menu
    Route::get('/menu', [MenuController::class, 'index'])->name('menu.index');
    Route::get('/menu/{slug}', [MenuController::class, 'show'])->name('menu.show');
    
    // Orders
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/active', [OrderController::class, 'active'])->name('orders.active');
    Route::get('/orders/create', [OrderController::class, 'create'])->name('orders.create');
    Route::get('/orders/history', [OrderController::class, 'history'])->name('orders.history');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::post('/orders/{order}/cancel', [OrderController::class, 'cancel'])->name('orders.cancel');
    Route::get('/orders/{order}/track', [OrderController::class, 'track'])->name('orders.track');
    
    // Reservations
    Route::get('/reservations', [ReservationController::class, 'index'])->name('reservations.index');
    Route::get('/reservations/create', [ReservationController::class, 'create'])->name('reservations.create');
    Route::post('/reservations', [ReservationController::class, 'store'])->name('reservations.store');
    Route::get('/reservations/upcoming', [ReservationController::class, 'upcoming'])->name('reservations.upcoming');
    Route::get('/reservations/history', [ReservationController::class, 'history'])->name('reservations.history');
    Route::get('/reservations/{reservation}', [ReservationController::class, 'show'])->name('reservations.show');
    Route::post('/reservations/{reservation}/cancel', [ReservationController::class, 'cancel'])->name('reservations.cancel');
    
    // Cart
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add/{item}', [CartController::class, 'add'])->name('cart.add');
     // Profile & Settings
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile');
    Route::get('/settings',function () {
    return view('user.dashboard');})->name('settings');
    
});
// routes/web.php

Route::middleware(['auth', 'active'])->prefix('user')->name('user.')->group(function () {
    // Cart Routes
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add/{item}', [CartController::class, 'add'])->name('cart.add');
    Route::patch('/cart/update/{key}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/remove/{key}', [CartController::class, 'remove'])->name('cart.remove');
    Route::post('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');
    
});