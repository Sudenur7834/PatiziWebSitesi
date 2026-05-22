<?php
include 'baglan.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $ad_soyad = $_POST['ad_soyad'];
    $email = $_POST['email'];
    $telefon = $_POST['telefon'];
    $sifre = $_POST['sifre'];
    
    
    $hashli_sifre = password_hash($sifre, PASSWORD_DEFAULT);

    $sql = "INSERT INTO kullanicilar (ad_soyad, email, sifre, telefon) VALUES (?, ?, ?, ?)";
    $stmt = mysqli_prepare($baglanti, $sql);
    
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "ssss", $ad_soyad, $email, $hashli_sifre, $telefon);
        if (mysqli_stmt_execute($stmt)) {
            header("Location: giris.php?durum=basarili");
            exit();
        } else {
            $hata = "Bu e-posta adresi zaten kayıtlı olabilir.";
        }
        mysqli_stmt_close($stmt);
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Kayıt Ol | Patizi</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
            <a href="index.php" class="geri-don">
        <i class="fa-solid fa-arrow-left"></i> Geri Dön
    </a>
    <main class="menu">
        <div class="report-card" style="max-width: 500px; margin: 50px auto;">
            <div class="form-header"><h2>Kayıt Ol</h2></div>
            <?php if(isset($hata)) echo "<p style='color:red; text-align:center;'>$hata</p>"; ?>
            
            <form action="kayit.php" method="POST" class="form-grid" style="grid-template-columns: 1fr;">
                <div class="form-group">
                    <label>Ad Soyad</label>
                    <input type="text" name="ad_soyad" required>
                </div>
                <div class="form-group">
                    <label>E-posta</label>
                    <input type="email" name="email" required>
                </div>
                <div class="form-group">
                    <label>Telefon</label>
                    <input type="tel" name="telefon" maxlength="11">
                </div>
                <div class="form-group">
                    <label>Şifre</label>
                    <input type="password" name="sifre" required>
                </div>
                <button type="submit" class="btn-submit">Kayıt Ol</button>
            </form>
            <p style="text-align:center; margin-top:15px;">Zaten hesabın var mı? <a href="giris.php" style="color:#133868; font-weight:bold;">Giriş Yap</a></p>
        </div>
    </main>
</body>
</html>