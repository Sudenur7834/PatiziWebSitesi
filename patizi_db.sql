-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Anamakine: 127.0.0.1
-- Üretim Zamanı: 19 May 2026, 22:46:15
-- Sunucu sürümü: 8.0.45
-- PHP Sürümü: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Veritabanı: `patizi_db`
--

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `kayip_ilanlar`
--

CREATE TABLE `kayip_ilanlar` (
  `id` int NOT NULL,
  `tur` varchar(50) DEFAULT NULL,
  `isim` varchar(100) DEFAULT NULL,
  `tarih` date DEFAULT NULL,
  `cinsiyet` varchar(20) DEFAULT NULL,
  `il` varchar(100) DEFAULT NULL,
  `acik_adres` text,
  `konum` varchar(255) DEFAULT NULL,
  `fotograf` text,
  `aciklama` text,
  `ilan_tipi` varchar(50) DEFAULT NULL,
  `telefon` varchar(11) DEFAULT NULL,
  `ilan_durumu` varchar(20) DEFAULT 'aktif'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Tablo döküm verisi `kayip_ilanlar`
--

INSERT INTO `kayip_ilanlar` (`id`, `tur`, `isim`, `tarih`, `cinsiyet`, `il`, `acik_adres`, `konum`, `fotograf`, `aciklama`, `ilan_tipi`, `telefon`, `ilan_durumu`) VALUES
(1, 'kedi', 'Pamuk', '2026-06-12', 'disi', 'İSTANBUL', 'Esenyalı Pendik/İstanbul', NULL, 'uploads/1779106571_6a0b030bcd5ab_pexels-akifbey-30762106.jpg', 'Tasması var İnsanları çok sever adına duyarlı', 'kayip', '05115557878', 'aktif'),
(2, 'kopek', 'Havhav', '2026-05-14', 'erkek', 'ESKİŞEHİR', 'Ertuğrulgazi mah. No88/2 Tepebaşı/Eskişehir', NULL, 'uploads/1779106719_6a0b039f344c4_pexels-izafi-34337856.jpg', 'Taşınacağım için sahiplendirmek zorunda kaldım ona sıcak yuva arıyoruz', 'sahiplendirme', '05333333333', 'aktif'),
(3, 'kedi', 'Pisi', '2026-05-18', 'erkek', 'BARTIN', 'Bartın Üniversitesi Yaşam Merkezi Merkez/Bartın', NULL, 'uploads/1779106820_6a0b0404c13e9_pexels-izafi-33322325.jpg', 'Ayağında yara var yakında olan biri yardım edebilirse iyi olur', 'acil', '05555555555', 'aktif'),
(4, 'kedi', 'Boncuk', '2026-05-19', 'disi', 'BARTIN', 'Bartın Üniversitesi Yaşam Merkezi', NULL, 'uploads/1779219111_6a0cbaa7d6973_kedi.jpg', 'İsmine duyarlıdır', 'kayip', '05551133112', 'aktif'),
(5, 'kedi', 'Aslan', '2026-05-19', 'disi', 'BARTIN', 'Bartın Üniversitesi Merkez Bartın', NULL, 'uploads/1779221495_6a0cc3f75ad9a_kedi2.jpg', 'Topallıyor yardım edebilecek varsa güzel olur', 'acil', '05623487965', 'aktif');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `kullanicilar`
--

CREATE TABLE `kullanicilar` (
  `id` int NOT NULL,
  `ad_soyad` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `sifre` varchar(255) NOT NULL,
  `telefon` varchar(15) DEFAULT NULL,
  `kayit_tarihi` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Tablo döküm verisi `kullanicilar`
--

INSERT INTO `kullanicilar` (`id`, `ad_soyad`, `email`, `sifre`, `telefon`, `kayit_tarihi`) VALUES
(1, 'Sudenur Kesim', 'sudenur@gmail.com', '$2y$10$IkantXC4bOzAYFW8XLUygO3Y4O1oAKR4AHtk74dIQ.ZkiEH/WV24O', '05111117474', '2026-05-18 12:14:47'),
(2, 'Sueda Çam', 'sueda@gmail.com', '$2y$10$gGXfTDTfNE.1Tw2MdS.yF.NfYK0qoN1pHGjEMHKbo2.t1/t5eZ3Ju', '05555555555', '2026-05-18 12:41:17'),
(3, 'Gaye Kuğumcu', 'gaye67@gmail.com', '$2y$10$s5vwZxmY0H9Rn/Ixb8SRFuO7.ATrC/IuLFPUEwfq0Z1sOvsZ1FUWa', '05112226767', '2026-05-19 14:39:12'),
(4, 'Sudenur Kesim', 'sudenur78@gmail.com', '$2y$10$Po43t1UOssznrRsZBC112OxWTj1GcdslT.4bgdaQfwal7oWm86BHC', '05112227878', '2026-05-19 16:24:33');

--
-- Dökümü yapılmış tablolar için indeksler
--

--
-- Tablo için indeksler `kayip_ilanlar`
--
ALTER TABLE `kayip_ilanlar`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `kullanicilar`
--
ALTER TABLE `kullanicilar`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Dökümü yapılmış tablolar için AUTO_INCREMENT değeri
--

--
-- Tablo için AUTO_INCREMENT değeri `kayip_ilanlar`
--
ALTER TABLE `kayip_ilanlar`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Tablo için AUTO_INCREMENT değeri `kullanicilar`
--
ALTER TABLE `kullanicilar`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
