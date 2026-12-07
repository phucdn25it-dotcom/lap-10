<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminCustomerController;
use App\Http\Controllers\AdminProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\TaxonomyController;
use App\Http\Controllers\TestController;
use App\Http\Middleware\ActiveCustomer;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/trang-chu', [HomeController::class, 'index']);
Route::get('/trangchu', [HomeController::class, 'index']);
Route::get('/homenhe', [HomeController::class, 'index']);
Route::get('/product', [ProductController::class, 'hamsp'])->name('product');
Route::get('/trangsanpham', [ProductController::class, 'hamsp']);
Route::get('/danh-muc-san-pham/{category:slug}', [ProductController::class, 'category'])->name('category.show');
Route::get('/thuong-hieu-san-pham/{brand:slug}', [ProductController::class, 'brand'])->name('brand.show');
Route::get('/chi-tiet-san-pham/{slug}', [ProductController::class, 'show'])->name('product.show');
Route::get('/news', [HomeController::class, 'hamtin'])->name('news');
Route::get('/tintuc', [HomeController::class, 'hamtin']);
Route::view('/contact', 'pages.contact')->name('contact');
Route::view('/gioithieu', 'about');
Route::get('/about', [NewsController::class, 'index']);
Route::get('/test', [TestController::class, 'index']);
Route::get('/kiemthu', [TestController::class, 'index']);

Route::get('/show-cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/save-cart', [CartController::class, 'store'])->block()->name('cart.store');
Route::patch('/cart/{id}', [CartController::class, 'update'])->whereNumber('id')->block()->name('cart.update');
Route::delete('/cart/{id}', [CartController::class, 'destroy'])->whereNumber('id')->block()->name('cart.destroy');

Route::view('/login-checkout', 'pages.customer-auth')->name('customer.login');
Route::post('/login-checkout', [CustomerController::class, 'login'])->middleware('throttle:6,1')->name('customer.authenticate');
Route::post('/register-customer', [CustomerController::class, 'register'])->middleware('throttle:6,1')->name('customer.register');
Route::view('/forgot-password', 'pages.forgot-password')->name('password.request');
Route::post('/forgot-password', [CustomerController::class, 'sendReset'])->middleware('throttle:5,1')->name('password.email');
Route::get('/reset-password/{token}', fn (string $token) => view('pages.reset-password', compact('token')))->name('password.reset');
Route::post('/reset-password', [CustomerController::class, 'reset'])->middleware('throttle:6,1')->name('password.update');

Route::middleware(['auth:web', ActiveCustomer::class])->group(function () {
    Route::get('/checkout', [CheckoutController::class, 'shipping'])->name('checkout.shipping');
    Route::post('/checkout', [CheckoutController::class, 'saveShipping'])->block()->name('checkout.shipping.store');
    Route::get('/payment', [CheckoutController::class, 'payment'])->name('checkout.payment');
    Route::post('/order-place', [CheckoutController::class, 'place'])->block(30, 15)->name('checkout.place');

    Route::get('/my-orders', [OrderController::class, 'customerIndex'])->name('customer.orders');
    Route::get('/my-orders/{order}', [OrderController::class, 'customerShow'])->name('customer.orders.show');
    Route::get('/cap-nhat-user', [CustomerController::class, 'profile'])->name('customer.profile');
    Route::post('/cap-nhat-user', [CustomerController::class, 'updateProfile'])->name('customer.profile.update');
    Route::view('/change-password', 'pages.change-password')->name('customer.password');
    Route::post('/change-password', [CustomerController::class, 'password'])->middleware('throttle:6,1')->name('customer.password.update');
    Route::post('/logout-checkout', [CustomerController::class, 'logout'])->name('customer.logout');
});

Route::get('/admin', [AdminController::class, 'index'])->name('login');
Route::post('/admin-dashboard', [AdminController::class, 'dashboard'])
    ->middleware('throttle:6,1')->name('admin.authenticate');

Route::middleware('auth:admin')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'show_dashboard'])->name('admin.dashboard');
    Route::post('/logout', [AdminController::class, 'logout'])->name('admin.logout');
    Route::get('/admin/create', [PostController::class, 'create'])->name('admin.posts.create');
    Route::post('/admin/create', [PostController::class, 'store'])->name('admin.posts.store');

    Route::get('/admin/catalog/{type}', [TaxonomyController::class, 'index'])->whereIn('type', ['categories', 'brands'])->name('admin.taxonomies.index');
    Route::post('/admin/catalog/{type}', [TaxonomyController::class, 'save'])->whereIn('type', ['categories', 'brands'])->name('admin.taxonomies.store');
    Route::patch('/admin/catalog/{type}/{entry}', [TaxonomyController::class, 'save'])->whereIn('type', ['categories', 'brands'])->whereNumber('entry')->name('admin.taxonomies.update');
    Route::delete('/admin/catalog/{type}/{entry}', [TaxonomyController::class, 'destroy'])->whereIn('type', ['categories', 'brands'])->whereNumber('entry')->name('admin.taxonomies.destroy');

    Route::get('/admin/products', [AdminProductController::class, 'index'])->name('admin.products.index');
    Route::get('/admin/products/create', [AdminProductController::class, 'form'])->name('admin.products.create');
    Route::post('/admin/products', [AdminProductController::class, 'save'])->name('admin.products.store');
    Route::get('/admin/products/{id}/edit', [AdminProductController::class, 'form'])->whereNumber('id')->name('admin.products.edit');
    Route::patch('/admin/products/{id}', [AdminProductController::class, 'save'])->whereNumber('id')->name('admin.products.update');
    Route::delete('/admin/products/{id}', [AdminProductController::class, 'destroy'])->whereNumber('id')->name('admin.products.destroy');

    Route::get('/manage-order', [OrderController::class, 'index'])->name('admin.orders.index');
    Route::get('/view-order/{order}', [OrderController::class, 'show'])->name('admin.orders.show');
    Route::patch('/view-order/{order}', [OrderController::class, 'update'])->name('admin.orders.update');
    Route::delete('/view-order/{order}', [OrderController::class, 'destroy'])->name('admin.orders.destroy');
    Route::get('/admin/customers', [AdminCustomerController::class, 'index'])->name('admin.customers.index');
    Route::get('/admin/customers/{customer}/edit', [AdminCustomerController::class, 'edit'])->name('admin.customers.edit');
    Route::patch('/admin/customers/{customer}', [AdminCustomerController::class, 'update'])->name('admin.customers.update');
    Route::view('/multi-email', 'admin.multi-email')->name('admin.mail');
    Route::post('/multi-email', [AdminCustomerController::class, 'send'])->middleware('throttle:3,1')->name('admin.mail.send');
});
