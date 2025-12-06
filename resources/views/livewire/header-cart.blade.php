<button wire:click="$dispatchTo('cart-drawer', 'open-cart')" class="btn"
    style="position: relative; padding: 0.5rem 1rem;">
    <i class="fas fa-shopping-bag"></i>
    @if($cartCount > 0)
        <span
            style="margin-left: 0.5rem; background: #fff; color: var(--color-primary); padding: 0.1rem 0.4rem; border-radius: 99px; font-size: 0.8rem;">
            {{ $cartCount }}
        </span>
    @endif
</button>