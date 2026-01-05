<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Details</title>
</head>
<body>
    <div>
<h1>Product Details</h1>
    <table border="1" cellpadding="8" style="border-collapse: collapse;">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Description</th>
            <th>Production Date</th>
            <th>Type</th>
            <th>Category</th>
            <th>Picture</th>

        </tr>
        <tr>
            <td>{{ $prod->id }}</td>
            <td>{{ $prod->name }}</td>
            <td>{{ $prod->description }}</td>
            <td>{{ $prod->production_date }}</td>
            <td>{{ $prod->type }}</td>

            <td>{{ $prod->category ? $prod->category->name : $prod->category_id }}</td>

            <td>{{ $prod->picture }}</td>

        </tr>
    </table>
    <h3><a href="{{ route('products',['prod' =>$prod]) }}">Back to Products List</a></h3>
</div>
<br><br>
<a href="{{ route('auth.logout') }}">Logout</a>

</body>
</html>

