@extends('layouts.app')

@section('title', 'Order Confirmed - Ghorer Bazar')

@section('content')
    <div class="container mx-auto px-4 py-16 text-center">
        <div class="bg-white p-8 rounded-lg shadow-lg max-w-2xl mx-auto">
            <div class="mb-6">
                <svg class="w-20 h-20 text-green-500 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                    xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>

            <h1 class="text-3xl font-bold text-gray-800 mb-4">Thank You for Your Order!</h1>
            <p class="text-gray-600 text-lg mb-6">Your order <span class="font-bold text-gray-800">#{{ $order->id }}</span>
                has been placed successfully.</p>

            <p class="text-gray-600 mb-8">
                We have received your order and will contact you shortly at <span
                    class="font-bold">{{ $order->customer_phone }}</span> to confirm delivery.
            </p>

            <div class="flex flex-col sm:flex-row justify-center gap-4">
                <a href="{{ route('home') }}" class="btn-outline"
                    style="padding: 0.75rem 1.5rem; text-decoration: none; display: inline-flex; align-items: center;">
                    Continue Shopping
                </a>
                <a href="{{ route('order.invoice', $order->id) }}" target="_blank" class="btn"
                    style="padding: 0.75rem 1.5rem; text-decoration: none; display: inline-flex; align-items: center; gap: 0.5rem;">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                        </path>
                    </svg>
                    Download Invoice
                </a>
            </div>
        </div>
    </div>
@endsection