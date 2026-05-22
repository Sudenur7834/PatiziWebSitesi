<?php
include 'baglan.php'; 


if (!isset($_SESSION['kullanici_id'])) {
    header("Location: giris.php?uyari=ilan_ver");
    exit();
}
?>
<!DOCTYPE html>
<html lang="tr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kayıp Hayvan Bildir - Patizi</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">

</head>

<body>

    <header class="site-baslıgı">
        <div class="menu nav">
            <a class="logo" href="index.php">
                <span class="logo-isareti"><img src="logo.jpg" alt="logo"></span>
                <span>Patizi</span>
            </a>
            <nav class="linkler">
                <a href="sahiplendirme.php">İlanlar</a>
                <?php if (isset($_SESSION['kullanici_id'])): ?>
                    <a href="profil.php">Profilim</a>
                    <a href="cikis.php">Çıkış</a>
                <?php else: ?>
                    <a href="giris.php">Giriş Yap</a>
                    <a href="kayit.php">Kayıt Ol</a>
                <?php endif; ?>
            </nav>
            <a class="buton birinci-buton" href="kayip.php">İlan Ver</a>
        </div>

    </header>
    <a href="index.php" class="geri-don">
        <i class="fa-solid fa-arrow-left"></i> Geri Dön
    </a>
    <main class="menu">
        <div class="report-card">
            <div class="form-header">
                <i class="fa-solid fa-magnifying-glass-location"></i>
                <h2>Kayıp Hayvan Bildirimi</h2>
                <p>Bilgileri ne kadar detaylı girerseniz, dostumuza ulaşma şansımız o kadar artar.</p>
            </div>

            <form action="kayip-bildir-islem.php" method="POST" enctype="multipart/form-data" style="width: 100%;">
                <div class="form-grid"
                    style="display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 20px; width: 100%;">

                    <div class="form-group" style="display: flex; flex-direction: column; width: 100%;">
                        <label for="ilan_tipi"><i class="fa-solid fa-tags"></i> İlan Tipi</label>
                        <select id="ilan_tipi" name="ilan_tipi" required style="width: 100%; box-sizing: border-box;">
                            <option value="">Seçiniz...</option>
                            <option value="kayip">Kayıp İlanı</option>
                            <option value="sahiplendirme">Yuva Arıyor (Sahiplendirme)</option>
                            <option value="acil">Acil Müdahale</option>
                        </select>
                    </div>

                    <div class="form-group" style="display: flex; flex-direction: column; width: 100%;">
                        <label for="tur"><i class="fa-solid fa-cat"></i> Hayvan Türü</label>
                        <select id="tur" name="tur" required style="width: 100%; box-sizing: border-box;">
                            <option value="">Seçiniz...</option>
                            <option value="kedi">Kedi</option>
                            <option value="kopek">Köpek</option>
                            <option value="kus">Kuş</option>
                            <option value="diger">Diğer</option>
                        </select>
                    </div>

                    <div class="form-group" style="display: flex; flex-direction: column; width: 100%;">
                        <label for="tarih"><i class="fa-solid fa-calendar-day"></i> Kaybolma / İlan Tarihi</label>
                        <input type="date" id="tarih" name="tarih" required
                            style="width: 100%; box-sizing: border-box;">
                    </div>

                    <div class="form-group" style="display: flex; flex-direction: column; width: 100%;">
                        <label for="isim"><i class="fa-solid fa-font"></i> Adı (Biliyorsanız)</label>
                        <input type="text" id="isim" name="isim" placeholder="Örn: Pamuk"
                            style="width: 100%; box-sizing: border-box;">
                    </div>

                    <div class="form-group" style="display: flex; flex-direction: column; width: 100%;">
                        <label for="cinsiyet"><i class="fa-solid fa-venus-mars"></i> Cinsiyet</label>
                        <select id="cinsiyet" name="cinsiyet" style="width: 100%; box-sizing: border-box;">
                            <option value="bilinmiyor">Bilinmiyor</option>
                            <option value="disi">Dişi</option>
                            <option value="erkek">Erkek</option>
                        </select>
                    </div>

                    <div class="form-group" style="display: flex; flex-direction: column; width: 100%;">
                        <label for="telefon"><i class="fa-solid fa-phone"></i> İletişim Numarası</label>
                        <input type="tel" id="telefon" name="telefon" placeholder="Örn: 05555555555" maxlength="11"
                            required style="width: 100%; box-sizing: border-box;">
                    </div>

                    <div class="form-group" style="display: flex; flex-direction: column; width: 100%;">
                        <label for="il"><i class="fa-solid fa-map-location-dot"></i> Bulunduğu İl</label>
                        <select id="il" name="il" required style="width: 100%; box-sizing: border-box;">
                            <option value="">Şehir Seçiniz...</option>
                            <option value="ADANA">ADANA</option>
                            <option value="ADIYAMAN">ADIYAMAN</option>
                            <option value="AFYONKARAHİSAR">AFYONKARAHİSAR</option>
                            <option value="AĞRI">AĞRI</option>
                            <option value="AKSARAY">AKSARAY</option>
                            <option value="AMASYA">AMASYA</option>
                            <option value="ANKARA">ANKARA</option>
                            <option value="ANTALYA">ANTALYA</option>
                            <option value="ARDAHAN">ARDAHAN</option>
                            <option value="ARTVİN">ARTVİN</option>
                            <option value="AYDIN">AYDIN</option>
                            <option value="BALIKESİR">BALIKESİR</option>
                            <option value="BARTIN">BARTIN</option>
                            <option value="BATMAN">BATMAN</option>
                            <option value="BAYBURT">BAYBURT</option>
                            <option value="BİLECİK">BİLECİK</option>
                            <option value="BİNGÖL">BİNGÖL</option>
                            <option value="BİTLİS">BİTLİS</option>
                            <option value="BOLU">BOLU</option>
                            <option value="BURDUR">BURDUR</option>
                            <option value="BURSA">BURSA</option>
                            <option value="ÇANAKKALE">ÇANAKKALE</option>
                            <option value="ÇANKIRI">ÇANKIRI</option>
                            <option value="ÇORUM">ÇORUM</option>
                            <option value="DENİZLİ">DENİZLİ</option>
                            <option value="DİYARBAKIR">DİYARBAKIR</option>
                            <option value="DÜZCE">DÜZCE</option>
                            <option value="EDİRNE">EDİRNE</option>
                            <option value="ELAZIĞ">ELAZIĞ</option>
                            <option value="ERZİNCAN">ERZİNCAN</option>
                            <option value="ERZURUM">ERZURUM</option>
                            <option value="ESKİŞEHİR">ESKİŞEHİR</option>
                            <option value="GAZİANTEP">GAZİANTEP</option>
                            <option value="GİRESUN">GİRESUN</option>
                            <option value="GÜMÜŞHANE">GÜMÜŞHANE</option>
                            <option value="HAKKARİ">HAKKARİ</option>
                            <option value="HATAY">HATAY</option>
                            <option value="IĞDIR">IĞDIR</option>
                            <option value="ISPARTA">ISPARTA</option>
                            <option value="İSTANBUL">İSTANBUL</option>
                            <option value="İZMİR">İZMİR</option>
                            <option value="KAHRAMANMARAŞ">KAHRAMANMARAŞ</option>
                            <option value="KARABÜK">KARABÜK</option>
                            <option value="KARAMAN">KARAMAN</option>
                            <option value="KARS">KARS</option>
                            <option value="KASTAMONU">KASTAMONU</option>
                            <option value="KAYSERİ">KAYSERİ</option>
                            <option value="KIRIKKALE">KIRIKKALE</option>
                            <option value="KIRKLARELİ">KIRKLARELİ</option>
                            <option value="KIRŞEHİR">KIRŞEHİR</option>
                            <option value="KİLİS">KİLİS</option>
                            <option value="KOCAELİ">KOCAELİ</option>
                            <option value="KONYA">KONYA</option>
                            <option value="KÜTAHYA">KÜTAHYA</option>
                            <option value="MALATYA">MALATYA</option>
                            <option value="MANİSA">MANİSA</option>
                            <option value="MARDİN">MARDİN</option>
                            <option value="MERSİN">MERSİN</option>
                            <option value="MUĞLA">MUĞLA</option>
                            <option value="MUŞ">MUŞ</option>
                            <option value="NEVŞEHİR">NEVŞEHİR</option>
                            <option value="NİĞDE">NİĞDE</option>
                            <option value="ORDU">ORDU</option>
                            <option value="OSMANİYE">OSMANİYE</option>
                            <option value="RİZE">RİZE</option>
                            <option value="SAKARYA">SAKARYA</option>
                            <option value="SAMSUN">SAMSUN</option>
                            <option value="SİİRT">SİİRT</option>
                            <option value="SİNOP">SİNOP</option>
                            <option value="SİVAS">SİVAS</option>
                            <option value="ŞANLIURFA">ŞANLIURFA</option>
                            <option value="ŞIRNAK">ŞIRNAK</option>
                            <option value="TEKİRDAĞ">TEKİRDAĞ</option>
                            <option value="TOKAT">TOKAT</option>
                            <option value="TRABZON">TRABZON</option>
                            <option value="TUNCELİ">TUNCELİ</option>
                            <option value="UŞAK">UŞAK</option>
                            <option value="VAN">VAN</option>
                            <option value="YALOVA">YALOVA</option>
                            <option value="YOZGAT">YOZGAT</option>
                            <option value="ZONGULDAK">ZONGULDAK</option>
                        </select>
                    </div>

                    <div class="full-width"
                        style="grid-column: span 2; display: flex; flex-direction: column; width: 100%;">
                        <label for="acik_adres"><i class="fa-solid fa-location-dot"></i> Açık Adres / Konum
                            Detayı</label>
                        <textarea id="acik_adres" name="acik_adres"
                            placeholder="İlçe, Mahalle, Sokak veya belirgin konum tarifini yazınız" required
                            style="width: 100%; box-sizing: border-box;"></textarea>
                    </div>

                    <div class="full-width"
                        style="grid-column: span 2; display: flex; flex-direction: column; width: 100%;">
                        <label><i class="fa-solid fa-camera"></i> Fotoğrafları Seç (Birden fazla seçilebilir)</label>
                        <div class="file-upload" onclick="document.getElementById('fotograf').click()"
                            style="width: 100%; box-sizing: border-box;">
                            <i class="fa-solid fa-cloud-arrow-up fa-2x"></i>
                            <p>Yüklemek istediğiniz tüm fotoğrafları seçin</p>
                            <input type="file" id="fotograf" name="fotograf[]" accept="image/*" multiple
                                style="display: none;" required>
                        </div>
                    </div>

                    <div class="full-width"
                        style="grid-column: span 2; display: flex; flex-direction: column; width: 100%;">
                        <label for="aciklama"><i class="fa-solid fa-info-circle"></i> Belirgin Özellikler</label>
                        <textarea id="aciklama" name="aciklama"
                            placeholder="Tasması var mıydı? Rengi nedir? Karakteristik bir lekesi var mı?" required
                            style="width: 100%; box-sizing: border-box;"></textarea>
                    </div>

                    <input type="hidden" name="ilan_durumu" value="aktif">
                </div>

                <button type="submit" class="btn-submit">İlanı Paylaş</button>
            </form>

        </div>

    </main>
    <footer>
        <div class="altbilgi-icerigi">
            <div class="altbilgi-logosu">
                <i class="fa-solid fa-paw"></i> Patizi
            </div>
            <p>Hayvanların yaşam hakkını savunuyor, teknoloji ile yardımı birleştiriyoruz.</p>
            <div class="social-links">
                <a href="#"><i class="fa-brands fa-instagram"></i></a>
                <a href="#"><i class="fa-brands fa-twitter"></i></a>
                <a href="#"><i class="fa-brands fa-facebook"></i></a>
            </div>
        </div>
        <div class="alt-bilgi">
            <p>&copy; 2026 Patizi - Bilgisayar Mühendisliği Projesi. Tüm hakları saklıdır.</p>
        </div>
    </footer>
</body>

</html>