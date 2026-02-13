<?php
require "../config/db.php";
require "../config/admin_auth.php";

checkAdmin();

/* stats */
$totalUsers = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$totalOrders = $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
?>

<h1>Admin Panel</h1>

<p>Total Users: <?= $totalUsers ?></p>
<p>Total Orders: <?= $totalOrders ?></p>

<a href="orders.php">Manage Orders</a><br>
<a href="pricing.php">Pricing Settings</a>
