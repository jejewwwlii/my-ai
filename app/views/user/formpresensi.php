<div class="fopre-section">
    <div class="fopre-card-container">
        <div class="fopre-back-link">
            <a href="<?php echo BASE_URL; ?>user/presensi"class="fopre-back-button">← Back</a>
        </div>
        <div class="fopre-header">
            <h1 class="fopre-title">Form Presensi</h1>
            <p class="fopre-description">Isi data untuk mencatat kehadiran Anda</p>
        </div>

        <div class="fopre-card">
            <div class="fopre-event-info">
                <!-- <div class="fopre-event-icon"> -->
                    <!-- <i class="fa-regular fa-calendar"></i> -->
                <!-- </div> -->
                <div class="fopre-event-details">
                    <h3><?= htmlspecialchars($currentEvent["title"]); ?></h3>
                    <p><?= htmlspecialchars($currentEvent["date"]); ?> • <?= htmlspecialchars($currentEvent["time"]); ?> • <?= htmlspecialchars($currentEvent["location"]); ?></p>
                </div>
                <span class="fopre-badge">Aktif</span>
            </div>
        </div>

        <div class="fopre-card">
            <div class="fopre-card-header">
                <h3 class="fopre-card-title"><i class="fa-solid fa-user"></i> Data Presensi</h3>
                <p class="fopre-card-description">Lengkapi semua field yang diperlukan</p>
            </div>
            <div class="fopre-card-content">

                <form id="presensiForm" class="fopre-form" action="<?= BASE_URL ?>user/formpresensi/storeNewData" method="POST" enctype="multipart/form-data" novalidate>
                    
                    <?php if (session_status() == PHP_SESSION_NONE) session_start(); ?>

                    <div class="fopre-form-group">
                        <label>Nama Lengkap *</label>
                        <input type="text"
                            value="<?= htmlspecialchars($_SESSION['full_name'] ?? ''); ?>"
                            disabled>
                        <input type="hidden" id="nama" name="nama"
                            value="<?= htmlspecialchars($_SESSION['full_name'] ?? ''); ?>">
                    </div>

                    <div class="fopre-form-group">
                        <label>NIM *</label>
                        <input type="text"
                            value="<?= htmlspecialchars($_SESSION['UkridaID'] ?? ''); ?>"
                            disabled>
                        <input type="hidden" id="nim" name="nim"
                            value="<?= htmlspecialchars($_SESSION['UkridaID'] ?? ''); ?>">
                    </div>

                    <input type="hidden" name="id_jadwal" value="<?= htmlspecialchars($currentEvent['id_jadwal'] ?? ''); ?>">

                    <?php
                    $jenisIbadahText = $currentEvent['jenis_ibadah']
                        ?? $currentEvent['location']
                        ?? '';
                    $kodeJenisIbadah = $currentEvent['kode_jenis_ibadah'] ?? '';
                    ?>

                    <div class="fopre-form-group">
                        <label>Jenis Ibadah *</label>

                        <input type="text"
                            class="fopre-input-readonly"
                            value="<?= htmlspecialchars($jenisIbadahText); ?>"
                            disabled>

                        <!-- <input type="hidden"
                            id="jenisIbadah"
                            name="kode_jenis_ibadah"
                            value="<?= htmlspecialchars($kodeJenisIbadah); ?>"> -->
                    </div>

                    <div class="fopre-form-group">
                        <label for="foto">Upload Foto *</label>
                        <div class="fopre-file-upload-area" id="fileUploadArea">
                            <img id="imagePreview" src="" alt="Image Preview"
                                style="display:none; max-width: 100px; max-height: 100px; margin-bottom: 10px;"/>

                            <div id="uploadPlaceholder">
                                <i class="fa-solid fa-camera"></i>
                                <div class="fopre-file-details">
                                    <p class="fopre-file-name">Upload foto selfie</p>
                                    <!-- ganti 5MB jadi 2MB -->
                                    <p class="fopre-file-size">JPG, PNG maksimal 2MB</p>
                                </div>
                            </div>

                            <label for="foto" class="fopre-file-button">
                                <i class="fa-solid fa-upload"></i> Pilih Foto
                            </label>

                            <!-- tambahkan image/jpg + tetap required -->
                            <input type="file"
                                id="foto"
                                name="foto"
                                accept="image/jpeg,image/png,image/jpg"
                                style="display:none;"
                                required>
                        </div>
                        <p class="fopre-file-note">
                            Foto digunakan untuk verifikasi kehadiran dan akan disimpan sesuai kebijakan privasi.
                        </p>
                    </div>

                    <div class="fopre-alert-info">
                        <i class="fa-solid fa-shield-alt"></i>
                        <p>Data presensi akan diverifikasi oleh sistem dan pengurus. Pastikan informasi yang Anda masukkan akurat dan sesuai.</p>
                    </div>
                    
                    <button type="submit" class="fopre-button">Submit Presensi</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
$(document).ready(function () {

    const MAX_SIZE = 2 * 1024 * 1024; // 2MB
    const ALLOWED_TYPES = ['image/jpeg', 'image/png', 'image/jpg'];

    function resetFotoUI() {
        $('#foto').val('');
        $('.fopre-file-name').text('Upload foto selfie');
        $('#imagePreview').attr('src', '').hide();
        $('#uploadPlaceholder').show();
    }

    function validateFoto(file) {
        if (!file) {
            Swal.fire('Oops...', 'Anda wajib mengupload foto!', 'error');
            return false;
        }

        if (!ALLOWED_TYPES.includes(file.type)) {
            Swal.fire(
                'Format tidak diizinkan',
                'Hanya boleh upload JPG atau PNG.',
                'error'
            );
            return false;
        }

        if (file.size > MAX_SIZE) {
            Swal.fire(
                'File terlalu besar',
                'Ukuran foto maksimal 2MB.',
                'error'
            );
            return false;
        }

        return true;
    }

    // Saat pilih foto
    $('#foto').on('change', function(e) {
        const file = e.target.files[0];

        if (!file) {
            resetFotoUI();
            return;
        }

        if (!validateFoto(file)) {
            resetFotoUI();
            return;
        }

        Swal.fire({
            icon: 'info',
            title: 'Foto dipilih!',
            text: 'Anda telah memilih file foto.',
            timer: 1400,
            showConfirmButton: false
        });

        $('.fopre-file-name').text(file.name);

        const reader = new FileReader();
        reader.onload = function(event) {
            $('#imagePreview').attr('src', event.target.result).show();
            $('#uploadPlaceholder').hide();
        }
        reader.readAsDataURL(file);
    });

    // Submit form presensi
    $('#presensiForm').submit(function(e) {
        e.preventDefault();

        const nama = $('#nama').val().trim();
        const nim  = $('#nim').val().trim();
        const file = $('#foto').get(0).files[0];

        if (nama === '') {
            Swal.fire('Oops...', 'Nama Lengkap wajib diisi!', 'error');
            return;
        }
        if (nim === '') {
            Swal.fire('Oops...', 'NIM wajib diisi!', 'error');
            return;
        }

        // WAJIB foto + cek tipe & ukuran
        if (!validateFoto(file)) {
            return;
        }

        Swal.fire({
            title: 'Mengirim Data...',
            text: 'Mohon tunggu sebentar',
            allowOutsideClick: false,
            didOpen: () => Swal.showLoading()
        });

        const formData = new FormData(this);

        $.ajax({
            url: $("#presensiForm").attr("action"),
            type: 'POST',
            data: formData,
            dataType: 'json',
            contentType: false,
            processData: false,
            success: function(response) {
                Swal.close();

                if (response.status) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Presensi Berhasil!',
                        text: response.message,
                        confirmButtonColor: '#203957'
                    }).then(() => {
                        window.location.href = "<?= BASE_URL ?>user/jumlahibadah?presensi=pending";
                    });

                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal!',
                        text: response.message
                    });
                }
            },
            error: function() {
                Swal.close();
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: 'Terjadi kesalahan saat mengirim data.'
                });
            }
        });
    });
});
</script>


