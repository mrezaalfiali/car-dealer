<?php

require_once "../../config/config.php";
require_once "../../config/database.php";
require_once "../../helpers/auth.php";
require_once "../../helpers/functions.php";

if(!isCustomer()){
    header("Location: ../../auth/login.php");
    exit;
}

$keyword = "";

if(isset($_GET['keyword']) && $_GET['keyword'] != ""){

    $keyword = trim($_GET['keyword']);
    $search = "%".$keyword."%";

    $stmt = $conn->prepare("
        SELECT * FROM cars
        WHERE status='Tersedia' AND (merk LIKE ? OR tipe LIKE ? OR warna LIKE ?)
        ORDER BY id DESC
    ");
    $stmt->bind_param("sss", $search, $search, $search);
    $stmt->execute();
    $result = $stmt->get_result();

}else{

    $result = $conn->query("SELECT * FROM cars WHERE status='Tersedia' ORDER BY id DESC");

}

require_once "../../includes/header.php";
require_once "../../includes/navbar.php";
?>

<div class="container" style="margin-top:40px;">

    <h1 class="page-title">Cari Mobil</h1>

    <form method="GET" class="search-box" style="margin-bottom:30px;">
        <input type="text" name="keyword" placeholder="Cari merk, tipe, atau warna..." value="<?= htmlspecialchars($keyword) ?>">
        <button class="btn-primary">Cari</button>
        <?php if($keyword!=""): ?>
            <a href="search.php" class="btn-reset">Reset</a>
        <?php endif; ?>
    </form>

    <div class="car-grid">
        <?php while($car = $result->fetch_assoc()): ?>
        <div class="car-card">
            <img src="../../assets/images/cars/<?= $car['foto'] ?>">
            <div class="car-body">
                <h3><?= e($car['merk']) ?></h3>
                <p><?= e($car['tipe']) ?></p>
                <h4><?= rupiah($car['harga']) ?></h4>
                <a href="detail.php?id=<?= $car['id'] ?>" class="btn-primary">Detail</a>
            </div>
        </div>
        <?php endwhile; ?>
    </div>

</div>

<?php require_once "../../includes/footer.php"; ?>
