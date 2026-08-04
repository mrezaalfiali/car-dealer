<?php

require_once 'config/config.php';
require_once 'includes/header.php';
require_once 'includes/navbar.php';

?>

<main class="container" style="margin-top:60px; margin-bottom:60px;">

    <div style="text-align:center; padding:80px 0 60px;">
        <div style="font-size:72px; margin-bottom:20px;">🚗</div>
        <h1 style="font-size:52px; font-weight:800; margin-bottom:20px; letter-spacing:-1.5px; line-height:1.1;">
            Temukan Mobil<br>
            <span style="color:var(--primary);">Impian Anda</span>
        </h1>
        <p style="font-size:18px; color:var(--text-light); margin-bottom:40px; max-width:550px; margin-left:auto; margin-right:auto; line-height:1.7;">
            Dealer mobil terpercaya dengan pilihan terlengkap. Beli cash atau kredit dengan cicilan ringan.
        </p>
        <div style="display:flex; gap:16px; justify-content:center; flex-wrap:wrap;">
            <a href="<?= BASE_URL ?>user/mobil/" class="btn-primary" style="padding:16px 36px; font-size:16px;">
                <i class="fa-solid fa-car"></i> Lihat Katalog
            </a>
            <a href="<?= BASE_URL ?>auth/register.php" class="btn-secondary" style="padding:16px 36px; font-size:16px;">
                <i class="fa-solid fa-user-plus"></i> Daftar Sekarang
            </a>
        </div>
    </div>

    <div class="cards" style="margin-top:50px;">
        <div class="card" style="text-align:center; padding:40px 30px;">
            <div style="width:60px; height:60px; background:var(--primary-bg); border-radius:16px; display:flex; align-items:center; justify-content:center; margin:0 auto 20px;">
                <i class="fa-solid fa-car" style="font-size:28px; color:var(--primary);"></i>
            </div>
            <h3 style="font-size:18px; font-weight:700; margin-bottom:8px; color:var(--text);">Pilihan Terlengkap</h3>
            <p style="color:var(--text-light); font-size:14px;">Berbagai merk dan tipe mobil tersedia</p>
        </div>
        <div class="card" style="text-align:center; padding:40px 30px;">
            <div style="width:60px; height:60px; background:#dcfce7; border-radius:16px; display:flex; align-items:center; justify-content:center; margin:0 auto 20px;">
                <i class="fa-solid fa-shield-halved" style="font-size:28px; color:var(--success);"></i>
            </div>
            <h3 style="font-size:18px; font-weight:700; margin-bottom:8px; color:var(--text);">Terpercaya</h3>
            <p style="color:var(--text-light); font-size:14px;">Dealer resmi dengan garansi resmi</p>
        </div>
        <div class="card" style="text-align:center; padding:40px 30px;">
            <div style="width:60px; height:60px; background:#fef3c7; border-radius:16px; display:flex; align-items:center; justify-content:center; margin:0 auto 20px;">
                <i class="fa-solid fa-credit-card" style="font-size:28px; color:var(--warning);"></i>
            </div>
            <h3 style="font-size:18px; font-weight:700; margin-bottom:8px; color:var(--text);">Bayar Mudah</h3>
            <p style="color:var(--text-light); font-size:14px;">Cash atau kredit dengan cicilan ringan</p>
        </div>
    </div>

</main>

<?php

require_once 'includes/footer.php';

?>
