<?php

require_once "../../config/database.php";

$nama=$_POST['nama'];

$username=$_POST['username'];

$email=$_POST['email'];

$password=password_hash($_POST['password'],PASSWORD_DEFAULT);

$stmt=$conn->prepare("

INSERT INTO customers

(

username,

password,

nama,

email

)

VALUES

(

?,

?,

?,

?

)

");

$stmt->bind_param(

"ssss",

$username,

$password,

$nama,

$email

);

$stmt->execute();

header("Location: ../../auth/login.php");