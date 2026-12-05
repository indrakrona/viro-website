<?php

use App\Http\Controllers\ContactController;
use App\Http\Controllers\JournalController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProjectController;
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

$localized = function () {
    Route::get('/', [SiteController::class, 'home'])->name('home');
    Route::get('search', [SiteController::class, 'search'])->name('search');
    Route::get('projects', [ProjectController::class, 'index'])->name('projects.index');
    Route::get('projects/{slug}', [ProjectController::class, 'show'])->name('projects.show');
    Route::get('products', [ProductController::class, 'index'])->name('products.index');
    Route::get('products/{slug}', [ProductController::class, 'show'])->name('products.show');
    Route::get('journal', [JournalController::class, 'index'])->name('journal.index');
    Route::get('journal/{slug}', [JournalController::class, 'show'])->name('journal.show');
    Route::get('experience', [SiteController::class, 'experience'])->name('experience');
    Route::get('experience/{slug}', [SiteController::class, 'venue'])->name('venue');
    Route::get('contact', [ContactController::class, 'show'])->name('contact');
    Route::get('{slug}', [SiteController::class, 'resolve'])->where('slug', '[a-z0-9\-]+')->name('resolve');
};

Route::middleware('locale:id')->prefix('id')->name('id.')->group($localized);
Route::middleware('locale:en')->name('en.')->group($localized);
