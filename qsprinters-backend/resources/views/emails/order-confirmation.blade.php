
<!DOCTYPE html>
<html>
<head>
    <title>Order Confirmation</title>
</head>
<body style="font-family: Arial, sans-serif; color: #333;">

    <h2>Thank You for Your Order!</h2>

    <p>Dear {{ $order->full_name }},</p>

    <p>Your custom order request has been received successfully.</p>

    <h3>Order Details</h3>

    <p><strong>Order Number:</strong> {{ $order->reference }}</p>
    <p><strong>Name:</strong> {{ $order->full_name }}</p>
    <p><strong>Email:</strong> {{ $order->email }}</p>
    <p><strong>Phone:</strong> {{ $order->phone }}</p>
    <p><strong>Product:</strong> {{ $order->product_type ?? 'Not specified' }}</p>
    <p><strong>Quantity:</strong> {{ $order->quantity ?? 'Not specified' }}</p>
    <p><strong>Delivery Method:</strong> {{ $order->delivery_method }}</p>

    @if($order->delivery_method === 'Delivery')
        <p><strong>Delivery City:</strong> {{ $order->delivery_city }}</p>
    @endif

    <p><strong>Additional Instructions:</strong> {{ $order->delivery_notes ?? 'None' }}</p>

    <hr>

    <p>Our team will contact you soon with a quotation.</p>

    <p>Thank you for choosing QS Printers!</p>

</body>
</html>
