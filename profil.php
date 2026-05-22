<?php
include 'baglan.php';

if (!isset($_SESSION['kullanici_id'])) {
    header("Location: giris.php");
    exit();
}

$kullanici_id = $_SESSION['kullanici_id'];


$sql = "SELECT * FROM kullanicilar WHERE id = ?";
$stmt = mysqli_prepare($baglanti, $sql);
mysqli_stmt_bind_param($stmt, "i", $kullanici_id);
mysqli_stmt_execute($stmt);
$kullanici = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Profilim | Patizi</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>
    <header class="site-basligi">
        <div class="menu nav">
            <a class="logo" href="index.php">
                <span class="logo-isareti"><img src="logo.jpg" alt="logo"></span><span>Patizi</span>
            </a>
            <nav class="linkler">
                <a href="sahiplendirme.php">İlanlar</a>
                <a href="cikis.php" style="color: red;">Çıkış Yap</a>
            </nav>
            <a class="buton birinci-buton" href="kayip.php">İlan Ver</a>
        </div>
    </header>
    <a href="index.php" class="geri-don">
        <i class="fa-solid fa-arrow-left"></i> Geri Dön
    </a>
    <main class="menu">
        <div class="report-card" style="margin-top: 40px;">
            <div class="form-header">
                <i class="fa-solid fa-user-circle"></i>
                <h2>Hoş Geldin, <?php echo htmlspecialchars($kullanici['ad_soyad']); ?></h2>
            </div>
            
            <div style="background: #f8f9ff; padding: 20px; border-radius: 10px; margin-bottom: 20px;">
                <h3>Kişisel Bilgiler</h3>
                <p><strong>E-posta:</strong> <?php echo htmlspecialchars($kullanici['email']); ?></p>
                <p><strong>Telefon:</strong> <?php echo htmlspecialchars($kullanici['telefon']); ?></p>
                <p><strong>Kayıt Tarihi:</strong> <?php echo htmlspecialchars($kullanici['kayit_tarihi']); ?></p>
            </div>
        </div>
    </main>
</body>
</html>