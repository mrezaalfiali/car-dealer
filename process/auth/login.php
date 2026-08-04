<?php

require_once "../../config/database.php";
require_once "../../helpers/auth.php";

$username=trim($_POST['username']);
$password=$_POST['password'];
$role=$_POST['role'];

if($role=="admin"){

$sql="SELECT * FROM admins WHERE username=?";

}else{

$sql="SELECT * FROM customers WHERE username=?";

}

$stmt=$conn->prepare($sql);

$stmt->bind_param("s",$username);

$stmt->execute();

$result=$stmt->get_result();

if($result->num_rows==0){

header("Location: ../../auth/login.php");

exit;

}

$data=$result->fetch_assoc();

if(password_verify($password,$data['password'])){

login([

'id'=>$data['id'],

'username'=>$data['username'],

'nama'=>$data['nama'] ?? 'Administrator',

'role'=>$role

]);

if($role=="admin"){

header("Location: ../../admin/dashboard.php");

}else{

header("Location: ../../user/dashboard.php");

}

exit;

}

header("Location: ../../auth/login.php");