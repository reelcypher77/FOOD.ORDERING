<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background-color: #f5f5dc; /* beige */
        }

        /* Sidebar */
        .sidebar {
            width: 220px;
            height: 100vh;
            background-color: #333;
            position: fixed;
            top: 0;
            left: 0;
            padding-top: 20px;
        }

        .sidebar h2 {
            color: white;
            text-align: center;
            margin-bottom: 30px;
        }

        .sidebar a {
            display: block;
            color: white;
            padding: 12px;
            text-decoration: none;
            margin: 5px 10px;
            border-radius: 8px;
        }

        .sidebar a:hover {
            background-color: #555;
        }

        /* Main Content */
        .main {
            margin-left: 220px;
            padding: 20px;
        }

        .card {
            background: white;
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 5px 10px rgba(0,0,0,0.1);
            display: inline-block;
            margin: 10px;
            width: 200px;
            text-align: center;
        }

        .card h3 {
            margin: 0;
        }

        .card p {
            font-size: 20px;
            color: green;
        }
    </style>
</head>

<body>

<!-- Sidebar -->
<div class="sidebar">
    <h2>🍔 Admin</h2>
    <a href="dashboard.php">Dashboard</a>
    <a href="add_food.php">Add Food</a>
    <a href="view_orders.php">View Orders</a>
</div>

<!-- Main Content -->
<div class="main">
    <h2>Admin Dashboard</h2>

    <div class="card">
        <h3>Quantity</h3>
        <p>--</p>
    </div>

    <div class="card">
        <h3>Total Orders</h3>
        <p>--</p>
    </div>

</div>

</body>
</html>