<?php

require_once "../../config/database.php";
require_once "upload.php";

$id=$_POST['id'];

$foto=$_POST['foto_lama'];

if($_FILES['foto']['error']!=4){

    if($foto!="default.png"){

        unlink("../../assets/images/cars/".$foto);

    }

    $foto=uploadFoto();

}

$stmt=$conn->prepare("

UPDATE cars SET

nomor_mesin=?,
merk=?,
tipe=?,
tahun=?,
transmisi=?,
kapasitas_kursi=?,
harga=?,
warna=?,
foto=?,
deskripsi=?,
status=?

WHERE id=?

");

$stmt->bind_param(

"sssssisssssi",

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
$_POST['status'],
$id

);

$stmt->execute();

header("Location: ../../admin/mobil/index.php");