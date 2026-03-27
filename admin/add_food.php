<?php
require_once __DIR__ . '/../db.php';

$message = "";

if(isset($_POST['add'])){
    $name = $_POST['name'];
    $price = $_POST['price'];

    if(!empty($name) && $price > 0){
        mysqli_query($conn, "INSERT INTO foods (name, price) VALUES ('$name', '$price')");
        $message = "Food added successfully!";
    } else {
        $message = "Invalid input!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Food</title>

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

        /* Main */
        .main {
            margin-left: 220px;
            padding: 30px;
        }

        .form-card {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 5px 10px rgba(0,0,0,0.1);
            max-width: 400px;
        }

        .form-card h2 {
            margin-bottom: 20px;
        }

        .form-card input {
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

        .message {
            margin-bottom: 15px;
            padding: 10px;
            border-radius: 8px;
            color: white;
        }

        .success {
            background-color: #28a745;
        }

        .error {
            background-color: #dc3545;
        }
    </style>
</head>

<body>

<!-- Sidebar -->
<div class="sidebar">
    <h2>🍔 Admin</h2>
    <a href="dashboard.php">Dashboard</a>
    <a href="add_food.php">Add Food</a>
</div>

<!-- Main -->
<div class="main">

    <div class="form-card">
        <h2>Add New Food</h2>

        <?php if($message != "") { ?>
            <div class="message <?php echo ($message == 'Food added successfully!') ? 'success' : 'error'; ?>">
                <?php echo $message; ?>
            </div>
        <?php } ?>

        <form method="POST">
            <input type="text" name="name" placeholder="Food Name" required>
            <input type="number" step="0.01" name="price" placeholder="Price" required>
            <button name="add" class="btn">Add Food</button>
        </form>
    </div>

</div>

</body>
</html>