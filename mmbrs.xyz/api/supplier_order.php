<?php
require "../config/db.php";

function createSupplierOrder($order_id){

global $pdo;

/* order data */
$stmt = $pdo->prepare("SELECT * FROM orders WHERE id=?");
$stmt->execute([$order_id]);
$order = $stmt->fetch();

$api_key = "YOUR_SUPPLIER_KEY";

/* payload */
$data = [
"service"=>$order["product_type"],
"link"=>$order["invite_link"],
"quantity"=>$order["quantity"]
];

$ch = curl_init("https://supplier-api-url/order");

curl_setopt($ch, CURLOPT_RETURNTRANSFER,true);
curl_setopt($ch, CURLOPT_POST,true);
curl_setopt($ch, CURLOPT_HTTPHEADER,[
"Authorization: Bearer $api_key",
"Content-Type: application/json"
]);

curl_setopt($ch, CURLOPT_POSTFIELDS,json_encode($data));

$response = curl_exec($ch);
$result = json_decode($response,true);

/* uložiť response */
$delivery = $result["link"] ?? "Processing";

$pdo->prepare("
UPDATE orders
SET supplier_order_id=?,
payment_status='completed',
delivery_data=?
WHERE id=?
")->execute([
$result["order_id"] ?? "",
$delivery,
$order_id
]);

}
