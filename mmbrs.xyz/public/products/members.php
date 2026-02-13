<?php
require "../../config/auth.php";
checkAuth();
include "../layout.php";
?>

<div class="card">
<h2>Buy Discord Members</h2>

<form action="../../api/create_order.php" method="POST">

<input type="hidden" name="product_type" value="members">

<p>Invite Link</p>
<input name="invite_link" required>

<p>Quantity</p>
<input name="quantity" type="number" required>

<p>Payment Method</p>

<select name="payment_method">
    <option value="balance">Account Balance</option>
    <option value="heleket">Heleket Crypto</option>
</select>

<br><br>
<button class="btn">Buy</button>

</form>
</div>

</body>
</html>
