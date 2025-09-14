<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>About Us - Food Partner</title>
    <style>
        body { margin:0; font-family: Arial, sans-serif; background-color: #f7f7f7; }
        .header { background-color: #fc8019; color:white; padding:15px 50px; display:flex; justify-content:space-between; align-items:center; }
        nav a { color:white; margin:0 15px; text-decoration:none; font-weight:bold; }
        nav a:hover { text-decoration:underline; }
        .main { max-width:1000px; margin:40px auto; background:white; padding:40px; border-radius:10px; box-shadow:0 4px 12px rgba(0,0,0,0.1); }
        h1, h2 { color:#fc8019; }
        p { font-size:16px; line-height:1.6; color:#333; }
        .team { display:flex; flex-wrap:wrap; gap:20px; margin-top:30px; }
        .member { flex:1 1 200px; background:#f7f7f7; padding:20px; border-radius:10px; text-align:center; box-shadow:0 2px 6px rgba(0,0,0,0.1); }
        .member img { width:120px; height:120px; object-fit:cover; border-radius:50%; margin-bottom:15px; }
        .footer { text-align:center; padding:20px; background:#222; color:white; font-size:14px; margin-top:40px; }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header">
        <h1>🍴 Food Partner</h1>
        <nav>
            <a href="home.php">Home</a>
            <a href="home.php#order-details">Order Details</a>
            <a href="aboutus.php">About Us</a>
            <a href="cart.php">Cart</a>
            <a href="admin_login.php">Admin Signin</a>
        </nav>
    </div>

    <!-- Main Content -->
    <div class="main">
        <h1>About Us</h1>
        <p>Welcome to <strong>Food Partner</strong> – your ultimate destination for fresh, hot, and delicious meals delivered straight to your doorstep. Our mission is to bring joy and convenience to food lovers by providing a wide variety of meals, from fast food favorites to gourmet delights.</p>
        
        <h2>Our Story</h2>
        <p>Founded in 2025, Food Partner started with a simple idea: good food should be accessible to everyone, anytime. We partner with the best local chefs and restaurants to ensure every meal is of top quality and delivered with care.</p>

        <h2>Meet Our Team</h2>
        <div class="team">
            <div class="member">
                <img src="https://source.unsplash.com/120x120/?chef" alt="Team Member">
                <h3>Priyansh Solanki</h3>
                <p>Founder & CEO</p>
            </div>
            <div class="member">
                <img src="https://source.unsplash.com/120x120/?food" alt="Team Member">
                <h3>Hemang</h3>
                <p>Head Chef</p>
            </div>
        </div>

        <h2>Why Choose Us?</h2>
        <ul>
            <li>Fresh and high-quality ingredients.</li>
            <li>Fast and reliable delivery service.</li>
            <li>Wide variety of meals to satisfy all tastes.</li>
            <li>Secure and easy online ordering.</li>
        </ul>
    </div>

    <!-- Footer -->
    <div class="footer">
        © 2025 Food Partner | All Rights Reserved
    </div>
</body>
</html>
