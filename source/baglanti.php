<?php
$conn = mysqli_connect("localhost", "root", "", "etkinlik_sistemi");
mysqli_set_charset($conn, "utf8mb4");

if (!$conn) {
    die("Veritabanı bağlantı hatası.");
}
?>