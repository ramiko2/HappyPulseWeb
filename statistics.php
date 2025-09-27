<?php
include 'db.php';

// Require user to be logged in
requireLogin();

// Page configuration
$page_title = 'HappyPulse - İstatistikler';
$show_menu = true;
$extra_js = ['https://cdn.jsdelivr.net/npm/chart.js'];

$user_id = $_SESSION['user_id'];

// Veritabanından kullanıcıya ait mood kayıtlarını çekelim
$sql = "SELECT mood, COUNT(*) as mood_count FROM mood_entries WHERE user_id = ? GROUP BY mood";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

// Grafik için verileri hazırlıyoruz
$moods = [];
$counts = [];

while ($row = $result->fetch_assoc()) {
    $moods[] = $row['mood'];
    $counts[] = $row['mood_count'];
}

$stmt->close();
$conn->close();

include 'includes/header.php';
?>

<main>
    <div class="page-header">
        <h1>📊 Ruh Hali İstatistiklerim</h1>
        <p>Duygusal yolculuğunuzun görsel analizi</p>
    </div>

    <?php if (count($moods) === 0): ?>
        <div class="empty-stats">
            <div class="empty-icon">📈</div>
            <h3>İstatistik Verisi Bulunamadı</h3>
            <p>Ruh hali istatistiklerinizi görmek için günlük yazmaya başlayın.</p>
            <a href="diary.php" class="btn btn-primary">
                <i class="fas fa-edit"></i>
                İlk Günlüğümü Yaz
            </a>
        </div>
    <?php else: ?>
        <div class="stats-overview">
            <div class="stat-card">
                <div class="stat-icon">📝</div>
                <div class="stat-value"><?php echo array_sum($counts); ?></div>
                <div class="stat-label">Toplam Kayıt</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">🎯</div>
                <div class="stat-value"><?php echo count($moods); ?></div>
                <div class="stat-label">Farklı Ruh Hali</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">⭐</div>
                <div class="stat-value"><?php 
                    $max_count = max($counts);
                    $max_index = array_search($max_count, $counts);
                    echo $moods[$max_index];
                ?></div>
                <div class="stat-label">En Sık Hissedilen</div>
            </div>
        </div>
        
        <div class="chart-container">
            <div class="chart-header">
                <h3>Ruh Hali Dağılımı</h3>
                <p>Son günlük kayıtlarınıza göre ruh hali analizi</p>
            </div>
            <div class="chart-wrapper">
                <canvas id="moodChart"></canvas>
            </div>
        </div>
        
        <div class="mood-breakdown">
            <h3>Detaylı Analiz</h3>
            <div class="mood-items">
                <?php for($i = 0; $i < count($moods); $i++): ?>
                    <div class="mood-item">
                        <div class="mood-info">
                            <div class="mood-emoji">
                                <?php
                                $mood_emojis = [
                                    'Mutlu' => '😊',
                                    'Üzgün' => '😢',
                                    'Sinirli' => '😡',
                                    'Nötr' => '😐'
                                ];
                                echo $mood_emojis[$moods[$i]] ?? '😐';
                                ?>
                            </div>
                            <div class="mood-details">
                                <strong><?php echo $moods[$i]; ?></strong>
                                <span><?php echo $counts[$i]; ?> kez</span>
                            </div>
                        </div>
                        <div class="mood-progress">
                            <div class="progress-bar" style="width: <?php echo ($counts[$i] / array_sum($counts)) * 100; ?>%"></div>
                        </div>
                        <div class="mood-percentage">
                            <?php echo round(($counts[$i] / array_sum($counts)) * 100, 1); ?>%
                        </div>
                    </div>
                <?php endfor; ?>
            </div>
        </div>
    <?php endif; ?>
</main>


<script>
// Chart.js setup for mood statistics
document.addEventListener('DOMContentLoaded', function() {
    const chartCanvas = document.getElementById('moodChart');
    if (chartCanvas) {
        const ctx = chartCanvas.getContext('2d');
        const moodChart = new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: <?php echo json_encode($moods); ?>,
                datasets: [{
                    label: 'Ruh Halleri',
                    data: <?php echo json_encode($counts); ?>,
                    backgroundColor: [
                        'var(--success)', 'var(--primary-blue)', 'var(--error)', 'var(--accent-blue)', 'var(--warning)', '#9966ff'
                    ],
                    borderWidth: 3,
                    borderColor: '#fff',
                    hoverBorderWidth: 5
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            padding: 20,
                            font: {
                                size: 14,
                                family: 'Playfair Display'
                            }
                        }
                    },
                    tooltip: {
                        backgroundColor: 'rgba(0, 0, 0, 0.8)',
                        titleFont: {
                            family: 'Playfair Display'
                        },
                        bodyFont: {
                            family: 'Playfair Display'
                        }
                    }
                },
                animation: {
                    animateRotate: true,
                    duration: 1500
                }
            }
        });
    }
});
</script>

<?php include 'includes/footer.php'; ?>
