<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Edit Product</h1>

    <form action="{{ route('products.update') }}" method="POST">
        @csrf
         <label>Product ID:</label><br>
        <input type="number" name="id" value="{{ $prod->id }}" readonly ><br><br>
        <label>Name:</label><br>
        <input type="text" name="name" value="{{ $prod->name }}"><br><br>

        <label>Description:</label><br>
<textarea name="description" rows="4" cols="50">{{ $prod->description }}</textarea>
        <br><br>
        <label>Production Date:</label><br>
        <input type="date" name="production_date" value="{{ $prod->production_date }}"><br><br>

        <label>Type:</label><br>
        <input type="radio" name="type" value="U" required {{ $prod->type == 'U' ? 'checked' : '' }}> Unit
        <input type="radio" name="type" value="W" required {{ $prod->type == 'W' ? 'checked' : '' }}> Weight
        <br><br>
        <label>Picture URL:</label><br>
        <input type="text" name="picture" value="{{ $prod->picture }}"><br><br>

        <label>Category:</label><br>
<select name="category_id">
    @foreach ($cats as $cat)
    <option value={{ $cat->id }} @if ($cat->id==$prod->category_id) selected @endif>{{ $cat->name }}</option>
    @endforeach
</select>
        <br><br>
        <label for="price">Price:</label>
    <input type="number" id="price" name="price" step="0.01" required><br><br>
    
        <button type="submit">Update</button>

</body>
</html>
    </form>

