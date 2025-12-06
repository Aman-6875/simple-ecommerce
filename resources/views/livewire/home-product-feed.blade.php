<div>
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
        @foreach($products as $product)
            <div class="card fade-in">
                <div style="position: relative;">
                    <a href="{{ route('products.show', $product) }}">
                        @if($product->image_url)
                            <img src="{{ Storage::url($product->image_url) }}" alt="{{ $product->title }}">
                        @else
                            <div
                                style="width: 100%; height: 200px; background: #e5e7eb; display: flex; align-items: center; justify-content: center; color: #9ca3af;">
                                No Image</div>
                        @endif
                    </a>
                    <div class="badge">Stock In</div>
                </div>

                <div style="padding: 1rem; flex: 1; display: flex; flex-direction: column;">
                    <h3 style="margin: 0 0 0.5rem; font-size: 1rem; font-weight: 600; line-height: 1.4;">
                        <a href="{{ route('products.show', $product) }}">{{ $product->title }}</a>
                    </h3>
                    <div style="margin-top: auto;">
                        <div
                            style="color: var(--color-primary); font-weight: 700; font-size: 1.125rem; margin-bottom: 0.75rem;">
                            {{ $settings->currency_symbol }}{{ number_format($product->price, 2) }}
                        </div>
                    </div>

                    <button wire:click.prevent="addToCart({{ $product->id }})" class="btn-outline"
                        style="width: 100%; font-size: 0.875rem;">
                        <span wire:loading.remove wire:target="addToCart({{ $product->id }})"><i class="fas fa-shopping-bag"
                                style="margin-right: 0.5rem;"></i> Add to Cart</span>
                        <span wire:loading wire:target="addToCart({{ $product->id }})"><i
                                class="fas fa-spinner fa-spin"></i> Adding...</span>
                    </button>

                    <form action="{{ route('cart.add', $product->id) }}" method="POST" style="margin-top: 0.5rem;">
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

    @if($hasMore)
        <div x-intersect="$wire.loadMore()" style="padding: 2rem; text-align: center; color: var(--color-text-muted);">
            <i class="fas fa-spinner fa-spin" style="font-size: 1.5rem;"></i> Loading more products...
        </div>
    @else
        <div style="padding: 3rem; text-align: center; color: var(--color-text-muted);">
            You've reached the end of the collection.
        </div>
    @endif
</div>