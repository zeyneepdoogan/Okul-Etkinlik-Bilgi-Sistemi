<?php
session_start();
include("baglanti.php");

$kullanici_adi = $_POST["kullanici_adi"];
$sifre = $_POST["sifre"];

$sql = "SELECT * FROM kullanicilar 
WHERE kullanici_adi='$kullanici_adi' AND sifre='$sifre'";

$sonuc = mysqli_query($conn, $sql);

if(mysqli_num_rows($sonuc) > 0){

    $user = mysqli_fetch_assoc($sonuc);

    $_SESSION["kullanici"] = $user["kullanici_adi"];
    $_SESSION["kullanici_id"] = $user["id"];
    $_SESSION["yetki"] = $user["yetki"];

    if($user["yetki"] == "admin"){
        header("Location: dashboard.php");
    }else{
        header("Location: ogrenci_panel.php");
    }

}else{
    echo "<script>alert('Kullanıcı adı veya şifre hatalı'); window.location='index.php';</script>";
}
?>