<?php

require_once "../../config/config.php";
require_once "../../config/database.php";
require_once "../../helpers/auth.php";

if (!isAdmin()) {
    header("Location: ../../auth/login.php");
    exit;
}

$keyword = "";

if(isset($_GET['keyword']) && $_GET['keyword'] != ""){

    $keyword = trim($_GET['keyword']);

    $search = "%".$keyword."%";

    $stmt = $conn->prepare("
        SELECT *
        FROM cars
        WHERE
            merk LIKE ?
            OR tipe LIKE ?
            OR nomor_mesin LIKE ?
        ORDER BY id DESC
    ");

    $stmt->bind_param("sss",$search,$search,$search);

    $stmt->execute();

    $result = $stmt->get_result();

}else{

    $result = $conn->query("
        SELECT *
        FROM cars
        ORDER BY id DESC
    ");

}

require_once "../../includes/header.php";
require_once "../../includes/sidebar.php";
?>

<div class="main-content">

    <div class="page-header">

        <h1>Data Mobil</h1>

        <a href="tambah.php" class="btn-primary">
            + Tambah Mobil
        </a>

    </div>

<form method="GET" class="search-box">

    <input
        type="text"
        name="keyword"
        placeholder="Cari merk, tipe, atau nomor mesin..."
        value="<?= htmlspecialchars($keyword) ?>"
    >

    <button class="btn-primary">

        Cari

    </button>

    <?php if($keyword!=""): ?>

        <a href="index.php" class="btn-reset">

            Reset

        </a>

    <?php endif; ?>

</form>

    <table class="table">

        <thead>

            <tr>

                <th>No</th>

                <th>Foto</th>

                <th>Merk</th>

                <th>Tipe</th>

                <th>Tahun</th>

                <th>Harga</th>

                <th>Status</th>

                <th>Aksi</th>

            </tr>

        </thead>

        <tbody>

        <?php

        $no=1;

        while($mobil=$result->fetch_assoc()):

        ?>

        <tr>

            <td><?= $no++ ?></td>

            <td>

                <img
                    src="../../assets/images/cars/<?= $mobil['foto'] ?>"
                    width="90">

            </td>

            <td><?= $mobil['merk'] ?></td>

            <td><?= $mobil['tipe'] ?></td>

            <td><?= $mobil['tahun'] ?></td>

            <td><?= rupiah($mobil['harga']) ?></td>

            <td>

                <span class="badge">

                    <?= $mobil['status'] ?>

                </span>

            </td>

            <td>

                <a href="edit.php?id=<?= $mobil['id'] ?>">Edit</a>

                |

                <a
                    onclick="return confirm('Hapus mobil?')"
                    href="../../process/mobil/delete.php?id=<?= $mobil['id'] ?>">
                    Hapus
                </a>

            </td>

        </tr>

        <?php endwhile; ?>

        </tbody>

    </table>

</div>

<?php require_once "../../includes/footer.php"; ?>