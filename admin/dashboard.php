<?php

require_once "../config/config.php";
require_once "../config/database.php";
require_once "../helpers/auth.php";
require_once "../helpers/functions.php";

if(!isAdmin()){
    header("Location: ../auth/login.php");
    exit;
}

require_once "../includes/header.php";
require_once "../includes/sidebar.php";

$totalMobil=$conn->query("SELECT COUNT(*) total FROM cars")->fetch_assoc()['total'];
$totalCustomer=$conn->query("SELECT COUNT(*) total FROM customers")->fetch_assoc()['total'];
$totalOrder=$conn->query("SELECT COUNT(*) total FROM orders")->fetch_assoc()['total'];
$totalRevenue=$conn->query("SELECT COALESCE(SUM(cars.harga),0) as total FROM orders JOIN cars ON cars.id=orders.car_id WHERE orders.status='Selesai'")->fetch_assoc()['total'];

?>

<div class="main-content">

    <div class="page-header">
        <div>
            <h1>Dashboard Admin</h1>
            <p style="color:var(--text-light); margin-top:4px;">
                Selamat datang, <strong><?= user()['nama'] ?></strong>
            </p>
        </div>
    </div>

    <div class="cards">
        <div class="card">
            <h3><i class="fa-solid fa-car" style="margin-right:8px;"></i> Total Mobil</h3>
            <h1><?= $totalMobil ?></h1>
        </div>
        <div class="card">
            <h3><i class="fa-solid fa-users" style="margin-right:8px;"></i> Total Customer</h3>
            <h1><?= $totalCustomer ?></h1>
        </div>
        <div class="card">
            <h3><i class="fa-solid fa-clipboard-list" style="margin-right:8px;"></i> Total Pesanan</h3>
            <h1><?= $totalOrder ?></h1>
        </div>
    </div>

    <div style="margin-top:35px; display:flex; gap:16px; flex-wrap:wrap;">
        <a href="<?= BASE_URL ?>admin/mobil/tambah.php" class="btn-primary">
            <i class="fa-solid fa-plus"></i> Tambah Mobil
        </a>
        <a href="<?= BASE_URL ?>admin/pemesanan/index.php" class="btn-secondary">
            <i class="fa-solid fa-clipboard-list"></i> Lihat Pesanan
        </a>
        <a href="<?= BASE_URL ?>admin/laporan/penjualan.php" class="btn-secondary">
            <i class="fa-solid fa-chart-bar"></i> Laporan
        </a>
    </div>

</div>

<?php

require_once "../includes/footer.php";

?>
