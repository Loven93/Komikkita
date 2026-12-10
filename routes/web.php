<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\ComicController;
use App\Http\Controllers\PlanController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\WebhookController;
use App\Http\Middleware\EnsureAdmin;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/comics');

// Webhook Xendit (bebas CSRF, diamankan token callback; lihat bootstrap_snippets/bootstrap_app.txt)
Route::post('/webhook/xendit', WebhookController::class)->name('webhook.xendit');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

Route::get('/comics', [ComicController::class, 'index'])->name('comics.index');
Route::get('/comics/{comic:slug}', [ComicController::class, 'show'])->name('comics.show');
Route::get('/plans', [PlanController::class, 'index'])->name('plans.index');

Route::middleware('auth')->group(function () {
    Route::get('/read/{chapter}', [ComicController::class, 'read'])->name('chapters.read');
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile');

    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
    Route::get('/checkout/{order}', [CheckoutController::class, 'show'])->name('checkout.show');
    Route::get('/checkout/{order}/status', [CheckoutController::class, 'status'])->name('checkout.status');
    Route::post('/checkout/{order}/simulate', [CheckoutController::class, 'simulatePay'])->name('checkout.simulate');
});

Route::middleware(['auth', EnsureAdmin::class])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', Admin\DashboardController::class)->name('dashboard');
    Route::resource('comics', Admin\ComicAdminController::class)->except(['show']);
    Route::post('comics/{comic}/chapters', [Admin\ChapterAdminController::class, 'store'])->name('chapters.store');
    Route::delete('chapters/{chapter}', [Admin\ChapterAdminController::class, 'destroy'])->name('chapters.destroy');
    Route::get('plans', [Admin\PlanAdminController::class, 'index'])->name('plans.index');
    Route::put('plans/{plan}', [Admin\PlanAdminController::class, 'update'])->name('plans.update');
    Route::get('transactions', [Admin\TransactionAdminController::class, 'index'])->name('transactions.index');
});
