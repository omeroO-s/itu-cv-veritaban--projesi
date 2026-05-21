CREATE DATABASE IF NOT EXISTS omer_sami_cv;
USE omer_sami_cv;

-- 1. Genel Bilgiler Tablosu
CREATE TABLE IF NOT EXISTS genel_bilgiler (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ad_soyad VARCHAR(100),
    unvan VARCHAR(100),
    tel VARCHAR(20),
    e_posta VARCHAR(100),
    linkedin VARCHAR(150),
    hakkimda TEXT
);

-- 2. Eğitim Bilgileri Tablosu
CREATE TABLE IF NOT EXISTS egitim (
    id INT AUTO_INCREMENT PRIMARY KEY,
    okul_adi VARCHAR(150),
    bolum VARCHAR(150),
    tarih_araligi VARCHAR(50)
);

-- 3. İş / Deneyim Bilgileri Tablosu
CREATE TABLE IF NOT EXISTS jobs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kurum_adi VARCHAR(150),
    rol VARCHAR(100),
    tarih_araligi VARCHAR(50),
    aciklama TEXT
);

-- 4. Yetkinlikler ve Bilgisayar Bilgisi Tablosu
CREATE TABLE IF NOT EXISTS yetkinlikler (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kategori VARCHAR(50), -- Siber Güvenlik, Dijital Araçlar, Kişisel vb.
    yetenek_adi VARCHAR(100)
);

-- 5. Sertifikalar Tablosu
CREATE TABLE IF NOT EXISTS sertifikalar (
    id INT AUTO_INCREMENT PRIMARY KEY,
    sertifika_adi VARCHAR(200),
    durum VARCHAR(100) -- Tamamlandı, Devam Ediyor vb.
);

-- ========================================================
-- ÖMER SAMİ ER - CV VERİLERİNİN EKNLENMESİ (INSERT)
-- ========================================================

INSERT INTO genel_bilgiler (ad_soyad, unvan, tel, e_posta, linkedin, hakkimda) VALUES
('Ömer Sami Er', 'İTÜ Siber Güvenlik Öğrencisi & Analist Adayı', '+90 506 534 53 49', 'omersamier6@gmail.com', 'linkedin.com/in/ömer-sami-er-389112335', 'Siber güvenlik alanında kendini geliştiren ve teknik merakı yüksek bir İTÜ öğrencisiyim. INFOSEC kulübünün CYBERCON etkinliğinde aktif görev alarak kriz yönetimi ve iletişim süreçlerini sahada tecrübe ettim. Erken yaşta edindiğim esnaflık tecrübesinin bana kattığı insan psikolojisi ve pratik iletişim becerilerini, siber güvenliğin \'sosyal mühendislik\' risklerini anlamak için değerli bir temel olarak görüyorum.');

INSERT INTO egitim (okul_adi, bolum, tarih_araligi) VALUES
('İstanbul Teknik Üniversitesi', 'Siber Güvenlik Analistliği ve Operatörlüğü Ön Lisans', '2024 - 2027');

INSERT INTO jobs (kurum_adi, rol, tarih_araligi, aciklama) VALUES
('İTÜ INFOSEC Kulübü (CYBERCON)', 'Kongre Organizasyon Ekibi & Sunucu', 'Ocak 2026', 'Türkiye\'nin önde gelen siber güvenlik uzmanlarını buluşturan 3 günlük CYBERCON kongresinin operasyonel planlama süreçlerinde aktif rol aldım. Sahne sunuculuğu yaparak canlı yayın akışını yönettim ve teknik altyapı koordinasyonunu sağladım.'),
('YouTube', 'Dijital İçerik Üreticisi (Global)', '2021 - Günümüz', 'ABD ve İngiltere hedef kitlelerine yönelik global projeler. YouTube algoritma pratikleri, veri analizleri ve Adobe Premiere Pro / DaVinci Resolve ile uçtan uca video kurgu süreçlerinin yönetimi.');

INSERT INTO yetkinlikler (kategori, yetenek_adi) VALUES
('Siber Güvenlik', 'Ağ Güvenliği Temelleri, TCP/IP, Linux (Kali/Ubuntu), Sızma Testi (Pentest) Temelleri'),
('Dijital Araçlar', 'Hedef Kitle Analizi, Adobe Premiere Pro, DaVinci Resolve'),
('Kişisel', 'Sosyal Mühendislik Analizi, Kriz Yönetimi, Etkili İletişim, Takım Çalışması');

INSERT INTO sertifikalar (sertifika_adi, durum) VALUES
('Siber Vatan: Siber Güvenlik Uzman Yetiştirme Programı (Kalkınma Ajansı Destekli)', 'Devam Ediyor'),
('Cisco Academy: Etik Hackerlık ve Sızma Testi Eğitimi', 'Aktif Eğitim Sürecinde'),
('Udemy: Sıfırdan Siber Güvenlik Uzmanlığı Eğitimi', '%60 Tamamlandı'),
('Hackviser: Ağ Temelleri, Siber Güvenliğe Giriş ve Linux Temelleri', 'Devam Ediyor, 2026');