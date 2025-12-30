<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Invoice #{{ $order->order_number }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 14px; color: #333; }
        .invoice-box { max-width: 800px; margin: auto; padding: 30px; border: 1px solid #eee; box-shadow: 0 0 10px rgba(0, 0, 0, .15); }
        .header-table, .items-table { width: 100%; line-height: inherit; text-align: left; border-collapse: collapse; }
        .header-table td { padding: 5px; vertical-align: top; }
        .right { text-align: right; }
        .title { font-size: 30px; line-height: 45px; color: #333; }
        .items-table th { background: #eee; border-bottom: 1px solid #ddd; font-weight: bold; padding: 10px; }
        .items-table td { border-bottom: 1px solid #eee; padding: 10px; }
        .total-row td { border-top: 2px solid #333; font-weight: bold; }
    </style>
</head>
<body>
    <div class="invoice-box">
        <table class="header-table">
            <tr>
                <td class="title">
                    {{-- استخدم public_path للصور في الـ PDF --}}
                    Company Name
                </td>
                <td class="right">
                    Invoice #: {{ $order->order_number ?? $order->id }}<br>
                    Created: {{ $order->created_at->format('M d, Y') }}<br>
                    Status: {{ $order->payment_status }}
                </td>
            </tr>
            <tr>
                <td>
                    <strong>Bill To:</strong><br>
                    {{ $order->customer->profile->name ?? 'Customer' }}<br>
                    {{ $order->customer->phone }}
                </td>
                <td class="right">
                    <strong>Total Due:</strong><br>
                    ${{ number_format($order->grand_total, 2) }}
                </td>
            </tr>
        </table>

        <br><br>

        <table class="items-table">
            <thead>
                <tr>
                    <th>Item</th>
                    <th class="right">Price</th>
                    <th class="right">Qty</th>
                    <th class="right">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->items as $item)
                <tr>
                    <td>{{ $item->design->title ?? 'Product' }}</td>
                    <td class="right">${{ number_format($item->unit_price, 2) }}</td>
                    <td class="right">{{ $item->quantity }}</td>
                    <td class="right">${{ number_format($item->subtotal, 2) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <br>

        <table class="header-table">
            <tr>
                <td></td>
                <td class="right" style="width: 40%">
                    Subtotal: ${{ number_format($order->designs_total, 2) }}<br>
                    Shipping: ${{ number_format($order->shipping_cost, 2) }}<br>
                    @if($order->discount_amount > 0)
                        Discount: -${{ number_format($order->discount_amount, 2) }}<br>
                    @endif
                    <h3 style="margin: 5px 0;">Grand Total: ${{ number_format($order->grand_total, 2) }}</h3>
                </td>
            </tr>
        </table>
    </div>
</body>
</html>