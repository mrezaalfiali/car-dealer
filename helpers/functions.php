<?php

function e($string)
{
    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}

function rupiah($angka)
{
    return "Rp " . number_format($angka, 0, ',', '.');
}

function redirect($url)
{
    header("Location: ".$url);
    exit;
}