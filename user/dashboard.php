<?php

require_once "../config/config.php";
require_once "../config/database.php";
require_once "../helpers/auth.php";
require_once "../helpers/functions.php";

if(!isCustomer()){
    header("Location: ../auth/login.php");
    exit;
}

$user = user();

require_once "../includes/header.php";
require_once "../includes/navbar.php";

?>

<div class="container" style="margin-top:40px; margin-bottom:40px;">

    <div style="margin-bottom:30px;">
        <h1 style="font-size:28px; font-weight:800;">Halo, <?= e($user['nama']) ?> 👋</h1>
        <p style="color:var(--text-light); margin-top:6px;">Selamat datang di showroom kami</p>
    </div>

    <div class="cards">
        <div class="card">
            <h3><i class="fa-solid fa-car" style="margin-right:8px;"></i> Mobil Tersedia</h3>
            <h1>
                <?php
                $totalMobil = $conn->query("SELECT COUNT(*) total FROM cars WHERE status='Tersedia'")->fetch_assoc()['total'];
                echo $totalMobil;
                ?>
            </h1>
        </div>
        <div class="card">
            <h3><i class="fa-solid fa-clipboard-list" style="margin-right:8px;"></i> Pesanan Saya</h3>
            <h1>
                <?php
                $totalOrder = $conn->query("SELECT COUNT(*) total FROM orders WHERE customer_id=".$user['id'])->fetch_assoc()['total'];
                echo $totalOrder;
                ?>
            </h1>
        </div>
        <div class="card">
            <h3><i class="fa-solid fa-credit-card" style="margin-right:8px;"></i> Pembayaran</h3>
            <h1>
                <?php
                $totalBayar = $conn->query("SELECT COUNT(*) total FROM payments JOIN orders ON orders.id=payments.order_id WHERE orders.customer_id=".$user['id'])->fetch_assoc()['total'];
                echo $totalBayar;
                ?>
            </h1>
        </div>
    </div>

    <div style="margin-top:35px; display:flex; gap:16px; flex-wrap:wrap;">
        <a href="<?= BASE_URL ?>user/mobil/" class="btn-primary">
            <i class="fa-solid fa-car"></i> Lihat Mobil
        </a>
        <a href="<?= BASE_URL ?>user/pemesanan/" class="btn-secondary">
            <i class="fa-solid fa-clipboard-list"></i> Pesanan Saya
        </a>
        <a href="<?= BASE_URL ?>user/profile/" class="btn-secondary">
            <i class="fa-solid fa-user"></i> Profil Saya
        </a>
    </div>

</div>

<?php

require_once "../includes/footer.php";

?>
