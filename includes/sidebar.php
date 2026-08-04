<!-- Sidebar Overlay for Mobile -->
<div class="sidebar-overlay" id="sidebarOverlay"></div>

<aside class="sidebar" id="sidebar">
    <div class="sidebar-logo">
        <span>🚗</span> CarDealer
    </div>

    <div class="sidebar-divider"></div>

    <ul>
        <li>
            <a href="<?= BASE_URL ?>admin/dashboard.php">
                <i class="fa-solid fa-chart-line"></i>
                Dashboard
            </a>
        </li>
        <li>
            <a href="<?= BASE_URL ?>admin/mobil/index.php">
                <i class="fa-solid fa-car"></i>
                Data Mobil
            </a>
        </li>
        <li>
            <a href="<?= BASE_URL ?>admin/customer/index.php">
                <i class="fa-solid fa-users"></i>
                Customer
            </a>
        </li>

        <div class="sidebar-divider"></div>

        <li>
            <a href="<?= BASE_URL ?>admin/pemesanan/index.php">
                <i class="fa-solid fa-file-invoice"></i>
                Pemesanan
            </a>
        </li>
        <li>
            <a href="<?= BASE_URL ?>admin/orders/index.php">
                <i class="fa-solid fa-clipboard-list"></i>
                Pesanan
            </a>
        </li>
        <li>
            <a href="<?= BASE_URL ?>admin/pembayaran/index.php">
                <i class="fa-solid fa-credit-card"></i>
                Pembayaran
            </a>
        </li>

        <div class="sidebar-divider"></div>

        <li>
            <a href="<?= BASE_URL ?>admin/laporan/penjualan.php">
                <i class="fa-solid fa-chart-bar"></i>
                Laporan Penjualan
            </a>
        </li>
        <li>
            <a href="<?= BASE_URL ?>admin/laporan/customer.php">
                <i class="fa-solid fa-file-lines"></i>
                Laporan Customer
            </a>
        </li>

        <div class="sidebar-divider"></div>

        <li>
            <a href="<?= BASE_URL ?>auth/logout.php">
                <i class="fa-solid fa-right-from-bracket"></i>
                Logout
            </a>
        </li>
    </ul>
</aside>
