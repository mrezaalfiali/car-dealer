<?php

require_once "../../config/config.php";
require_once "../../config/database.php";
require_once "../../helpers/auth.php";
require_once "../../helpers/functions.php";

if (!isCustomer()) {
    header("Location: ../../auth/login.php");
    exit;
}

$sql = "SELECT * FROM cars WHERE status='Tersedia' ORDER BY id DESC";

$result = $conn->query($sql);

require_once "../../includes/header.php";
require_once "../../includes/navbar.php";

?>

<div class="container">

    <h1 class="page-title">

        Daftar Mobil

    </h1>

    <div class="car-grid">

        <?php while($car = $result->fetch_assoc()): ?>

        <div class="car-card">

            <img
            src="../../assets/images/cars/<?= $car['foto'] ?>">

            <div class="car-body">

                <h3>

                    <?= $car['merk'] ?>

                </h3>

                <p>

                    <?= $car['tipe'] ?>

                </p>

                <h4>

                    <?= rupiah($car['harga']) ?>

                </h4>

                <a
                href="detail.php?id=<?= $car['id'] ?>"
                class="btn-primary">

                    Detail

                </a>

            </div>

        </div>

        <?php endwhile; ?>

    </div>

</div>

<?php

require_once "../../includes/footer.php";

?>