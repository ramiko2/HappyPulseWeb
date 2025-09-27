<?php
// HappyPulse Setup Script
// This script helps users set up the application

error_reporting(E_ALL);
ini_set('display_errors', 1);

$errors = [];
$warnings = [];
$success = [];

// Check PHP version
if (version_compare(PHP_VERSION, '7.4.0', '<')) {
    $errors[] = "PHP 7.4 veya üzeri gereklidir. Mevcut versiyon: " . PHP_VERSION;
} else {
    $success[] = "PHP versiyonu uygun: " . PHP_VERSION;
}

// Check required extensions
$required_extensions = ['mysqli', 'session', 'json', 'mbstring'];
foreach ($required_extensions as $ext) {
    if (!extension_loaded($ext)) {
        $errors[] = "Gerekli PHP eklentisi eksik: " . $ext;
    } else {
        $success[] = "PHP eklentisi mevcut: " . $ext;
    }
}

// Check directories and create if needed
$required_dirs = ['logs', 'uploads', 'config', 'includes', 'database'];
foreach ($required_dirs as $dir) {
    if (!is_dir($dir)) {
        if (mkdir($dir, 0755, true)) {
            $success[] = "Klasör oluşturuldu: " . $dir;
        } else {
            $errors[] = "Klasör oluşturulamadı: " . $dir;
        }
    } else {
        $success[] = "Klasör mevcut: " . $dir;
    }
}

// Check file permissions
$writable_dirs = ['logs', 'uploads'];
foreach ($writable_dirs as $dir) {
    if (is_dir($dir) && !is_writable($dir)) {
        $warnings[] = "Klasör yazılabilir değil: " . $dir . " (İzin: " . substr(sprintf('%o', fileperms($dir)), -4) . ")";
    } else if (is_dir($dir)) {
        $success[] = "Klasör yazılabilir: " . $dir;
    }
}

// Check database connection
try {
    $servername = "localhost";
    $username = "root";
    $password = "";
    
    $conn = new mysqli($servername, $username, $password);
    
    if ($conn->connect_error) {
        $errors[] = "MySQL bağlantısı başarısız: " . $conn->connect_error;
    } else {
        $success[] = "MySQL bağlantısı başarılı";
        
        // Check if database exists
        $result = $conn->query("SHOW DATABASES LIKE 'happypulse_db'");
        if ($result->num_rows == 0) {
            $warnings[] = "happypulse_db veritabanı bulunamadı. database/schema.sql dosyasını import etmeyi unutmayın!";
        } else {
            $success[] = "happypulse_db veritabanı mevcut";
        }
    }
    $conn->close();
    
} catch (Exception $e) {
    $errors[] = "Veritabanı kontrolü sırasında hata: " . $e->getMessage();
}

// Check config files
$config_files = [
    'config/config.php' => 'Uygulama ayarları',
    'includes/security.php' => 'Güvenlik fonksiyonları',
    'includes/header.php' => 'Ortak header',
    'includes/footer.php' => 'Ortak footer',
    'database/schema.sql' => 'Veritabanı şeması'
];

foreach ($config_files as $file => $desc) {
    if (!file_exists($file)) {
        $errors[] = "Gerekli dosya eksik: " . $file . " (" . $desc . ")";
    } else {
        $success[] = "Dosya mevcut: " . $file;
    }
}

// Generate random security key if not exists
$security_key_file = 'config/security_key.php';
if (!file_exists($security_key_file)) {
    $security_key = bin2hex(random_bytes(32));
    $key_content = "<?php\n// Automatically generated security key\ndefine('APP_SECURITY_KEY', '$security_key');\n?>";
    
    if (file_put_contents($security_key_file, $key_content)) {
        $success[] = "Güvenlik anahtarı oluşturuldu: " . $security_key_file;
    } else {
        $warnings[] = "Güvenlik anahtarı oluşturulamadı: " . $security_key_file;
    }
}

?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HappyPulse - Kurulum</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 20px;
            background-color: #f5f5f5;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            background-color: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        h1 {
            color: #2c3e50;
            text-align: center;
            margin-bottom: 30px;
        }
        .status-section {
            margin-bottom: 30px;
        }
        .status-section h2 {
            border-bottom: 2px solid #3498db;
            padding-bottom: 10px;
            color: #2c3e50;
        }
        .status-item {
            padding: 10px;
            margin: 5px 0;
            border-radius: 5px;
            border-left: 4px solid;
        }
        .success {
            background-color: #d4edda;
            border-left-color: #28a745;
            color: #155724;
        }
        .warning {
            background-color: #fff3cd;
            border-left-color: #ffc107;
            color: #856404;
        }
        .error {
            background-color: #f8d7da;
            border-left-color: #dc3545;
            color: #721c24;
        }
        .setup-steps {
            background-color: #e9ecef;
            padding: 20px;
            border-radius: 5px;
            margin-top: 30px;
        }
        .setup-steps h3 {
            color: #495057;
            margin-top: 0;
        }
        .setup-steps ol {
            padding-left: 20px;
        }
        .setup-steps li {
            margin-bottom: 10px;
            line-height: 1.5;
        }
        .footer {
            text-align: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #dee2e6;
            color: #6c757d;
        }
        .btn {
            display: inline-block;
            padding: 10px 20px;
            background-color: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin-top: 20px;
        }
        .btn:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🌟 HappyPulse Kurulum Kontrolü</h1>
        
        <?php if (!empty($success)): ?>
        <div class="status-section">
            <h2>✅ Başarılı Kontroller</h2>
            <?php foreach ($success as $item): ?>
                <div class="status-item success">✓ <?php echo htmlspecialchars($item); ?></div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
        
        <?php if (!empty($warnings)): ?>
        <div class="status-section">
            <h2>⚠️ Uyarılar</h2>
            <?php foreach ($warnings as $item): ?>
                <div class="status-item warning">⚠ <?php echo htmlspecialchars($item); ?></div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
        
        <?php if (!empty($errors)): ?>
        <div class="status-section">
            <h2>❌ Hatalar</h2>
            <?php foreach ($errors as $item): ?>
                <div class="status-item error">✗ <?php echo htmlspecialchars($item); ?></div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
        
        <div class="setup-steps">
            <h3>📋 Kurulum Adımları</h3>
            <ol>
                <li><strong>XAMPP/WAMP Kurulumu:</strong> Apache ve MySQL servislerini başlatın</li>
                <li><strong>Veritabanı Kurulumu:</strong> phpMyAdmin'e gidin ve <code>database/schema.sql</code> dosyasını import edin</li>
                <li><strong>Dosya İzinleri:</strong> <code>logs/</code> ve <code>uploads/</code> klasörlerine yazma izni verin</li>
                <li><strong>Konfigürasyon:</strong> <code>config/config.php</code> dosyasındaki ayarları kontrol edin</li>
                <li><strong>Test:</strong> Ana sayfaya giderek uygulamanın çalıştığını kontrol edin</li>
            </ol>
        </div>
        
        <?php if (empty($errors)): ?>
            <div style="text-align: center;">
                <h3 style="color: #28a745;">🎉 Kurulum Hazır!</h3>
                <p>Tüm kontroller başarılı. Uygulamayı kullanmaya başlayabilirsiniz.</p>
                <a href="index.php" class="btn">Ana Sayfaya Git</a>
            </div>
        <?php else: ?>
            <div style="text-align: center;">
                <h3 style="color: #dc3545;">⚠️ Kurulum Tamamlanmadı</h3>
                <p>Lütfen yukarıdaki hataları düzeltin ve sayfayı yenileyin.</p>
                <button onclick="location.reload()" class="btn">Yeniden Kontrol Et</button>
            </div>
        <?php endif; ?>
        
        <div class="footer">
            <p>HappyPulse v1.0.0 - Kurulum Scripti</p>
            <p>Destek için: <a href="mailto:support@happypulse.com">support@happypulse.com</a></p>
        </div>
    </div>
</body>
</html> 