<?php
session_start();
include("baglanti.php");

if(!isset($_SESSION["kullanici_id"])){
    header("Location:index.php");
}

$kullanici_id = $_SESSION["kullanici_id"];

$sql = "
SELECT e.*,
(SELECT COUNT(*) FROM katilimlar k WHERE k.etkinlik_id=e.id) AS katilimci_sayisi_gercek,
(SELECT COUNT(*) FROM katilimlar k WHERE k.etkinlik_id=e.id AND k.kullanici_id='$kullanici_id') AS katildi_mi
FROM etkinlikler e
ORDER BY e.etkinlik_tarihi ASC
";

$sonuc = mysqli_query($conn,$sql);
?>

<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<title>Öğrenci Paneli</title>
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
<h1>Hoş geldin, <?php echo $_SESSION["kullanici"]; ?></h1>
<p>Etkinliklere katılabilir ve geçmiş etkinlikler hakkında görüş yazabilirsin.</p>
</div>

<div class="panel">
<table>
<tr>
<th>Etkinlik</th>
<th>Tür</th>
<th>Tarih</th>
<th>Saat</th>
<th>Konum</th>
<th>Kontenjan</th>
<th>İşlem</th>
</tr>

<?php while($row=mysqli_fetch_assoc($sonuc)){ ?>
<tr>
<td><?php echo $row["etkinlik_adi"]; ?></td>
<td><?php echo $row["etkinlik_turu"]; ?></td>
<td><?php echo $row["etkinlik_tarihi"]; ?></td>
<td><?php echo $row["etkinlik_saati"]; ?></td>
<td><?php echo $row["etkinlik_konumu"]; ?></td>
<td><?php echo $row["katilimci_sayisi_gercek"]; ?> / <?php echo $row["kontenjan"]; ?></td>
<td>

<?php if($row["katildi_mi"] > 0){ ?>
<span class="btn detail">Katıldın</span>
<?php }else{ ?>
<a class="btn edit" href="katil.php?id=<?php echo $row['id']; ?>">Katıl</a>
<?php } ?>

<?php if($row["etkinlik_tarihi"] < date("Y-m-d") && $row["katildi_mi"] > 0){ ?>
<a class="btn detail" href="gorus_yaz.php?id=<?php echo $row['id']; ?>">Görüş Yaz</a>
<?php } ?>

</td>
</tr>
<?php } ?>

</table>
</div>
</div>

</body>
</html>