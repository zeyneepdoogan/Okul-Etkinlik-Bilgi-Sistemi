<?php
session_start();
include("baglanti.php");

$id = $_GET["id"];
$cek = mysqli_query($conn,"SELECT * FROM etkinlikler WHERE id=$id");
$row = mysqli_fetch_assoc($cek);
?>

<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<title>Etkinlik Detay</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<?php include("menu.php"); ?>

<div class="main">

<div class="header">
<h1><?php echo $row["etkinlik_adi"]; ?></h1>
<p>Etkinlik detay sayfası</p>
</div>

<div class="panel">

<img src="<?php echo $row['afis'] ? 'uploads/'.$row['afis'] : 'https://via.placeholder.com/800x300?text=Etkinlik+Afişi'; ?>" style="width:100%;max-height:350px;object-fit:cover;border-radius:20px;margin-bottom:20px;">

<h2><?php echo $row["etkinlik_adi"]; ?></h2>
<br>

<p><b>Tür:</b> <?php echo $row["etkinlik_turu"]; ?></p>
<p><b>Kategori:</b> <?php echo $row["kategori"]; ?></p>
<p><b>Açıklama:</b> <?php echo $row["aciklama"]; ?></p>
<p><b>Tarih:</b> <?php echo $row["etkinlik_tarihi"]; ?></p>
<p><b>Saat:</b> <?php echo $row["etkinlik_saati"]; ?></p>
<p><b>Süre:</b> <?php echo $row["sure"]; ?></p>
<p><b>Konum:</b> <?php echo $row["etkinlik_konumu"]; ?></p>
<p><b>Kontenjan:</b> <?php echo $row["katilimci_sayisi"]; ?> / <?php echo $row["kontenjan"]; ?></p>
<p><b>Durum:</b> <?php echo $row["durum"]; ?></p>
<p><b>Katılım Türü:</b> <?php echo $row["katilim_turu"]; ?></p>
<p><b>Sorumlu:</b> <?php echo $row["sorumlu"]; ?></p>
<p><b>İletişim:</b> <?php echo $row["iletisim"]; ?></p>
<p><b>Kulüp:</b> <?php echo $row["kulup"]; ?></p>
<p><b>Fakülte:</b> <?php echo $row["fakulte"]; ?></p>
<p><b>Puan:</b> <?php echo $row["puan"]; ?></p>

</div>

</div>
</body>
</html>