<?php

require_once "../../config/config.php";
require_once "../../config/database.php";
require_once "../../helpers/auth.php";

if (!isAdmin()) {
    header("Location: ../../auth/login.php");
    exit;
}

require_once "../../includes/header.php";
require_once "../../includes/sidebar.php";

?>

<div class="main-content">

    <div class="page-header">
        <h1>Tambah Mobil</h1>
    </div>

    <form action="../../process/mobil/create.php"
          method="POST"
          enctype="multipart/form-data"
          class="card-form">

        <div class="form-row">

            <div class="form-group">

                <label>Nomor Mesin</label>

                <input type="text"
                       name="nomor_mesin"
                       required>

            </div>

            <div class="form-group">

                <label>Merk</label>

                <input type="text"
                       name="merk"
                       required>

            </div>

        </div>

        <div class="form-row">

            <div class="form-group">

                <label>Tipe</label>

                <input type="text"
                       name="tipe"
                       required>

            </div>

            <div class="form-group">

                <label>Tahun</label>

                <input type="number"
                       name="tahun"
                       min="2000"
                       max="<?= date('Y')+1 ?>"
                       required>

            </div>

        </div>

        <div class="form-row">

            <div class="form-group">

                <label>Transmisi</label>

                <select name="transmisi">

                    <option>Manual</option>

                    <option>Automatic</option>

                </select>

            </div>

            <div class="form-group">

                <label>Kapasitas Kursi</label>

                <input type="number"
                       name="kapasitas_kursi">

            </div>

        </div>

        <div class="form-row">

            <div class="form-group">

                <label>Harga</label>

                <input type="number"
                       name="harga"
                       required>

            </div>

            <div class="form-group">

                <label>Warna</label>

                <input type="text"
                       name="warna">

            </div>

        </div>

        <div class="form-group">

            <label>Status</label>

            <select name="status">

                <option>Tersedia</option>

                <option>Terjual</option>

            </select>

        </div>

        <div class="form-group">

            <label>Deskripsi</label>

            <textarea
                name="deskripsi"
                rows="5"></textarea>

        </div>

        <div class="form-group">

            <label>Foto Mobil</label>

            <input type="file"
                   name="foto"
                   accept="image/*">

        </div>

        <button class="btn-primary">

            Simpan Mobil

        </button>

    </form>

</div>

<?php

require_once "../../includes/footer.php";

?>