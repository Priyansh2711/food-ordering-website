<?php
session_start();
$conn = new mysqli("localhost", "root", "", "fooddb");
if ($conn->connect_error) die("DB Connection Failed: " . $conn->connect_error);

$sql = "SELECT ProductId, Name, Price, IFNULL(Description,'') AS Description, IFNULL(ImagePath,'') AS ImagePath 
        FROM Products WHERE IsDeleted=0";
$result = $conn->query($sql);

$cart_msg = $_SESSION['cart_msg'] ?? '';
unset($_SESSION['cart_msg']);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Food Partner - Home</title>
    <style>
        body { margin:0; font-family:Arial; background:#f7f7f7; }
        .header { background:#fc8019; color:white; padding:15px 50px; display:flex; justify-content:space-between; align-items:center; }
        .header h1 { margin:0; font-size:24px; }
        nav a { color:white; margin:0 15px; text-decoration:none; font-weight:bold; }
        nav a:hover { text-decoration:underline; }
        .banner { width:100%; height:300px; background:url('Images/banner.jpg') center/cover no-repeat; display:flex; align-items:center; justify-content:center; color:white; font-size:32px; font-weight:bold; text-shadow:2px 2px 6px rgba(0,0,0,0.6); }
        .main { padding:40px 20px; }
        .products { display:flex; flex-wrap:wrap; justify-content:center; gap:25px; }
        .card { background:white; border-radius:10px; width:220px; text-align:center; padding:20px; box-shadow:0 4px 12px rgba(0,0,0,0.1); transition:transform 0.2s ease-in-out; }
        .card:hover { transform:translateY(-5px); }
        .card img { width:100%; height:150px; object-fit:cover; border-radius:8px; }
        .card h3 { margin:15px 0 5px; color:#333; }
        .card p { color:#777; margin-bottom:10px; }
        .btn { width:100%; background:#fc8019; color:white; border:none; padding:10px; font-size:14px; border-radius:6px; cursor:pointer; }
        .btn:hover { background:#e46e0f; }
        .cart-msg { text-align:center; margin-bottom:15px; color:green; font-weight:bold; }
        .footer { text-align:center; padding:20px; background:#222; color:white; font-size:14px; margin-top:40px; }
    </style>
</head>
<body>
<div class="header">
    <h1>🍴 Food Partner</h1>
    <nav>
        <a href="home.php">Home</a>
        
        <a href="about.php">About Us</a>
        <a href="cart.php">Cart (<?php echo isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0; ?>)</a>
        <a href="admin_login.php">Admin Signin</a>
		<a href="signin.php">SignOut</a>
    </nav>
</div>

<div class="banner">
    Fresh • Hot • Delicious 😋
</div>

<div class="main">
    <?php if($cart_msg): ?>
        <div class="cart-msg"><?php echo $cart_msg; ?></div>
    <?php endif; ?>

    <h2 style="text-align:center;">🍽 Our Menu</h2>
    <div class="products">
        <?php if($result && $result->num_rows > 0): ?>
            <?php while($row = $result->fetch_assoc()): ?>
                <div class="card">
                    <img src="<?php echo !empty($row['ImagePath']) ? htmlspecialchars($row['ImagePath']) : 'https://via.placeholder.com/200x150'; ?>" alt="<?php echo htmlspecialchars($row['Name']); ?>" />
                    <h3><?php echo htmlspecialchars($row['Name']); ?></h3>
                    <p><?php echo !empty($row['Description']) ? htmlspecialchars($row['Description']) : 'Delicious food item.'; ?></p>
                    <p>₹ <?php echo number_format($row['Price'], 2); ?></p>
                    <form method="POST" action="addtocart.php">
                        <input type="hidden" name="product_id" value="<?php echo $row['ProductId']; ?>">
                        <button type="submit" class="btn">Add to Cart</button>
                    </form>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p style="text-align:center;">No products available.</p>
        <?php endif; ?>
    </div>
</div>

<div class="footer">
    © 2025 Food Partner | All Rights Reserved <br />
    Contact: support@foodpartner.com
</div>
</body>
</html>
<?php $conn->close(); ?>
