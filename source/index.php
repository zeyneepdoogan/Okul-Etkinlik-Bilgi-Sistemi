<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Etkinlik Bilgi Sistemi</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="login-body">

<div class="login-card">
    <div class="login-photo">
      
        <img src="download.png" alt="Logo">
    </div>

    <h1>Okul Etkinlik Bilgi Sistemi</h1>
    <p>Yönetim paneline giriş yap</p>

    <form action="login.php" method="POST">
        <input type="text" name="kullanici_adi" placeholder="Kullanıcı Adı" required>
        <input type="password" name="sifre" placeholder="Şifre" required>
        <button type="submit">Giriş Yap</button>
    </form>
</div>

</body>
</html>