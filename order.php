<?php
require_once 'db.php';

if(!isset($_GET['id'])){
    die("No food selected");
}

$id = intval($_GET['id']);

$result = mysqli_query($conn, "SELECT * FROM foods WHERE id=$id");
$food = mysqli_fetch_assoc($result);

if(!$food){
    die("Food not found");
}

$error = "";

if(isset($_POST['order'])){
    $qty = intval($_POST['qty']);

    if($qty > 0){
        mysqli_query($conn, "INSERT INTO orders (food_id, quantity) VALUES ($id, $qty)");

        // Redirect after order
        header("Location: index.php?success=1");
        exit();
    } else {
        $error = "Invalid quantity!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Food</title>

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: linear-gradient(to right, #f5f5dc, #e6e6c7);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .order-card {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
            width: 320px;
            text-align: center;
        }

        .order-card h2 {
            margin-bottom: 10px;
        }

        .price {
            color: green;
            margin-bottom: 20px;
            font-size: 18px;
        }

        input {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 8px;
            border: 1px solid #ccc;
        }

        .btn {
            background: #28a745;
            color: white;
            padding: 10px;
            border: none;
            border-radius: 20px;
            width: 100%;
            cursor: pointer;
        }

        .btn:hover {
            background: #218838;
        }

        .error {
            background: #dc3545;
            color: white;
            padding: 8px;
            border-radius: 8px;
            margin-bottom: 10px;
        }

        .back {
            display: block;
            margin-top: 15px;
            text-decoration: none;
            color: #333;
        }

        .back:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>

<div class="order-card">

    <h2>🍽️ <?php echo $food['name']; ?></h2>

    <div class="price">$<?php echo $food['price']; ?></div>

    <?php if($error != "") { ?>
        <div class="error"><?php echo $error; ?></div>
    <?php } ?>

    <form method="POST">
        <input type="number" name="qty" placeholder="Enter quantity" required>
        <button name="order" class="btn">Place Order</button>
    </form>

    <a href="index.php" class="back">⬅ Back to Menu</a>

</div>

</body>
</html>