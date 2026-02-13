<?php
require "../config/auth.php";
checkAuth();
?>

<h2>Add Balance</h2>

<form action="../api/create_invoice.php" method="POST">
    <input type="number" step="0.01" name="amount" placeholder="Amount">
    <input type="hidden" name="type" value="balance_topup">
    <button>Pay with Heleket</button>
</form>
