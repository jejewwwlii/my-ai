<?php
// --- sementara ambil dari SESSION ---
require_once(__DIR__ . '/../../models/ibadah_model.php');
$ibadahModel = new ibadah_model();

if (session_status() === PHP_SESSION_NONE) session_start();

$nama = $_SESSION['full_name'] ?? 'Tidak diketahui';
$nim = $_SESSION['UkridaID'] ?? '-';

// ambil jumlah ibadah langsung dari database
$total_ibadah = $ibadahModel->getTotalIbadahByNim($nim);

$target_presensi = 20;
$is_presensi_fulfilled = $total_ibadah >= $target_presensi;

$status_presensi = $is_presensi_fulfilled
    ? ['text' => 'Completed', 'class' => 'fulfilled', 'icon' => 'fa-check-circle']
    : ['text' => 'Incomplete', 'class' => 'not-fulfilled', 'icon' => 'fa-hourglass-half'];
?>

<!-- ===================== PROFILE POPUP ===================== -->
<div class="overlay" id="overlay" onclick="closeProfilePopup()"></div>

<div class="profile-popup" id="profilePopup">
    <div class="popup-header">
        <h3><i class="fas fa-user"></i> Profile</h3>
        <button class="close-btn" onclick="closeProfilePopup()">✕</button>
    </div>

    <div class="user-info">
        <div class="avatar">
            <i class="fas fa-user"></i>
        </div>
        <h4><?= htmlspecialchars($nama); ?></h4>
        <p>NIM: <?= htmlspecialchars($nim); ?></p>
    </div>

    <div class="stats">
        <!-- CARD 1 -->
        <div class="stat-card">
            <i class="fas fa-calendar"></i>
            <p class="value" id="jumlah-ibadah"><?= (int)$total_ibadah; ?></p>
            <p class="label">Total Presence</p>
            <a href="<?php echo BASE_URL; ?>user/jumlahibadah" class="detail-btn">
                Presence Details
            </a>
        </div>

        <!-- CARD 2 (Presence) -->
        <div class="stat-card presensi-card <?= $is_presensi_fulfilled ? 'disabled-card' : '' ?>">
            <i class="fas fa-check-circle"></i>
            <p class="value small" id="status-ibadah">
                <?= htmlspecialchars($status_presensi['text']); ?>
            </p>
            <p class="label">Presence</p>

            <?php if ($is_presensi_fulfilled): ?>
                <!-- kalau sudah 20x: button nonaktif, tidak ada href -->
                <a class="detail-btn disabled-btn" aria-disabled="true">
                    Presence Completed
                </a>
            <?php else: ?>
                <!-- kalau belum 20x: masih bisa klik -->
                <a href="<?php echo BASE_URL; ?>user/presensi" class="detail-btn">
                    Open Presence 
                </a>
            <?php endif; ?>
        </div>
    </div>

</div>

<style>
    .stat-card.disabled-card {
        opacity: 0.5;
        pointer-events: none;
    }

    .detail-btn.disabled-btn {
        cursor: not-allowed;
    }
</style>

<script>
    const profilePopup = document.getElementById('profilePopup');
    const overlay = document.getElementById('overlay');

    function openProfilePopup() {
        profilePopup.style.display = 'block';
        overlay.style.display = 'block';
    }

    function closeProfilePopup() {
        profilePopup.style.display = 'none';
        overlay.style.display = 'none';
    }
</script>
