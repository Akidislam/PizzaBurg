<!DOCTYPE html>
<html>
<head>
    <title>Admin Login</title>
    <style>
        body { font-family: Arial; background: #f8fafc; }
        .container { margin: 100px auto; width: 300px; padding: 30px; background: #fff; border-radius: 8px; box-shadow: 0 0 10px #ccc; }
        .btn { background: #e63946; color: #fff; padding: 10px 20px; border: none; border-radius: 8px; width: 100%; }
        .btn:hover { background: #d62828; }
        .error { color: red; margin-bottom: 10px; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Admin Login</h2>
        @if($errors->any())
            <div class="error">{{ $errors->first() }}</div>
        @endif
        <form method="POST" action="{{ url('/admin/login') }}">
            @csrf
            <input type="text" name="username" placeholder="Username" required style="width:100%;margin-bottom:10px;padding:8px;">
            <input type="password" name="password" placeholder="Password" required style="width:100%;margin-bottom:10px;padding:8px;">
            <button type="submit" class="btn">Login</button>
        </form>
    </div>
</body>
</html>