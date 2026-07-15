<?php
session_start();
include("baglanti.php");

$sql = "
SELECT 
g.id,
g.gorus,
g.puan,
g.tarih,
k.kullanici_adi,
e.etkinlik_adi,
e.etkinlik_turu,
e.etkinlik_tarihi
FROM gorusler g
INNER JOIN kullanicilar k ON g.kullanici_id = k.id
INNER JOIN etkinlikler e ON g.etkinlik_id = e.id
ORDER BY g.tarih DESC
";

$sonuc = mysqli_query($conn,$sql);
?>

<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<title>Katılımcı Görüşleri</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<?php include("menu.php"); ?>

<div class="main">

<div class="header">
<h1>Katılımcı Görüşleri</h1>
<p>Öğrencilerin katıldıkları etkinlikler hakkında yazdığı yorumlar.</p>
</div>

<div class="panel">

<table>
<tr>
<th>ID</th>
<th>Öğrenci</th>
<th>Etkinlik</th>
<th>Tür</th>
<th>Etkinlik Tarihi</th>
<th>Puan</th>
<th>Görüş</th>
<th>Yorum Tarihi</th>
</tr>

<?php while($row = mysqli_fetch_assoc($sonuc)){ ?>
<tr>
<td><?php echo $row["id"]; ?></td>
<td><?php echo $row["kullanici_adi"]; ?></td>
<td><?php echo $row["etkinlik_adi"]; ?></td>
<td><?php echo $row["etkinlik_turu"]; ?></td>
<td><?php echo $row["etkinlik_tarihi"]; ?></td>
<td><?php echo $row["puan"]; ?>/5</td>
<td><?php echo $row["gorus"]; ?></td>
<td><?php echo $row["tarih"]; ?></td>
</tr>
<?php } ?>

</table>

</div>

</div>

</body>
</html>