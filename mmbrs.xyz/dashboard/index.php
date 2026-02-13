<?php
require "../config/db.php";
require "../config/auth.php";

checkAuth();

$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$_SESSION["user_id"]]);
$user = $stmt->fetch();
?>

<h1>Dashboard</h1>

<p>Balance: $<?= $user["balance"] ?></p>

<a href="add_balance.php">Add Balance</a>
<a href="orders.php">My Orders</a>
