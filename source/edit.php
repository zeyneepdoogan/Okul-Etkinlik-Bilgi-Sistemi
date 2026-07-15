<?php
session_start();
include("baglanti.php");

$id = $_GET["id"];

$cek = mysqli_query($conn, "SELECT * FROM etkinlikler WHERE id='$id'");
$row = mysqli_fetch_assoc($cek);

if(isset($_POST["guncelle"])){

    $one_cikan = isset($_POST["one_cikan"]) ? 1 : 0;

    $sql = "UPDATE etkinlikler SET
    etkinlik_adi='$_POST[etkinlik_adi]',
    etkinlik_turu='$_POST[etkinlik_turu]',
    kategori='$_POST[kategori]',
    aciklama='$_POST[aciklama]',
    etkinlik_tarihi='$_POST[etkinlik_tarihi]',
    etkinlik_saati='$_POST[etkinlik_saati]',
    sure='$_POST[sure]',
    etkinlik_konumu='$_POST[etkinlik_konumu]',
    kontenjan='$_POST[kontenjan]',
    katilimci_sayisi='$_POST[katilimci_sayisi]',
    durum='$_POST[durum]',
    katilim_turu='$_POST[katilim_turu]',
    sorumlu='$_POST[sorumlu]',
    iletisim='$_POST[iletisim]',
    fakulte='$_POST[fakulte]',
    one_cikan='$one_cikan'
    WHERE id='$id'";

    mysqli_query($conn, $sql);

    header("Location: etkinlikler.php");
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<title>Etkinlik Düzenle</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<?php include("menu.php"); ?>

<div class="main">

<div class="header">
<h1>Etkinlik Düzenle</h1>
<p>Seçilen etkinlik bilgilerini güncelle.</p>
</div>

<div class="panel">

<form method="POST">

<input name="etkinlik_adi" value="<?php echo $row['etkinlik_adi']; ?>">

<div class="grid-2">
<input name="etkinlik_turu" value="<?php echo $row['etkinlik_turu']; ?>">
<input name="kategori" value="<?php echo $row['kategori']; ?>">
</div>

<textarea name="aciklama"><?php echo $row['aciklama']; ?></textarea>

<div class="grid-3">
<input type="date" name="etkinlik_tarihi" value="<?php echo $row['etkinlik_tarihi']; ?>">
<input type="time" name="etkinlik_saati" value="<?php echo $row['etkinlik_saati']; ?>">
<input name="sure" value="<?php echo $row['sure']; ?>">
</div>

<input name="etkinlik_konumu" value="<?php echo $row['etkinlik_konumu']; ?>">

<div class="grid-2">
<input type="number" name="kontenjan" value="<?php echo $row['kontenjan']; ?>">
<input type="number" name="katilimci_sayisi" value="<?php echo $row['katilimci_sayisi']; ?>">
</div>

<div class="grid-2">
<input name="durum" value="<?php echo $row['durum']; ?>">
<input name="katilim_turu" value="<?php echo $row['katilim_turu']; ?>">
</div>

<div class="grid-2">
<input name="sorumlu" value="<?php echo $row['sorumlu']; ?>">
<input name="iletisim" value="<?php echo $row['iletisim']; ?>">
</div>

<input name="fakulte" value="<?php echo $row['fakulte']; ?>">

<label>
<input type="checkbox" name="one_cikan" style="width:auto;" <?php if($row["one_cikan"]==1) echo "checked"; ?>>
Öne çıkan etkinlik
</label>

<button name="guncelle">Güncelle</button>

</form>

</div>
</div>

</body>
</html>