<?php
session_start();

// ✅ Check if Admin is logged in
if (!isset($_SESSION['AdminUser'])) {
    header("Location: AdminLogin.php");
    exit();
}

// ✅ Handle Logout
if (isset($_POST['logout'])) {
    session_destroy();
    header("Location: home.php"); // 🔥 redirect to home.php instead of AdminLogin.php
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background-color: #f7f7f7;
        }

        .header {
            background-color: #fc8019;
            color: white;
            height: 60px;
            padding: 0 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
            font-weight: bold;
        }
        .header .title {
            font-size: 20px;
        }
        .header .actions {
            display: flex;
            align-items: center;
            gap: 20px;
        }
        .logout-btn {
            background: white;
            color: #fc8019;
            border: none;
            padding: 8px 16px;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
        }
        .logout-btn:hover {
            background: #f0f0f0;
        }

        .sidebar {
            width: 220px;
            height: calc(100vh - 60px);
            background-color: #ffffff;
            border-right: 1px solid #ddd;
            position: fixed;
            top: 60px;
            left: 0;
            padding-top: 30px;
            box-shadow: 2px 0 6px rgba(0,0,0,0.05);
        }
        .sidebar a {
            display: block;
            padding: 14px 25px;
            text-decoration: none;
            color: #333;
            font-weight: bold;
            border-radius: 6px;
            margin: 6px 10px;
        }
        .sidebar a:hover {
            background-color: #fc8019;
            color: white;
        }

        .main {
            margin-left: 220px;
            margin-top: 60px;
            padding: 25px;
        }
        .welcome-box {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        .footer {
            text-align: center;
            padding: 15px;
            background-color: #222;
            color: white;
            font-size: 14px;
            margin-top: 30px;
            position: fixed;
            bottom: 0;
            left: 220px;
            right: 0;
        }
    </style>
</head>
<body>

    <div class="header">
        <div class="title">Food-Gasm | Admin Dashboard</div>
        <div class="actions">
            <span>Welcome, <?php echo htmlspecialchars($_SESSION['AdminUser']); ?>!</span>
            <form method="post" style="display:inline;">
                <button type="submit" name="logout" class="logout-btn">Logout</button>
            </form>
        </div>
    </div>

    <div class="sidebar">
        <a href="add_product.php">➕ Add Product</a>
        <a href="delete_product.php">❌ Delete Product</a>
    </div>

    <div class="main">
        <div class="welcome-box">
            <h2>Dashboard</h2>
            <p>Select an option from the left menu to manage products or orders.</p>
        </div>
    </div>

    <div class="footer">
        © 2025 Food Delivery Platform | Made By Hemang || Priyansh
    </div>

</body>
</html>
