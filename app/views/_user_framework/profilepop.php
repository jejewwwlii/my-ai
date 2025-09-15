<!-- Overlay -->
<div class="overlay" id="overlay" onclick="closeProfilePopup()"></div>

<!-- Profile Popup -->
<div class="profile-popup" id="profilePopup">
    <div class="profile-header">
        <span><strong>Mahasiswa</strong></span>
    </div>
    <a href="<?php echo BASE_URL; ?>user/jumlahibadah">Jumlah Ibadah</a>
    <a href="<?php echo BASE_URL; ?>user/presensi">Presensi</a>
</div>

<script>
    const profilePopup = document.getElementById('profilePopup');
    const overlay = document.getElementById('overlay');

    function toggleProfilePopup() {
        const isVisible = profilePopup.style.display === 'block';
        if (isVisible) {
            closeProfilePopup();
        } else {
            profilePopup.style.display = 'block';
            overlay.style.display = 'block';
        }
    }

    function closeProfilePopup() {
        profilePopup.style.display = 'none';
        overlay.style.display = 'none';
    }

    // Optional: close popup with ESC key
    window.addEventListener('keydown', e => {
        if (e.key === "Escape") {
            closeProfilePopup();
        }
    });
</script>