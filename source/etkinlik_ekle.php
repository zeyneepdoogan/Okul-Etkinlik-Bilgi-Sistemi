<?php
session_start();
include("baglanti.php");

if(isset($_POST["ekle"])){

    $afis = "";

    if(!empty($_FILES["afis"]["name"])){
        $afis = time() . "_" . $_FILES["afis"]["name"];
        move_uploaded_file($_FILES["afis"]["tmp_name"], "uploads/" . $afis);
    }

    $one_cikan = isset($_POST["one_cikan"]) ? 1 : 0;

    $sql = "INSERT INTO etkinlikler 
    (etkinlik_adi, etkinlik_turu, kategori, aciklama, etkinlik_tarihi, etkinlik_saati, sure, etkinlik_konumu, kontenjan, katilimci_sayisi, durum, katilim_turu, sorumlu, iletisim, fakulte, one_cikan, afis)
    VALUES
    (
    '$_POST[etkinlik_adi]',
    '$_POST[etkinlik_turu]',
    '$_POST[kategori]',
    '$_POST[aciklama]',
    '$_POST[etkinlik_tarihi]',
    '$_POST[etkinlik_saati]',
    '$_POST[sure]',
    '$_POST[etkinlik_konumu]',
    '$_POST[kontenjan]',
    '$_POST[katilimci_sayisi]',
    '$_POST[durum]',
    '$_POST[katilim_turu]',
    '$_POST[sorumlu]',
    '$_POST[iletisim]',
    '$_POST[fakulte]',
    '$one_cikan',
    '$afis'
    )";

    mysqli_query($conn,$sql);
    header("Location: etkinlikler.php");
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<title>Etkinlik Ekle</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<?php include("menu.php"); ?>

<div class="main">
<div class="header">
<h1>Yeni Etkinlik Ekle</h1>
<p>Etkinlik bilgilerini doldur.</p>
</div>

<div class="panel">
<form method="POST" enctype="multipart/form-data">

<div class="grid-2">
<input name="etkinlik_adi" placeholder="Etkinlik Adı" required>

<select name="etkinlik_turu">
<option>Konser</option>
<option>Konferans</option>
<option>Söyleşi</option>
<option>Seminer</option>
<option>Workshop</option>
<option>Tiyatro</option>
<option>Festival</option>
<option>Spor</option>
<option>Sinema</option>
<option>Panel</option>
<option>Gösteri</option>
</select>
</div>

<div class="grid-2">
<select name="kategori">
<option>Sosyal</option>
<option>Akademik</option>
<option>Teknoloji</option>
<option>Sanat</option>
<option>Spor</option>
<option>Kariyer</option>
<option>Sağlık</option>
<option>Kültür</option>
<option>Kişisel Gelişim</option>
</select>

<select name="katilim_turu">
<option>Ücretsiz</option>
<option>Ücretli</option>
<option>Davetiyeli</option>
</select>
</div>

<textarea name="aciklama" placeholder="Etkinlik Açıklaması"></textarea>

<div class="grid-3">
<input type="date" name="etkinlik_tarihi">
<input type="time" name="etkinlik_saati">
<input name="sure" placeholder="Süre">
</div>

<input name="etkinlik_konumu" placeholder="Konum">

<div class="grid-2">
<input type="number" name="kontenjan" placeholder="Kontenjan">
<input type="number" name="katilimci_sayisi" placeholder="Katılımcı Sayısı">
</div>

<div class="grid-2">
<select name="durum">
<option>Aktif</option>
<option>Yaklaşıyor</option>
<option>Tamamlandı</option>
<option>İptal Edildi</option>
</select>

<input name="sorumlu" placeholder="Etkinlik Sorumlusu">
</div>

<div class="grid-2">
<input name="iletisim" placeholder="İletişim">
<input name="fakulte" placeholder="Fakülte">
</div>

<label>Afiş Yükle</label>
<input type="file" name="afis">

<label>
<input type="checkbox" name="one_cikan" style="width:auto;"> Öne çıkan etkinlik olsun
</label>

<button name="ekle">Etkinliği Kaydet</button>

</form>
</div>
</div>

</body>
</html>