<?php

require_once "../../config/config.php";
require_once "../../config/database.php";
require_once "../../helpers/auth.php";
require_once "../../helpers/functions.php";

if (!isAdmin()) {
    header("Location: ../../auth/login.php");
    exit;
}

$id = (int) $_GET['id'];

$stmt = $conn->prepare("SELECT * FROM cars WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

$mobil = $stmt->get_result()->fetch_assoc();

require_once "../../includes/header.php";
require_once "../../includes/sidebar.php";
?>

<div class="main-content">

<div class="page-header">
    <h1>Edit Mobil</h1>
</div>

<form action="../../process/mobil/update.php"
      method="POST"
      enctype="multipart/form-data"
      class="card-form">

<input type="hidden" name="id" value="<?= $mobil['id'] ?>">
<input type="hidden" name="foto_lama" value="<?= $mobil['foto'] ?>">

<div class="form-row">

<div class="form-group">
<label>Nomor Mesin</label>
<input type="text" name="nomor_mesin" value="<?= e($mobil['nomor_mesin']) ?>">
</div>

<div class="form-group">
<label>Merk</label>
<input type="text" name="merk" value="<?= e($mobil['merk']) ?>">
</div>

</div>

<div class="form-row">

<div class="form-group">
<label>Tipe</label>
<input type="text" name="tipe" value="<?= e($mobil['tipe']) ?>">
</div>

<div class="form-group">
<label>Tahun</label>
<input type="number" name="tahun" value="<?= $mobil['tahun'] ?>">
</div>

</div>

<div class="form-row">

<div class="form-group">
<label>Transmisi</label>

<select name="transmisi">

<option <?= $mobil['transmisi']=="Manual"?"selected":"" ?>>Manual</option>

<option <?= $mobil['transmisi']=="Automatic"?"selected":"" ?>>Automatic</option>

</select>

</div>

<div class="form-group">
<label>Harga</label>
<input type="number" name="harga" value="<?= $mobil['harga'] ?>">
</div>

</div>

<div class="form-group">
<label>Warna</label>
<input type="text" name="warna" value="<?= e($mobil['warna']) ?>">
</div>

<div class="form-group">

<label>Deskripsi</label>

<textarea name="deskripsi"><?= e($mobil['deskripsi']) ?></textarea>

</div>

<div class="form-group">

<label>Status</label>

<select name="status">

<option <?= $mobil['status']=="Tersedia"?"selected":"" ?>>Tersedia</option>

<option <?= $mobil['status']=="Terjual"?"selected":"" ?>>Terjual</option>

</select>

</div>

<div class="form-group">

<label>Foto Lama</label>

<br>

<img
src="../../assets/images/cars/<?= e($mobil['foto']) ?>"
width="180">

</div>

<div class="form-group">

<label>Ganti Foto</label>

<input type="file" name="foto">

</div>

<button class="btn-primary">

Update Mobil

</button>

</form>

</div>

<?php require_once "../../includes/footer.php"; ?>