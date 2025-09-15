<div class="title-section">
    <h1>Presensi</h1>
</div>
<div class="container">
    <div class="section">
        <form id="presensiForm" method="post" action="<?= BASE_URL ?>user/presensi/storeNewData" enctype="multipart/form-data">
            <input type="hidden" id="id_presensi" name="id_presensi" value="">
            <div class="form-group">
                <label for="nama">Nama:</label>
                <input type="text" id="nama" name="nama" class="form-control" title="Nama" required>
            </div>
            <div class="form-group">
                <label for="nim">NIM:</label>
                <input type="text" id="nim" name="nim" class="form-control" title="Nim" required>
            </div>
            <div class="form-group">
                <label for="kode_jenis_ibadah">Jenis Ibadah:</label>
                <select id="kode_jenis_ibadah" name="kode_jenis_ibadah" class="form-control" required>
                    <option value="">-- Pilih Jenis Ibadah --</option>
                    <?php foreach($data['jenis_ibadah'] as $jenis): ?>
                        <option value="<?= $jenis['kode_jenis_ibadah'] ?>">
                            <?= $jenis['nama_jenis_ibadah'] ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label for="foto">Foto:</label>
                <input type="file" id="foto" name="foto" class="form-control" accept="image/*" required>
            </div>
            <button type="submit" id="sub" class="btn btn-primary">Submit</button>
        </form>
    </div>
</div>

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
