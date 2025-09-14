<?php
session_start();

$host = "localhost"; 
$user = "root";      
$pass = "";          
$db   = "fooddb";    

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    $sql = "SELECT * FROM admin WHERE username=? AND password=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $username, $password);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows > 0) {
        $_SESSION['AdminUser'] = $username;
        header("Location: AdminDashboard.php"); // Match your actual file name
        exit();
    } else {
        $message = "Invalid Username or Password!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Login</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background-color: #f7f7f7;
        }
        .header {
            background-color: #fc8019;
            color: white;
            padding: 15px 50px;
            font-size: 20px;
            font-weight: bold;
        }
        .container {
            display: flex;
            justify-content: center;
            align-items: center;
            height: calc(100vh - 100px);
        }
        .form-box {
            background: white;
            padding: 40px;
            width: 400px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }
        .form-box h2 {
            margin-bottom: 20px;
            color: #333;
            font-weight: bold;
            text-align: center;
        }
        input[type="text"], input[type="password"] {
            width: 100%;
            padding: 12px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 14px;
        }
        .btn {
            width: 100%;
            background-color: #fc8019;
            color: white;
            border: none;
            padding: 12px;
            font-size: 16px;
            border-radius: 6px;
            cursor: pointer;
        }
        .btn:hover {
            background-color: #e46e0f;
        }
        .footer {
            text-align: center;
            padding: 15px;
            background-color: #222;
            color: white;
            font-size: 14px;
            margin-top: 30px;
        }
        .error {
            color: red;
            text-align: center;
            margin-top: 10px;
            display: block;
        }
    </style>
</head>
<body>
    <div class="header">
        Food-Gasm
    </div>

    <div class="container">
        <div class="form-box">
            <h2>Admin Login</h2>
            <form method="POST">
                <input type="text" name="username" placeholder="Username" required>
                <input type="password" name="password" placeholder="Password" required>
                <button type="submit" class="btn">Login</button>
            </form>
            <?php if (!empty($message)) { ?>
                <p class="error"><?php echo $message; ?></p>
            <?php } ?>
        </div>
    </div>

    <div class="footer">
        © 2025 Food Delivery Platform | Made By|| Hemang || Priyansh
    </div>
</body>
</html>
