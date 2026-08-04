<?php

function uploadFoto()
{

    if ($_FILES['foto']['error'] == 4) {
        return "default.png";
    }

    $namaFile = $_FILES['foto']['name'];
    $tmp = $_FILES['foto']['tmp_name'];

    $ext = strtolower(pathinfo($namaFile, PATHINFO_EXTENSION));

    $allowed = ['jpg','jpeg','png','webp'];

    if (!in_array($ext, $allowed)) {

        die("Format gambar tidak didukung.");

    }

    $namaBaru = uniqid().".".$ext;

    move_uploaded_file(

        $tmp,

        "../../assets/images/cars/".$namaBaru

    );

    return $namaBaru;

}