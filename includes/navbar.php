<header>
    <div class="container">
        <a href="<?= BASE_URL ?>" class="logo">
            <span class="logo-icon">🚗</span> CarDealer
        </a>

        <button class="menu-toggle" id="menuToggle">
            <i class="fa-solid fa-bars"></i>
        </button>

        <nav id="mainNav">
            <ul>
                <li><a href="<?= BASE_URL ?>"><i class="fa-solid fa-home"></i> Beranda</a></li>
                <li><a href="<?= BASE_URL ?>user/mobil/"><i class="fa-solid fa-car"></i> Mobil</a></li>
                <li><a href="<?= BASE_URL ?>user/mobil/search.php"><i class="fa-solid fa-search"></i> Cari</a></li>
                <li><a href="<?= BASE_URL ?>user/pemesanan/"><i class="fa-solid fa-clipboard-list"></i> Pesanan</a></li>
                <li><a href="<?= BASE_URL ?>user/profile/"><i class="fa-solid fa-user"></i> Profil</a></li>
                <li><a href="<?= BASE_URL ?>auth/logout.php"><i class="fa-solid fa-right-from-bracket"></i> Logout</a></li>
            </ul>
        </nav>
    </div>
</header>
