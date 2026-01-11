<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="ltr">
<head>
    <meta charset="UTF-8">
    <title>{{ __('Home Page') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1>{{ __('Welcome to our Store') }}</h1>
        <p class="lead">{{ __('Discover our latest products and start shopping now.') }}</p>
        
        @if(session('error'))
            <div class="alert alert-danger" role="alert">
                {{ session('error') }}
            </div>
        @endif
        
        <a href="/" class="btn btn-primary">{{ __('Go Shopping') }}</a>
    </div>
</body>
</html>