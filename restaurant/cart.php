<?php
session_start();
include('db.php');

$cart = $_SESSION['cart'] ?? [];
$total = 0;

if (isset($_POST['place_order'])) {
    $_SESSION['cart'] = []; 
    $cart = []; 
    $orderPlaced = true;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Your Cart</title>
    <style>
        body{ font-family:Arial; background:#f7f7f7; padding:20px;}
        table{ width:100%; border-collapse:collapse; background:#fff; border-radius:8px; overflow:hidden;}
        th,td{ padding:12px; text-align:center; border-bottom:1px solid #ddd;}
        th{ background:#fc8019; color:#fff;}
        img{ width:80px; height:60px; object-fit:cover; border-radius:5px;}
        .btn{ background:#fc8019; color:white; border:none; padding:6px 12px; cursor:pointer; border-radius:6px; text-decoration:none;}
        .btn:hover{ background:#e46e0f; }
        .total{ text-align:right; font-weight:bold; margin-top:15px; }
        .success{ background:#d4edda; color:#155724; padding:12px; border-radius:6px; margin-bottom:15px; border:1px solid #c3e6cb; }
    </style>
</head>
<body>
<h2>Your Cart</h2>

<?php if (!empty($orderPlaced)): ?>
    <div class="success">✅ Your order has been placed!</div>
<?php endif; ?>

<?php if(!empty($cart)): ?>
    <form method="post">
        <table>
            <tr>
                <th>Image</th>
                <th>Name</th>
                <th>Price</th>
                <th>Quantity</th>
                <th>Subtotal</th>
                <th>Action</th>
            </tr>
            <?php foreach($cart as $item): 
                $subtotal = $item['price'] * $item['quantity'];
                $total += $subtotal;
            ?>
            <tr>
                <td><img src="<?php echo $item['image'] ?: 'https://via.placeholder.com/80x60'; ?>"></td>
                <td><?php echo htmlspecialchars($item['name']); ?></td>
                <td>₹ <?php echo number_format($item['price'], 2); ?></td>
                <td><?php echo $item['quantity']; ?></td>
                <td>₹ <?php echo number_format($subtotal, 2); ?></td>
                <td><a href="remove_from_cart.php?id=<?php echo $item['id']; ?>" class="btn">Remove</a></td>
            </tr>
            <?php endforeach; ?>
        </table>
        <p class="total">Total: ₹ <?php echo number_format($total, 2); ?></p>
        <button type="submit" name="place_order" class="btn">Place Order</button>
    </form>
<?php else: ?>
    <p>Cart is empty.</p>
<?php endif; ?>
<br></br>
<a href="home.php" class="btn">Continue Shopping</a>
</body>
</html>
<?php $conn->close(); ?>
