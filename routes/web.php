<?php

use App\Http\Controllers\ContactController;
use App\Http\Controllers\JournalController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\SeoController;
use App\Http\Controllers\SiteController;
use Illuminate\Support\Facades\Route;

// Machine-readable endpoints (language-neutral)
Route::get('sitemap.xml', [SeoController::class, 'index'])->name('sitemap');
Route::get('sitemaps/{type}.xml', [SeoController::class, 'sitemap'])->where('type', '[a-z]+')->name('sitemap.type');
Route::get('robots.txt', [SeoController::class, 'robots']);
Route::get('llms.txt', [SeoController::class, 'llms']);
Route::get('llms-full.txt', [SeoController::class, 'llmsFull']);
Route::post('inquiries', [ContactController::class, 'store'])->middleware('throttle:8,1')->name('inquiries.store');
Route::post('subscribe', [ContactController::class, 'subscribe'])->middleware('throttle:8,1')->name('subscribe');
Route::post('cart/add', [CartController::class, 'add'])->middleware('throttle:60,1')->name('cart.add');
Route::post('cart/update', [CartController::class, 'update'])->middleware('throttle:60,1')->name('cart.update');
Route::post('checkout', [CheckoutController::class, 'store'])->middleware('throttle:10,1')->name('checkout.store');
Route::post('payments/midtrans/notify', [CheckoutController::class, 'midtrans'])->name('payments.midtrans');

$localized = function () {
    Route::get('/', [SiteController::class, 'home'])->name('home');
    Route::get('search', [SiteController::class, 'search'])->name('search');
    Route::get('shop', [ShopController::class, 'index'])->name('shop');
    Route::get('shop/{slug}', [ShopController::class, 'collection'])->name('collection');
    Route::get('products/{slug}', [ShopController::class, 'show'])->name('product');
    Route::get('cart', [CartController::class, 'show'])->name('cart');
    Route::get('checkout', [CheckoutController::class, 'show'])->name('checkout');
    Route::get('order/{token}', [CheckoutController::class, 'order'])->where('token', '[A-Za-z0-9]{40}')->name('order');
    Route::get('journal', [JournalController::class, 'index'])->name('journal.index');
    Route::get('journal/{slug}', [JournalController::class, 'show'])->name('journal.show');
    Route::get('contact', [ContactController::class, 'show'])->name('contact');
    Route::get('{slug}', [SiteController::class, 'resolve'])->where('slug', '[a-z0-9\-]+')->name('resolve');
};

Route::middleware('locale:id')->prefix('id')->name('id.')->group($localized);
Route::middleware('locale:en')->name('en.')->group($localized);
