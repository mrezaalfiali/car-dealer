<?php

require_once "../../config/config.php";
require_once "../../config/database.php";
require_once "../../helpers/auth.php";
require_once "../../helpers/functions.php";

if(!isAdmin()){
    header("Location: ../../auth/login.php");
    exit;
}

$result = $conn->query("
    SELECT customers.*, COUNT(orders.id) as total_pesanan
    FROM customers
    LEFT JOIN orders ON orders.customer_id=customers.id
    GROUP BY customers.id
    ORDER BY total_pesanan DESC
");

require_once "../../includes/header.php";
require_once "../../includes/sidebar.php";
?>

<div class="main-content">

    <div class="page-header">
        <h1>Laporan Customer</h1>
    </div>

    <table class="table">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Username</th>
                <th>Email</th>
                <th>Total Pesanan</th>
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
            <td><?= $c['total_pesanan'] ?></td>
        </tr>
        <?php endwhile; ?>
        </tbody>
    </table>

</div>

<?php require_once "../../includes/footer.php"; ?>
