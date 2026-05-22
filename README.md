# Patizi - Hayvan Yardım Ağı 

Patizi; sahipsiz, kayıp veya yardıma muhtaç can dostlarımız için topluluk tabanlı bir yardımlaşma ağı sunan web tabanlı bir sosyal sorumluluk projesidir.
İnternet Tabanlı Programlama dersi kapsamında geliştirilen bu platform,
sokak hayvanlarının sesini duyurmayı ve onlara hızla yardım ulaştırılmasını kolaylaştırmayı amaçlar.

##  Kullanılan Teknolojiler ve Mimari
* **Frontend:** HTML, CSS , JavaScript 
* **Backend:** PHP 
* **Veritabanı:** MySQL
---

##  Veritabanı Yapısı

Proje temel olarak iki ana tablo üzerine inşa edilmiştir:
1. `kullanicilar`: Platforma kayıt olan yardımseverlerin kişisel verilerini, güvenli şifrelerini ve kayıt tarihlerini tutar.
2. `kayip_ilanlar`: Açılan tüm ilanların kategorilerini, konum bilgilerini, yüklenen dosya yollarını (implode/explode mimarisiyle virgülle ayrılmış text) ve iletişim detaylarını saklar.
---

##  Kurulum ve Yerel Çalıştırma (Localhost)
Projeyi yerel sunucunuzda ayağa kaldırmak için aşağıdaki adımları takip edebilirsiniz:
### Gereksinimler
* XAMPP, WampServer veya Laragon (PHP 7.4+ ve MySQL desteğiyle)

### Adımlar
1. Bu depoyu bilgisayarınıza indirin veya klonlayın:
   ```bash
   git clone [https://github.com/Sudenur7834/PatiziWebSitesi.git](https://github.com/Sudenur7834/PatiziWebSitesi.git)
-Proje klasörünü yerel sunucunuzun kök dizinine (xampp/htdocs/ veya wamp/www/) taşıyın.

-phpMyAdmin panelini açın (localhost/phpmyadmin).

-patizi adında yeni bir veritabanı (Database) oluşturun ve karşılaştırma dilini utf8mb4_general_ci seçin.

-Proje klasörünün içinde yer alan .sql uzantılı veritabanı dosyasını seçerek İçe Aktar (Import) deyin.

-baglan.php dosyasını bir kod editörüyle açarak kendi yerel veritabanı kullanıcı adınızı ve şifrenizi güncelleyin.

-Tarayıcınızın adres çubuğuna localhost/PatiziWebSitesi yazarak projeyi çalıştırın.

Gelecek Planları ve Geliştirmeler
Proje şu an geliştirme aşamasında (Localhost) olup, önümüzdeki süreçte eklenmesi planlanan özellikler şunlardır:
- Harita modülünün (Google Maps API / Leaflet.js) entegrasyonunu tamamlayarak ilanları harita üzerinde görselleştirmek.
- Projeyi canlı bir sunucuya (Hosting) taşıyarak genel erişime açmak.
- Kullanıcılar arası anlık mesajlaşma (Chat) modülü eklemek.
- İlan durumunun "Çözüldü/Evine Döndü/Yuva Buldu" olarak güncellenebilmesini sağlamak.

Geliştiriciler
Bu proje, her aşamasında tamamen ortaklaşa ve omuz omuza bir çalışma yürütülerek geliştirilmiştir:
Sudenur Kesim - https://github.com/Sudenur7834
Sueda Çam - https://github.com/Sueecm
