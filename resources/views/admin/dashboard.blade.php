<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <style>
        body { font-family: Arial; background: #f8fafc; }
        .container { margin: 50px auto; width: 600px; padding: 30px; background: #fff; border-radius: 8px; box-shadow: 0 0 10px #ccc; }
        h2 { color: #e63946; }
        .btn { background: #e63946; color: #fff; padding: 10px 20px; border: none; border-radius: 8px; margin: 10px 0; }
        .btn:hover { background: #d62828; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Admin Dashboard</h2>
        <a href="{{ url('/admin/items/create') }}" class="btn">Add New Item</a>
        <a href="{{ url('/admin/items') }}" class="btn">Edit Items</a>
        <a href="{{ url('/admin/items') }}" class="btn">Delete Items</a>
        <a href="{{ url('/admin/manage') }}" class="btn">Manage Admins</a>
        <!-- Add your admin functionalities here -->
    </div>
</body>
</html>