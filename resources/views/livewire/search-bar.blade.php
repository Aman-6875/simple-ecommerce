<div class="search-container" x-data="{ open: false }" @click.away="open = false">
    <style>
        .search-container {
            flex: 1;
            margin: 0;
            position: relative;
            width: 100%;
            order: 2;
        }

        @media (min-width: 768px) {
            .search-container {
                margin: 0 3rem;
                width: auto;
                order: 0;
            }
        }

        @media (max-width: 767px) {
            .search-btn {
                display: none !important;
            }

            /* Ensure input text doesn't overlap where button was if we had padding, 
               but here we just want more space. */
        }
    </style>
    <div style="position: relative;">
        <input type="text" wire:model.live.debounce.300ms="query" @focus="open = true" @input="open = true"
            @keydown.enter="window.location.href = '{{ route('home') }}?search=' + $wire.query"
            placeholder="Search for products (e.g. Honey, Ghee)..."
            style="width: 100%; padding: 0.75rem 1rem; border: 1px solid var(--color-border); border-radius: var(--radius-sm); font-family: inherit; outline: none; background: #f9fafb;">
        <button class="search-btn" @click="window.location.href = '{{ route('home') }}?search=' + $wire.query"
            style="position: absolute; right: 0.5rem; top: 50%; transform: translateY(-50%); background: none; border: none; color: var(--color-text-muted); cursor: pointer; padding: 0.5rem;">
            <i class="fas fa-search"></i>
        </button>
    </div>

    @if(count($results) > 0)
        <div x-show="open"
            style="position: absolute; top: 100%; left: 0; right: 0; background: white; border: 1px solid var(--color-border); border-radius: 0 0 var(--radius-sm) var(--radius-sm); box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1); z-index: 50; max-height: 300px; overflow-y: auto;">
            @foreach($results as $product)
                <a href="{{ route('products.show', $product) }}" class="search-result-item"
                    style="display: flex; align-items: center; padding: 0.75rem 1rem; text-decoration: none; color: var(--color-text); border-bottom: 1px solid #f3f4f6; transition: background 0.2s;">
                    @if($product->image_url)
                        <img src="{{ \Illuminate\Support\Facades\Storage::url($product->image_url) }}" alt="{{ $product->title }}"
                            style="width: 40px; height: 40px; object-fit: cover; border-radius: 4px; margin-right: 1rem;">
                    @else
                        <div style="width: 40px; height: 40px; background: #e5e7eb; border-radius: 4px; margin-right: 1rem;"></div>
                    @endif
                    <div>
                        <div style="font-weight: 500;">{{ $product->title }}</div>
                        <div style="font-size: 0.875rem; color: var(--color-text-muted);">{{ $product->price }} BDT</div>
                    </div>
                </a>
            @endforeach
        </div>
    @endif

    @if(strlen($query) >= 2 && count($results) === 0)
        <div x-show="open"
            style="position: absolute; top: 100%; left: 0; right: 0; background: white; border: 1px solid var(--color-border); border-radius: 0 0 var(--radius-sm) var(--radius-sm); box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1); z-index: 50; padding: 1rem; text-align: center; color: var(--color-text-muted);">
            No products found.
        </div>
    @endif

    <style>
        .search-result-item:hover {
            background-color: #f9fafb;
        }

        .search-result-item:last-child {
            border-bottom: none;
        }
    </style>
</div>