<?php
$host = "localhost";
$user ="root"; //user bawaan XAMPP
$pass = "";  //password bawaan XAMPP
$db = "db_praktikum_php";

$koneksi = mysqli_connect("localhost", "root", "", "db_praktikum_php");

if (!$koneksi) {
    die ("koneksi gagal: ". mysqli_connect_error());
}
?>