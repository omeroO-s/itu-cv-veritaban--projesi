# Ömer Sami Er - Dinamik CV Web Sitesi Projesi

Bu proje, bir CV web sitesinin içeriğinin dinamik olarak bir ilişkisel veri tabanından (MySQL) çekilmesi ve nesne tabanlı sorgularla ekrana basılması amacıyla geliştirilmiş bir dönem ödevidir.

## 🛠️ Kullanılan Teknolojiler
- **Frontend:** HTML5, CSS3, JavaScript
- **Backend:** PHP (PDO Veri Tabanı Sürücüsü)
- **Veri Tabanı:** MySQL & DataGrip (Yönetim ve Diyagram için)

## 📊 Veri Tabanı Mimarisi ve Sorgular
Projede genel bilgiler, eğitim, deneyim (jobs), yetkinlikler ve sertifikalar için ayrı tablolar oluşturulmuştur. 

Hocamızın özellikle belirttiği dinamik sıralama sorgusu projenin `index.php` dosyasında şu şekilde tetiklenmiştir:
```php
// İş/Deneyim bilgilerini sondan başa doğru sıralayarak çeken sorgu:
$jobSorgu = $pdo->query("SELECT * FROM jobs ORDER BY id DESC");
