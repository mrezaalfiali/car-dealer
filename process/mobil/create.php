<?php

require_once "../../config/database.php";

require_once "upload.php";

$foto = uploadFoto();

$stmt = $conn->prepare("

INSERT INTO cars

(

nomor_mesin,

merk,

tipe,

tahun,

transmisi,

kapasitas_kursi,

harga,

warna,

foto,

deskripsi,

status

)

VALUES

(

?,

?,

?,

?,

?,

?,

?,

?,

?,

?,

?

)

");

$stmt->bind_param(

"sssssisssss",

$_POST['nomor_mesin'],

$_POST['merk'],

$_POST['tipe'],

$_POST['tahun'],

$_POST['transmisi'],

$_POST['kapasitas_kursi'],

$_POST['harga'],

$_POST['warna'],

$foto,

$_POST['deskripsi'],

$_POST['status']

);

$stmt->execute();

header("Location: ../../admin/mobil/index.php");