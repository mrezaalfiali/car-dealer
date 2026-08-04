<?php

require_once "../../config/database.php";

$id=(int)$_GET['id'];

$stmt=$conn->prepare("SELECT foto FROM cars WHERE id=?");

$stmt->bind_param("i",$id);

$stmt->execute();

$data=$stmt->get_result()->fetch_assoc();

if($data){

    if($data['foto']!="default.png"){

        $file="../../assets/images/cars/".$data['foto'];

        if(file_exists($file)){

            unlink($file);

        }

    }

}

$stmt=$conn->prepare("DELETE FROM cars WHERE id=?");

$stmt->bind_param("i",$id);

$stmt->execute();

header("Location: ../../admin/mobil/index.php");