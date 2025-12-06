<div class="max-w-4xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
    <div class="bg-white rounded-lg shadow-sm p-8">
        <h2 class="text-2xl font-bold text-gray-900 mb-6 text-center">Track Your Order</h2>

        <form wire:submit.prevent="trackOrder" class="max-w-xl mx-auto mb-10">
            <div class="flex flex-col sm:flex-row gap-4">
                <div class="flex-1 w-full">
                    <input type="tel" wire:model="phone" placeholder="Enter your phone number (e.g., 017...)"
                        class="w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 py-3 px-4"
                        required>
                    @error('phone') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                </div>
                <button type="submit"
                    class="w-full sm:w-auto bg-emerald-600 text-white px-6 py-3 rounded-md hover:bg-emerald-700 transition font-medium flex items-center justify-center gap-2">
                    <span wire:loading.remove wire:target="trackOrder">Track Order</span>
                    <span wire:loading wire:target="trackOrder">
                        <i class="fas fa-spinner fa-spin"></i> Searching...
                    </span>
                </button>
            </div>
        </form>

        @if($hasSearched)
            @if(count($orders) > 0)
                <div class="space-y-6">
                    <h3 class="text-lg font-semibold text-gray-700 border-b pb-2">Your Orders</h3>

                    @foreach($orders as $order)
                        <div class="border rounded-lg p-6 bg-gray-50 hover:bg-white hover:shadow-md transition">
                            <div class="flex flex-wrap justify-between items-start gap-4 mb-4">
                                <div>
                                    <h4 class="font-bold text-lg text-gray-900">Order #{{ $order->id }}</h4>
                                    <p class="text-sm text-gray-500">{{ $order->created_at->format('M d, Y h:i A') }}</p>
                                </div>
                                <div class="flex items-center gap-3">
                                    <span
                                        class="px-3 py-1 rounded-full text-sm font-medium capitalize
                                                                {{ $order->status === 'completed' ? 'bg-green-100 text-green-800' :
                            ($order->status === 'cancelled' ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800') }}">
                                        {{ $order->status }}
                                    </span>
                                    <span class="font-bold text-gray-900 text-lg">Tk {{ number_format($order->total, 2) }}</span>
                                </div>
                            </div>

                            <div class="border-t pt-4 mt-4">
                                <h5 class="text-sm font-medium text-gray-700 mb-2">Items:</h5>
                                <ul class="space-y-2">
                                    @foreach($order->items as $item)
                                        <li class="flex justify-between text-sm">
                                            <span class="text-gray-600">{{ $item->quantity }}x
                                                {{ $item->product ? $item->product->title : 'Unknown Product' }}</span>
                                            <span class="text-gray-900 font-medium">Tk
                                                {{ number_format($item->unit_price * $item->quantity, 2) }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>

                            <div class="mt-4 pt-4 border-t flex justify-end">
                                <a href="{{ route('order.invoice', $order->id) }}" target="_blank"
                                    class="text-emerald-600 hover:text-emerald-800 text-sm font-medium inline-flex items-center gap-1">
                                    <i class="fas fa-file-invoice"></i> View Invoice
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-10 bg-gray-50 rounded-lg">
                    <i class="fas fa-search text-gray-400 text-4xl mb-4"></i>
                    <p class="text-gray-600 text-lg">No orders found for this phone number.</p>
                    <p class="text-gray-500 text-sm mt-2">Please check the number and try again.</p>
                </div>
            @endif
        @endif
    </div>
</div>