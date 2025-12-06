<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice #{{ $order->id }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            .no-print {
                display: none;
            }

            body {
                -webkit-print-color-adjust: exact;
            }
        }
    </style>
</head>

<body class="bg-gray-100 p-8">
    <div class="max-w-3xl mx-auto bg-white p-8 shadow-sm">
        <!-- Header -->
        <div class="flex justify-between items-start mb-8 border-b-2 border-emerald-600 pb-6">
            <div>
                <h1 class="text-3xl font-bold text-gray-800">INVOICE</h1>
                <p class="text-gray-600">#{{ $order->id }}</p>
            </div>
            <div class="text-right">
                @if($settings->site_logo)
                    <img src="{{ Storage::url($settings->site_logo) }}" alt="{{ $settings->site_name }}"
                        style="height: 60px; width: auto; object-fit: contain;">
                @else
                    <h2 class="text-2xl font-bold text-emerald-600">{{ $settings->site_name }}</h2>
                @endif
            </div>
        </div>

        <div class="grid grid-cols-2 gap-8 mb-8">
            <div>
                <h4 class="text-sm font-bold text-gray-600 uppercase mb-2">Billed To</h4>
                <h4 class="text-xl font-bold text-gray-800">{{ $order->customer_name }}</h4>
                <p class="text-gray-600">{{ $order->customer_address }}</p>
                <p class="text-gray-600">{{ $order->customer_phone }}</p>
                <p class="text-gray-600">{{ $order->customer_email }}</p>
            </div>
            <div class="text-right">
                <h4 class="text-sm font-bold text-gray-600 uppercase mb-2">Order Details</h4>
                <p class="text-gray-600"><strong>Date:</strong> {{ $order->created_at->format('F j, Y') }}</p>
                <p class="text-gray-600"><strong>Status:</strong> <span class="capitalize">{{ $order->status }}</span>
                </p>
                <p class="text-gray-600"><strong>Payment:</strong> {{ $order->payment_method ?? 'Cash On Delivery' }}</p>
            </div>
        </div>

        <!-- Table -->
        <table class="w-full mb-8">
            <thead>
                <tr class="border-b-2 border-gray-200">
                    <th class="text-left py-2 text-gray-600 font-bold uppercase">Item</th>
                    <th class="text-center py-2 text-gray-600 font-bold uppercase">Qty</th>
                    <th class="text-right py-2 text-gray-600 font-bold uppercase">Price</th>
                    <th class="text-right py-2 text-gray-600 font-bold uppercase">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->items as $item)
                    <tr class="border-b border-gray-100">
                        <td class="py-4 text-gray-800">{{ $item->product->title }}</td>
                        <td class="text-center py-4 text-gray-600">{{ $item->quantity }}</td>
                        <td class="text-right py-4 text-gray-600">
                            {{ $settings->currency_symbol }}{{ number_format($item->unit_price, 2) }}
                        </td>
                        <td class="text-right py-4 text-gray-800 font-medium">
                            {{ $settings->currency_symbol }}{{ number_format($item->quantity * $item->unit_price, 2) }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <!-- Totals -->
        <div class="flex justify-end mb-8">
            <div class="w-1/2">
                <div class="flex justify-between mb-2">
                    <span class="text-gray-600">Subtotal</span>
                    <span
                        class="text-gray-800 font-medium">{{ $settings->currency_symbol }}{{ number_format($order->items->sum(fn($i) => $i->quantity * $i->unit_price), 2) }}</span>
                </div>
                <div class="flex justify-between mb-2">
                    <span class="text-gray-600">Shipping ({{ ucfirst($order->delivery_area) }})</span>
                    <span
                        class="text-gray-800 font-medium">{{ $settings->currency_symbol }}{{ number_format($order->shipping_cost, 2) }}</span>
                </div>
                <div class="flex justify-between border-t border-gray-200 pt-2">
                    <span class="text-xl font-bold text-gray-800">Total</span>
                    <span
                        class="text-xl font-bold text-gray-800">{{ $settings->currency_symbol }}{{ number_format($order->total, 2) }}</span>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div class="mt-12 text-center text-gray-500 text-sm">
            <p>Thank you for your business!</p>
        </div>

        <!-- Print Button -->
        <div class="mt-8 text-center no-print">
            <button onclick="window.print()"
                class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700 transition">
                Print Invoice
            </button>
            <a href="{{ route('admin.orders.download', $order->id) }}"
                class="ml-4 bg-emerald-600 text-white px-6 py-2 rounded hover:bg-emerald-700 transition inline-block">
                Download PDF
            </a>
            <button onclick="window.close()"
                class="ml-4 bg-gray-500 text-white px-6 py-2 rounded hover:bg-gray-600 transition">
                Close
            </button>
        </div>
    </div>
</body>

</html>