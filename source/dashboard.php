<?php
session_start();
include("baglanti.php");

if(!isset($_SESSION["kullanici"])){
    header("Location:index.php");
}

$toplam = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM etkinlikler"));
$aktif = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM etkinlikler WHERE durum='Aktif'"));
$yaklasan = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM etkinlikler WHERE durum='Yaklaşıyor'"));
$one_cikan = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM etkinlikler WHERE one_cikan=1"));
$toplam_katilimci = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM katilimlar"));

$etkinlikler = mysqli_query($conn,"SELECT * FROM etkinlikler ORDER BY etkinlik_tarihi ASC LIMIT 5");
$onecikanlar = mysqli_query($conn,"SELECT * FROM etkinlikler WHERE one_cikan=1 LIMIT 3");
?>

<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<title>Dashboard</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<?php include("menu.php"); ?>

<div class="main">

<div class="header">
    <h1>Hoş geldin, <?php echo $_SESSION["kullanici"]; ?></h1>
    <p>Okul Etkinlik Bilgi Sistemi Yönetim Paneli</p>
</div>

<div class="cards">
    <div class="card">
        <h1><?php echo $toplam; ?></h1>
        <p>Toplam Etkinlik</p>
    </div>

    <div class="card">
        <h1><?php echo $aktif; ?></h1>
        <p>Aktif Etkinlik</p>
    </div>

    <div class="card">
        <h1><?php echo $yaklasan; ?></h1>
        <p>Yaklaşan Etkinlik</p>
    </div>

    <div class="card">
        <h1><?php echo $toplam_katilimci; ?></h1>
        <p>Toplam Katılım</p>
    </div>
</div>

<div class="panel">
<h2>Öne Çıkan Etkinlikler</h2><br>

<div class="event-cards">
<?php while($row=mysqli_fetch_assoc($onecikanlar)){ ?>
    <div class="event-card">
        <img src="<?php echo $row['afis'] ? 'uploads/'.$row['afis'] : 'https://via.placeholder.com/400x200?text=Etkinlik+Afişi'; ?>">
        <div class="event-card-content">
            <h3><?php echo $row["etkinlik_adi"]; ?></h3>
            <p><?php echo $row["etkinlik_tarihi"]; ?> - <?php echo $row["etkinlik_saati"]; ?></p>
            <p><?php echo $row["etkinlik_konumu"]; ?></p>
        </div>
    </div>
<?php } ?>
</div>
</div>

<div class="panel">
<h2>Yaklaşan Etkinlik Listesi</h2><br>

<table>
<tr>
    <th>Ad</th>
    <th>Tür</th>
    <th>Tarih</th>
    <th>Saat</th>
    <th>Konum</th>
    <th>Katılımcı</th>
    <th>Durum</th>
</tr>

<?php 
$etkinlikler = mysqli_query($conn,"
SELECT e.*,
(SELECT COUNT(*) FROM katilimlar k WHERE k.etkinlik_id = e.id) AS gercek_katilimci
FROM etkinlikler e
ORDER BY e.etkinlik_tarihi ASC
LIMIT 5
");

while($row=mysqli_fetch_assoc($etkinlikler)){ 
?>
<tr>
    <td><?php echo $row["etkinlik_adi"]; ?></td>
    <td><?php echo $row["etkinlik_turu"]; ?></td>
    <td><?php echo $row["etkinlik_tarihi"]; ?></td>
    <td><?php echo $row["etkinlik_saati"]; ?></td>
    <td><?php echo $row["etkinlik_konumu"]; ?></td>
    <td><?php echo $row["gercek_katilimci"]; ?> / <?php echo $row["kontenjan"]; ?></td>
   <td>

<?php

$bugun = date("Y-m-d");

if($row["etkinlik_tarihi"] < $bugun){

    echo '<span class="badge tamamlandi">Geçmiş</span>';

}
elseif($row["etkinlik_tarihi"] == $bugun){

    echo '<span class="badge aktif">Bugün</span>';

}
else{

    echo '<span class="badge aktif">'.$row["durum"].'</span>';

}

?>

</td>
<?php } ?>

</table>
</div>

</div>
</body>
</html>