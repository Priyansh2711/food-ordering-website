<?php
session_start();
include('db.php');

if (isset($_POST['product_id'])) {
    $product_id = intval($_POST['product_id']);

    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    $found = false;

    foreach ($_SESSION['cart'] as &$item) {
        if ($item['id'] == $product_id) {
            $item['quantity'] += 1; 
            $found = true;
            break;
        }
    }
    unset($item); 

    if (!$found) {
        $sql = "SELECT ProductID, Name, Price, ImagePath 
                FROM Products 
                WHERE ProductID = $product_id AND IsDeleted = 0";
        $result = $conn->query($sql);
        if ($result && $row = $result->fetch_assoc()) {
            $_SESSION['cart'][] = [
                'id' => $row['ProductID'],
                'name' => $row['Name'],
                'price' => $row['Price'],
                'image' => $row['ImagePath'],
                'quantity' => 1
            ];
        }
    }
}
header("Location: home.php");
exit;
