<?php
include 'db.php';

// Require user to be logged in
requireLogin();

error_reporting(E_ALL);
ini_set('display_errors', 1);

// Page configuration
$page_title = 'HappyPulse - Günlüklerim';
$show_menu = true;

$user_id = $_SESSION['user_id'];

// Günlükleri veritabanından al
$sql = "SELECT mood, entry_text, created_at FROM mood_entries WHERE user_id = ? ORDER BY created_at DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

include 'includes/header.php';
?>


<main>
    <div class="page-header">
        <h1>📖 Günlük Kayıtlarım</h1>
        <p>Geçmiş ruh halleriniz ve notlarınız</p>
    </div>
    
    <div class="diary-stats">
        <div class="stat-card">
            <div class="stat-icon">📝</div>
            <div class="stat-value"><?php echo $result->num_rows; ?></div>
            <div class="stat-label">Toplam Kayıt</div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">📅</div>
            <div class="stat-value"><?php echo $result->num_rows > 0 ? ceil($result->num_rows / 30) : 0; ?></div>
            <div class="stat-label">Aktif Ay</div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">💙</div>
            <div class="stat-value">∞</div>
            <div class="stat-label">Fırsat</div>
        </div>
    </div>
    
    <?php if ($result->num_rows > 0): ?>
        <div class="diary-timeline">
            <?php while ($row = $result->fetch_assoc()): ?>
                <div class="diary-entry">
                    <div class="entry-header">
                        <div class="entry-date">
                            <i class="fas fa-calendar"></i>
                            <?php echo date("d.m.Y", strtotime($row['created_at'])); ?>
                        </div>
                        <div class="entry-time">
                            <i class="fas fa-clock"></i>
                            <?php echo date("H:i", strtotime($row['created_at'])); ?>
                        </div>
                        <div class="entry-mood">
                            <?php
                            $mood_emoji = [
                                'Mutlu' => '😊',
                                'Üzgün' => '😢',
                                'Sinirli' => '😡',
                                'Nötr' => '😐'
                            ];
                            echo $mood_emoji[$row['mood']] ?? '😐';
                            ?>
                            <span><?php echo htmlspecialchars($row['mood']); ?></span>
                        </div>
                    </div>
                    <div class="entry-content">
                        <?php echo nl2br(htmlspecialchars($row['entry_text'])); ?>
                    </div>
                    <div class="entry-footer">
                        <div class="entry-actions">
                            <button class="btn-share" onclick="shareEntry(this)" title="Paylaş">
                                <i class="fas fa-share"></i>
                            </button>
                            <button class="btn-favorite" onclick="toggleFavorite(this)" title="Favorile">
                                <i class="far fa-heart"></i>
                            </button>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    <?php else: ?>
        <div class="empty-state">
            <div class="empty-icon">📔</div>
            <h3>Henüz günlük kaydınız yok</h3>
            <p>İlk günlük kaydınızı yapmaya ne dersiniz?</p>
            <a href="diary.php" class="btn btn-primary">
                <i class="fas fa-edit"></i>
                İlk Günlüğümü Yaz
            </a>
        </div>
    <?php endif; ?>
</main>

<?php
$stmt->close();
$conn->close();
include 'includes/footer.php';
?>
