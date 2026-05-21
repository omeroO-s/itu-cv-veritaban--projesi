<?php
// Veritabanı bağlantısını dahil ediyoruz
require_once 'db.php';

// 1. Genel Bilgileri Çek
$genelSorgu = $pdo->query("SELECT * FROM genel_bilgiler LIMIT 1");
$genel = $genelSorgu->fetch(PDO::FETCH_ASSOC);

// 2. Eğitim Bilgilerini Çek
$egitimSorgu = $pdo->query("SELECT * FROM egitim ORDER BY id DESC");
$egitimler = $egitimSorgu->fetchAll(PDO::FETCH_ASSOC);

// 3. İş/Deneyim Bilgilerini Çek (HOCANIN İSTEDİĞİ ÖZEL SORGU)
$jobSorgu = $pdo->query("SELECT * FROM jobs ORDER BY id DESC");
$isler = $jobSorgu->fetchAll(PDO::FETCH_ASSOC);

// 4. Yetkinlikleri Çek
$yetkinlikSorgu = $pdo->query("SELECT * FROM yetkinlikler");
$yetkinlikler = $yetkinlikSorgu->fetchAll(PDO::FETCH_ASSOC);

// 5. Sertifikaları Çek
$sertifikaSorgu = $pdo->query("SELECT * FROM sertifikalar");
$sertifikalar = $sertifikaSorgu->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($genel['ad_soyad']); ?> - CV</title>
    <style>
        :root {
            --bg-color: #0f172a;
            --card-bg: #1e293b;
            --text-main: #f8fafc;
            --text-muted: #94a3b8;
            --accent: #38bdf8;
            --border: #334155;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--bg-color);
            color: var(--text-main);
            margin: 0;
            padding: 40px 20px;
            display: flex;
            justify-content: center;
        }
        .container {
            max-width: 800px;
            width: 100%;
        }
        header {
            text-align: center;
            margin-bottom: 40px;
            border-bottom: 2px solid var(--border);
            padding-bottom: 20px;
        }
        h1 { margin: 0 0 10px 0; color: var(--accent); font-size: 2.5rem; }
        .subtitle { font-size: 1.2rem; color: var(--text-muted); margin-bottom: 15px; }
        .contact-info { font-size: 0.95rem; color: var(--text-muted); }
        .contact-info span { margin: 0 10px; }
        
        section {
            background: var(--card-bg);
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 25px;
            margin-bottom: 25px;
        }
        h2 {
            margin-top: 0;
            color: var(--accent);
            border-bottom: 1px solid var(--border);
            padding-bottom: 8px;
            font-size: 1.5rem;
        }
        .item {
            margin-bottom: 20px;
        }
        .item:last-child { margin-bottom: 0; }
        .item-header {
            display: flex;
            justify-content: space-between;
            font-weight: bold;
            color: var(--text-main);
            margin-bottom: 5px;
        }
        .item-sub { color: var(--accent); font-style: italic; font-size: 0.95rem; }
        .duration { color: var(--text-muted); font-size: 0.9rem; }
        p { color: var(--text-muted); line-height: 1.6; margin: 8px 0 0 0; }
        
        ul { margin: 10px 0 0 0; padding-left: 20px; color: var(--text-muted); }
        li { margin-bottom: 5px; line-height: 1.5; }
        .badge {
            background: var(--border);
            color: var(--accent);
            padding: 4px 10px;
            border-radius: 4px;
            font-size: 0.85rem;
            display: inline-block;
            margin-top: 5px;
        }
    </style>
</head>
<body>

<div class="container">

    <header>
        <h1><?php echo htmlspecialchars($genel['ad_soyad']); ?></h1>
        <div class="subtitle"><?php echo htmlspecialchars($genel['unvan']); ?></div>
        <div class="contact-info">
            <span>📞 <?php echo htmlspecialchars($genel['tel']); ?></span> | 
            <span>📧 <?php echo htmlspecialchars($genel['e_posta']); ?></span> <br><br>
            <span>🔗 <?php echo htmlspecialchars($genel['linkedin']); ?></span>
        </div>
    </header>

    <section>
        <h2>Hakkımda</h2>
        <p><?php echo htmlspecialchars($genel['hakkimda']); ?></p>
    </section>

    <section>
        <h2>Eğitim Bilgileri</h2>
        <?php foreach($egitimler as $edu): ?>
            <div class="item">
                <div class="item-header">
                    <span><?php echo htmlspecialchars($edu['okul_adi']); ?></span>
                    <span class="duration"><?php echo htmlspecialchars($edu['tarih_araligi']); ?></span>
                </div>
                <div class="item-sub"><?php echo htmlspecialchars($edu['bolum']); ?></div>
            </div>
        <?php endforeach; ?>
    </section>

    <section>
        <h2>İş ve Deneyim Bilgileri</h2>
        <?php foreach($isler as $job): ?>
            <div class="item">
                <div class="item-header">
                    <span><?php echo htmlspecialchars($job['kurum_adi']); ?></span>
                    <span class="duration"><?php echo htmlspecialchars($job['tarih_araligi']); ?></span>
                </div>
                <div class="item-sub"><?php echo htmlspecialchars($job['rol']); ?></div>
                <p><?php echo htmlspecialchars($job['aciklama']); ?></p>
            </div>
        <?php endforeach; ?>
    </section>

    <section>
        <h2>Yetkinlikler & Bilgisayar Bilgisi</h2>
        <?php foreach($yetkinlikler as $yet): ?>
            <div class="item" style="margin-bottom: 15px;">
                <strong><?php echo htmlspecialchars($yet['kategori']); ?>:</strong>
                <span><?php echo htmlspecialchars($yet['yetenek_adi']); ?></span>
            </div>
        <?php endforeach; ?>
    </section>

    <section>
        <h2>Sertifikalar ve Eğitimler</h2>
        <ul>
            <?php foreach($sertifikalar as $sert): ?>
                <li>
                    <strong><?php echo htmlspecialchars($sert['sertifika_adi']); ?></strong> 
                    <span class="badge"><?php echo htmlspecialchars($sert['durum']); ?></span>
                </li>
            <?php endforeach; ?>
        </ul>
    </section>

</div>

</body>
</html>