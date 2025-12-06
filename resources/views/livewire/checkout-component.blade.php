<div class="bg-gray-50 min-h-screen py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-6 sm:mb-12">
            <h1 class="text-3xl font-extrabold text-gray-900 sm:text-4xl">Complete Your Order</h1>
            <p class="mt-2 text-lg text-gray-600">Please provide your delivery details.</p>
        </div>

        @if(count($cart) > 0)
            <div class="lg:grid lg:grid-cols-12 lg:gap-x-12 lg:items-start" wire:poll.10s> {{-- Optional polling to keep in sync if needed --}}
                
                <!-- Checkout Form (Left Column) -->
                <section class="lg:col-span-7">
                    <div class="bg-white shadow-lg rounded-2xl px-4 py-6 sm:px-6">
                        <h2 class="text-xl font-bold text-gray-900 mb-6 border-b pb-4">Shipping Information</h2>
                        
                        <!-- We still use standard form submission for the final step to leverage CartController logic -->
                        <form id="checkout-form" action="{{ route('checkout') }}" method="POST" class="space-y-6">
                            @csrf
                            <input type="hidden" name="shipping_cost" value="{{ $shipping }}">
                            <input type="hidden" name="delivery_area" value="{{ $deliveryArea }}">
                            
                            <!-- Customer Name -->
                            <div>
                                <label for="customer_name" class="block text-sm font-medium text-gray-700">Full Name</label>
                                <div class="mt-1">
                                    <input type="text" id="customer_name" name="customer_name" required placeholder="Enter your full name" 
                                        wire:model.live.debounce.500ms="customer_name"
                                        class="block w-full appearance-none rounded-md border border-gray-300 px-3 py-2 placeholder-gray-400 shadow-sm focus:border-emerald-500 focus:outline-none focus:ring-emerald-500 sm:text-sm transition duration-150 ease-in-out">
                                </div>
                            </div>

                            <!-- Mobile Number -->
                            <div>
                                <label for="customer_phone" class="block text-sm font-medium text-gray-700">Mobile Number</label>
                                <div class="mt-1">
                                    <input type="tel" id="customer_phone" name="customer_phone" required placeholder="017..." 
                                        wire:model.live.debounce.500ms="customer_phone"
                                        class="block w-full appearance-none rounded-md border border-gray-300 px-3 py-2 placeholder-gray-400 shadow-sm focus:border-emerald-500 focus:outline-none focus:ring-emerald-500 sm:text-sm transition duration-150 ease-in-out">
                                </div>
                            </div>

                            <!-- Address -->
                            <div>
                                <label for="customer_address" class="block text-sm font-medium text-gray-700">Full Address</label>
                                <div class="mt-1">
                                    <textarea id="customer_address" name="customer_address" rows="3" required placeholder="House #, Road #, Area..." 
                                        wire:model.live.debounce.500ms="customer_address"
                                        class="block w-full appearance-none rounded-md border border-gray-300 px-3 py-2 placeholder-gray-400 shadow-sm focus:border-emerald-500 focus:outline-none focus:ring-emerald-500 sm:text-sm transition duration-150 ease-in-out"></textarea>
                                </div>
                            </div>

                            <!-- Delivery Area Selection -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Delivery Area</label>
                                <div class="space-y-4"> 
                                    <div class="flex items-center">
                                        <input id="inside_dhaka" name="delivery_area_radio" type="radio" value="inside" wire:model.live="deliveryArea" class="focus:ring-emerald-500 h-4 w-4 text-emerald-600 border-gray-300">
                                        <label for="inside_dhaka" class="ml-3 block text-sm font-medium text-gray-700">
                                            Inside Dhaka <span class="text-emerald-600 font-bold">(Min. {{ $settings->currency_symbol }}80)</span>
                                        </label>
                                    </div>
                                    <div class="flex items-center">
                                        <input id="outside_dhaka" name="delivery_area_radio" type="radio" value="outside" wire:model.live="deliveryArea" class="focus:ring-emerald-500 h-4 w-4 text-emerald-600 border-gray-300">
                                        <label for="outside_dhaka" class="ml-3 block text-sm font-medium text-gray-700">
                                            Outside Dhaka <span class="text-emerald-600 font-bold">(Min. {{ $settings->currency_symbol }}120)</span>
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <!-- Email (Optional) -->
                            <div>
                                <label for="customer_email" class="block text-sm font-medium text-gray-700">Email Address <span class="text-gray-400 font-normal">(Optional)</span></label>
                                <div class="mt-1">
                                    <input type="email" id="customer_email" name="customer_email" placeholder="you@example.com" 
                                        wire:model.live.debounce.500ms="customer_email"
                                        class="block w-full appearance-none rounded-md border border-gray-300 px-3 py-2 placeholder-gray-400 shadow-sm focus:border-emerald-500 focus:outline-none focus:ring-emerald-500 sm:text-sm transition duration-150 ease-in-out">
                                </div>
                            </div>
                            
                            <!-- Submit button moved to sidebar -->
                        </form>
                    </div>
                </section>

                <!-- Order Summary (Right Column) -->
                <section class="lg:col-span-5 mt-10 lg:mt-0">
                    <div class="bg-white shadow-lg rounded-2xl px-4 py-6 sm:px-6 sticky top-24">
                        <h2 class="text-xl font-bold text-gray-900 mb-6 border-b pb-4">Order Summary</h2>
                        
                        <ul role="list" class="divide-y divide-gray-200">
                            @foreach($cart as $id => $item)
                                <li class="flex py-6">
                                    <div class="h-16 w-16 flex-shrink-0 overflow-hidden rounded-md border border-gray-200">
                                        @if(isset($item['image'])) 
                                            <img src="{{ Storage::url($item['image']) }}" alt="{{ $item['name'] }}" class="h-full w-full object-cover object-center">
                                        @elseif(isset($item['image_url']))
                                             <img src="{{ Storage::url($item['image_url']) }}" alt="{{ $item['name'] }}" class="h-full w-full object-cover object-center">
                                        @else
                                            <div class="h-full w-full bg-gray-100 flex items-center justify-center text-gray-400 text-xs">No Img</div>
                                        @endif
                                    </div>

                                    <div class="ml-4 flex flex-1 flex-col">
                                        <div>
                                            <div class="flex justify-between text-base font-medium text-gray-900">
                                                <h3>{{ $item['name'] }}</h3>
                                                <p class="ml-4 text-emerald-600 font-bold">{{ $settings->currency_symbol }}{{ number_format($item['price'] * $item['quantity'], 2) }}</p>
                                            </div>
                                            <p class="mt-1 text-sm text-gray-500">Qty: {{ $item['quantity'] }}</p>
                                            
                                            <!-- Per-item Shipping Display -->
                                            <p class="mt-1 text-sm text-gray-500">
                                                @php
                                                    $rate = ($deliveryArea === 'inside') 
                                                        ? ((float)($item['shipping_inside'] ?? 0)) 
                                                        : ((float)($item['shipping_outside'] ?? 0));
                                                    $itemShipping = $rate * $item['quantity'];
                                                @endphp
                                                Shipping: {{ $settings->currency_symbol }}{{ number_format($itemShipping, 2) }}
                                            </p>
                                        </div>
                                    </div>
                                </li>
                            @endforeach
                        </ul>

                        <div class="border-t border-gray-200 pt-6 mt-6">
                            <div class="flex items-center justify-between text-base font-medium text-gray-900 mb-2">
                                <p>Subtotal</p>
                                <p>{{ $settings->currency_symbol }}{{ number_format($subtotal, 2) }}</p>
                            </div>
                            <div class="flex items-center justify-between text-base font-medium text-gray-500 mb-2">
                                <p>Shipping</p>
                                <p class="text-emerald-600 font-bold">{{ $settings->currency_symbol }}{{ number_format($shipping, 2) }}</p>
                            </div>
                            <div class="flex items-center justify-between text-xl font-bold text-gray-900 mt-4 pt-4 border-t border-gray-200">
                                <p>Total</p>
                                <p class="text-emerald-600">{{ $settings->currency_symbol }}{{ number_format($total, 2) }}</p>
                            </div>
                            
                            <div class="mt-8">
                                <button type="submit" form="checkout-form" class="w-full flex justify-center items-center py-4 px-6 border border-transparent rounded-lg shadow-md text-xl font-bold text-white bg-emerald-600 hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500 transition-all duration-200 transform hover:scale-[1.02]">
                                    Confirm Order <span class="ml-2">&rarr;</span>
                                </button>
                                <p class="mt-4 text-center text-xs text-gray-500 flex justify-center items-center">
                                    <i class="fas fa-shield-alt mr-1.5 text-emerald-500"></i> Secure Payment. Cash on Delivery.
                                </p>
                            </div>
                        </div>
                    </div>
                </section>
            </div>
        @else
            <div class="text-center py-24 bg-white shadow-lg rounded-2xl max-w-2xl mx-auto">
                <i class="fas fa-shopping-basket text-gray-300 text-6xl mb-6"></i>
                <h2 class="2xl font-bold text-gray-900 mb-2">Your cart is empty</h2>
                <p class="text-gray-500 mb-8">Looks like you haven't added anything to your cart yet.</p>
                <a href="{{ route('home') }}" class="inline-flex items-center px-6 py-3 border border-transparent text-base font-medium rounded-md shadow-sm text-white bg-emerald-600 hover:bg-emerald-700 transition-colors duration-200">
                    Continue Shopping
                </a>
            </div>
        @endif
    </div>
</div>
