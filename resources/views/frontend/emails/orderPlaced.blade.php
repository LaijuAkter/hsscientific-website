<h1>Thank you for your order!</h1>

<p>Hi {{ $order->receiver_name }},</p>
<p>Your order has been placed successfully.</p>

<p><strong>Order Details:</strong></p>
<ul>
    <li>Order ID: {{ $order->id }}</li>
    <li>Total: BDT. {{ $order->sub_total }}</li>
</ul>

<p>We'll ship your order to:</p>
<p>{{ $order->receiver_address }}</p>

<p>Thank you for shopping with us!</p>
