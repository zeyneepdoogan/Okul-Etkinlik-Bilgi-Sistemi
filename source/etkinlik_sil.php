<?php
include("baglanti.php");

$id = $_GET["id"];
mysqli_query($conn,"DELETE FROM etkinlikler WHERE id=$id");

header("Location: etkinlikler.php");
?>