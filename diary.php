<?php
include 'db.php';

// Require user to be logged in
requireLogin();

error_reporting(E_ALL);
ini_set('display_errors', 1);

// Page configuration
$page_title = 'HappyPulse - Günlük Yaz';
$show_menu = true;

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Validate CSRF token
    if (!isset($_POST['csrf_token']) || !validateCSRFToken($_POST['csrf_token'])) {
        logSecurityEvent('CSRF_TOKEN_INVALID', 'Invalid CSRF token on diary entry attempt');
        $message = "Güvenlik hatası. Lütfen sayfayı yenilenleyin.";
    } else {
        $mood = isset($_POST['mood']) ? sanitizeInput($_POST['mood']) : '';
        $note = isset($_POST['note']) ? sanitizeInput($_POST['note']) : '';
        $user_id = $_SESSION['user_id'];

        // Validate mood value
        $valid_moods = ['happy', 'sad', 'angry', 'neutral'];
        
        if (empty($mood) || empty($note)) {
            $message = "Lütfen tüm alanları doldurun.";
        } elseif (!in_array($mood, $valid_moods)) {
            $message = "Geçersiz ruh hali seçimi.";
            logSecurityEvent('INVALID_MOOD_SELECTION', 'Invalid mood value: ' . $mood);
        } elseif (strlen($note) > 1000) {
            $message = "Not çok uzun. Lütfen 1000 karakterden az yazın.";
        } else {
            try {
                $sql = "INSERT INTO mood_entries (user_id, mood, entry_text) VALUES (?, ?, ?)";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("iss", $user_id, $mood, $note);

                if ($stmt->execute()) {
                    $message = "Günlük kaydedildi!";
                    logSecurityEvent('DIARY_ENTRY_CREATED', 'User created diary entry with mood: ' . $mood);
                    
                    // Clear form data after successful submission
                    $_POST = array();
                } else {
                    $message = "Kayıt sırasında hata oluştu.";
                    error_log("Diary entry error: " . $stmt->error);
                }

                $stmt->close();
                
            } catch (Exception $e) {
                $message = "Bir hata oluştu. Lütfen tekrar deneyin.";
                error_log("Diary entry exception: " . $e->getMessage());
            }
        }
    }
    
    // Regenerate CSRF token
    regenerateCSRFToken();
}

include 'includes/header.php';
?>

<div class="hero">
    <h2>HappyPulse Senin Daha İyi Hissetmen İçin Var!</h2>

    <div style="margin-top: 40px; text-align: left; max-width: 800px; margin-left: auto; margin-right: auto;">
        <h2 style="font-size: 28px; color: #444;">Regl Nedir?</h2>
        <p style="font-size: 18px; color: #555; line-height: 1.6;">
            Regl (adet döngüsü), rahmin gebeliğe hazırlanma sürecinin doğal bir parçasıdır. Genellikle her 28 günde bir gerçekleşir ve bu dönemde rahim duvarı kalınlaşarak gebeliğe uygun hale gelir. Eğer gebelik gerçekleşmezse, bu doku ve kan vücut dışına atılır. Regl, kadın sağlığının doğal ve önemli bir parçasıdır.
        </p>

        <h2 style="font-size: 28px; color: #444; margin-top: 30px;">Kendini İyi Hissetmek İçin Yapman Gerekenler</h2>
        <ul style="font-size: 18px; color: #555; line-height: 1.8; padding-left: 20px;">
            <li>🌿 Bol su iç ve dengeli beslen.</li>
            <li>🧘‍♀️ Hafif egzersizler ve meditasyon yap.</li>
            <li>💤 Yeterli ve kaliteli uyku al.</li>
            <li>📓 Duygularını bu günlükte ifade et.</li>
            <li>🎶 Seni rahatlatan müzikleri dinle.</li>
            <li>💖 Kendine nazik davran, zorlandığında mola ver.</li>
        </ul>
        <h2 style="font-size: 28px; color: #444; margin-top: 30px;">Kendine Bugün İçin Bir Not Bırakmaya Ne Dersin!</h2>
        <p style="font-size: 18px; color: #555; line-height: 1.6;">
        Senin için aşağıda bir elektronik günlük bıraktım. Bence denemelisin!
        </p>
    </div>
</div>

<div class="form-container">
    <h2>Günlük Yaz</h2>
    <?php if ($message != "") { echo "<p style='color: green; text-align: center;'>$message</p>"; } ?>
    <form action="diary.php" method="POST">
        <label for="mood">Hissedin:</label>
        <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
        <select id="mood" name="mood" required>
            <option value="">Ruh halinizi seçin...</option>
            <option value="happy"><i class="mood-icon fa fa-smile"></i> Mutlu</option>
            <option value="sad"><i class="mood-icon fa fa-sad-tear"></i> Üzgün</option>
            <option value="angry"><i class="mood-icon fa fa-angry"></i> Sinirli</option>
            <option value="neutral"><i class="mood-icon fa fa-meh"></i> Nötr</option>
        </select>

        <textarea name="note" placeholder="Bugün ne hissettin? (max 1000 karakter)" required maxlength="1000"></textarea>
        <div class="char-counter">
            <span id="charCount">0</span>/1000 karakter
        </div>

        <button type="submit">Yayınla</button>
    </form>
</div>

<?php include 'includes/footer.php'; ?>
