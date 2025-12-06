@extends('layouts.app')

@section('title', 'Cart - LuxeStore')

@section('content')
    <h1 class="mb-6 fade-in text-3xl md:text-5xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-emerald-600 to-teal-500">Your Cart</h1>

    @if(count($cart) > 0)
        <div class="fade-in delay-1 grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">
            <div class="lg:col-span-2 bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="hidden md:grid grid-cols-12 gap-4 p-4 bg-gray-50 text-xs font-semibold text-gray-500 uppercase tracking-wider border-b border-gray-100">
                    <div class="col-span-6">Product</div>
                    <div class="col-span-2 text-center">Price</div>
                    <div class="col-span-2 text-center">Qty</div>
                    <div class="col-span-2 text-right">Total</div>
                </div>

                <div class="divide-y divide-gray-100">
                    @foreach($cart as $id => $item)
                        <div class="p-4 flex flex-col md:grid md:grid-cols-12 md:gap-4 md:items-center relative">
                            <!-- Product Info -->
                            <div class="flex items-center gap-4 col-span-6 mb-4 md:mb-0">
                                @if(isset($item['image_url']))
                                    <img src="{{ Storage::url($item['image_url']) }}" alt="{{ $item['name'] }}" class="w-20 h-20 object-cover rounded-lg border border-gray-100">
                                @elseif(isset($item['image']))
                                    <img src="{{ Storage::url($item['image']) }}" alt="{{ $item['name'] }}" class="w-20 h-20 object-cover rounded-lg border border-gray-100">
                                @else
                                    <div class="w-20 h-20 bg-gray-100 rounded-lg flex items-center justify-center text-gray-400 text-xs">No Img</div>
                                @endif
                                <div>
                                    <h3 class="font-semibold text-gray-900">{{ $item['name'] }}</h3>
                                    <form action="{{ route('cart.remove', $id) }}" method="POST" class="mt-1 md:hidden">
                                        @csrf
                                        <button type="submit" class="text-xs text-red-500 hover:text-red-700 font-medium">Remove</button>
                                    </form>
                                </div>
                            </div>

                            <!-- Price -->
                            <div class="col-span-2 text-left md:text-center text-gray-600 font-medium mb-2 md:mb-0">
                                <span class="md:hidden text-xs text-gray-400 uppercase mr-2">Price:</span>
                                {{ $settings->currency_symbol }}{{ number_format($item['price'], 2) }}
                            </div>

                            <!-- Quantity Controls and Total -->
                            <div class="col-span-4 flex items-center justify-between md:justify-center gap-3 mb-2 md:mb-0">
                                <span class="md:hidden text-xs text-gray-400 uppercase mr-2">Qty:</span>
                                <div class="flex items-center border border-gray-200 rounded-lg">
                                    <form action="{{ route('cart.update', $id) }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="action" value="decrease">
                                        <button type="submit" class="px-3 py-1 text-gray-600 hover:bg-gray-100 transition-colors rounded-l-lg">-</button>
                                    </form>
                                    <span class="px-3 py-1 text-gray-900 font-medium min-w-[2rem] text-center bg-gray-50 border-x border-gray-200">
                                        {{ $item['quantity'] }}
                                    </span>
                                    <form action="{{ route('cart.update', $id) }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="action" value="increase">
                                        <button type="submit" class="px-3 py-1 text-gray-600 hover:bg-gray-100 transition-colors rounded-r-lg">+</button>
                                    </form>
                                </div>
                                <div class="font-bold text-emerald-600 text-lg w-24 text-right hidden md:block">
                                    {{ $settings->currency_symbol }}{{ number_format($item['price'] * $item['quantity'], 2) }}
                                </div>
                            </div>

                            <!-- Total (Mobile) -->
                            <div class="col-span-2 text-left md:text-right font-bold text-emerald-600 text-lg md:hidden">
                                <span class="md:hidden text-xs text-gray-400 uppercase mr-2 font-normal">Total:</span>
                                {{ $settings->currency_symbol }}{{ number_format($item['price'] * $item['quantity'], 2) }}
                            </div>

                            <!-- Desktop Remove -->
                            <form action="{{ route('cart.remove', $id) }}" method="POST" class="hidden md:block absolute top-4 right-4 md:static md:col-start-13">
                                @csrf
                                <button type="submit" class="text-gray-400 hover:text-red-500 transition-colors p-1" title="Remove">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </form>
                        </div>
                    @endforeach
                </div>
                
                <div class="p-6 bg-gray-50 flex flex-col md:flex-row justify-between items-center gap-4 text-center md:text-right">
                    <a href="{{ route('home') }}" class="text-sm font-medium text-gray-500 hover:text-emerald-600 transition-colors">
                        &larr; Continue Shopping
                    </a>
                    <div class="text-2xl font-bold text-gray-900">
                        Total: <span class="text-emerald-600">${{ number_format($total, 2) }}</span>
                    </div>
                </div>
            </div>

            <!-- Checkout Summary Card -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 sticky top-24">
                <h3 class="text-xl font-bold text-gray-900 mb-6">Order Summary</h3>
                
                <div class="space-y-4 mb-6">
                    <div class="flex justify-between text-gray-600">
                        <span>Subtotal</span>
                        <span>{{ $settings->currency_symbol }}{{ number_format($total, 2) }}</span>
                    </div>
                    <div class="flex justify-between text-gray-600">
                        <span>Shipping</span>
                        <span class="text-xs text-gray-400">(Calculated at checkout)</span>
                    </div>
                    <div class="border-t border-gray-100 pt-4 flex justify-between font-bold text-lg text-gray-900">
                        <span>Total</span>
                        <span class="text-emerald-600">{{ $settings->currency_symbol }}{{ number_format($total, 2) }}</span>
                    </div>
                </div>

                <a href="{{ route('checkout.page') }}" class="block w-full py-4 px-6 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-lg rounded-lg shadow-md hover:shadow-lg transform active:scale-95 transition-all duration-200 text-center">
                    Proceed to Checkout &rarr;
                </a>

                <div class="mt-4 text-center">
                    <p class="text-xs text-gray-400 flex items-center justify-center gap-1">
                        <i class="fas fa-lock text-emerald-500"></i> Secure 256-bit SSL encrypted payment.
                    </p>
                </div>
            </div>
        </div>
    @else
        <div class="text-center py-24 bg-white rounded-xl border border-gray-100 shadow-sm fade-in">
            <div class="text-6xl mb-6">🛒</div>
            <h2 class="text-2xl font-bold text-gray-900 mb-2">Your cart is currently empty</h2>
            <p class="text-gray-500 mb-8">Looks like you haven't added anything to your cart yet.</p>
            <a href="{{ route('home') }}" class="inline-flex items-center px-6 py-3 bg-emerald-600 text-white font-bold rounded-lg hover:bg-emerald-700 transition-all shadow-md">
                Start Shopping
            </a>
        </div>
    @endif
@endsection