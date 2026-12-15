<?php

$host = "127.0.0.1";
$user = "root";
$pass = "";
$db   = "db_lab_karet_pn7";
$port = 3306;

$conn = mysqli_connect("localhost", "root", "", "db_lab_karet_pn7", 3306);

if (!$conn) {
    die("Koneksi Gagal: " . mysqli_connect_error());
}

function isLoggedIn() {
    return isset($_SESSION['user_id']) && isset($_SESSION['username']);
}

function requireLogin() {
    if (!isLoggedIn()) {
        header("Location: login.php");
        exit();
    }
}