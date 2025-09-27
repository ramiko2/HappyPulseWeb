<?php
// Common header for all pages
if (!isset($_SESSION)) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title><?php echo isset($page_title) ? $page_title : 'HappyPulse'; ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" type="text/css" href="css/<?php echo isset($css_file) ? $css_file : 'styles.css'; ?>">
    <?php if (isset($extra_css)): ?>
        <?php foreach ($extra_css as $css): ?>
            <link rel="stylesheet" href="<?php echo $css; ?>">
        <?php endforeach; ?>
    <?php endif; ?>
</head>
<body>

<!-- Simple Clean Header -->
<header class="simple-header">
    <div class="header-container">
        <!-- Logo -->
        <div class="logo">
            <a href="index.php">💙 HappyPulse</a>
        </div>

        <!-- Desktop Navigation -->
        <?php if (isset($show_menu) && $show_menu): ?>
        <nav class="desktop-nav">
            <a href="index.php" <?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'class="active"' : ''; ?>>Ana Sayfa</a>
            <a href="diary.php" <?php echo basename($_SERVER['PHP_SELF']) == 'diary.php' ? 'class="active"' : ''; ?>>Günlük Yaz</a>
            <a href="my_diaries.php" <?php echo basename($_SERVER['PHP_SELF']) == 'my_diaries.php' ? 'class="active"' : ''; ?>>Günlüklerim</a>
            <a href="statistics.php" <?php echo basename($_SERVER['PHP_SELF']) == 'statistics.php' ? 'class="active"' : ''; ?>>İstatistikler</a>
            <a href="about.php" <?php echo basename($_SERVER['PHP_SELF']) == 'about.php' ? 'class="active"' : ''; ?>>Hakkımızda</a>
            <a href="contact.php" <?php echo basename($_SERVER['PHP_SELF']) == 'contact.php' ? 'class="active"' : ''; ?>>İletişim</a>
        </nav>
        <?php endif; ?>

        <!-- User Actions -->
        <div class="user-actions">
            <?php if (isset($_SESSION['user_id'])): ?>
                <div class="user-menu">
                    <button class="user-btn" onclick="toggleUserDropdown()">👤 Menü</button>
                    <div class="user-dropdown" id="userDropdown">
                        <a href="my_diaries.php">📖 Günlüklerim</a>
                        <a href="statistics.php">📊 İstatistikler</a>
                        <hr>
                        <a href="logout.php">🚪 Çıkış</a>
                    </div>
                </div>
            <?php else: ?>
                <div class="auth-buttons">
                    <a href="login.php" class="btn-login">Giriş</a>
                    <a href="register.php" class="btn-signup">Kayıt Ol</a>
                </div>
            <?php endif; ?>
        </div>

        <!-- Mobile Hamburger -->
        <?php if (isset($show_menu) && $show_menu): ?>
        <button class="mobile-hamburger" onclick="toggleMobileMenu()" aria-label="Menü">
            <span></span>
            <span></span>
            <span></span>
        </button>
        <?php endif; ?>
    </div>

    <!-- Mobile Menu -->
    <?php if (isset($show_menu) && $show_menu): ?>
    <div class="mobile-menu" id="mobileMenu">
        <div class="mobile-menu-content">
            <a href="index.php">Ana Sayfa</a>
            <a href="diary.php">Günlük Yaz</a>
            <a href="my_diaries.php">Günlüklerim</a>
            <a href="statistics.php">İstatistikler</a>
            <a href="about.php">Hakkımızda</a>
            <a href="contact.php">İletişim</a>
            <hr>
            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="logout.php">Çıkış Yap</a>
            <?php else: ?>
                <a href="login.php">Giriş Yap</a>
                <a href="register.php">Kayıt Ol</a>
            <?php endif; ?>
        </div>
    </div>
    <?php endif; ?>
</header>

<script>
// Simple Mobile Menu Toggle
function toggleMobileMenu() {
    console.log('toggleMobileMenu çağrıldı!');
    const mobileMenu = document.getElementById('mobileMenu');
    const hamburger = document.querySelector('.mobile-hamburger');
    
    console.log('mobileMenu:', mobileMenu);
    console.log('hamburger:', hamburger);
    
    if (mobileMenu && hamburger) {
        if (mobileMenu.classList.contains('active')) {
            console.log('Menü kapatılıyor...');
            mobileMenu.classList.remove('active');
            hamburger.classList.remove('active');
            document.body.style.overflow = '';
        } else {
            console.log('Menü açılıyor...');
            mobileMenu.classList.add('active');
            hamburger.classList.add('active');
            document.body.style.overflow = 'hidden';
        }
    } else {
        console.log('Element bulunamadı!');
    }
}

// User Dropdown Toggle
function toggleUserDropdown() {
    const dropdown = document.getElementById('userDropdown');
    dropdown.classList.toggle('active');
}

// Close dropdowns when clicking outside
document.addEventListener('click', function(e) {
    const userMenu = document.querySelector('.user-menu');
    const userDropdown = document.getElementById('userDropdown');
    
    if (userMenu && !userMenu.contains(e.target)) {
        userDropdown.classList.remove('active');
    }
});

// Close mobile menu on resize
window.addEventListener('resize', function() {
    if (window.innerWidth > 768) {
        const mobileMenu = document.getElementById('mobileMenu');
        const hamburger = document.querySelector('.mobile-hamburger');
        if (mobileMenu) {
            mobileMenu.classList.remove('active');
            hamburger.classList.remove('active');
            document.body.style.overflow = '';
        }
    }
});
</script> 