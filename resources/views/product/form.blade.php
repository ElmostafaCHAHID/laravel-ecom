<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <label for="name">Name:</label>
    <input type="text" id="name" name="name" required><br><br>

    <label for="description">Description:</label>
    <textarea id="description" name="description" required></textarea><br><br>

    <label for="production_date">Production Date:</label>
    <input type="date" id="production_date" name="production_date" required><br><br>

    <label for="type">Type:</label>
    <input type="radio" id="unit" name="type" value="U" required> Unit
    <input type="radio" id="weight" name="type" value="W" required> Weight<br><br>


    <label for="picture">Picture URL:</label>
    <input type="file" id="picture" name="picture" ><br><br>
<label for="category_id">Category:</label>
    <select name="category_id">
    <option value="">Choose here</option>
    @foreach ($cats as $cat)
        <option value="{{ $cat->id }}">{{ $cat->name }}
        </option>
    @endforeach

</select>

<br><br>

    <button type="submit">Submit</button>


<br><br>

</form>
<div> github</div>

</body>
</html>
