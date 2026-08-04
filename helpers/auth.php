<?php

require_once __DIR__.'/../config/session.php';

function login($user)
{
    $_SESSION['user']=$user;
}

function logout()
{
    session_destroy();
}

function user()
{
    return $_SESSION['user'] ?? null;
}

function isLogin()
{
    return isset($_SESSION['user']);
}

function isAdmin()
{
    return isLogin() && $_SESSION['user']['role']=="admin";
}

function isCustomer()
{
    return isLogin() && $_SESSION['user']['role']=="customer";
}