<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Login</h1>

<form method="POST" action="{{ route('auth.check') }}">
    @csrf

    <label>Email:</label><br>
    <input type="text" name="email" required><br><br>

    <label>Password:</label><br>
    <input type="password" name="pass" required><br><br>

    <button type="submit">Login</button>
</form>

@if (isset($msg))
<p>{{ $msg }}
</p>
@endif


</body>
</html>
