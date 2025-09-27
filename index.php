<?php
require_once 'includes/security.php';

// Page configuration
$page_title = 'HappyPulse - Anasayfa';
$show_menu = true;

include 'includes/header.php';
?>

<div class="hero">
<div class="hero-content">
            <div class="hero-badge">
                <span>💙 HappyPulse</span>
            </div>
            <h1 class="hero-title">
                Duygularınla Bağlantı Kur,<br>
                <span class="gradient-text">Kendini Keşfet</span>
            </h1>
            <p class="hero-subtitle">
                Modern ve güvenli dijital günlük platformu ile ruh halini takip et, 
                duygusal gelişimini gözlemle ve her anını değerli kıl.
            </p>
            
            <div class="hero-stats">
                <div class="stat-item">
                    <div class="stat-number">365</div>
                    <div class="stat-label">Gün Destek</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">4</div>
                    <div class="stat-label">Ruh Hali</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">∞</div>
                    <div class="stat-label">Fırsat</div>
                </div>
            </div>
            
            <div class="hero-actions">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <a href="diary.php" class="btn btn-primary">
                        <i class="fas fa-edit"></i>
                        Günlük Yaz
                    </a>
                    <a href="statistics.php" class="btn btn-secondary">
                        <i class="fas fa-chart-pie"></i>
                        İstatistikler
                    </a>
                <?php else: ?>
                    <a href="register.php" class="btn btn-primary">
                        <i class="fas fa-user-plus"></i>
                        Hemen Başla
                    </a>
                    <a href="login.php" class="btn btn-secondary">
                        <i class="fas fa-sign-in-alt"></i>
                        Giriş Yap
                    </a>
                <?php endif; ?>
            </div>
        </div>
        
        <div class="hero-visual">
            <div class="floating-cards">
                <div class="mood-card happy">
                    <div class="mood-icon">😊</div>
                    <div class="mood-text">Mutlu</div>
                </div>
                <div class="mood-card neutral">
                    <div class="mood-icon">😐</div>
                    <div class="mood-text">Nötr</div>
                </div>
                <div class="mood-card sad">
                    <div class="mood-icon">😢</div>
                    <div class="mood-text">Üzgün</div>
                </div>
                <div class="mood-card angry">
                    <div class="mood-icon">😡</div>
                    <div class="mood-text">Sinirli</div>
                </div>
            </div>
        </div>
</div>

<!-- Features Section -->
<section class="features-section">
    <div class="container">
        <div class="section-header">
            <h2>Neden HappyPulse?</h2>
            <p>Modern yaklaşımla duygusal sağlığınızı destekliyoruz</p>
        </div>
        
        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-heart"></i>
                </div>
                <h3>Duygusal Farkındalık</h3>
                <p>Günlük ruh hali takibi ile duygusal değişimlerinizi gözlemleyin ve kendinizi daha iyi tanıyın.</p>
                <div class="feature-link">
                    <a href="diary.php">Günlük Yazmaya Başla →</a>
                </div>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-chart-line"></i>
                </div>
                <h3>Görsel İstatistikler</h3>
                <p>Interaktif grafiklerle ruh hali trendlerinizi takip edin ve gelişim alanlarınızı belirleyin.</p>
                <div class="feature-link">
                    <a href="statistics.php">İstatistikleri Görüntüle →</a>
                </div>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <h3>Güvenli & Özel</h3>
                <p>Verileriniz şifrelenerek korunur. Sadece siz erişebilirsiniz, tamamen mahremiyete saygılı.</p>
                <div class="feature-link">
                    <a href="about.php">Güvenlik Hakkında →</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- How It Works Section -->
<section class="how-it-works">
    <div class="container">
        <div class="section-header">
            <h2>Nasıl Çalışır?</h2>
            <p>3 basit adımda duygusal yolculuğunuza başlayın</p>
        </div>
        
        <div class="steps-container">
            <div class="step">
                <div class="step-number">1</div>
                <div class="step-content">
                    <h3>Kayıt Ol</h3>
                    <p>Hızlı ve kolay kayıt işlemi ile hesabınızı oluşturun</p>
                </div>
            </div>
            
            <div class="step-arrow">→</div>
            
            <div class="step">
                <div class="step-number">2</div>
                <div class="step-content">
                    <h3>Günlük Yaz</h3>
                    <p>Her gün ruh halinizi seçin ve duygularınızı yazın</p>
                </div>
            </div>
            
            <div class="step-arrow">→</div>
            
            <div class="step">
                <div class="step-number">3</div>
                <div class="step-content">
                    <h3>Gelişimi İzle</h3>
                    <p>İstatistiklerle duygusal yolculuğunuzu takip edin</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Testimonials Section -->
<section class="testimonials">
    <div class="container">
        <div class="section-header">
            <h2>Kullanıcı Deneyimleri</h2>
            <p>HappyPulse ile hayatlarını değiştiren kullanıcılarımızdan</p>
        </div>
        
        <div class="testimonials-grid">
            <div class="testimonial-card">
                <div class="quote">"</div>
                <p>HappyPulse sayesinde duygusal değişimlerimi daha iyi anlıyorum. Grafiklerdeki iyileşme beni çok motive ediyor!</p>
                <div class="author">
                    <div class="author-avatar">👩</div>
                    <div class="author-info">
                        <strong>Elif K.</strong>
                        <span>3 aylık kullanıcı</span>
                    </div>
                </div>
            </div>
            
            <div class="testimonial-card">
                <div class="quote">"</div>
                <p>Günlük yazma alışkanlığım olmamıştı. HappyPulse ile bu rutini edindim ve kendimi çok daha iyi hissediyorum.</p>
                <div class="author">
                    <div class="author-avatar">👨</div>
                    <div class="author-info">
                        <strong>Mehmet A.</strong>
                        <span>6 aylık kullanıcı</span>
                    </div>
                </div>
            </div>
            
            <div class="testimonial-card">
                <div class="quote">"</div>
                <p>Regl dönemindeki ruh hali değişikliklerimi takip etmek için mükemmel. Artık kendimi daha iyi anlıyorum.</p>
                <div class="author">
                    <div class="author-avatar">👩‍🦰</div>
                    <div class="author-info">
                        <strong>Ayşe T.</strong>
                        <span>1 yıllık kullanıcı</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
