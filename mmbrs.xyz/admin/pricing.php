<?php
require "../config/db.php";
require "../config/admin_auth.php";

checkAdmin();

if($_SERVER["REQUEST_METHOD"]=="POST"){

$pdo->prepare("
UPDATE settings
SET members_price=?, boosts_price=?
WHERE id=1
")->execute([
$_POST["members_price"],
$_POST["boosts_price"]
]);

echo "Saved!";
}

$settings = $pdo->query("SELECT * FROM settings WHERE id=1")->fetch();
?>

<h1>Pricing</h1>

<form method="POST">
<p>Members price per unit</p>
<input name="members_price" value="<?= $settings["members_price"] ?>">

<p>Boosts price</p>
<input name="boosts_price" value="<?= $settings["boosts_price"] ?>">

<button>Save</button>
</form>
