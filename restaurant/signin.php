<?php
session_start();
$message = "";

error_reporting(E_ALL);
ini_set('display_errors', 1);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if (empty($email) || empty($password)) {
        $message = "Email and Password are required.";
    } else {
        $conn = new mysqli("localhost", "root", "", "fooddb");

        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        $stmt = $conn->prepare("SELECT id, password FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $user = $result->fetch_assoc();

            if (password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_email'] = $email;

                header("Location: home.php");
                exit();
            } else {
                $message = "Invalid password.";
            }
        } else {
            $message = "Email not found.";
        }

        $stmt->close();
        $conn->close();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Sign In</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f7f7f7; margin: 0; }
        .header { background-color: #fc8019; color: white; padding: 15px; font-size: 22px; }
        .container { display: flex; justify-content: center; align-items: center; height: calc(100vh - 60px); }
        .form-box { background: white; padding: 30px; width: 400px; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        h2 { margin-bottom: 15px; color: #333; }
        label { font-weight: bold; }
        input { width: 100%; padding: 10px; margin-bottom: 15px; border: 1px solid #ccc; border-radius: 6px; }
        .btn { background: #fc8019; color: white; padding: 12px; border: none; border-radius: 6px; font-size: 16px; width: 100%; cursor: pointer; }
        .btn:hover { background: #e46e0f; }
        .message { text-align: center; color: red; margin-bottom: 10px; }
    </style>
</head>
<body>
    <div class="header">Sign In</div>
    <div class="container">
        <div class="form-box">
            <h2>Sign In</h2>
            <?php if (!empty($message)) echo "<div class='message'>$message</div>"; ?>
            <form method="POST">
                <label>Email</label>
                <input type="email" name="email" required>
                <label>Password</label>
                <input type="password" name="password" required>
                <button type="submit" class="btn">Sign In</button>
            </form>
            <p style="text-align:center; margin-top:10px;">New user? <a href="signup.php">Create Account</a></p>
        </div>
    </div>
</body>
</html>
