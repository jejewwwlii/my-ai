<?php
// Contoh: data event bisa diambil dari database
$currentEvent = [
    "title" => "Ibadah Minggu Voxa",
    "date" => "15 Desember 2024",
    "time" => "09:00 - 11:00",
    "location" => "Aula Utama",
    "code" => "VOXA1215"
];

// Cek form submit
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $kode = strtoupper(trim($_POST["kode"]));
    if ($kode === $currentEvent["code"]) {
        header("Location: presensi_form.php");
        exit();
    } else {
        $error = "Kode verifikasi salah!";
    }
}
?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">


<div class="title-section">
    <h1>Presensi</h1>
</div>

<section class="presensi-section">
    <div class="presensi-card">
        <div class="presensi-icon">
            <i class="fa-solid fa-lock"></i>
        </div>

        <h2>Verifikasi Presensi</h2>
        <p class="presensi-sub">Masukkan kode verifikasi untuk mengakses form presensi</p>

        <div class="presensi-event">
            <h3><?= $currentEvent["title"]; ?></h3>
            <p><i class="fa-regular fa-calendar"></i> <?= $currentEvent["date"]; ?></p>
            <p><i class="fa-regular fa-clock"></i> <?= $currentEvent["time"]; ?></p>
            <p><i class="fa-solid fa-location-dot"></i> <?= $currentEvent["location"]; ?></p>
        </div>

        <div class="presensi-info">
            <p>Kode verifikasi akan diberikan oleh pengurus saat kegiatan berlangsung.  Sistem ini memastikan presensi hanya dapat dilakukan oleh peserta yang hadir.</p>
        </div>

        <?php if (!empty($error)): ?>
            <p class="presensi-error"><?= $error; ?></p>
        <?php endif; ?>

        <form method="POST">
            <label for="kode">Kode Verifikasi</label>
            <input type="text" name="kode" id="kode" placeholder="Masukkan kode" required>
            <small>Contoh kode: <?= $currentEvent["code"]; ?></small>
            <button type="submit">Verifikasi & Lanjutkan</button>
        </form>

        <a href="<?php echo BASE_URL; ?>user/home" class="presensi-back">Kembali ke Beranda</a>
    </div>
</section>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    $(document).ready(function () {
        $('#presensiForm').submit(function (e) {
            e.preventDefault(); 

            let formData = new FormData(this);

            $.ajax({
                type: "POST",
                url: "<?= BASE_URL ?>user/presensi/storeNewData", 
                data: formData,
                dataType: "JSON",
                contentType: false,
                processData: false,
                success: function (response) {
                    if (response.status) {
                        Swal.fire({
                            icon: "success",
                            title: "Berhasil!",
                            text: response.message || "Presensi berhasil disimpan."
                        });
                        $('#presensiForm')[0].reset();
                    } else {
                        Swal.fire({
                            icon: "error",
                            title: "Gagal!",
                            text: response.message || "Presensi gagal disimpan. Coba lagi."
                        });
                    }
                },
                error: function () {
                    Swal.fire({
                        icon: "error",
                        title: "Gagal!",
                        text: "Terjadi kesalahan saat mengirim data ke server."
                    });
                }
            });
        });
    });
</script>
