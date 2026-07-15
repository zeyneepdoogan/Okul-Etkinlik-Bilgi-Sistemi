<?php
session_start();
include("baglanti.php");

$toplam = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM etkinlikler"));
$konser = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM etkinlikler WHERE etkinlik_turu='Konser'"));
$konferans = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM etkinlikler WHERE etkinlik_turu='Konferans'"));
$festival = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM etkinlikler WHERE etkinlik_turu='Festival'"));
$spor = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM etkinlikler WHERE etkinlik_turu='Spor'"));
?>

<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<title>Raporlar</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<?php include("menu.php"); ?>

<div class="main">

<div class="header">
<h1>Raporlar ve İstatistikler</h1>
<p>Etkinlik sisteminin genel durumu</p>
</div>

<div class="cards">
<div class="card"><h1><?php echo $toplam; ?></h1><p>Toplam</p></div>
<div class="card"><h1><?php echo $konser; ?></h1><p>Konser</p></div>
<div class="card"><h1><?php echo $konferans; ?></h1><p>Konferans</p></div>
<div class="card"><h1><?php echo $festival; ?></h1><p>Festival</p></div>
</div>

<div class="panel">
<h2>Etkinlik Türü Dağılımı</h2><br>
<p>Konser: <?php echo $konser; ?></p>
<p>Konferans: <?php echo $konferans; ?></p>
<p>Festival: <?php echo $festival; ?></p>
<p>Spor: <?php echo $spor; ?></p>
</div>

</div>

</body>
</html>