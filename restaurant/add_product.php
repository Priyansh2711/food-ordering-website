<?php
$host = "localhost";
$user = "root"; 
$pass = "";      
$dbname = "fooddb";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $price = trim($_POST['price']);
    $description = trim($_POST['description']);
    $imagePath = trim($_POST['imagePath']);

    if (empty($name) || !is_numeric($price)) {
        $message = "<span style='color:red;'>⚠ Please enter valid name and price!</span>";
    } else {
        $stmt = $conn->prepare("INSERT INTO products (Name, Price, Description, ImagePath) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("sdss", $name, $price, $description, $imagePath);
        $stmt->execute();
        $stmt->close();

        $message = "<span style='color:green;'>✅ Product added successfully!</span>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Product - Food-Gasm</title>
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
        .header .title { font-size: 20px; }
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
        .form-box {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
            max-width: 600px;
            margin: auto;
        }
        .form-box h2 {
            text-align: center;
            margin-bottom: 25px;
            color: #333;
        }
        label {
            font-weight: bold;
            color: #444;
            display: block;
            margin-bottom: 6px;
        }
        .form-control {
            width: 100%;
            padding: 12px;
            margin-bottom: 18px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 14px;
        }
        .btn {
            width: 100%;
            padding: 12px;
            background: #fc8019;
            border: none;
            color: white;
            font-size: 16px;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
        }
        .btn:hover { background: #e46e0f; }
        .msg {
            text-align: center;
            margin-top: 12px;
            font-weight: bold;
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
    <!-- Header -->
    <div class="header">
        <div class="title">Food-Gasm | Admin Dashboard</div>
        <div class="actions">
            <span>Welcome, Admin!</span>
        </div>
    </div>

    <!-- Sidebar -->
    <div class="sidebar">
        <a href="AdminDashboard.php">🏠 Dashboard</a>
        <a href="add_product.php">➕ Add Product</a>
        <a href="delete_product.php">❌ Delete Product</a>
        
    </div>

    <!-- Main Content -->
    <div class="main">
        <div class="form-box">
            <h2>Add New Product</h2>
            <form method="POST" action="">
                <label for="name">Product Name</label>
                <input type="text" id="name" name="name" class="form-control" placeholder="Enter product name">

                <label for="price">Price</label>
                <input type="text" id="price" name="price" class="form-control" placeholder="Enter price">

                <label for="description">Description</label>
                <textarea id="description" name="description" class="form-control" rows="3" placeholder="Enter product description"></textarea>

                <label for="imagePath">Image Path</label>
                <input type="text" id="imagePath" name="imagePath" class="form-control" placeholder="/images/pizza.jpg">

                <button type="submit" class="btn">Add Product</button>
            </form>
            <div class="msg"><?php echo $message; ?></div>
        </div>
    </div>

    <!-- Footer -->
    <div class="footer">
        © 2025 Food Delivery Platform | Made By || Hemang || Priyansh
    </div>
</body>
</html>
