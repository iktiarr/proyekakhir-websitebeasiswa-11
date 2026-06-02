<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "sistem_beasiswa_kompleks";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("<div style='color:red; font-family:sans-serif;'>Koneksi Database Gagal: " . mysqli_connect_error() . "</div>");
}