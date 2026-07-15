<?php
session_start();
include("baglanti.php");

$where = "WHERE 1=1";

if(isset($_GET["durum"]) && $_GET["durum"] != ""){
    $durum = $_GET["durum"];
    $where .= " AND e.durum='$durum'";
}

if(isset($_GET["ara"]) && $_GET["ara"] != ""){
    $ara = $_GET["ara"];
    $where .= " AND (e.etkinlik_adi LIKE '%$ara%' OR e.etkinlik_turu LIKE '%$ara%' OR e.kategori LIKE '%$ara%')";
}

if(isset($_GET["kategori"]) && $_GET["kategori"]!=""){
    $kategori = $_GET["kategori"];
    $where .= " AND e.kategori='$kategori'";
}

if(isset($_GET["tur"]) && $_GET["tur"]!=""){
    $tur = $_GET["tur"];
    $where .= " AND e.etkinlik_turu='$tur'";
}

$sql = "
SELECT e.*, 
(SELECT COUNT(*) FROM katilimlar k WHERE k.etkinlik_id = e.id) AS gercek_katilimci
FROM etkinlikler e
$where
ORDER BY e.etkinlik_tarihi ASC
";

$sonuc = mysqli_query($conn,$sql);
?>

<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<title>Tüm Etkinlikler</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<?php include("menu.php"); ?>

<div class="main">

<div class="header">
<h1>Tüm Etkinlikler</h1>
<p>Etkinlikleri ara, filtrele, düzenle veya sil.</p>
</div>

<div class="panel">
<form method="GET">
<div class="grid-3">
<input name="ara" placeholder="Etkinlik adı, tür veya kategori ara">

<select name="tur">
<option value="">Tüm Türler</option>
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

<select name="kategori">
<option value="">Tüm Kategoriler</option>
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
</div>

<button type="submit">Filtrele / Ara</button>
</form>
</div>

<div class="panel">
<table>
<tr>
<th>ID</th>
<th>Ad</th>
<th>Tür</th>
<th>Kategori</th>
<th>Tarih</th>
<th>Saat</th>
<th>Katılımcı</th>
<th>Durum</th>
<th>İşlem</th>
</tr>

<?php while($row=mysqli_fetch_assoc($sonuc)){ 

$oran = 0;
if($row["kontenjan"] > 0){
    $oran = ($row["gercek_katilimci"] / $row["kontenjan"]) * 100;
}
if($oran > 100){
    $oran = 100;
}
?>

<tr>
<td><?php echo $row["id"]; ?></td>
<td><?php echo $row["etkinlik_adi"]; ?></td>
<td><?php echo $row["etkinlik_turu"]; ?></td>
<td><?php echo $row["kategori"]; ?></td>
<td><?php echo $row["etkinlik_tarihi"]; ?></td>
<td><?php echo $row["etkinlik_saati"]; ?></td>

<td>
<?php echo $row["gercek_katilimci"]; ?> / <?php echo $row["kontenjan"]; ?>
<div class="progress">
<div style="width:<?php echo $oran; ?>%"></div>
</div>
</td>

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

<td>
<a class="btn detail" href="etkinlik_detay.php?id=<?php echo $row['id']; ?>">Detay</a>
<a class="btn edit" href="edit.php?id=<?php echo $row['id']; ?>">Düzenle</a>
<a class="btn delete" onclick="return confirm('Silmek istiyor musun?')" href="etkinlik_sil.php?id=<?php echo $row['id']; ?>">Sil</a>
</td>
</tr>

<?php } ?>

</table>
</div>

</div>
</body>
</html>