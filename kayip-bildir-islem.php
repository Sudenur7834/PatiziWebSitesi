<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include 'baglan.php';

if (!isset($_SESSION['kullanici_id'])) {
    header("Location: giris.php?uyari=ilan_ver");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $tur = $_POST['tur'] ?? '';
    $isim = $_POST['isim'] ?? '';
    $tarih = $_POST['tarih'] ?? '';
    $cinsiyet = $_POST['cinsiyet'] ?? '';
    $il = $_POST['il'] ?? '';              
    $acik_adres = $_POST['acik_adres'] ?? '';  
    $aciklama = $_POST['aciklama'] ?? '';
    $ilan_tipi = $_POST['ilan_tipi'] ?? '';
    $telefon = $_POST['telefon'] ?? '';
    $ilan_durumu = $_POST['ilan_durumu'] ?? 'aktif';

    $yuklenen_dosyalar = [];
    $hedef_klasor = "uploads/";

    if (!file_exists($hedef_klasor)) {
        mkdir($hedef_klasor, 0777, true);
    }

    if (!empty($_FILES['fotograf']['name'][0])) {
        foreach ($_FILES['fotograf']['tmp_name'] as $key => $tmp_name) {
            $dosya_adi = time() . "_" . uniqid() . "_" . basename($_FILES['fotograf']['name'][$key]);
            $hedef_dosya = $hedef_klasor . $dosya_adi;

            if (move_uploaded_file($tmp_name, $hedef_dosya)) {
                $yuklenen_dosyalar[] = $hedef_dosya;
            }
        }
    }

    $fotograf_yolu_db = implode(",", $yuklenen_dosyalar);

   
    $sql = "INSERT INTO kayip_ilanlar (tur, isim, tarih, cinsiyet, il, acik_adres, fotograf, aciklama, ilan_tipi, telephone, ilan_durumu) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    
   
    $sql = "INSERT INTO kayip_ilanlar (tur, isim, tarih, cinsiyet, il, acik_adres, fotograf, aciklama, ilan_tipi, telefon, ilan_durumu) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    
    $stmt = mysqli_prepare($baglanti, $sql);

    if ($stmt) {
       
        mysqli_stmt_bind_param($stmt, "sssssssssss", $tur, $isim, $tarih, $cinsiyet, $il, $acik_adres, $fotograf_yolu_db, $aciklama, $ilan_tipi, $telefon, $ilan_durumu);
        
        if (mysqli_stmt_execute($stmt)) {
            header("Location: sahiplendirme.php");
            exit();
        } else {
            echo "<h3 style='color:red; margin-top:20px;'>Veritabanı Ekleme Hatası: " . mysqli_stmt_error($stmt) . "</h3>";
        }
        mysqli_stmt_close($stmt);
    } else {
        echo "<h3 style='color:red; margin-top:20px;'>Sorgu hazırlama hatası: " . mysqli_error($baglanti) . "</h3>";
    }
}
?>