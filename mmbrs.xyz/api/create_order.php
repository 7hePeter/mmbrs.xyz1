<?php
require "../config/db.php";
session_start();

$user_id = $_SESSION["user_id"];
$product_type = $_POST["product_type"];
$invite_link = $_POST["invite_link"];
$quantity = $_POST["quantity"];
$payment_method = $_POST["payment_method"];

$settings = $pdo->query("SELECT * FROM settings WHERE id=1")->fetch();

if($product_type=="members"){
    $price_per_unit = $settings["members_price"];
}

if($product_type=="boosts"){
    $price_per_unit = $settings["boosts_price"];
}


/* uložiť order */
$stmt = $pdo->prepare("
INSERT INTO orders
(user_id, product_type, quantity, invite_link, price, payment_method)
VALUES (?,?,?,?,?,?)
");

$stmt->execute([
$user_id,
$product_type,
$quantity,
$invite_link,
$total_price,
$payment_method
]);

$order_id = $pdo->lastInsertId();

/* BALANCE PAYMENT */
if ($payment_method == "balance") {

    $stmt = $pdo->prepare("SELECT balance FROM users WHERE id=?");
    $stmt->execute([$user_id]);
    $balance = $stmt->fetch()["balance"];

    if ($balance < $total_price) {
        die("Not enough balance");
    }

    $pdo->prepare("
    UPDATE users SET balance=balance-?
    WHERE id=?
    ")->execute([$total_price, $user_id]);

    require "supplier_order.php";
    createSupplierOrder($order_id);

    header("Location: /dashboard/index.php");
    exit();
}

/* HELEKET PAYMENT */
if ($payment_method == "heleket") {

    require "create_invoice.php";
    createInvoice($order_id, $total_price, "order");

}

