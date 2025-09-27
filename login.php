<?php
include 'db.php';

$message = "";
$success_message = "";

// Check for registration success message
if (isset($_GET['registered']) && $_GET['registered'] == '1') {
    $success_message = "Kayıt başarılı! Şimdi giriş yapabilirsiniz.";
}

// Check for logout message
if (isset($_GET['logout']) && $_GET['logout'] == '1') {
    $success_message = "Başarıyla çıkış yaptınız.";
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Validate CSRF token
    if (!isset($_POST['csrf_token']) || !validateCSRFToken($_POST['csrf_token'])) {
        logSecurityEvent('CSRF_TOKEN_INVALID', 'Invalid CSRF token on login attempt');
        $message = "Güvenlik hatası. Lütfen sayfayı yenilenleyin.";
    } else {
        $email = sanitizeInput($_POST['email']);
        $password = $_POST['password'];

        // Validate input
        if (empty($email) || empty($password)) {
            $message = "Lütfen tüm alanları doldurun.";
        } elseif (!validateEmail($email)) {
            $message = "Geçerli bir email adresi girin.";
        } else {
            try {
                // Check user in database
                $sql = "SELECT id, username, password, is_active, last_login FROM users WHERE email = ?";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("s", $email);
                $stmt->execute();
                $result = $stmt->get_result();

                if ($result->num_rows === 1) {
                    $user = $result->fetch_assoc();
                    
                    // Check if user is active
                    if (!$user['is_active']) {
                        $message = "Hesabınız deaktif edilmiş. Lütfen destek ile iletişime geçin.";
                        logSecurityEvent('LOGIN_ATTEMPT_INACTIVE_USER', 'Login attempt for inactive user: ' . $email);
                    } elseif (password_verify($password, $user['password'])) {
                        // Login successful
                        $_SESSION['user_id'] = $user['id'];
                        $_SESSION['username'] = $user['username'];
                        
                        // Update last login
                        $update_sql = "UPDATE users SET last_login = NOW() WHERE id = ?";
                        $update_stmt = $conn->prepare($update_sql);
                        $update_stmt->bind_param("i", $user['id']);
                        $update_stmt->execute();
                        $update_stmt->close();
                        
                        // Log successful login
                        logSecurityEvent('LOGIN_SUCCESS', 'User logged in: ' . $user['username']);
                        
                        // Regenerate session ID for security
                        session_regenerate_id(true);
                        
                        // Check for redirect parameter
                        $redirect = isset($_GET['redirect']) ? $_GET['redirect'] : 'index.php';
                        $redirect = filter_var($redirect, FILTER_SANITIZE_URL);
                        
                        header("Location: " . $redirect);
                        exit();
                    } else {
                        $message = "Hatalı email veya şifre!";
                        logSecurityEvent('LOGIN_FAILED', 'Failed login attempt for email: ' . $email);
                    }
                } else {
                    $message = "Hatalı email veya şifre!";
                    logSecurityEvent('LOGIN_FAILED', 'Login attempt for non-existent email: ' . $email);
                }
                
                $stmt->close();
                
            } catch (Exception $e) {
                error_log("Login error: " . $e->getMessage());
                $message = "Bir hata oluştu. Lütfen tekrar deneyin.";
            }
        }
    }
    
    // Regenerate CSRF token after failed attempt
    regenerateCSRFToken();
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HappyPulse - Giriş Yap</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<header>
    <div class="logo">
            <img src="images/logo.png" alt="HappyPulse Logo" width="270" height="auto">
        </a>
    </div>
</header>

    <form action="login.php" method="post">
        <h2>Giriş Yap</h2>
        
        <?php if ($success_message): ?>
            <p style="color: green; text-align: center;"><?php echo htmlspecialchars($success_message); ?></p>
        <?php endif; ?>
        
        <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
        <input type="email" name="email" placeholder="Email" required maxlength="100">
        <input type="password" name="password" placeholder="Şifre" required>
        <button type="submit">Giriş Yap</button>

        <?php if ($message): ?>
            <p class="message"><?php echo htmlspecialchars($message); ?></p>
        <?php endif; ?>

        <p>Hesabın yok mu? <a href="register.php">Kayıt Ol</a></p>
    </form>

    <footer>
        <p>&copy; 2025 HappyPulse. Tüm Hakları Saklıdır.</p>
    </footer>
</body>
</html>
