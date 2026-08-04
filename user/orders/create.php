<?php

require_once "../../config/config.php";
require_once "../../config/database.php";
require_once "../../helpers/auth.php";
require_once "../../helpers/functions.php";

if(!isCustomer()){

    header("Location: ../../auth/login.php");
    exit;

}

$id=(int)$_GET['id'];

$stmt=$conn->prepare("SELECT * FROM cars WHERE id=?");
$stmt->bind_param("i",$id);
$stmt->execute();

$car=$stmt->get_result()->fetch_assoc();

require_once "../../includes/header.php";
require_once "../../includes/navbar.php";

?>

<div class="container">

<h1>Form Pemesanan</h1>

<div class="card-form">

<h2>

<?= $car['merk'] ?>

<?= $car['tipe'] ?>

</h2>

<p>

<?= rupiah($car['harga']) ?>

</p>

<form
action="../../process/order/create.php"
method="POST">

<input
type="hidden"
name="car_id"
value="<?= $car['id'] ?>">

<div class="form-group">

<label>Metode Pembayaran</label>

<select
id="payment"
name="payment_method">

<option value="Cash">

Cash

</option>

<option value="Kredit">

Kredit

</option>

</select>

</div>

<div id="credit-area" style="display:none;">

<div class="form-group">

<label>DP</label>

<input
type="number"
name="dp">

</div>

<div class="form-group">

<label>Bunga (%)</label>

<input
type="number"
step="0.1"
name="interest">

</div>

<div class="form-group">

<label>Tenor (bulan)</label>

<input
type="number"
name="tenor">

</div>

</div>

<button class="btn-primary">

Pesan Sekarang

</button>

</form>

</div>

</div>

<script>

const payment=document.getElementById("payment");

const credit=document.getElementById("credit-area");

payment.onchange=function(){

credit.style.display=

this.value=="Kredit"

?

"block"

:

"none";

}

</script>

<?php

require_once "../../includes/footer.php";

?>