<?php
// Data event dari controller
// Pastikan controller mengirimkan $currentEvent['poster'] dari tabel jadwal
// Misal di controller: $data['currentEvent'] = $presensi_model->getEventAktif();

$error = '';
?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<div class="title-section">
    <h1>Presence</h1>
</div>

<section class="pre-section">
    <div class="pre-card">
        <div class="pre-card-header">
            <div class="pre-icon">
                <i class="fa-solid fa-shield-alt"></i>
            </div>
            <h2 class="pre-title">Verifikasi Presensi</h2>
            <p class="pre-description">Masukkan kode verifikasi untuk mengakses form presensi</p>
        </div>

        <div class="pre-card-content">

            <!-- Poster Event dari jadwal admin -->
            <?php if (!empty($currentEvent["poster"])): ?>
                <div class="pre-event-poster" style="text-align:center; margin-bottom:20px;">
                    <img src="<?= BASE_URL ?>uploads/poster/<?= htmlspecialchars($currentEvent["poster"]) ?>" 
                        alt="Poster <?= htmlspecialchars($currentEvent["title"]); ?>" 
                        style="max-width:100%; border-radius:10px; box-shadow:0 2px 6px rgba(0,0,0,0.2);">
                </div>
            <?php else: ?>
                <div class="pre-event-info" style="text-align:center; color:gray;">
                    <i class="fa-regular fa-image" style="font-size:2rem; color:#ccc;"></i>
                    <p style="margin-top:10px;">Tidak ada jadwal ibadah.</p>
                </div>
            <?php endif; ?>

            <!-- Info tambahan -->
            <div class="pre-alert-info">
                <i class="fa-solid fa-lock"></i>
                <p>Kode verifikasi akan diberikan oleh pengurus saat kegiatan berlangsung. Sistem ini memastikan presensi hanya dapat dilakukan oleh peserta yang hadir.</p>
            </div>
            
            <?php if (isset($data['error']) && $data['error']): ?>
                <div class="pre-alert-error">
                    <p><?= htmlspecialchars($data['error']); ?></p>
                </div>
            <?php endif; ?>

            <!-- Form verifikasi -->
            <?php if (!empty($currentEvent) && $currentEvent['title'] !== "Tidak ada acara aktif"): ?>
                <form action="<?= BASE_URL ?>user/presensi/verify" method="POST" class="pre-form" id="form-verifikasi">
                    <div class="pre-form-group">
                        <label for="verificationCode">Kode Verifikasi</label>
                        <input type="text" id="verificationCode" name="verificationCode" placeholder="Masukkan kode verifikasi" required class="pre-input">
                    </div>
                    <button type="submit" class="pre-button">Verifikasi & Lanjutkan</button>
                </form>
            <?php else: ?>
                <div class="pre-no-event" style="text-align:center; color:#6b7280; margin-top:30px;">
                    <i class="fa-regular fa-calendar-xmark" style="font-size:2.5rem; color:#ccc;"></i>
                    <p style="margin-top:10px;">Tidak ada ibadah yang berlangsung hari ini.</p>
                </div>
            <?php endif; ?>

            <a href="<?php echo BASE_URL; ?>user/home" class="pre-link-back">Kembali ke Beranda</a>

        </div>
    </div>
</section>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
// --- Ambil kode verifikasi aktif setiap 30 detik ---
function loadKode() {
    fetch('<?= BASE_URL ?>user/presensi/kodeValid')
        .then(res => res.json())
        .then(data => {
            // Kamu bisa tampilkan kode di elemen lain kalau mau
            console.log("Kode aktif:", data.kode);
        });
}
loadKode();
setInterval(loadKode, 30000);

// --- Submit form verifikasi ---
$('#form-verifikasi').on('submit', function(event) {
    event.preventDefault();

    var form = $(this);
    var url = form.attr('action');
    var data = form.serialize();

    Swal.fire({
        title: 'Memverifikasi...',
        text: 'Mohon tunggu sebentar',
        allowOutsideClick: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });

    $.post(url, data, function(response) {
        if (response.status === 'success') {
            window.location.href = response.redirect_url;
        } else {
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: response.message,
            });
        }
    }).fail(function() {
        Swal.fire({
            icon: 'error',
            title: 'Oops...',
            text: 'Terjadi kesalahan saat menghubungi server.',
        });
    });
});

// --- Klik gambar poster => tampilkan besar ---
$(document).on('click', '.pre-event-poster img', function(){
    Swal.fire({
        imageUrl: $(this).attr('src'),
        imageAlt: 'Poster Ibadah',
        showConfirmButton: false,
        width: 'auto',
        background: '#000',
    });
});
</script>
