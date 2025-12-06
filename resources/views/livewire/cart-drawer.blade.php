<div 
    x-data="{ open: @entangle('isOpen').live }" 
    x-on:open-cart-drawer.window="open = true" 
    x-on:keydown.escape.window="open = false" 
    x-show="open"
    x-cloak
    class="fixed inset-0 z-50"
>
    <!-- Backdrop - Click to Close -->
    <div x-show="open" 
         x-transition:enter="transition-opacity ease-linear duration-300" 
         x-transition:enter-start="opacity-0" 
         x-transition:enter-end="opacity-100" 
         x-transition:leave="transition-opacity ease-linear duration-300" 
         x-transition:leave-start="opacity-100" 
         x-transition:leave-end="opacity-0" 
         x-on:click="open = false"
         class="fixed inset-0 bg-black bg-opacity-40 backdrop-blur-sm pointer-events-auto transition-opacity" 
         aria-hidden="true">
    </div>

    <div class="fixed inset-0 overflow-hidden pointer-events-none">
        
        <div class="absolute inset-0 overflow-hidden">
            <div class="pointer-events-none fixed inset-y-0 right-0 flex max-w-full pl-10">
                
                <!-- Drawer Panel -->
                <div x-show="open" 
                     x-transition:enter="transform transition ease-in-out duration-500 sm:duration-700" 
                     x-transition:enter-start="translate-x-full" 
                     x-transition:enter-end="translate-x-0" 
                     x-transition:leave="transform transition ease-in-out duration-500 sm:duration-700" 
                     x-transition:leave-start="translate-x-0" 
                     x-transition:leave-end="translate-x-full" 
                     class="pointer-events-auto w-screen max-w-md">
                     
                    <div class="flex h-full flex-col overflow-y-scroll bg-white shadow-xl">
                        <!-- Header -->
                        <div class="px-4 py-6 sm:px-6 border-b border-gray-200">
                            <div class="flex items-start justify-between">
                                <h2 class="text-lg font-medium text-gray-900" style="font-size: 1.25rem; font-weight: 700;">Shopping Cart</h2>
                                <div class="ml-3 flex h-7 items-center">
                                    <button type="button" class="relative -m-2 p-2 text-gray-800 hover:text-red-600 focus:outline-none" @click="open = false">
                                        <span class="sr-only">Close panel</span>
                                        <i class="fas fa-times" style="font-size: 1.5rem;"></i>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Body -->
                        <div class="flex-1 overflow-y-auto px-4 py-6 sm:px-6">
                            @if(count($cart) > 0)
                                <div class="flow-root">
                                    <ul role="list" class="-my-6 divide-y divide-gray-200">
                                        @foreach($cart as $id => $details)
                                            <li class="flex py-6">
                                                <div class="h-24 w-24 flex-shrink-0 overflow-hidden rounded-md border border-gray-200">
                                                    @if(isset($details['image']))
                                                        <img src="{{ Storage::url($details['image']) }}" alt="{{ $details['name'] }}" class="h-full w-full object-cover object-center">
                                                    @else
                                                        <div class="h-full w-full bg-gray-100 flex items-center justify-center text-gray-400 text-xs">No Image</div>
                                                    @endif
                                                </div>

                                                <div class="ml-4 flex flex-1 flex-col">
                                                    <div>
                                                        <div class="flex justify-between text-base font-medium text-gray-900">
                                                            <h3>
                                                                <a href="#">{{ $details['name'] }}</a>
                                                            </h3>
                                                            <p class="ml-4">{{ $settings->currency_symbol }}{{ number_format($details['price'] * $details['quantity'], 2) }}</p>
                                                        </div>
                                                        <!-- <p class="mt-1 text-sm text-gray-500">1kg</p> -->
                                                    </div>
                                                    <div class="flex flex-1 items-end justify-between text-sm">
                                                        <div class="flex items-center border border-gray-300 rounded" style="width: fit-content;">
                                                            <button wire:click="decrement({{ $id }})" class="px-2 py-1 text-gray-600 hover:bg-gray-100">-</button>
                                                            <span class="px-2 py-1 text-gray-900 font-medium">{{ $details['quantity'] }}</span>
                                                            <button wire:click="increment({{ $id }})" class="px-2 py-1 text-gray-600 hover:bg-gray-100">+</button>
                                                        </div>

                                                        <button type="button" wire:click="removeFromCart({{ $id }})" class="font-medium text-red-600 hover:text-red-500">Remove</button>
                                                    </div>
                                                </div>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            @else
                                <div class="text-center py-12">
                                    <i class="fas fa-shopping-cart text-gray-300 text-4xl mb-4"></i>
                                    <p class="text-gray-500">Your cart is empty.</p>
                                    <button @click="open = false" class="mt-4 text-emerald-600 font-medium hover:text-emerald-500">Continue Shopping</button>
                                </div>
                            @endif
                        </div>

                        <!-- Footer -->
                        @if(count($cart) > 0)
                            <div class="border-t border-gray-200 px-4 py-6 sm:px-6 bg-gray-50">
                                <div class="flex justify-between text-base font-medium text-gray-900 mb-4">
                                    <p>Subtotal</p>
                                    <p>{{ $settings->currency_symbol }}{{ number_format($total, 2) }}</p>
                                </div>
                                <!-- Note/Coupon Placeholders -->
                                <div class="mt-6">
                                    <a href="{{ route('checkout.page') }}"
                                       class="flex items-center justify-center rounded-md border border-transparent px-6 py-3 text-base font-medium text-white shadow-sm hover:opacity-90 w-full"
                                       style="background-color: #f59e0b; color: #000; font-weight: 700;">
                                        <i class="fas fa-shopping-cart mr-2"></i> Order with Cash on Delivery
                                    </a>
                                    
                                    <button type="button" 
                                            @click="open = false"
                                            class="mt-3 w-full flex items-center justify-center rounded-md border border-gray-300 bg-white px-6 py-3 text-base font-medium text-gray-700 shadow-sm hover:bg-gray-50">
                                        Close
                                    </button>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
