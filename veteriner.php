<?php
include 'baglan.php';


$ilanlar_dizisi = array();
$sorgu = mysqli_query($baglanti, "SELECT * FROM kayip_ilanlar ORDER BY id DESC");

if ($sorgu && mysqli_num_rows($sorgu) > 0) {
    while ($row = mysqli_fetch_assoc($sorgu)) {

        $gosterilecek_resim = "logo.jpg";
        $photos = array();

        if (!empty($row['fotograf'])) {
            $resimler = explode(",", $row['fotograf']);
            $gosterilecek_resim = trim($resimler[0]);
            foreach ($resimler as $r) {
                $photos[] = trim($r);
            }
        }

        $isim = !empty($row['isim']) ? $row['isim'] : 'İsimsiz Can Dostumuz';
        $kategori = isset($row['ilan_tipi']) ? ucfirst($row['ilan_tipi']) : 'Kayıp/Yardım';


        $lat_gecici = 41.635 + (rand(-15, 15) / 1000);
        $lng_gecici = 32.337 + (rand(-15, 15) / 1000);

        $ilanlar_dizisi[] = array(
            'title' => htmlspecialchars($isim . ' - ' . $row['konum']),
            'category' => htmlspecialchars($kategori),
            'locationText' => htmlspecialchars($row['konum']),
            'description' => htmlspecialchars($row['aciklama']),
            'imageUrl' => $gosterilecek_resim,
            'photos' => $photos,
            'lat' => $lat_gecici,
            'lng' => $lng_gecici
        );
    }
}


$ilanlar_json = json_encode($ilanlar_dizisi, JSON_UNESCAPED_UNICODE);
?>
<!DOCTYPE html>
<html lang="tr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sosyal Yardımlaşma Platformu</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="style.css">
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

        <section class="hero">
            <div class="container hero-grid">
                <div class="hero-content">
                    <div class="hero-banner">
                        <img class="hero-image"
                            src="https://venahayvanhastanesi.com/wp-content/uploads/2025/04/Eryaman-Kedi-ve-Kopek-Veterineri.jpg"
                            alt="Sokak hayvanlarına yardım eden gönüllü" />
                        <div class="hero-overlay">
                            <p class="badge">
                                <i class="fa-solid fa-paw"></i> Sosyal Yardımlaşma Platformu
                            </p>

                            <div class="hero-text">
                                <h1>Sokak Hayvanları İçin El Ele Verelim</h1>
                                <p>Yakınındaki yardıma muhtaç hayvanları bul, ilan oluştur veya acil veterinerlere
                                    anında ulaş.</p>
                            </div>

                            <div class="hero-actions">
                                <a href="kayip.php" class="btn btn-primary">Yeni İlan Oluştur</a>
                                <button class="btn btn-secondary"
                                    onclick="alert('Harita modülü yapım aşamasındadır.')">Haritada Gör</button>
                                <a class="btn btn-secondary" href="#acil-veteriner">Yakın Veteriner Bul</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="acil-veteriner" class="emergency-vets container">
            <div class="section-head">
                <h2><i class="fa-solid fa-truck-medical"></i> Acil Veteriner</h2>
                <p>Konumuna göre en yakın veterinerleri listele, iletişim bilgilerine tek tıkla ulaş.</p>
            </div>

            <div class="vet-actions">
                <button id="locateVetsBtn" type="button" class="btn btn-primary">Konumumu Kullan</button>
                <a id="openNearestMap" class="btn btn-secondary" href="http://maps.google.com/" target="_blank"
                    rel="noopener noreferrer">
                    Google Haritalar'da Aç
                </a>
            </div>

            <p id="locationStatus" class="location-status">
                Konum izni verdiğinde yakın veterinerler mesafeye göre sıralanır.
            </p>

            <div id="vetList" class="vets-grid"></div>
        </section>

        <section id="yakindaki-ilanlar" class="emergency-vets container">
            <div class="section-head">
                <h2><i class="fa-solid fa-location-dot"></i> Yakındaki Hayvan İlanları</h2>
                <p>Sistemdeki ilanlar konumuna olan uzaklığına göre sıralanır.</p>
            </div>
            <div id="nearbyListings" class="listings-grid"></div>
        </section>

        <section id="listingMiniProfile" class="container listing-mini-profile" hidden>
            <div class="listing-profile-card">
                <div class="listing-profile-head">
                    <div>
                        <h3 id="profileTitle">İlan Detayı</h3>
                        <span id="profileCategory" class="profile-category">Kategori</span>
                    </div>
                    <button id="closeProfileBtn" type="button" class="profile-close-btn"
                        aria-label="Detay panelini kapat">Kapat</button>
                </div>
                <p id="profileDetail" class="profile-detail"></p>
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

        const DB_LISTINGS = <?php echo $ilanlar_json ?: '[]'; ?>;

        const FALLBACK_VETS = [
            { name: "Patili Klinik", lat: 41.6367, lng: 32.3372, phone: "0378 200 10 10" },
            { name: "Doğa Veteriner", lat: 41.6401, lng: 32.3339, phone: "0378 200 20 20" },
            { name: "Can Dost Acil Vet", lat: 41.6302, lng: 32.3476, phone: "0378 200 30 30" }
        ];


        const FALLBACK_LISTINGS = [
            {
                title: "Yaralı Kedi - Merkez", category: "Yaralı/Hasta", lat: 41.638, lng: 32.336,
                locationText: "Bartın Merkez", description: "Yaralı bir kedi bulundu, acil destek gerekiyor.",
                imageUrl: "https://images.unsplash.com/photo-1511044568932-338cba0ad803?auto=format&fit=crop&w=900&q=80"
            }
        ];

        const locationStatus = document.getElementById("locationStatus");
        const vetList = document.getElementById("vetList");
        const nearbyListings = document.getElementById("nearbyListings");
        const locateVetsBtn = document.getElementById("locateVetsBtn");
        const openNearestMap = document.getElementById("openNearestMap");
        const miniProfile = document.getElementById("listingMiniProfile");
        const profileTitle = document.getElementById("profileTitle");
        const profileCategory = document.getElementById("profileCategory");
        const profileDetail = document.getElementById("profileDetail");
        const profileGallery = document.getElementById("profileGallery");
        const closeProfileBtn = document.getElementById("closeProfileBtn");

        let currentUserLocation = { lat: 41.635, lng: 32.337 };

        function toRad(value) {
            return (value * Math.PI) / 180;
        }


        function calcDistanceKm(aLat, aLng, bLat, bLng) {
            const R = 6371;
            const dLat = toRad(bLat - aLat);
            const dLng = toRad(bLng - aLng);
            const lat1 = toRad(aLat);
            const lat2 = toRad(bLat);
            const h = Math.sin(dLat / 2) * Math.sin(dLat / 2) + Math.cos(lat1) * Math.cos(lat2) * Math.sin(dLng / 2) * Math.sin(dLng / 2);
            return 2 * R * Math.atan2(Math.sqrt(h), Math.sqrt(1 - h));
        }

        function renderVets(sortedVets) {
            if (!sortedVets.length) {
                vetList.innerHTML = "<p>Veteriner bilgisi bulunamadı.</p>";
                return;
            }
            vetList.innerHTML = sortedVets.map(vet => `
                <article class="listing-item">
                    <h3>${vet.name}</h3>
                    <p>${vet.phone}</p>
                    <strong>${vet.distance.toFixed(2)} km</strong>
                    <div class="listing-card-actions">
                        <a class="btn btn-secondary" target="_blank" rel="noopener noreferrer"
                            href="https://www.google.com/maps/dir/?api=1&origin=${currentUserLocation.lat},${currentUserLocation.lng}&destination=${vet.lat},${vet.lng}&travelmode=driving">
                            Haritada Git
                        </a>
                    </div>
                </article>
            `).join("");
        }

        function renderListings(sortedListings) {
            if (!sortedListings.length) {
                nearbyListings.innerHTML = "<p>Konuma yakın ilan bulunamadı.</p>";
                return;
            }
            nearbyListings.innerHTML = sortedListings.slice(0, 8).map(item => `
                <article class="listing-item">
                    <div class="listing-image-wrap">
                        <img class="listing-image" src="${item.imageUrl || 'logo.jpg'}" alt="${item.title} fotoğrafı" />
                        <span class="listing-badge">${item.category}</span>
                    </div>
                    <h3>${item.title}</h3>
                    <p><i class="fa-solid fa-location-dot"></i> ${item.locationText}</p>
                    <strong><i class="fa-solid fa-route"></i> Yaklaşık ${item.distance.toFixed(2)} km</strong>
                    <div class="listing-card-actions">
                        <button type="button" class="btn btn-secondary listing-detail-btn"
                            data-title="${item.title}" data-category="${item.category}"
                            data-detail="${item.description}"
                            data-photos="${[item.imageUrl, ...(item.photos || [])].filter(Boolean).join(",")}">
                            Detayları Gör
                        </button>
                    </div>
                </article>
            `).join("");

            bindListingDetailButtons();
        }

        function bindListingDetailButtons() {
            const detailButtons = nearbyListings.querySelectorAll(".listing-detail-btn");
            detailButtons.forEach(button => {
                button.addEventListener("click", () => {
                    const title = button.dataset.title;
                    const category = button.dataset.category;
                    const detail = button.dataset.detail || "Detay bilgisi bulunamadı.";

                    const rawPhotos = button.dataset.photos || "";
                    let photos = [];
                    if (rawPhotos) {
                        photos = rawPhotos.split(",").map(item => item.trim()).filter(Boolean).slice(0, 6);
                    }

                    profileTitle.textContent = title;
                    profileCategory.textContent = category;
                    profileDetail.textContent = detail;

                    if (photos.length > 0) {
                        profileGallery.innerHTML = photos.map((photo, index) => `<img src="${photo}" alt="${title} fotoğraf ${index + 1}" />`).join("");
                    } else {
                        profileGallery.innerHTML = `<img src="logo.jpg" alt="Görsel Yok" />`;
                    }

                    miniProfile.hidden = false;
                    miniProfile.scrollIntoView({ behavior: "smooth", block: "center" });
                });
            });
        }

        function useLocation(latitude, longitude) {
            currentUserLocation = { lat: latitude, lng: longitude };

           
            const sortedVets = FALLBACK_VETS.map(vet => ({
                ...vet, distance: calcDistanceKm(latitude, longitude, vet.lat, vet.lng)
            })).sort((a, b) => a.distance - b.distance);

            
            const baseListings = DB_LISTINGS.length > 0 ? DB_LISTINGS : FALLBACK_LISTINGS;
            const sortedListings = baseListings.map(item => ({
                ...item, distance: calcDistanceKm(latitude, longitude, item.lat, item.lng)
            })).sort((a, b) => a.distance - b.distance);

            renderVets(sortedVets);
            renderListings(sortedListings);

            openNearestMap.href = `https://www.google.com/maps/@${latitude},${longitude},14z`;
            locationStatus.textContent = "Konuma göre en yakın veterinerler ve veritabanındaki güncel ilanlar listelendi.";
        }

        locateVetsBtn.addEventListener("click", () => {
            if (!navigator.geolocation) {
                locationStatus.textContent = "Tarayıcı konum desteği bulunamadı.";
                return;
            }

            locationStatus.textContent = "Konum alınıyor, lütfen bekleyin...";
            navigator.geolocation.getCurrentPosition(
                (pos) => useLocation(pos.coords.latitude, pos.coords.longitude),
                () => {
                    locationStatus.textContent = "Konum alınamadı. Varsayılan Bartın konumuna göre listeleme yapıldı.";
                    useLocation(41.635, 32.337);
                },
                { enableHighAccuracy: true, timeout: 10000, maximumAge: 0 }
            );
        });

        closeProfileBtn.addEventListener("click", () => { miniProfile.hidden = true; });


        useLocation(41.635, 32.337);
    </script>
</body>

</html>