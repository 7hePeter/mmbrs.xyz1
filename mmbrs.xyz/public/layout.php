<?php
require "../config/db.php";
session_start();

$user = null;

if (isset($_SESSION["user_id"])) {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id=?");
    $stmt->execute([$_SESSION["user_id"]]);
    $user = $stmt->fetch();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>mmbrs.xyz</title>

<style>
body{
    margin:0;
    font-family:Arial;
    background:#0f0f0f;
    color:white;
}

.navbar{
    background:#111;
    padding:15px 40px;
    display:flex;
    justify-content:space-between;
}

.card{
    background:#1a1a1a;
    padding:30px;
    margin:20px;
    border-radius:10px;
}

.btn{
    background:#5865F2;
    border:none;
    padding:12px 20px;
    color:white;
    border-radius:8px;
    cursor:pointer;
}
</style>
</head>

<body>

<div class="navbar">
    <div><b>mmbrs.xyz</b></div>

    <div>
        <?php if($user): ?>
            Balance: $<?= $user["balance"] ?> |
            <a href="/dashboard/index.php" style="color:white;">Dashboard</a>
        <?php else: ?>
            <a href="/login.php" style="color:white;">Login</a>
        <?php endif; ?>
    </div>
</div>
