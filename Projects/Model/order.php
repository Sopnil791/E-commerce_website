<?php
session_start();
if (!isset($_SESSION['last_order'])) {
    header("Location:../Controlllers/home.php");
    exit;
}
$order = $_SESSION['last_order'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Order Successful - EasyBuy</title>
<link rel="stylesheet" href="../View/order.css">
</head>
<body>

<header>
  <h1>EasyBuy</h1>
  <nav>
    <a href="../Controlllers/home.php">Home</a>
    <a href="../Controlllers/logout.php">Logout</a>
  </nav>
</header>

<div class="success-container">
    <h2>🎉 Order Confirmed!</h2>
    <p>Thank you for your purchase. Your items will be delivered to:</p>
    <p><strong><?=($order['address'])?></strong></p>

    <h3>Order Details:</h3>
    <ul>
        <?php foreach($order['items'] as $item): ?>
            <li><?=($item['name'])?> - <?=$item['price']?> tk</li>
        <?php endforeach; ?>
    </ul>
    <p><strong>Total Paid: <?=$order['total']?> tk</strong></p>
</div>

</body>
</html>
