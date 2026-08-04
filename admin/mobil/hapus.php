<?php

require_once "../../config/config.php";
require_once "../../config/database.php";
require_once "../../helpers/auth.php";

if(!isAdmin()){
    header("Location: ../../auth/login.php");
    exit;
}

$id = (int)$_GET['id'];

$stmt = $conn->prepare("SELECT foto FROM cars WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$data = $stmt->get_result()->fetch_assoc();

if($data && $data['foto']!="default.png"){
    $file = "../../assets/images/cars/".$data['foto'];
    if(file_exists($file)){
        unlink($file);
    }
}

$stmt2 = $conn->prepare("DELETE FROM cars WHERE id=?");
$stmt2->bind_param("i", $id);
$stmt2->execute();

header("Location: index.php");
exit;
