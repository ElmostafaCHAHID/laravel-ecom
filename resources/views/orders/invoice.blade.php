<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Order Invoice</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid black; padding: 6px; }
        th { background: #eee; }
    </style>
</head>
<body>

<h2>Invoice</h2>

<p>
    <strong>Date:</strong> {{ date('Y-m-d') }} <br>
    <strong>User ID:</strong> {{ $user_id }}
</p>

<table>
    <tr>
        <th>Product</th>
        <th>Price</th>
        <th>Quantity</th>
        <th>Sub Total</th>
    </tr>

@php $total = 0; @endphp

@foreach($cart as $item)
@php
    $product = \App\Models\Product::find($item[0]);
    $price = $product ? $product->price : 0;
    $sub = $price * $item[1];
    $total += $sub;
@endphp
<tr>
    <td>{{ $product->name ?? 'Deleted product' }}</td>
    <td>{{ $price }}</td>
    <td>{{ $item[1] }}</td>
    <td>{{ $sub }}</td>
</tr>
@endforeach

</table>

<h3>Total: {{ $total }}</h3>

</body>
</html>

