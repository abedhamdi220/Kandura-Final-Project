<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="ltr">
<head>
    <meta charset="UTF-8">
    <title>{{ __('Payment Successful') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5 text-center">
        <div class="card p-5 shadow-sm">
            <h1 class="text-success">🎉 {{ __('Payment Successful!') }}</h1>
            <p class="lead">{{ __('Your order has been received successfully. Thank you for shopping with us.') }}</p>
            
            @isset($order)
                <div class="alert alert-info mt-3">
                    <p><strong>{{ __('Order Number:') }}</strong> #{{ $order }}</p>
                </div>
            @endisset

            <hr>
            <p>{{ __('An order confirmation will be sent to your email shortly.') }}</p>
            <a href="/" class="btn btn-primary mt-3">{{ __('Return to Home') }}</a>
            {{-- <a href="{{ route('customer.orders.show', $order ?? '#') }}" class="btn btn-outline-success mt-3">{{ __('View Order Details') }}</a> --}}
        </div>
    </div>
</body>
</html>