<?php

use App\Http\Controllers\Admin\PaymentReviewController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\CollectionController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\EditorialController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\PolicyController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\ShowroomController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ShowroomController::class, 'index'])->name('showroom');
Route::get('/product/{product}', [ShowroomController::class, 'product'])->name('product.show');
Route::get('/product/{product}/reviews', [ReviewController::class, 'index'])->name('product.reviews.index');
Route::post('/product/{product}/reviews', [ReviewController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('product.reviews.store');
Route::get('/collections', [CollectionController::class, 'index'])->name('collections.index');
Route::get('/collections/product/{product}', [CollectionController::class, 'show'])->name('collections.product');
Route::get('/collections/{collection}', [ShowroomController::class, 'collection'])->name('collection.show');
Route::get('/editorial', [EditorialController::class, 'index'])->name('editorial.index');
Route::get('/editorial/{slug}', [EditorialController::class, 'show'])->name('editorial.show');

Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart', [CartController::class, 'store'])->name('cart.store');
Route::patch('/cart/{variantId}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/{variantId}', [CartController::class, 'destroy'])->name('cart.destroy');

Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout');
Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');

Route::get('/order/{order}', [OrderController::class, 'show'])->name('order.show');

Route::get('/order/{order}/payment', [PaymentController::class, 'show'])->name('order.payment');
Route::post('/order/{order}/payment-proof', [PaymentController::class, 'storeProof'])
    ->middleware('throttle:10,1')
    ->name('order.payment.proof');
Route::get('/order/{order}/payment-proof', [PaymentController::class, 'proof'])
    ->middleware('throttle:60,1')
    ->name('order.payment.proof.show');

Route::prefix('admin/payments')->name('admin.payments.')->group(function () {
    Route::get('/', [PaymentReviewController::class, 'index'])->name('index');
    Route::get('/{order}/proof', [PaymentReviewController::class, 'proof'])->name('proof');
    Route::post('/{order}/approve', [PaymentReviewController::class, 'approve'])->name('approve');
    Route::post('/{order}/reject', [PaymentReviewController::class, 'reject'])->name('reject');
});

Route::get('/the-world-of-ruwah', [PageController::class, 'world'])->name('world');
Route::get('/policies/{slug}', [PolicyController::class, 'show'])->name('policies.show');
Route::get('/connect', [PageController::class, 'connect'])->name('connect');
Route::post('/connect', [ContactController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('connect.store');
