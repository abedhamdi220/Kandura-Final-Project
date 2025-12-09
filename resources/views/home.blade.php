<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>الصفحة الرئيسية</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1>مرحباً بك في متجرنا</h1>
        <p class="lead">اكتشف أحدث منتجاتنا وابدأ التسوق الآن.</p>
        
        @if(session('error'))
            <div class="alert alert-danger" role="alert">
                {{ session('error') }}
            </div>
        @endif
        
        <a href="/" class="btn btn-primary">اذهب للتسوق</a>
    </div>
</body>
</html>