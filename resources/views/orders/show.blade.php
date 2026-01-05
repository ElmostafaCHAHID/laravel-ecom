<!-- <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>Order Details</h2>
<h2>Order #{{ $order->id }}</h2>
<p>Date: {{ $order->date }}</p>
<p>Total: {{ $order->total }}</p>

<table border="1" cellpadding="8">
    <tr>
        <th>Product</th>
        <th>Quantity</th>
        <th>Price</th>
        <th>Sub total</th>
    </tr>

    @foreach($items as $item)
        <tr>
            <td>{{ $item->product->name }}</td>
            <td>{{ $item->qte }}</td>
            <td>{{ $item->product->price }}</td>
            <td>{{ $item->product->price * $item->qte }}</td>
        </tr>
    @endforeach
</table>

<br>
<a href="{{ route('orders.index') }}">Back to Orders</a>


</body>
</html> -->



<!-- 

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Order Details</title>
</head>
<body>

<h2>Order #{{ $order->id }}</h2>

<p>
    <strong>Date:</strong> {{ $order->created_at }} <br>
    <strong>Total Price:</strong> {{ $order->total_price }}
</p>

<h3>Products in this Order</h3>

<table border="1" cellpadding="8" cellspacing="0">
    <tr>
        <th>Product Name</th>
        <th>Price</th>
        <th>Quantity</th>
        <th>Sub-Total</th>
    </tr>

    @foreach($items as $item)
    <tr>
        <td>{{ $item->product->name }}</td>
        <td>{{ $item->price }}</td>
        <td>{{ $item->quantity }}</td>
        <td>{{ $item->price * $item->quantity }}</td>
    </tr>
    @endforeach

</table>

<br>

<a href="{{ route('orders.index') }}">⬅ Back to Orders</a>

</body>
</html> -->


