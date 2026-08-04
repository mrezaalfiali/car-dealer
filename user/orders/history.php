<?php

require_once "../../config/database.php";
require_once "../../helpers/auth.php";
require_once "../../helpers/functions.php";

$user=user();

$stmt=$conn->prepare("

SELECT

orders.*,

cars.merk,

cars.tipe,

cars.harga,

cars.foto

FROM orders

JOIN cars

ON cars.id=orders.car_id

WHERE customer_id=?

ORDER BY id DESC

");

$stmt->bind_param("i",$user['id']);

$stmt->execute();

$result=$stmt->get_result();

require_once "../../includes/header.php";
require_once "../../includes/navbar.php";

?>

<div class="container">

<h1>Riwayat Pesanan</h1>

<table class="table">

<tr>

<th>Mobil</th>

<th>Harga</th>

<th>Pembayaran</th>

<th>Status</th>

</tr>

<?php while($o=$result->fetch_assoc()): ?>

<tr>

<td>

<?= $o['merk'] ?>

<?= $o['tipe'] ?>

</td>

<td>

<?= rupiah($o['harga']) ?>

</td>

<td>

<?= $o['payment_method'] ?>

</td>

<td>

<span class="badge">

<?= $o['status'] ?>

</span>

</td>

</tr>

<?php endwhile; ?>

</table>

</div>

<?php

require_once "../../includes/footer.php";

?>