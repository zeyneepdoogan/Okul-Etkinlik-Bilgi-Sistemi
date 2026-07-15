<?php
include("baglanti.php");

$id = $_GET['id'];

$cek = mysqli_query($conn,"SELECT * FROM etkinlikler WHERE id=$id");

$row = mysqli_fetch_assoc($cek);

if(isset($_POST['guncelle'])){

$tur = $_POST['tur'];
$ad = $_POST['ad'];
$tarih = $_POST['tarih'];
$saat = $_POST['saat'];
$konum = $_POST['konum'];
$kontenjan = $_POST['kontenjan'];
$durum = $_POST['durum'];

$sql = "UPDATE etkinlikler SET

etkinlik_turu='$tur',
etkinlik_adi='$ad',
etkinlik_tarihi='$tarih',
etkinlik_saati='$saat',
etkinlik_konumu='$konum',
kontenjan='$kontenjan',
durum='$durum'

WHERE id=$id";

mysqli_query($conn,$sql);

header("Location:etkinlikler.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Etkinlik Güncelle</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="sidebar">

<h2>Etkinlik Sistemi</h2>

<a href="dashboard.php">Ana Sayfa</a>

</div>

<div class="main">

<div class="form-box">

<h2>Etkinlik Güncelle</h2>

<form method="POST">

<input type="text" name="tur"
value="<?php echo $row['etkinlik_turu']; ?>">

<input type="text" name="ad"
value="<?php echo $row['etkinlik_adi']; ?>">

<input type="date" name="tarih"
value="<?php echo $row['etkinlik_tarihi']; ?>">

<input type="time" name="saat"
value="<?php echo $row['etkinlik_saati']; ?>">

<input type="text" name="konum"
value="<?php echo $row['etkinlik_konumu']; ?>">

<input type="number" name="kontenjan"
value="<?php echo $row['kontenjan']; ?>">

<select name="durum">

<option>Aktif</option>
<option>Yaklaşıyor</option>
<option>Tamamlandı</option>

</select>

<button name="guncelle">Güncelle</button>

</form>

</div>

</div>

</body>
</html>