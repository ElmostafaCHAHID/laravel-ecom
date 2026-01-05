<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Products</title>
</head>
<body>
<a href="{{ route('auth.logout') }}">Logout</a>
<br><br>
<h1>All Products</h1>

<form action="{{ route('prods.search') }}" method="GET">
    <label>Search Products:</label>
    <input type="text" name="search" required>
    <button type="submit">Search</button>
</form>
<br>

<table border="1" cellpadding="8" style="border-collapse: collapse;">
    <tr>

        <th>ID</th>
        <th>Name</th>
        <th>Description</th>
        <th>Production Date</th>
        <th>Type</th>
        <th>Category</th>
        <th>Picture</th>
        <th colspan="3">
            <a href="{{ route('products.form') }}"><img src="{{ asset('icons/add.png') }}" width="20px"/></a>
        </th>
    </tr>

    @foreach ($prods as $prod)
    <tr>
        <td>{{ $prod->id }}</td>
        <td>{{ $prod->name }}</td>
        <td>{{ $prod->description }}</td>
        <td>{{ $prod->production_date }}</td>
        <td>{{ $prod->type }}</td>
        <td>{{ $prod->category->name }}</td>

        <td><img src="{{ asset('images/'.$prod->picture) }}" width="50px"/></td>

        <td><a href="{{ route('products.show', ['id' => $prod->id]) }}"><img src="{{ asset('icons/show.png') }}" width="20px"/></a></td>
        @if (session()->has('privelege') && session('privelege') === 'user')

        <td><a href="{{ route('cart.add', ['id' => $prod->id]) }}">add to cart </a></td>

    </a>
</td>
@endif

         @if ($privelege==='admin')
        <td><a href="{{ route('products.delete', ['id' => $prod->id]) }}"><img src="{{ asset('icons/delete.jpg') }}" width="20px"/></a></td>
        <td><a href="{{ route('products.edit', ['id' => $prod->id]) }}"><img src="{{ asset('icons/edit.jpg') }}" width="20px"/></a></td>
        @endif

    </tr>
    @endforeach

</table>

<br>
hello you are logged in as {{ session('email') }} ({{ session('privelege') }})
<br>
@if (session()->has('privelege') && session('privelege') === 'user')

<a href="{{ route('cart.show') }}">View Cart</a>
@endif
<br><br>









</body>
</html>


