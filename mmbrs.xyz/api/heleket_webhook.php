<?php
require "../config/db.php";

$data = json_decode(file_get_contents("php://input"), true);

$invoice_id = $data["invoice_id"];
$status = $data["status"];

$stmt = $pdo->prepare("
SELECT * FROM payments
WHERE heleket_invoice_id=?
");
$stmt->execute([$invoice_id]);
$payment = $stmt->fetch();

if(!$payment) exit();

if($status == "paid"){

    /* update payment */
    $pdo->prepare("
    UPDATE payments SET status='paid'
    WHERE heleket_invoice_id=?
    ")->execute([$invoice_id]);

    /* ORDER PAYMENT */
    if($payment["type"] == "order"){

        $pdo->prepare("
        UPDATE orders SET payment_status='paid'
        WHERE id=?
        ")->execute([$payment["order_id"]]);

        require "supplier_order.php";
        createSupplierOrder($payment["order_id"]);
    }

    /* BALANCE TOPUP */
    if($payment["type"] == "balance_topup"){

        $pdo->prepare("
        UPDATE users SET balance=balance+?
        WHERE id=?
        ")->execute([
            $payment["amount"],
            $payment["user_id"]
        ]);
    }
}
