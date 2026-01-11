<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="ltr">
<head>
    <meta charset="UTF-8">
    <title>{{ __('Payment Cancelled') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5 text-center">
        <div class="card p-5 shadow-sm">
            <h1 class="text-danger">🚫 {{ __('Payment Cancelled') }}</h1>
            <p class="lead">{{ __('The payment process was not successful. You can try again.') }}</p>

            @if(session('error'))
                <div class="alert alert-warning mt-3">
                    <strong>{{ __('Cancellation Reason:') }}</strong> {{ session('error') }}
                </div>
            @endif
            
            <hr>
            <a href="/" class="btn btn-primary mt-3">{{ __('Return to Shop') }}</a>
            <a href="{{ url('/checkout') }}" class="btn btn-outline-danger mt-3">{{ __('Retry Payment') }}</a>
        </div>
    </div>
</body>
</html>