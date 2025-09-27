<?php
require_once 'includes/security.php';

// Page configuration
$page_title = 'HappyPulse - Hakkımızda';
$show_menu = true;

include 'includes/header.php';
?>

<section class="about-section">
    <h2>HappyPulse Hakkında</h2>
    <p>HappyPulse, duygularınızı ifade edebileceğiniz dijital bir günlük platformudur.</p>
    <p>Ruh halinizi günlük olarak kaydedebilir, grafiklerle gelişiminizi izleyebilir ve kendinizi daha yakından tanıyabilirsiniz.</p>
    <p>Hem web hem de mobil sürümleriyle HappyPulse, hayatınızın her anında yanınızda olmayı hedefler.</p>

    <div class="about-cards">
        <div class="card">
            <h3>💙 Duygularına Değer Ver</h3>
            <p>Kendini ifade etmenin en güvenli yolunu bul. Ruh halin bizim için önemli.</p>
        </div>
        <div class="card">
            <h3>📊 Takip Et</h3>
            <p>Zaman içindeki ruhsal değişimlerini kolayca gözlemleyerek farkındalığını artır.</p>
        </div>
        <div class="card">
            <h3>🌍 Her Yerde Yanında</h3>
            <p>Mobil ve web platformları sayesinde her an duygularını kaydedebilirsin.</p>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
