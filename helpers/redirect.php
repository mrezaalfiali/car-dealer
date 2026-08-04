<?php

require_once "auth.php";

if(!isLogin()){

    header("Location: ../auth/login.php");

    exit;

}