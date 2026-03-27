<?php
require_once 'db.php';
$result = mysqli_query($conn, "SELECT * FROM foods");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Food Menu</title>

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background-color: #f5f5dc; /* beige */
        }

        /* NAVBAR */
        .navbar {
            background-color: #333;
            padding: 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .navbar h2 {
            color: white;
            margin: 0;
        }

        .nav-links a {
            color: white;
            text-decoration: none;
            margin-left: 15px;
            padding: 8px 12px;
            border-radius: 5px;
        }

        .nav-links a:hover {
            background-color: #555;
        }

        /* TITLE */
        .title {
            text-align: center;
            margin: 20px;
        }

        /* GRID */
        .container {
            width: 90%;
            margin: auto;
        }

        .grid {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
        }

        .food-card {
            background: white;
            padding: 20px;
            margin: 15px;
            border-radius: 15px;
            box-shadow: 0 5px 10px rgba(0,0,0,0.1);
            text-align: center;
            width: 230px;
            transition: 0.3s;
        }

        .food-card:hover {
            transform: translateY(-5px);
        }

        .food-name {
            font-size: 18px;
            font-weight: bold;
        }

        .price {
            color: green;
            margin: 10px 0;
            font-size: 16px;
        }

        .btn {
            background: #28a745;
            color: white;
            padding: 10px;
            border-radius: 20px;
            text-decoration: none;
            display: inline-block;
            width: 100%;
        }

        .btn:hover {
            background: #218838;
        }

        /* FOOTER */
        .footer {
            text-align: center;
            padding: 15px;
            margin-top: 30px;
            background: #333;
            color: white;
        }
    </style>
</head>

<body>

<!-- NAVBAR -->
<div class="navbar">
    <h2>🍔 FoodOrder</h2>

    <div class="nav-links">
        <a href="index.php">Home</a>
        <a href="admin/login.php">Admin</a>
    </div>
</div>

<!-- TITLE -->
<h2 class="title">🍽️ Our Menu</h2>

<!-- FOOD GRID -->
<div class="container">
    <div class="grid">

        <?php while($food = mysqli_fetch_assoc($result)) { ?>

            <div class="food-card">
                <div class="food-name"><?php echo $food['name']; ?></div>

                <div class="price">$<?php echo $food['price']; ?></div>

                <a href="order.php?id=<?php echo $food['id']; ?>" class="btn">
                    Order Now
                </a>
            </div>

        <?php } ?>

    </div>
</div>

<!-- FOOTER -->
<div class="footer">
    <p>© <?php echo date("Y"); ?> FoodOrder | Fast & Delicious 🍕</p>
</div>

</body>
</html>