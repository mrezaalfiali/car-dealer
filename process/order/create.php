<?php

require_once "../../config/database.php";
require_once "../../helpers/auth.php";

$user=user();

$stmt=$conn->prepare("

INSERT INTO orders(

customer_id,

car_id,

payment_method,

dp,

interest,

tenor

)

VALUES

(

?,

?,

?,

?,

?,

?

)

");

$stmt->bind_param(

"iisddi",

$user['id'],

$_POST['car_id'],

$_POST['payment_method'],

$_POST['dp'],

$_POST['interest'],

$_POST['tenor']

);

$stmt->execute();

header("Location: ../../user/orders/history.php");