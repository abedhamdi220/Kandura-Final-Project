<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="ltr">
<head>
    <meta charset="UTF-8">
    <title>{{ __('messages.home_page') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1>{{ __('messages.welcome_to_store') }}</h1>
        <p class="lead">{{ __('messages.discover_products') }}</p>

        @if(session('error'))
            <div class="alert alert-danger" role="alert">
                {{ session('error') }}
            </div>
        @endif

        <a href="/" class="btn btn-primary">{{ __('messages.go_shopping') }}</a>
    </div>
</body>
</html>
