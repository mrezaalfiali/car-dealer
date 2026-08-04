<?php

require_once "../../config/config.php";
require_once "../../config/database.php";
require_once "../../helpers/auth.php";
require_once "../../helpers/functions.php";

if(!isAdmin()){
    header("Location: ../../auth/login.php");
    exit;
}

$id = (int)$_GET['id'];

$stmt = $conn->prepare("SELECT * FROM orders WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$order = $stmt->get_result()->fetch_assoc();

if(!$order){
    header("Location: index.php");
    exit;
}

if($_SERVER['REQUEST_METHOD']=='POST'){

    $status = $_POST['status'];

    $stmt2 = $conn->prepare("UPDATE orders SET status=? WHERE id=?");
    $stmt2->bind_param("si", $status, $id);
    $stmt2->execute();

    header("Location: index.php");
    exit;
}

require_once "../../includes/header.php";
require_once "../../includes/sidebar.php";
?>

<div class="main-content">

    <div class="page-header">
        <h1>Edit Pemesanan</h1>
    </div>

    <form method="POST" class="card-form">
        <div class="form-group">
            <label>Status</label>
            <select name="status">
                <option <?= $order['status']=='Menunggu'?"selected":"" ?>>Menunggu</option>
                <option <?= $order['status']=='Diproses'?"selected":"" ?>>Diproses</option>
                <option <?= $order['status']=='Selesai'?"selected":"" ?>>Selesai</option>
                <option <?= $order['status']=='Dibatalkan'?"selected":"" ?>>Dibatalkan</option>
            </select>
        </div>
        <button class="btn-primary">Simpan</button>
    </form>

</div>

<?php require_once "../../includes/footer.php"; ?>
