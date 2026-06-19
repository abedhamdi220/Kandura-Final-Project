<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="ltr">
<head>
    <meta charset="UTF-8">
    <title>{{ __('messages.payment_cancelled') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5 text-center">
        <div class="card p-5 shadow-sm">
            <h1 class="text-danger">🚫 {{ __('messages.payment_cancelled') }}</h1>
            <p class="lead">{{ __('messages.payment_process_failed') }}</p>

            @if(session('error'))
                <div class="alert alert-warning mt-3">
                    <strong>{{ __('messages.cancellation_reason') }}</strong> {{ session('error') }}
                </div>
            @endif
            
            <hr>
            <a href="/" class="btn btn-primary mt-3">{{ __('messages.return_to_shop') }}</a>
            <a href="{{ url('/checkout') }}" class="btn btn-outline-danger mt-3">{{ __('messages.retry_payment') }}</a>
        </div>
    </div>
</body>
</html>
