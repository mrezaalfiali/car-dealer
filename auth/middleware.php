<?php

require_once __DIR__.'/../helpers/auth.php';

if(!isLogin()){

    header("Location: login.php");

    exit;

}