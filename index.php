<!DOCTYPE html>
<html lang="tr">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Patizi | Hayvan Yardım Ağı</title>
  <link rel="stylesheet" href="style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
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

  <main>
    <section class="hero">
      <div class="menu hero-duzeni">
        <div class="hero-icerigi">
          <p class="badge">
            <i class="fa-solid fa-paw"></i> <b>PATİZİ</b>
          </p>
          <h1>Sahipsiz, Kayıp ve Hasta Hayvanlar İçin Yardımcı Platform</h1>

          <div class="eylem">
            <a class="buton birinci-buton" href="kayip.php">Yeni İlan Oluştur</a>
            <a class="buton ikinci-buton" href="veteriner.php">Veteriner Bul</a>
          </div>
        </div>

        <aside class="hero-karti">
          <h2>Acil İhbar</h2>
          <p>Yaralı bir hayvan gördüysen konumunu paylaş ve en yakındaki yardımsever ona ulaşsın.</p>
          <ul>
            <li>Konum tabanlı hızlı bildirim</li>
            <li>Veteriner listesine tek tıkla erişim</li>
            <li>Geçici yuva destek ağı</li>
          </ul>
        </aside>
      </div>
    </section>

    <section id="listingMiniProfile" class="menu listing-mini-profile" hidden>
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

    <section id="nasil-calisir" class="hizmetler-bolumu">
      <h2 class="bolum-basligi">Nasıl Yardımcı Olabiliriz?</h2>
      <div class="hizmet-agi">
        <a href="kayip.php" class="hizmet-karti">
          <i class="fa-solid fa-magnifying-glass service-icon"></i>
          <h3>İlan Ver</h3>
          <p>Dostunuz mu kayboldu? Hemen ilan verin ve topluluğumuzdan yardım isteyin.</p>
        </a>

        <a href="sahiplendirme.php" class="hizmet-karti">
          <i class="fa-solid fa-house-chimney service-icon"></i>
          <h3>Sahiplendirme</h3>
          <p>Yeni bir dost edinmek veya bir cana ömürlük yuva bulmak için ilanları inceleyin.</p>
        </a>

        <a href="veteriner.php" class="hizmet-karti">
          <i class="fa-solid fa-stethoscope service-icon"></i>
          <h3>Veterinerler</h3>
          <p>Size en yakın kliniklere ve nöbetçi veteriner bilgilerine ulaşın.</p>
        </a>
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

    function openMiniProfile(card) {
      const title = card.dataset.title || "İlan Detayı";
      const category = card.dataset.category || "Kategori";
      const detail = card.dataset.detail || "Detay bilgisi bulunamadı.";
      const photos = (card.dataset.photos || "").split(",").map((item) => item.trim()).filter(Boolean);

      profileTitle.textContent = title;
      profileCategory.textContent = category;
      profileDetail.textContent = detail;
      profileGallery.innerHTML = photos
        .map((photo, index) => `<img src="${photo}" alt="${title} fotoğraf ${index + 1}" />`)
        .join("");

      miniProfile.hidden = false;
      miniProfile.scrollIntoView({ behavior: "smooth", block: "start" });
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