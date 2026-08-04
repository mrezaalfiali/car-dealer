<?php

require_once "../../config/database.php";
require_once "../../helpers/functions.php";
require_once "../../helpers/auth.php";

$id=(int)$_GET['id'];

$stmt=$conn->prepare("SELECT * FROM cars WHERE id=?");

$stmt->bind_param("i",$id);

$stmt->execute();

$car=$stmt->get_result()->fetch_assoc();

require_once "../../includes/header.php";
require_once "../../includes/navbar.php";

?>

<div class="container">

<div class="detail-grid">

<div>

<img
src="../../assets/images/cars/<?= $car['foto'] ?>"
class="detail-image">

</div>

<div>

<h1>

<?= $car['merk'] ?>

<?= $car['tipe'] ?>

</h1>

<h2>

<?= rupiah($car['harga']) ?>

</h2>

<table class="detail-table">

<tr>

<td>Tahun</td>

<td><?= $car['tahun'] ?></td>

</tr>

<tr>

<td>Transmisi</td>

<td><?= $car['transmisi'] ?></td>

</tr>

<tr>

<td>Kursi</td>

<td><?= $car['kapasitas_kursi'] ?></td>

</tr>

<tr>

<td>Warna</td>

<td><?= $car['warna'] ?></td>

</tr>

</table>

<p>

<?= $car['deskripsi'] ?>

</p>

<a
href="../orders/create.php?id=<?= $car['id'] ?>"
class="btn-primary">

Pesan Sekarang

</a>

</div>

</div>

</div>

<?php

require_once "../../includes/footer.php";

?>