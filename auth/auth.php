<?php

require_once __DIR__ . "/../config/session.php";

function isLogin(){

    return isset($_SESSION['user']);

}

function isAdmin(){

    return isset($_SESSION['user']) &&
           $_SESSION['user']['role']=="admin";

}

function user(){

    return $_SESSION['user'] ?? null;

}