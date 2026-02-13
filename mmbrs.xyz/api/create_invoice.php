<?php
require "../config/db.php";

function createInvoice($order_id, $amount, $type){

$api_key = "YOUR_HELEKET_KEY";

$data = [
    "amount"=>$amount,
    "currency"=>"USD",
    "order_id"=>$order_id
];

$ch = curl_init("https://api.heleket.com/create-invoice");

curl_setopt($ch, CURLOPT_RETURNTRANSFER,true);
curl_setopt($ch, CURLOPT_POST,true);
curl_setopt($ch, CURLOPT_HTTPHEADER,[
"Authorization: Bearer $api_key",
"Content-Type: application/json"
]);

curl_setopt($ch, CURLOPT_POSTFIELDS,json_encode($data));

$response = curl_exec($ch);
$result = json_decode($response,true);

/* uložiť invoice */
global $pdo;

$pdo->prepare("
INSERT INTO payments
(order_id, heleket_invoice_id, amount, type, status)
VALUES (?,?,?,?,?)
")->execute([
$order_id,
$result["id"] ?? "",
$amount,
$type,
"pending"
]);

header("Location: ".$result["payment_url"]);
exit();

}
