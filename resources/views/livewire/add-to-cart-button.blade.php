<div>
    <button wire:click.prevent="addToCart" class="{{ $class }} {{ $wFull ? 'w-full' : '' }}" style="{{ $style }}">
        <span wire:loading.remove wire:target="addToCart">
            @if($icon)
                <i class="{{ $icon }}" style="margin-right: 0.5rem;"></i>
            @endif
            {{ $text }}
        </span>
        <span wire:loading wire:target="addToCart">
            <i class="fas fa-spinner fa-spin"></i> Adding...
        </span>
    </button>
</div>