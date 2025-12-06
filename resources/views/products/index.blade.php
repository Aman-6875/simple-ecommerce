@extends('layouts.app')

@section('title', 'Shop - LuxeStore')

@section('content')
    <div class="fade-in">
        <h1 class="mb-2 text-gradient" style="font-size: 3rem; font-weight: 800; letter-spacing: -1px;">All Products</h1>
        
        <div class="grid grid-cols-3">
            @foreach($products as $product)
                <div class="card">
                     <div style="position: relative;">
                         <a href="{{ route('products.show', $product) }}">
                            @if($product->image_url)
                                <img src="{{ Storage::url($product->image_url) }}" alt="{{ $product->title }}" style="width: 100%;">
                            @else
                               <div style="width: 100%; height: 200px; background: #e5e7eb; display: flex; align-items: center; justify-content: center; color: #9ca3af;">No Image</div>
                            @endif
                        </a>
                         <div class="badge">Stock In</div>
                    </div>

                    <div style="padding: 1rem; flex: 1; display: flex; flex-direction: column;">
                         <h3 style="margin: 0 0 0.5rem; font-size: 1rem; font-weight: 600; line-height: 1.4;">
                            <a href="{{ route('products.show', $product) }}">{{ $product->title }}</a>
                        </h3>
                        
                        <div style="margin-top: auto;">
                            <div style="color: var(--color-primary); font-weight: 700; font-size: 1.125rem; margin-bottom: 0.75rem;">
                                ${{ number_format($product->price, 2) }}
                            </div>

                            <div style="margin-bottom: 0.5rem;">
                                <livewire:add-to-cart-button :productId="$product->id" class="btn-outline" style="width: 100%; font-size: 0.875rem;" />
                            </div>

                            <form action="{{ route('cart.add', $product->id) }}" method="POST">
                                @csrf
                                <input type="hidden" name="quick_order" value="1">
                                <button type="submit" class="btn" style="width: 100%; font-size: 0.875rem;">
                                    Order Now
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-4" style="display: flex; justify-content: center;">
            {{ $products->links() }}
        </div>
    </div>
@endsection