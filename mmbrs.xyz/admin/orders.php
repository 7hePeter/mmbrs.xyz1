<?php
require "../config/db.php";
require "../config/admin_auth.php";

checkAdmin();

$orders = $pdo->query("
SELECT orders.*, users.email
FROM orders
JOIN users ON users.id = orders.user_id
ORDER BY created_at DESC
")->fetchAll();
?>

<h1>All Orders</h1>

<?php foreach($orders as $order): ?>

<div style="border:1px solid #333; padding:15px; margin:10px;">
<p>User: <?= $order["email"] ?></p>
<p>Type: <?= $order["product_type"] ?></p>
<p>Status: <?= $order["payment_status"] ?></p>
<p>Price: $<?= $order["price"] ?></p>
</div>

<?php endforeach; ?>
