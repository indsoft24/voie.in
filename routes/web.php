<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

// Test route for toast notifications
Route::get('/toast-test', function () {
    return view('toast-test');
});

// Home
Route::get('/', [HomeController::class, 'index'])->name('home');

// Products
Route::get('/products', [ProductController::class, 'listing'])->name('products.listing');
Route::get('/products/area/{areaSlug}', [ProductController::class, 'listing'])->name('products.area');
Route::get('/products/{slug}', [ProductController::class, 'show'])->name('products.show');

// Blog
Route::get('/blog', [\App\Http\Controllers\BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{slug}', [\App\Http\Controllers\BlogController::class, 'show'])->name('blog.show');

// Pages
Route::get('/about-us', [\App\Http\Controllers\PageController::class, 'about'])->name('pages.about');
Route::get('/careers', [\App\Http\Controllers\PageController::class, 'careers'])->name('pages.careers');
Route::get('/faqs', [\App\Http\Controllers\PageController::class, 'faqs'])->name('pages.faqs');
Route::get('/e-catalogue', [\App\Http\Controllers\PageController::class, 'catalogue'])->name('pages.catalogue');
Route::get('/media-promotion', [\App\Http\Controllers\PageController::class, 'media'])->name('pages.media');
Route::get('/warranty-policy', [\App\Http\Controllers\PageController::class, 'warranty'])->name('pages.warranty');
Route::get('/privacy-policy', [\App\Http\Controllers\PageController::class, 'privacy'])->name('pages.privacy');
Route::get('/shipping-delivery', [\App\Http\Controllers\PageController::class, 'shipping'])->name('pages.shipping');
Route::get('/return-refund', [\App\Http\Controllers\PageController::class, 'returns'])->name('pages.returns');
Route::get('/installation-videos', [\App\Http\Controllers\PageController::class, 'installationVideos'])->name('pages.installation-videos');
Route::get('/contact-us', [\App\Http\Controllers\PageController::class, 'contact'])->name('pages.contact');
Route::get('/dealership-enquiry', [\App\Http\Controllers\PageController::class, 'dealership'])->name('pages.dealership');
Route::get('/plumber-registration', [\App\Http\Controllers\PageController::class, 'plumberRegistration'])->name('pages.plumber-registration');
Route::get('/register-complaint', [\App\Http\Controllers\PageController::class, 'registerComplaint'])->name('pages.register-complaint');
Route::get('/warranty-registration', [\App\Http\Controllers\PageController::class, 'warrantyRegistration'])->name('pages.warranty-registration');

// Cart
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::put('/cart/{id}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/{id}', [CartController::class, 'remove'])->name('cart.remove');

// Authentication
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);

// Admin Routes
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Products
    Route::resource('products', AdminProductController::class);

    // Categories
    Route::resource('categories', \App\Http\Controllers\Admin\CategoryController::class);

    // Areas
    Route::resource('areas', \App\Http\Controllers\Admin\AreaController::class);

    // Instagram
    Route::resource('instagram', \App\Http\Controllers\Admin\InstagramController::class);

    // Blog
    Route::resource('blogs', \App\Http\Controllers\Admin\BlogController::class);

    // Orders
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{id}', [OrderController::class, 'show'])->name('orders.show');
    Route::put('/orders/{id}/status', [OrderController::class, 'updateStatus'])->name('orders.updateStatus');

    // Customer Reports
    Route::get('/customers/reports', [\App\Http\Controllers\Admin\CustomerReportController::class, 'index'])->name('customers.reports');
    Route::get('/customers/{id}', [\App\Http\Controllers\Admin\CustomerReportController::class, 'show'])->name('customers.show');

    // Settings
    Route::get('/settings', [\App\Http\Controllers\Admin\SettingsController::class, 'index'])->name('settings');
    Route::put('/settings', [\App\Http\Controllers\Admin\SettingsController::class, 'update'])->name('settings.update');
    Route::post('/settings/clear-cache', [\App\Http\Controllers\Admin\SettingsController::class, 'clearCache'])->name('settings.clearCache');
});
