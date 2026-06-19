<!DOCTYPE html>
<html>
<head>
    <title>Invoice Details</title>
</head>
<body>
    <h1>Hello, {{ $order->customer->profile->name ?? 'Customer' }}</h1>
    <p>Thank you for your order. Please find your invoice attached for Order #{{ $order->order_number ?? $order->id }}.</p>
    
    <p>Total Amount: ${{ number_format($order->grand_total, 2) }}</p>
    
    <p>Regards,<br>Your Company Name</p>
</body>
</html>