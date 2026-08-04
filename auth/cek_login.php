<?php

require_once "../helpers/auth.php";

if(!isLogin()){

    header("Location: ../auth/login.php");
    exit;

}
