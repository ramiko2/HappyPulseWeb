<?php
// HappyPulse Application Configuration

// Environment settings
define('DEVELOPMENT_MODE', true); // Set to false in production
define('APP_VERSION', '1.0.0');
define('APP_NAME', 'HappyPulse');

// Database configuration
define('DB_HOST', 'localhost');
define('DB_USERNAME', 'root');
define('DB_PASSWORD', '');
define('DB_NAME', 'happypulse_db');
define('DB_CHARSET', 'utf8mb4');

// Security settings
define('SESSION_LIFETIME', 1800); // 30 minutes
define('CSRF_TOKEN_LIFETIME', 3600); // 1 hour
define('MAX_LOGIN_ATTEMPTS', 5);
define('LOGIN_LOCKOUT_TIME', 900); // 15 minutes

// Content limits
define('MAX_DIARY_LENGTH', 1000);
define('MAX_MESSAGE_LENGTH', 1000);
define('MAX_USERNAME_LENGTH', 50);
define('MIN_PASSWORD_LENGTH', 6);

// File paths
define('LOG_PATH', 'logs/');
define('UPLOAD_PATH', 'uploads/');

// URL settings (adjust for your domain)
define('BASE_URL', 'http://localhost/HappyPulseWeb/');
define('ASSETS_URL', BASE_URL . 'assets/');

// Email settings (for future use)
define('SMTP_HOST', '');
define('SMTP_PORT', 587);
define('SMTP_USERNAME', '');
define('SMTP_PASSWORD', '');
define('FROM_EMAIL', 'noreply@happypulse.com');
define('FROM_NAME', 'HappyPulse');

// Application features
define('ENABLE_REGISTRATION', true);
define('ENABLE_CONTACT_FORM', true);
define('ENABLE_STATISTICS', true);

// Mood options
define('MOOD_OPTIONS', [
    'happy' => 'Mutlu',
    'sad' => 'Üzgün', 
    'angry' => 'Sinirli',
    'neutral' => 'Nötr'
]);

// Date and time settings
define('DEFAULT_TIMEZONE', 'Europe/Istanbul');
date_default_timezone_set(DEFAULT_TIMEZONE);

// Error reporting based on environment
if (DEVELOPMENT_MODE) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
    ini_set('log_errors', 1);
}

// Security headers
function setSecurityHeaders() {
    // Prevent clickjacking
    header('X-Frame-Options: DENY');
    
    // Prevent MIME type sniffing
    header('X-Content-Type-Options: nosniff');
    
    // XSS Protection
    header('X-XSS-Protection: 1; mode=block');
    
    // Referrer Policy
    header('Referrer-Policy: strict-origin-when-cross-origin');
    
    // Content Security Policy (basic)
    header("Content-Security-Policy: default-src 'self'; script-src 'self' 'unsafe-inline' https://cdn.jsdelivr.net https://cdnjs.cloudflare.com; style-src 'self' 'unsafe-inline' https://fonts.googleapis.com https://cdnjs.cloudflare.com; font-src 'self' https://fonts.gstatic.com; img-src 'self' data:;");
    
    // HTTPS redirect in production
    if (!DEVELOPMENT_MODE && !isset($_SERVER['HTTPS'])) {
        header('Location: https://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'], true, 301);
        exit();
    }
}

// Set security headers
setSecurityHeaders();

// Helper function to get config value
function getConfig($key, $default = null) {
    return defined($key) ? constant($key) : $default;
}
?> 