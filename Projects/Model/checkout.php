<?php
session_start();
if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    header("Location: cart.php"); 
    exit;
}

$message = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirm'])) {
    $address = trim($_POST['address']);
    if (!empty($address)) {
       
        $_SESSION['last_order'] = [
            'items' => $_SESSION['cart'],
            'address' => $address,
            'total' => array_sum(array_column($_SESSION['cart'], 'price')),
        ];

       
        $_SESSION['cart'] = [];
        header("Location: order.php");
        exit;
    } else {
        $message = "!!! Please enter a delivery address.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Checkout - EasyBuy</title>
<link rel="stylesheet" href="../View/checkout.css">
</head>
<body>

<header>
  <h1>EasyBuy</h1>
  <nav>
    <a href="home.php">Home</a>
    <a href="cart.php">Cart</a>
    <a href="logout.php">Logout</a>
  </nav>
</header>

<div class="checkout-container">
    <h2>Checkout</h2>
    <?php if($message) echo "<p style='color:red;'>$message</p>"; ?>

    <h3>Order Summary</h3>
    <ul>
        <?php $total=0; foreach($_SESSION['cart'] as $item): ?>
            <li><?=($item['name'])?> - <?=$item['price']?> tk</li>
            <?php $total += $item['price']; ?>
        <?php endforeach; ?>
    </ul>
    <p><strong>Total: <?=$total?> tk</strong></p>

    <form method="POST">
        <label>Delivery Address:</label><br>
        <textarea name="address" rows="3" cols="40" required></textarea><br><br>
        <button type="submit" name="confirm">Confirm Order</button>
    </form>
</div>

</body>
</html>
