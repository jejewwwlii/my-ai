<!-- Overlay -->
<div class="overlay" id="overlay" onclick="closeProfilePopup()"></div>

<!-- Profile Popup -->
<div class="profile-popup" id="profilePopup">
    <div class="popup-header">
        <h3><i class="fas fa-user"></i> Profile</h3>
        <button class="close-btn" onclick="closeProfilePopup()">✕</button>
    </div>

    <!-- User Info -->
    <div class="user-info">
        <div class="avatar">
            <i class="fas fa-user"></i>
        </div>
        <h4><?php echo $username ?? "John Doe"; ?></h4>
        <p>NIM: <?php echo $nim ?? "2021001234"; ?></p>
    </div>

    <!-- Stats -->
    <div class="stats">
        <a href="<?php echo BASE_URL; ?>user/jumlahibadah" class="stat-card">
            <i class="fas fa-calendar"></i>
            <p class="value"><?php echo $jumlah_ibadah ?? "23"; ?></p>
            <p class="label">Jumlah Ibadah</p>
        </a>

        <a href="<?php echo BASE_URL; ?>user/presensi" class="stat-card">
            <i class="fas fa-check-circle"></i>
            <p class="value"><?php echo $presensi ?? "85%"; ?></p>
            <p class="label">Presensi</p>
        </a>
    </div>
</div>

<!-- JS -->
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
