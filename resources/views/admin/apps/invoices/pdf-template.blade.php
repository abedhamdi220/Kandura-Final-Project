<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <title>{{ __('invoice.invoice') }} #{{ $order->invoice?->invoice_number ?? $order->order_number }}</title>
    <style>
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 14px;
            color: #333;
            direction: {{ app()->getLocale()=='ar'? 'rtl': 'ltr' }};
            text-align: {{ app()->getLocale()=='ar'? 'right': 'left' }};
        }

        .invoice-box {
            max-width: 800px;
            margin: auto;
            padding: 30px;
            border: 1px solid #eee;
        }

        .header-table,
        .items-table {
            width: 100%;
            line-height: inherit;
            border-collapse: collapse;
        }

        .header-table td {
            padding: 5px;
            vertical-align: top;
        }

        .right {
            text-align: {{ app()->getLocale()=='ar'? 'left': 'right' }};
        }

        .title {
            font-size: 26px;
            font-weight: bold;
            color: #333;
        }

        .items-table th {
            background: #eee;
            border-bottom: 1px solid #ddd;
            font-weight: bold;
            padding: 10px;
        }

        .items-table td {
            border-bottom: 1px solid #eee;
            padding: 10px;
        }

    </style>
</head>
<body>
    <div class="invoice-box">
        <table class="header-table">
            <tr>
                <td class="title">
                    {{ __('invoice.company_name') }}
                </td>
                <td class="right">
                   
                    {{ __('invoice.invoice') }} #: {{ $order->invoice?->invoice_number ?? $order->order_number ?? $order->id }}<br>
                    {{ __('invoice.date') }}: {{ $order->created_at->format('M d, Y') }}<br>
                    {{ __('invoice.status') }}: {{ $order->payment_status }}
                </td>
            </tr>
            <tr>
                <td>
                    <strong>{{ __('invoice.bill_to') }}:</strong><br>

                    {{ $order->customer?->profile?->name ?? __('invoice.guest_customer') }}<br>
                    {{ $order->customer?->phone }}
                </td>
                <td class="right">
                    <strong>{{ __('invoice.total_due') }}:</strong><br>

                    {{ number_format($order->grand_total, 2) }} AED
                </td>
            </tr>
        </table>

        <br><br>

        <table class="items-table">
            <thead>
                <tr>
                    <th style="text-align: {{ app()->getLocale() == 'ar' ? 'right' : 'left' }}">{{ __('invoice.item') }}</th>
                    <th class="right">{{ __('invoice.unit_price') }}</th>
                    <th class="right">{{ __('invoice.qty') }}</th>
                    <th class="right">{{ __('invoice.total') }}</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->items as $item)
                <tr>

                    <td>{{ $item->design->title ?? __('invoice.item') . ' #' . $item->design_id }}</td>
                    <td class="right">{{ number_format($item->unit_price, 2) }}</td>
                    <td class="right">{{ $item->quantity }}</td>
                    <td class="right">{{ number_format($item->subtotal, 2) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <br>

        <table class="header-table">
            <tr>
                <td></td>
                <td class="right" style="width: 50%">
                    {{ __('invoice.subtotal') }}: {{ number_format($order->designs_total, 2) }}<br>
                    {{ __('invoice.shipping') }}: {{ number_format($order->shipping_cost, 2) }}<br>
                    @if($order->discount_amount > 0)
                    {{ __('invoice.discount') }}: -{{ number_format($order->discount_amount, 2) }}<br>
                    @endif
                    <h3 style="margin: 5px 0;">{{ __('invoice.grand_total') }}: {{ number_format($order->grand_total, 2) }}</h3>
                </td>
            </tr>
        </table>
    </div>
</body>
</html>
