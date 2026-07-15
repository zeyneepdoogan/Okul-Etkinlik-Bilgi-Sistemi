<?php
include("baglanti.php");
?>

<!DOCTYPE html>
<html>
<head>
<title>Etkinlik Ara</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="sidebar">

<h2>Etkinlik Sistemi</h2>

<a href="dashboard.php">Ana Sayfa</a>
<a href="etkinlik_ekle.php">Etkinlik Ekle</a>
<a href="etkinlikler.php">Tüm Etkinlikler</a>

</div>

<div class="main">

<div class="form-box">

<h2>Etkinlik Ara</h2>

<form method="POST">

<select name="kategori">

<option>Konser</option>
<option>Konferans</option>
<option>Söyleşi</option>
<option>Seminer</option>
<option>Workshop</option>
<option>Tiyatro</option>
<option>Festival</option>
<option>Spor</option>

</select>

<button name="ara">Ara</button>

</form>

<?php

if(isset($_POST['ara'])){

$kategori = $_POST['kategori'];

$sql = "SELECT * FROM etkinlikler
WHERE etkinlik_turu='$kategori'";

$sonuc = mysqli_query($conn,$sql);

echo "

<table>

<tr>
<th>Tür</th>
<th>Ad</th>
<th>Tarih</th>
<th>Saat</th>
<th>Konum</th>
<th>Durum</th>
</tr>

";

while($row=mysqli_fetch_assoc($sonuc)){

echo "

<tr>

<td>".$row['etkinlik_turu']."</td>
<td>".$row['etkinlik_adi']."</td>
<td>".$row['etkinlik_tarihi']."</td>
<td>".$row['etkinlik_saati']."</td>
<td>".$row['etkinlik_konumu']."</td>
<td>".$row['durum']."</td>

</tr>

";
}

echo "</table>";
}

?>

</div>

</div>

</body>
</html>