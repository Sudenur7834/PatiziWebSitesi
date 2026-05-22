<?php
include 'baglan.php';

$kosullar = array();


if (!empty($_GET['sehir'])) {
    $sehir = mysqli_real_escape_string($baglanti, $_GET['sehir']);
    $kosullar[] = "il = '$sehir'";
}


if (!empty($_GET['tur'])) {
    $tur = mysqli_real_escape_string($baglanti, $_GET['tur']);
    $kosullar[] = "tur = '$tur'";
}


if (!empty($_GET['ilan_tipi'])) {
    $ilan_tipi = mysqli_real_escape_string($baglanti, $_GET['ilan_tipi']);
    $kosullar[] = "ilan_tipi = '$ilan_tipi'";
}

$sql = "SELECT * FROM kayip_ilanlar";

if (count($kosullar) > 0) {
    $sql .= " WHERE " . implode(' AND ', $kosullar);
}

$sql .= " ORDER BY id DESC";
$cek = mysqli_query($baglanti, $sql);
?>
<!DOCTYPE html>
<html lang="tr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aktif İlanlar | Patizi</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">

    <style>
        .listing-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 25px;
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }

        .listing-card {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            display: flex;
            flex-direction: column;
            overflow: hidden;
            transition: transform 0.3s ease;
        }

        .listing-card:hover {
            transform: translateY(-5px);
        }

        .listing-detail-btn {
            margin-top: auto;
            padding: 12px;
            background: #133868;
            color: white;
            border: none;
            cursor: pointer;
            font-weight: bold;
            transition: 0.3s;
        }

        .listing-detail-btn:hover {
            background: #275188;
        }

        .page-header {
            text-align: center;
            padding: 20px 20px 0;
        }

        .page-header h2 {
            font-size: 2.2rem;
            margin-bottom: 10px;
        }

        .page-header p {
            font-size: 1.1rem;
            max-width: 600px;
            margin: 0 auto 30px;
        }

        .filter-container {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            max-width: 900px;
            margin: 0 auto 40px;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
            align-items: center;
        }

        .filter-container select {
            padding: 12px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            flex: 1;
            min-width: 150px;
            font-family: 'Inter', sans-serif;
            outline: none;
        }

        .btn-filter {
            background: #133868;
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 8px;
            cursor: pointer;
            font-family: 'Inter', sans-serif;
            font-weight: 600;
            transition: 0.3s;
        }

        .btn-filter:hover {
            opacity: 0.9;
            transform: translateY(-2px);
        }

        .geri-don-kapsayici {
            max-width: 1200px;
            margin: 20px auto 0;
            padding: 0 20px;
        }

        .btn-geri-don {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 20px;
            background: #e2e8f0;
            color: #334155;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            transition: background 0.3s ease;
        }


        .modal-iletisim-kutusu {
            margin-top: 15px;
            padding: 12px;
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            border-radius: 8px;
            color: #166534;
        }

        .modal-durum-etiket {
            display: inline-block;
            padding: 4px 10px;
            background: #e0f2fe;
            color: #0369a1;
            border-radius: 6px;
            font-size: 0.8rem;
            font-weight: 600;
            margin-top: 8px;
            text-transform: uppercase;
        }
    </style>
</head>

<body>
    <header class="site-basligi">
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
    <main>


        <div class="page-header">
            <h2>Aktif İlanlar</h2>
            <p>Yardım bekleyen, yuva arayan veya kaybolan dostlarımızı buradan takip edebilirsiniz.</p>

            <form class="filter-container" method="GET" action="">
                <select name="sehir">
                    <option value="">Tüm Şehirler</option>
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

                <select name="tur">
                    <option value="">Tüm Türler</option>
                    <option value="kedi">Kedi</option>
                    <option value="kopek">Köpek</option>
                    <option value="kus">Kuş</option>
                </select>

                <select name="ilan_tipi">
                    <option value="">İlan Tipi</option>
                    <option value="sahiplendirme">Yuva Arıyor</option>
                    <option value="kayip">Kayıp</option>
                    <option value="acil">Acil Müdahale</option>
                </select>

                <button type="submit" class="btn-filter">Filtrele</button>
            </form>
        </div>

        <section id="ilanlar" class="menu">
            <div class="hizmet-agi listing-grid">
                <?php
                if (mysqli_num_rows($cek) > 0) {
                    while ($row = mysqli_fetch_assoc($cek)) {

                        if (!empty($row['fotograf'])) {
                            $resimler = explode(",", $row['fotograf']);
                            $gosterilecek_resim = trim($resimler[0]);
                        } else {
                            $gosterilecek_resim = "logo.jpg";
                        }

                        $isim = htmlspecialchars($row['isim'] ? $row['isim'] : 'İsimsiz');
                        $tur = htmlspecialchars($row['tur']);

                        
                        $il = htmlspecialchars($row['il']);
                        $acik_adres = htmlspecialchars($row['acik_adres']);

                        $ilan_tipi_db = isset($row['ilan_tipi']) ? htmlspecialchars($row['ilan_tipi']) : 'kayip';
                        $tarih = htmlspecialchars($row['tarih']);
                        $tum_fotograflar = htmlspecialchars($row['fotograf']);

                       
                        $detay = isset($row['aciklama']) ? htmlspecialchars($row['aciklama']) : "";
                        $tam_detay = "Açık Adres: " . $acik_adres . " | Açıklama: " . $detay;

                        $telefon = isset($row['telefon']) ? htmlspecialchars($row['telefon']) : 'Belirtilmemiş';
                        $ilan_durumu = isset($row['ilan_durumu']) ? htmlspecialchars($row['ilan_durumu']) : 'aktif';

                        $tag_class = (strtolower($ilan_tipi_db) == 'kayip') ? 'kayip' : 'sahiplendirme';

                        
                        echo '<div class="listing-card index-listing-card" ';
                        echo 'data-title="' . $isim . ' - ' . $il . '" '; 
                        echo 'data-category="' . ucfirst($ilan_tipi_db) . '" ';
                        echo 'data-detail="' . $tam_detay . '" '; 
                        echo 'data-telefon="' . $telefon . '" ';
                        echo 'data-durum="' . $ilan_durumu . '" ';
                        echo 'data-photos="' . $tum_fotograflar . '">';

                        echo '<img src="' . $gosterilecek_resim . '" alt="' . $tur . '" class="listing-thumb" style="width:100%; height:200px; object-fit:cover; border-radius:12px 12px 0 0;">';

                        echo '<span class="isaret listing-tag ' . $tag_class . '">' . ucfirst($ilan_tipi_db) . '</span>';

                        echo '<h3>' . $isim . ' - ' . $il . '</h3>'; 
                        echo '<p style="color:#666; font-size:0.9rem; margin: 5px 15px 10px 15px;">Tür: ' . ucfirst($tur) . ' | Eklenme: ' . $tarih . '</p>';

                        echo '<button type="button" class="listing-detail-btn">Detayları Gör</button>';
                        echo '</div>';
                    }
                } else {
                    echo '<div style="grid-column: 1 / -1; text-align: center; padding: 50px; background: #f8fafc; border-radius: 10px;">';
                    echo '<i class="fa-solid fa-magnifying-glass" style="font-size: 3rem; color: #cbd5e1; margin-bottom: 15px;"></i>';
                    echo '<p style="font-size: 1.2rem; color: #64748b;">Bu filtrelere uygun ilan bulunamadı.</p>';
                    echo '</div>';
                }
                ?>
            </div>
        </section>

        <section id="listingMiniProfile" class="menu listing-mini-profile" hidden>
            <div class="listing-profile-card">
                <div class="listing-profile-head">
                    <div>
                        <h3 id="profileTitle">İlan Detayı</h3>
                        <span id="profileCategory" class="profile-category">Kategori</span>
                        <div id="profileDurum" class="modal-durum-etiket">Durum: Aktif</div>
                    </div>
                    <button id="closeProfileBtn" type="button" class="profile-close-btn"
                        aria-label="Detay panelini kapat">Kapat</button>
                </div>

                <p id="profileDetail" class="profile-detail"></p>

                <div id="profileTelefonBox" class="modal-iletisim-kutusu">
                    <i class="fa-solid fa-phone"></i> <strong>İletişim:</strong> <a id="profileTelefonLink" href="#"
                        style="text-decoration:underline; color:inherit; font-weight:bold;"></a>
                </div>

                <div id="profileGallery" class="profile-gallery"></div>
            </div>
        </section>
        <footer id="iletisim">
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
    </main>

    <script>
        const listingCards = document.querySelectorAll(".index-listing-card");
        const miniProfile = document.getElementById("listingMiniProfile");
        const profileTitle = document.getElementById("profileTitle");
        const profileCategory = document.getElementById("profileCategory");
        const profileDetail = document.getElementById("profileDetail");
        const profileGallery = document.getElementById("profileGallery");
        const closeProfileBtn = document.getElementById("closeProfileBtn");


        const profileDurum = document.getElementById("profileDurum");
        const profileTelefonLink = document.getElementById("profileTelefonLink");

        function openMiniProfile(card) {
            const title = card.dataset.title || "İlan Detayı";
            const category = card.dataset.category || "Kategori";
            const detail = card.dataset.detail || "Detay bilgisi bulunamadı.";
            const telefon = card.dataset.telefon || "Belirtilmemiş";
            const durum = card.dataset.durum || "aktif";
            const photos = (card.dataset.photos || "").split(",").map((item) => item.trim()).filter(Boolean);


            profileTitle.textContent = title;
            profileCategory.textContent = category;
            profileDetail.textContent = detail;


            profileDurum.textContent = "İLAN DURUMU: " + durum.toUpperCase();
            profileTelefonLink.textContent = telefon;
            profileTelefonLink.href = "tel:" + telefon;

            if (photos.length > 0 && photos[0] !== "") {
                profileGallery.innerHTML = photos
                    .map((photo, index) => `<img src="${photo}" alt="${title} fotoğraf ${index + 1}" style="width:100%; border-radius:8px; margin-top:10px;"/>`)
                    .join("");
            } else {
                profileGallery.innerHTML = `<img src="logo.jpg" alt="Görsel Yok" style="width:100%; border-radius:8px; margin-top:10px;"/>`;
            }

            miniProfile.hidden = false;
            miniProfile.scrollIntoView({ behavior: "smooth", block: "center" });
        }

        listingCards.forEach((card) => {
            const detailBtn = card.querySelector(".listing-detail-btn");
            if (!detailBtn) return;
            detailBtn.addEventListener("click", () => openMiniProfile(card));
        });

        closeProfileBtn.addEventListener("click", () => {
            miniProfile.hidden = true;
        });
    </script>
</body>

</html>