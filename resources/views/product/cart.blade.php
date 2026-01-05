<!-- <!DOCTYPE html>
<html>
<head>
    <title>Your Cart</title>
</head>
<body>

<h1>Your Cart</h1>

<table border="1" cellpadding="8">
    <tr>
        <th>Product ID</th>
        <th>Quantity</th>
        <th>Price</th>
        <th>Total</th>
        <th>action</th>
    </tr>

  @foreach ($cart as $item)

    @if (is_array($item) && count($item) >= 2 && isset($item[0]) && isset($item[1]))
    <tr>
        <td>{{ $item[0] }}</td>
        <td>{{ $item[1] }}</td>
        <td>
            @php
                $product = \App\Models\Product::find($item[0]);
                $price = $product ? $product->price : 0;
            @endphp
            ${{ number_format($price, 2) }}
        </td>
        <td>
            @php
                $totalPrice = $price * $item[1];
            @endphp
            ${{ number_format($totalPrice, 2) }}
        </td>

    </tr>
    @endif

@endforeach

</table>

<br>
<a href="{{ route('products') }}">Back to Products</a>

</body>
</html> -->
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
        <th>Product</th>
        <th>Quantity</th>
        <th>Price</th>
        <th>Sub Total</th>
        <th>Action</th>
    </tr>

@php $total = 0; @endphp

@foreach ($cart as $index => $item)
    @php
        $product = \App\Models\Product::find($item[0]);
        $sub = $product->price * $item[1];
        $total += $sub;
    @endphp
    <tr>
        <td>{{ $product->name }}</td>
        <td>{{ $item[1] }}</td>
        <td>{{ $product->price }}</td>
        <td>{{ $sub }}</td>
        <td>
            <a href="{{ route('cart.remove', $index) }}">❌</a>
        </td>
    </tr>
@endforeach
</table>
<br>
<h3>Total: {{ $total }}</h3>

<a href="{{ route('cart.validate') }}">
    <button>Order</button>
</a>
<br><br>
</body>
</html>
