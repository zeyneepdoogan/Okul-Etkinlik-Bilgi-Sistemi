<?php
session_start();
include("baglanti.php");

$kullanici_id = $_SESSION["kullanici_id"];

$sql = "
SELECT e.*, k.katilim_tarihi
FROM katilimlar k
INNER JOIN etkinlikler e ON e.id = k.etkinlik_id
WHERE k.kullanici_id='$kullanici_id'
ORDER BY e.etkinlik_tarihi DESC
";

$sonuc = mysqli_query($conn,$sql);
?>

<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<title>Katıldıklarım</title>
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
<h1>Katıldığım Etkinlikler</h1>
<p>Katıldığın etkinlikleri buradan görebilirsin.</p>
</div>

<div class="panel">
<table>
<tr>
<th>Etkinlik</th>
<th>Tür</th>
<th>Tarih</th>
<th>Konum</th>
<th>Görüş</th>
</tr>

<?php while($row=mysqli_fetch_assoc($sonuc)){ ?>
<tr>
<td><?php echo $row["etkinlik_adi"]; ?></td>
<td><?php echo $row["etkinlik_turu"]; ?></td>
<td><?php echo $row["etkinlik_tarihi"]; ?></td>
<td><?php echo $row["etkinlik_konumu"]; ?></td>
<td>
<?php if($row["etkinlik_tarihi"] < date("Y-m-d")){ ?>
<a class="btn detail" href="gorus_yaz.php?id=<?php echo $row['id']; ?>">Görüş Yaz</a>
<?php }else{ ?>
Henüz etkinlik gerçekleşmedi
<?php } ?>
</td>
</tr>
<?php } ?>

</table>
</div>
</div>

</body>
</html>