<?php
session_start();
if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['remove'])) {
    $index = $_POST['index'];
    if (isset($_SESSION['cart'][$index])) {
        $removed = $_SESSION['cart'][$index]['name'];
        array_splice($_SESSION['cart'], $index, 1);
        $message = "$removed removed from cart!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>EasyBuy - Cart</title>
<link rel="stylesheet" href="../view/add cart.css">
</head>
<body>

<header>
  <h1>EasyBuy</h1>
  <nav>
    <a href="../Controlllers/home.php">Home</a>
    <a href="../Controlllers/logout.php">Logout</a>
  </nav>
</header>

<div class="cart-container">
    <h2>Your Cart</h2>

    <?php if($message) echo "<div class='message'>$message</div>"; ?>

    <?php if(empty($_SESSION['cart'])): ?>
        <p class="empty-cart">Your cart is empty.</p>
    <?php else: ?>
        <?php $total=0; ?>
        <?php foreach($_SESSION['cart'] as $i=>$item): ?>
            <div class="cart-item">
                <span><?=($item['name'])?> - <?=($item['price'])?> tk</span>
                <form method="POST" style="margin:0;">
                    <input type="hidden" name="index" value="<?=$i?>">
                    <button type="submit" name="remove">Remove</button>
                </form>
            </div>
            <?php $total += $item['price']; ?>
        <?php endforeach; ?>
        <h3>Total: <?=$total?> tk</h3>

        
        <form action="../Model/checkout.php" method="POST">
            <button type="submit" class="checkout-btn">Proceed to Checkout</button>
        </form>
    <?php endif; ?>
</div>

</body>
</html>
