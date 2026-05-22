<?php
include 'baglan.php';

if (isset($_SESSION['kullanici_id'])) {
    header("Location: profil.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $sifre = $_POST['sifre'];

    $sql = "SELECT id, ad_soyad, sifre FROM kullanicilar WHERE email = ?";
    $stmt = mysqli_prepare($baglanti, $sql);

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        $sonuc = mysqli_stmt_get_result($stmt);

        if ($row = mysqli_fetch_assoc($sonuc)) {            
            if (password_verify($sifre, $row['sifre'])) {
                $_SESSION['kullanici_id'] = $row['id'];
                $_SESSION['ad_soyad'] = $row['ad_soyad'];
                header("Location: profil.php");
                exit();
            } else {
                $hata = "Hatalı şifre girdiniz.";
            }
        } else {
            $hata = "Bu e-posta adresine ait kullanıcı bulunamadı.";
        }
        mysqli_stmt_close($stmt);
    }
}
?>
<!DOCTYPE html>
<html lang="tr">

<head>
    <meta charset="UTF-8">
    <title>Giriş Yap | Patizi</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <a href="index.php" class="geri-don">
        <i class="fa-solid fa-arrow-left "></i> Geri Dön
    </a>
    <main class="menu">
        <div class="report-card" style="max-width: 500px; margin: 50px auto;">
            <div class="form-header">
                <h2>Giriş Yap</h2>
            </div>
            <?php if (isset($_GET['uyari']) && $_GET['uyari'] == 'ilan_ver')
                echo "<p style='color:#e67e22; text-align:center; font-weight:bold;'>İlan verebilmek için lütfen önce giriş yapın.</p>"; ?>
            <?php if (isset($_GET['durum']) && $_GET['durum'] == 'basarili')
                echo "<p style='color:green; text-align:center;'>Kayıt başarılı! Şimdi giriş yapabilirsiniz.</p>"; ?>
            <?php if (isset($hata))
                echo "<p style='color:red; text-align:center;'>$hata</p>"; ?>

            <form action="giris.php" method="POST" class="form-grid" style="grid-template-columns: 1fr;">
                <div class="form-group">
                    <label>E-posta</label>
                    <input type="email" name="email" required>
                </div>
                <div class="form-group">
                    <label>Şifre</label>
                    <input type="password" name="sifre" required>
                </div>
                <button type="submit" class="btn-submit">Giriş Yap</button>
            </form>
            <p style="text-align:center; margin-top:15px;">Hesabın yok mu? <a href="kayit.php"
                    style="color:#133868; font-weight:bold;">Kayıt Ol</a></p>
        </div>
    </main>
</body>

</html>