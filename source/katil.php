<?php
session_start();
include("baglanti.php");

if(!isset($_SESSION["kullanici_id"])){
    header("Location:index.php");
}

$kullanici_id = $_SESSION["kullanici_id"];
$etkinlik_id = $_GET["id"];

$kontrol = mysqli_query($conn,"
SELECT * FROM katilimlar 
WHERE kullanici_id='$kullanici_id' AND etkinlik_id='$etkinlik_id'
");

if(mysqli_num_rows($kontrol) == 0){

    $kontenjan_sorgu = mysqli_query($conn,"
    SELECT kontenjan FROM etkinlikler WHERE id='$etkinlik_id'
    ");
    $etkinlik = mysqli_fetch_assoc($kontenjan_sorgu);

    $katilim_sayisi = mysqli_num_rows(mysqli_query($conn,"
    SELECT * FROM katilimlar WHERE etkinlik_id='$etkinlik_id'
    "));

    if($katilim_sayisi < $etkinlik["kontenjan"]){
        mysqli_query($conn,"
        INSERT INTO katilimlar (kullanici_id, etkinlik_id)
        VALUES ('$kullanici_id','$etkinlik_id')
        ");
    }
}

header("Location: ogrenci_panel.php");
?>