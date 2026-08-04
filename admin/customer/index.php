<?php

require_once "../../config/config.php";
require_once "../../config/database.php";
require_once "../../helpers/auth.php";
require_once "../../helpers/functions.php";

if(!isAdmin()){
    header("Location: ../../auth/login.php");
    exit;
}

$keyword = "";

if(isset($_GET['keyword']) && $_GET['keyword'] != ""){

    $keyword = trim($_GET['keyword']);
    $search = "%".$keyword."%";

    $stmt = $conn->prepare("
        SELECT * FROM customers
        WHERE nama LIKE ? OR username LIKE ? OR email LIKE ?
        ORDER BY id DESC
    ");
    $stmt->bind_param("sss", $search, $search, $search);
    $stmt->execute();
    $result = $stmt->get_result();

}else{

    $result = $conn->query("SELECT * FROM customers ORDER BY id DESC");

}

require_once "../../includes/header.php";
require_once "../../includes/sidebar.php";
?>

<div class="main-content">

    <div class="page-header">
        <h1>Data Customer</h1>
    </div>

    <form method="GET" class="search-box">
        <input type="text" name="keyword" placeholder="Cari nama, username, atau email..." value="<?= htmlspecialchars($keyword) ?>">
        <button class="btn-primary">Cari</button>
        <?php if($keyword!=""): ?>
            <a href="index.php" class="btn-reset">Reset</a>
        <?php endif; ?>
    </form>

    <table class="table">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Username</th>
                <th>Email</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
        <?php
        $no=1;
        while($c=$result->fetch_assoc()):
        ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= e($c['nama']) ?></td>
            <td><?= e($c['username']) ?></td>
            <td><?= e($c['email']) ?></td>
            <td>
                <a href="detail.php?id=<?= $c['id'] ?>">Detail</a>
                |
                <a onclick="return confirm('Hapus customer ini?')" href="hapus.php?id=<?= $c['id'] ?>">Hapus</a>
            </td>
        </tr>
        <?php endwhile; ?>
        </tbody>
    </table>

</div>

<?php require_once "../../includes/footer.php"; ?>
