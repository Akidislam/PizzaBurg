<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PizzaBurg</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f8fafc;
            text-align: center;
            padding: 50px;
        }
        h1 {
            color: #e63946;
        }
        .btn {
            background: #e63946;
            color: white;
            padding: 10px 20px;
            border-radius: 8px;
            text-decoration: none;
        }
        .btn:hover {
            background: #d62828;
        }
        .top-right {
            position: absolute;
            top: 20px;
            right: 30px;
        }
    </style>
</head>
<body>
    <div class="top-right">
        <a href="{{ url('/admin/login') }}" class="btn">Admin Login</a>
    </div>
    <h1>Welcome to PizzaBurg 🍕</h1>
    <p>Fresh Pizza & Burgers delivered to your door!</p>
    <a href="{{ url('/order') }}" class="btn">Order Now</a>
</body>
</html>
