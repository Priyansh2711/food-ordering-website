<?php
session_start();
include('db.php'); 

$message = "";

if (isset($_GET['Name'])) {
    $productName = trim($_GET['Name']);
    deleteProduct($productName);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!empty($_POST['ProductName'])) {
        $productName = trim($_POST['ProductName']);
        deleteProduct($productName);
    } else {
        $message = "⚠ Please enter a valid Product Name.";
    }
}

function deleteProduct($productName) {
    global $conn, $message;
    $sql = "UPDATE products SET IsDeleted = 1 WHERE Name = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "s", $productName);
    mysqli_stmt_execute($stmt);

    if (mysqli_stmt_affected_rows($stmt) > 0) {
        $message = "✅ Product '$productName' deleted successfully!";
    } else {
        $message = "❌ No product found with the name '$productName'.";
    }
    mysqli_stmt_close($stmt);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Delete Product - Food-Gasm</title>
    <style>
        body {margin:0;font-family: Arial, sans-serif;background:#f7f7f7;}
        .header {background:#fc8019;color:white;height:60px;padding:0 30px;
            display:flex;justify-content:space-between;align-items:center;
            position:fixed;top:0;left:0;right:0;z-index:1000;font-weight:bold;}
        .header .title {font-size:20px;}
        .sidebar {width:220px;height:100vh;background:white;border-right:1px solid #ddd;
            position:fixed;top:60px;left:0;padding-top:30px;box-shadow:2px 0 6px rgba(0,0,0,0.05);}
        .sidebar a {display:block;padding:14px 25px;text-decoration:none;color:#333;
            font-weight:bold;border-radius:6px;margin:6px 10px;}
        .sidebar a:hover {background:#fc8019;color:white;}
        .main {margin-left:220px;margin-top:80px;padding:25px;}
        .form-box {background:white;padding:30px;border-radius:12px;box-shadow:0 3px 10px rgba(0,0,0,0.1);
            max-width:500px;margin:auto;text-align:center;}
        .form-box h2 {margin-bottom:20px;color:#333;}
        label {font-weight:bold;display:block;margin-bottom:8px;color:#444;text-align:left;}
        .form-control {width:100%;padding:12px;margin-bottom:18px;border:1px solid #ccc;border-radius:6px;}
        .btn {width:100%;padding:12px;background:#fc8019;border:none;color:white;font-size:16px;
            border-radius:6px;cursor:pointer;font-weight:bold;}
        .btn:hover {background:#e86e00;}
        .msg {text-align:center;margin-top:12px;font-weight:bold;}
        .footer {text-align:center;padding:15px;background:#222;color:white;font-size:14px;
            margin-top:30px;position:fixed;bottom:0;left:220px;right:0;}
    </style>
</head>
<body>
    <div class="header">
        <div class="title">Food-Gasm | Admin Dashboard</div>
        <div class="actions">Welcome, Admin!</div>
    </div>

    <div class="sidebar">
        <a href="admindashboard.php">🏠 Dashboard</a>
        <a href="add_product.php">➕ Add Product</a>
        <a href="delete_product.php">❌ Delete Product</a>
        
    </div>

    <div class="main">
        <div class="form-box">
            <h2>Delete Product</h2>
            <form method="POST" action="">
                <label for="ProductName">Enter Product Name</label>
                <input type="text" name="ProductName" class="form-control" placeholder="e.g. Pizza" required>
                <button type="submit" class="btn">Delete Product</button>
            </form>
            <div class="msg"><?= $message; ?></div>
        </div>
    </div>

    <div class="footer">
        © 2025 Food Delivery Platform | Made By || Hemang || Priyansh 
    </div>
</body>
</html>
