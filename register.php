<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
include 'db.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Validate CSRF token
    if (!isset($_POST['csrf_token']) || !validateCSRFToken($_POST['csrf_token'])) {
        logSecurityEvent('CSRF_TOKEN_INVALID', 'Invalid CSRF token on registration attempt');
        $message = "Güvenlik hatası. Lütfen sayfayı yenilenleyin.";
    } else {
        $username = sanitizeInput($_POST['username']);
        $email = sanitizeInput($_POST['email']);
        $password = $_POST['password'];
        $confirm_password = $_POST['confirm_password'];

        // Validate input
        if (empty($username) || empty($email) || empty($password) || empty($confirm_password)) {
            $message = "Lütfen tüm alanları doldurun.";
        } elseif (!validateEmail($email)) {
            $message = "Geçerli bir email adresi girin.";
        } elseif (strlen($password) < 6) {
            $message = "Şifre en az 6 karakter olmalıdır.";
        } elseif ($password !== $confirm_password) {
            $message = "Şifreler eşleşmiyor!";
        } else {
        // Check if email already exists
        $check_sql = "SELECT id FROM users WHERE email = ?";
        $check_stmt = $conn->prepare($check_sql);
        $check_stmt->bind_param("s", $email);
        $check_stmt->execute();
        $check_result = $check_stmt->get_result();
        
        if ($check_result->num_rows > 0) {
            $message = "Bu email adresi zaten kayıtlı!";
            $check_stmt->close();
        } else {
            $check_stmt->close();
            
            // Hash password securely
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            // Insert new user
            $sql = "INSERT INTO users (username, email, password) VALUES (?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("sss", $username, $email, $hashed_password);

            if ($stmt->execute()) {
                header("Location: login.php?registered=1");
                exit();
            } else {
                $message = "Kayıt sırasında hata oluştu: " . $stmt->error;
            }
            $stmt->close();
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
    <title>HappyPulse - Kayıt Ol</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<header>
    <div class="logo">
        <a href="index.php">
            <img src="images/logo.png" alt="HappyPulse Logo" width="270" height="auto">
        </a>
    </div>
</header>
<main>
    <form action="register.php" method="post">
        <h2>Kayıt Ol</h2>
        <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
        <input type="text" name="username" placeholder="Kullanıcı Adı" required minlength="3" maxlength="50">
        <input type="email" name="email" placeholder="Email" required maxlength="100">
        <input type="password" name="password" placeholder="Şifre (min 6 karakter)" required minlength="6">
        <input type="password" name="confirm_password" placeholder="Şifre Tekrar" required minlength="6">
        <button type="submit">Kayıt Ol</button>
        
        <?php if ($message != ""): ?>
            <p class="message"><?php echo htmlspecialchars($message); ?></p>
        <?php endif; ?>
        
        <p style="margin-top: 10px;">Zaten hesabın var mı? <a href="login.php">Giriş Yap</a></p>
    </form>
</main>

<footer>
    <p>&copy; 2025 HappyPulse. Tüm Hakları Saklıdır.</p>
</footer>
</body>
</html>
