<!-- <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>Orders List</h2>

    <table border="1" cellpadding="8">
        <tr>
            <th>Order ID</th>
            <th>Date</th>
            <th>Total</th>
            <th>Actions</th>
        </tr>

        @foreach($orders as $order)
            <tr>
                <td>{{ $order->id }}</td>
                <td>{{ $order->date }}</td>
                <td>{{ $order->total }}</td>
                <td>
                    <a href="{{ route('orders.show', ['id' => $order->id]) }}">View Details</a>
                </td>
            </tr>
        @endforeach
    </table>

    <br>
    <a href="{{ route('products') }}">Back to Products</a>
</body>
</html> -->



<!-- 
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<table border="1" cellpadding="8">
    <tr>
        <th>Order ID</th>
        <th>Date</th>
        <th>Total</th>

    </tr>

    @foreach($orders as $order)
        <tr>
            <td>{{ $order->id }}</td>
            <td>{{ $order->date }}</td>
            <td>{{ $order->total }}</td>
            <td>
<a href="{{ route('orders.index') }}">My Orders</a>

            </td>
        </tr>
    @endforeach
</body>
</html> -->
