<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="ltr">
<head>
    <meta charset="UTF-8">
    <title>{{ __('messages.payment_successful') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5 text-center">
        <div class="card p-5 shadow-sm">
            <h1 class="text-success">🎉 {{ __('messages.payment_successful') }}!</h1>
            <p class="lead">{{ __('messages.order_received_success') }}</p>

            @isset($order)
                <div class="alert alert-info mt-3">
                    <p><strong>{{ __('messages.order_number') :}}</strong> #{{ $order }}</p>
                </div>
            @endisset

            <hr>
            <p>{{ __('messages.confirmation_email_notice') }}</p>
            <a href="/" class="btn btn-primary mt-3">{{ __('messages.return_to_home') }}</a>
            {{-- <a href="{{ route('customer.orders.show', $order ?? '#') }}" class="btn btn-outline-success mt-3">{{ __('View Order Details') }}</a> --}}
        </div>
    </div>
</body>
</html>
