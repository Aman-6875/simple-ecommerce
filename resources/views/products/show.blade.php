@extends('layouts.app')

@php
    $siteTitle = $settings->site_name ?? 'Simple Ecommerce';
    $pageTitle = $product->title . ' - ' . $siteTitle;
    $metaDescription = Str::limit(strip_tags($product->description ?? ''), 160);
    $metaImage = '';
    if ($product->image_url) {
        $metaImage = Storage::url($product->image_url);
    }
    $productImageUrl = $metaImage;
@endphp

@section('title', $pageTitle)
@section('meta_description', $metaDescription)
@section('meta_image', $metaImage)

@push('meta')
    <!-- Product Schema for Google Rich Results -->
    <script type="application/ld+json">
    {
      "@@context": "https://schema.org/",
      "@@type": "Product",
      "name": "{{ $product->title }}",
      "image": [
        "{{ $productImageUrl }}"
       ],
      "description": "{{ Str::limit(strip_tags($product->description ?? ''), 160) }}",
      "sku": "{{ $product->id }}",
      "offers": {
        "@@type": "Offer",
        "url": "{{ url()->current() }}",
        "priceCurrency": "BDT",
        "price": "{{ $product->price }}",
        "availability": "https://schema.org/InStock",
        "itemCondition": "https://schema.org/NewCondition"
      }
    }
    </script>
@endpush

@section('content')
    <div class="fade-in grid grid-cols-1 md:grid-cols-2 gap-8 md:gap-16 mt-8 md:mt-16 items-start pb-24 md:pb-0">
        <div class="md:sticky md:top-[120px]">
            @if($product->image_url)
                <img src="{{ Storage::url($product->image_url) }}" alt="{{ $product->title }}"
                    style="width: 100%; border-radius: var(--radius-md); border: 1px solid var(--color-border); box-shadow: var(--shadow-lg);">
            @else
                <div
                    style="width: 100%; height: 300px md:height: 500px; background: #262626; border-radius: var(--radius-md); display: flex; align-items: center; justify-content: center; color: #525252;">
                    No Image</div>
            @endif
        </div>
        <div>
            <h1 class="text-gradient text-4xl md:text-6xl font-extrabold mb-4 leading-tight">
                {{ $product->title }}
            </h1>
            <span
                class="text-3xl md:text-4xl text-primary font-bold block mb-8">{{ $settings->currency_symbol }}{{ number_format($product->price, 2) }}</span>

            <div class="mb-8 text-muted text-lg leading-relaxed border-t border-border pt-8">
                {!! $product->description !!}
            </div>

            <div class="hidden md:flex flex-col gap-4">
                <livewire:add-to-cart-button :productId="$product->id" class="btn-outline w-full text-center p-4 text-lg" />

                <form action="{{ route('cart.add', $product->id) }}" method="POST">
                    @csrf
                    <input type="hidden" name="quick_order" value="1">
                    <button type="submit" class="btn w-full text-center p-4 text-lg">
                        Order Now
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Mobile Sticky Action Bar -->
    <div
        class="fixed bottom-0 left-0 right-0 bg-white border-t border-gray-100 p-4 shadow-[0_-4px_20px_rgba(0,0,0,0.05)] z-[1001] md:hidden flex gap-3 safe-area-pb">
        <livewire:add-to-cart-button :productId="$product->id" class="flex-1" :wFull="true" />

        <form action="{{ route('cart.add', $product->id) }}" method="POST" class="flex-1">
            @csrf
            <input type="hidden" name="quick_order" value="1">
            <button type="submit"
                class="w-full py-3 px-4 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-lg shadow-md active:scale-95 transition-all text-sm">
                Order Now
            </button>
        </form>
    </div>

    <!-- Related Products Section -->
    @if($relatedProducts->count() > 0)
        <div class="mt-12 pb-24 md:pb-8">
            <h2 class="text-3xl font-bold mb-8" style="color: var(--color-text);">Related Products</h2>
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                @foreach($relatedProducts as $relatedProduct)
                    <div class="card fade-in">
                        <div style="position: relative;">
                            <a href="{{ route('products.show', $relatedProduct) }}">
                                @if($relatedProduct->image_url)
                                    <img src="{{ Storage::url($relatedProduct->image_url) }}" alt="{{ $relatedProduct->title }}">
                                @else
                                    <div style="width: 100%; height: 200px; background: #e5e7eb; display: flex; align-items: center; justify-content: center; color: #9ca3af;">
                                        No Image
                                    </div>
                                @endif
                            </a>
                            <div class="badge">Stock In</div>
                        </div>

                        <div style="padding: 1rem; flex: 1; display: flex; flex-direction: column;">
                            <h3 style="margin: 0 0 0.5rem; font-size: 1rem; font-weight: 600; line-height: 1.4;">
                                <a href="{{ route('products.show', $relatedProduct) }}">{{ $relatedProduct->title }}</a>
                            </h3>
                            <div style="margin-top: auto;">
                                <div
                                    style="color: var(--color-primary); font-weight: 700; font-size: 1.125rem; margin-bottom: 0.75rem;">
                                    {{ $settings->currency_symbol }}{{ number_format($relatedProduct->price, 2) }}
                                </div>
                            </div>

                            <livewire:add-to-cart-button :productId="$relatedProduct->id" :key="'related-'.$relatedProduct->id" style="width: 100%; font-size: 0.875rem;" />

                            <form action="{{ route('cart.add', $relatedProduct->id) }}" method="POST" style="margin-top: 0.5rem;">
                                @csrf
                                <input type="hidden" name="quick_order" value="1">
                                <button type="submit" class="btn" style="width: 100%; font-size: 0.875rem;">
                                    Order Now
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
@endsection