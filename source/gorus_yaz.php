<?php
session_start();
include("baglanti.php");

$kullanici_id = $_SESSION["kullanici_id"];
$etkinlik_id = $_GET["id"];

$etkinlik_sorgu = mysqli_query($conn,"SELECT * FROM etkinlikler WHERE id='$etkinlik_id'");
$etkinlik = mysqli_fetch_assoc($etkinlik_sorgu);

if(isset($_POST["gonder"])){

    mysqli_query($conn,"
    INSERT INTO gorusler (kullanici_id, etkinlik_id, gorus, puan)
    VALUES ('$kullanici_id','$etkinlik_id','$_POST[gorus]','$_POST[puan]')
    ");

    header("Location: katildiklarim.php");
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<title>Görüş Yaz</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="sidebar">
<h2>Öğrenci Paneli</h2>
<a href="ogrenci_panel.php">Tüm Etkinlikler</a>
<a href="katildiklarim.php">Katıldıklarım</a>
<a href="logout.php">Çıkış Yap</a>
</div>

<div class="main">
<div class="header">
<h1><?php echo $etkinlik["etkinlik_adi"]; ?></h1>
<p>Katıldığın etkinlik hakkında görüş yaz.</p>
</div>

<div class="panel">
<form method="POST">

<select name="puan">
<option value="5">5 - Çok iyi</option>
<option value="4">4 - İyi</option>
<option value="3">3 - Orta</option>
<option value="2">2 - Kötü</option>
<option value="1">1 - Çok kötü</option>
</select>

<textarea name="gorus" placeholder="Etkinlik hakkındaki görüşünü yaz"></textarea>

<button name="gonder">Görüş Gönder</button>

</form>
</div>
</div>

</body>
</html>