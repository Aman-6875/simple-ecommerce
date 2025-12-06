<!DOCTYPE html>
<html>

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Invoice #{{ $order->id }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: dejavusans, sans-serif;
            background-color: #f3f4f6;
            padding: 20px;
        }

        .container {
            max-width: 750px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }

        /* Header */
        .header {
            display: table;
            width: 100%;
            border-bottom: 2px solid #059669;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }

        .header-left {
            display: table-cell;
            width: 50%;
            vertical-align: top;
        }

        .header-right {
            display: table-cell;
            width: 50%;
            text-align: right;
            vertical-align: top;
        }

        .invoice-title {
            font-size: 30px;
            font-weight: bold;
            color: #1f2937;
        }

        .invoice-number {
            color: #6b7280;
            font-size: 14px;
        }

        .logo {
            max-height: 200px;
            width: auto;
        }

        .company-name {
            font-size: 20px;
            font-weight: bold;
            color: #059669;
        }

        /* Details Section */
        .details {
            width: 100%;
            overflow: hidden;
            /* Clear floats */
            margin-bottom: 30px;
        }

        .details-left {
            float: left;
            width: 50%;
        }

        .details-right {
            float: right;
            width: 40%;
            text-align: right;
        }

        .section-title {
            font-size: 11px;
            font-weight: bold;
            color: #6b7280;
            text-transform: uppercase;
            margin-bottom: 8px;
        }

        .customer-name {
            font-size: 18px;
            font-weight: bold;
            color: #1f2937;
            margin-bottom: 4px;
        }

        .detail-line {
            color: #6b7280;
            font-size: 12px;
            line-height: 1.6;
        }

        /* Table */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }

        thead tr {
            border-bottom: 2px solid #e5e7eb;
        }

        th {
            padding: 8px 0;
            text-align: left;
            font-weight: bold;
            color: #6b7280;
            text-transform: uppercase;
            font-size: 11px;
        }

        th.text-center {
            text-align: center;
        }

        th.text-right {
            text-align: right;
        }

        tbody tr {
            border-bottom: 1px solid #f3f4f6;
        }

        td {
            padding: 14px 0;
            font-size: 12px;
        }

        td.item-name {
            color: #1f2937;
        }

        td.item-detail {
            color: #6b7280;
        }

        td.item-total {
            color: #1f2937;
            font-weight: 500;
        }

        td.text-center {
            text-align: center;
        }

        td.text-right {
            text-align: right;
        }

        /* Totals */
        .totals-wrapper {
            width: 100%;
            overflow: hidden;
            /* Clear floats */
            margin-bottom: 30px;
        }

        .totals {
            float: right;
            width: 40%;
        }

        .total-row {
            display: table;
            width: 100%;
            margin-bottom: 8px;
        }

        .total-label {
            display: table-cell;
            color: #6b7280;
            font-size: 12px;
        }

        .total-value {
            display: table-cell;
            text-align: right;
            color: #1f2937;
            font-weight: 500;
            font-size: 12px;
        }

        .grand-total {
            border-top: 1px solid #e5e7eb;
            padding-top: 8px;
            margin-top: 8px;
        }

        .grand-total .total-label,
        .grand-total .total-value {
            font-size: 18px;
            font-weight: bold;
            color: #1f2937;
        }

        /* Footer */
        .footer {
            margin-top: 50px;
            text-align: center;
            color: #9ca3af;
            font-size: 11px;
        }
    </style>
</head>

<body>
    <div class="container">
        <!-- Logo (Centered) -->
        <div style="text-align: center; margin-bottom: 20px;">
            @if($settings->site_logo)
                <img src="{{ public_path('storage/' . $settings->site_logo) }}" alt="{{ $settings->site_name }}"
                    class="logo">
            @else
                <div class="company-name">{{ $settings->site_name }}</div>
            @endif
        </div>

        <!-- Header -->
        <div class="header">
            <div class="header-left">
                <div class="invoice-title">INVOICE</div>
                <div class="invoice-number">#{{ $order->id }}</div>
            </div>
            <div class="header-right">
                <!-- Logo moved to center top -->
            </div>
        </div>

        <!-- Customer & Order Details -->
        <div class="details">
            <div class="details-left">
                <div class="section-title">Billed To</div>
                <div class="customer-name">{{ $order->customer_name }}</div>
                <div class="detail-line">{{ $order->customer_address }}</div>
                <div class="detail-line">{{ $order->customer_phone }}</div>
                <div class="detail-line">{{ $order->customer_email }}</div>
            </div>
            <div class="details-right">
                <div class="section-title">Order Details</div>
                <div class="detail-line"><strong>Date:</strong> {{ $order->created_at->format('F j, Y') }}</div>
                <div class="detail-line"><strong>Status:</strong> {{ ucfirst($order->status) }}</div>
                <div class="detail-line"><strong>Payment:</strong> {{ $order->payment_method ?? 'Cash On Delivery' }}
                </div>
            </div>
        </div>

        <!-- Items Table -->
        <table>
            <thead>
                <tr>
                    <th>Item</th>
                    <th class="text-center">Qty</th>
                    <th class="text-right">Price</th>
                    <th class="text-right">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->items as $item)
                    <tr>
                        <td class="item-name">{{ $item->product->title }}</td>
                        <td class="item-detail text-center">{{ $item->quantity }}</td>
                        <td class="item-detail text-right">Tk {{ number_format($item->unit_price, 2) }}</td>
                        <td class="item-total text-right">
                            Tk {{ number_format($item->quantity * $item->unit_price, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <!-- Totals -->
        <div class="totals-wrapper">
            <div class="totals">
                <div class="total-row">
                    <div class="total-label">Subtotal</div>
                    <div class="total-value">
                        Tk {{ number_format($order->items->sum(fn($i) => $i->quantity * $i->unit_price), 2) }}
                    </div>
                </div>
                <div class="total-row">
                    <div class="total-label">Shipping ({{ ucfirst($order->delivery_area) }})</div>
                    <div class="total-value">
                        Tk {{ number_format($order->shipping_cost, 2) }}
                    </div>
                </div>
                <div class="total-row grand-total">
                    <div class="total-label">Total</div>
                    <div class="total-value">Tk {{ number_format($order->total, 2) }}</div>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div class="footer">
            <p>Thank you for your business!</p>
        </div>
    </div>
</body>

</html>