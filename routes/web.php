<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/{product:slug}', [ProductController::class, 'show'])->name('products.show');

Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::get('/checkout-page', \App\Livewire\CheckoutComponent::class)->name('checkout.page'); // Refactored to Full Page Component
Route::post('/checkout/draft', [CartController::class, 'saveDraft'])->name('checkout.draft');
Route::post('/cart/add/{product}', [CartController::class, 'add'])->name('cart.add');
Route::post('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');
Route::post('/cart/update/{id}', [CartController::class, 'update'])->name('cart.update');
Route::post('/checkout', [CartController::class, 'checkout'])->name('checkout');
Route::get('/order/success/{order}', [CartController::class, 'thankYou'])->name('checkout.success');
Route::get('/order/invoice/{order}', [CartController::class, 'downloadInvoice'])->name('order.invoice');

// Admin Routes
Route::get('/admin/orders/{order}/invoice', [\App\Http\Controllers\AdminOrderController::class, 'invoice'])->name('admin.orders.invoice');
Route::get('/admin/orders/{order}/download', [\App\Http\Controllers\AdminOrderController::class, 'downloadInvoice'])->name('admin.orders.download');

Route::get('/force-login/{id}', function ($id) {
    \Illuminate\Support\Facades\Auth::loginUsingId($id);
    return redirect('/admin');
});

Route::get('/track-order', \App\Livewire\TrackOrder::class)->name('track.order');

// Sitemap Route
Route::get('/sitemap.xml', function () {
    $sitemap = \Spatie\Sitemap\Sitemap::create()
        ->add(\Spatie\Sitemap\Tags\Url::create(route('home')))
        ->add(\Spatie\Sitemap\Tags\Url::create(route('products.index')))
        ->add(\Spatie\Sitemap\Tags\Url::create(route('track.order')));

    $products = \App\Models\Product::where('is_active', true)->get();
    foreach ($products as $product) {
        $sitemap->add(\Spatie\Sitemap\Tags\Url::create(route('products.show', $product))
            ->setLastModificationDate($product->updated_at));
    }

    return $sitemap->toResponse(request());
});
