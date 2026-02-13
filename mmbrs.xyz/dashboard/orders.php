<?php
require "../config/db.php";
require "../config/auth.php";

checkAuth();

$stmt = $pdo->prepare("
SELECT * FROM orders
WHERE user_id=?
ORDER BY created_at DESC
");

$stmt->execute([$_SESSION["user_id"]]);
$orders = $stmt->fetchAll();
?>

<h1>My Orders</h1>

<?php foreach($orders as $order): ?>

<div style="border:1px solid #333; padding:15px; margin:10px;">

<p>Type: <?= $order["product_type"] ?></p>
<p>Quantity: <?= $order["quantity"] ?></p>
<p>Status: <?= $order["payment_status"] ?></p>

<?php if($order["delivery_data"]): ?>
<p><b>Delivery:</b> <?= $order["delivery_data"] ?></p>
<?php endif; ?>

</div>

<?php endforeach; ?>
