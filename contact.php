<?php
include 'db.php';
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Validate CSRF token
    if (!isset($_POST['csrf_token']) || !validateCSRFToken($_POST['csrf_token'])) {
        logSecurityEvent('CSRF_TOKEN_INVALID', 'Invalid CSRF token on contact form');
        $message = "Güvenlik hatası. Lütfen sayfayı yenilenleyin.";
    } else {
        $name = sanitizeInput($_POST['name']);
        $email = sanitizeInput($_POST['email']);
        $subject = sanitizeInput($_POST['subject']);
        $message_body = sanitizeInput($_POST['message']);

        // Validate input
        if (empty($name) || empty($email) || empty($subject) || empty($message_body)) {
            $message = "Lütfen tüm alanları doldurun.";
        } elseif (!validateEmail($email)) {
            $message = "Geçerli bir email adresi girin.";
        } elseif (strlen($message_body) > 1000) {
            $message = "Mesaj çok uzun. Lütfen 1000 karakterden az yazın.";
        } else {
            try {
                // Save contact message to database
                $sql = "INSERT INTO contact_messages (name, email, subject, message) VALUES (?, ?, ?, ?)";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("ssss", $name, $email, $subject, $message_body);
                
                if ($stmt->execute()) {
                    $message = "Teşekkürler $name, mesajınız başarıyla gönderildi! En kısa sürede size dönüş yapacağız.";
                    logSecurityEvent('CONTACT_MESSAGE_SENT', 'Contact message sent by: ' . $email);
                } else {
                    $message = "Mesaj gönderilirken bir hata oluştu. Lütfen tekrar deneyin.";
                    error_log("Contact form error: " . $stmt->error);
                }
                
                $stmt->close();
                
            } catch (Exception $e) {
                $message = "Bir hata oluştu. Lütfen tekrar deneyin.";
                error_log("Contact form exception: " . $e->getMessage());
            }
        }
    }
    
    // Regenerate CSRF token
    regenerateCSRFToken();
}

// Page configuration
$page_title = 'HappyPulse - İletişim';
$show_menu = true;

include 'includes/header.php';
?>

<div class="contact-container">
    <h2>İletişim</h2>

    <?php if ($message != "") { echo "<p class='contact-message'>$message</p>"; } ?>

    <form method="POST" action="contact.php">
        <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
        
        <label>Adınız:</label>
        <input type="text" name="name" required maxlength="100">

        <label>E-posta:</label>
        <input type="email" name="email" required maxlength="100">

        <label>Konu:</label>
        <input type="text" name="subject" required maxlength="200">

        <label>Mesajınız:</label>
        <textarea name="message" rows="5" required maxlength="1000" placeholder="Mesajınızı buraya yazın... (max 1000 karakter)"></textarea>

        <button type="submit">Gönder</button>
    </form>
</div>

<?php include 'includes/footer.php'; ?>
