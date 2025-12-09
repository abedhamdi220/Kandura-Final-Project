<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>نجاح الدفع</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5 text-center">
        <div class="card p-5 shadow-sm">
            <h1 class="text-success">🎉 عملية الدفع ناجحة!</h1>
            <p class="lead">تم استلام طلبك بنجاح. شكراً لك على التسوق معنا.</p>
            
            @isset($order)
                <div class="alert alert-info mt-3">
                    <p><strong>رقم الطلب:</strong> #{{ $order }}</p>
                </div>
            @endisset

            <hr>
            <p>سيتم إرسال تأكيد الطلب إلى بريدك الإلكتروني قريباً.</p>
            <a href="/" class="btn btn-primary mt-3">العودة للصفحة الرئيسية</a>
            {{-- <a href="{{ route('customer.orders.show', $order ?? '#') }}" class="btn btn-outline-success mt-3">عرض تفاصيل الطلب</a> --}}
        </div>
    </div>
</body>
</html>