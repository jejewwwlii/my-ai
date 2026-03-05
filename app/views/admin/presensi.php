<div id="page-content-wrapper">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12 col-lg-12 col-sm-12 col">
                <?php Flasher::flash(); ?>
                <div class="panel-card">
                    <div class="panel-card-header">
                        <div class="row align-items-center justify-content-between">
                            <div class="col-md-6">
                                <h4 class="card-title">Presensi</h4>
                                <p>Presensi Ibadah</p>
                            </div>

                            <div class="col-md-6 text-right">
                                <div style="display: inline-block; text-align: right;">
                                    <h6>Kode Verifikasi:</h6>        
                                    <button id="btnMulaiIbadah" class="btn btn-success mt-2">
                                        <i class="fas fa-play"></i> Tampilkan
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="panel-card-body">
                        <!-- Form Filter -->
                        <form id="filterPresensiForm" method="POST" class="mb-2">
                            <div class="form-row align-items-end filter-row">
                                <!-- KIRI: Jenis Ibadah -->
                                <div class="col-md-4 mb-2">
                                    <label for="jenis_ibadah">Jenis Ibadah:</label>
                                    <select name="jenis_ibadah" id="jenis_ibadah" class="form-control">
                                        <option value="">Semua Ibadah</option>
                                        <?php foreach ($data['jenis_ibadah'] as $jenis): ?>
                                            <option value="<?= $jenis['kode_jenis_ibadah'] ?>">
                                                <?= $jenis['nama_jenis_ibadah'] ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <!-- KANAN: dibikin 1 blok, ditarik ke kanan -->
                                <div class="col-md-8 mb-2 ml-md-auto">
                                    <div class="filter-right-group d-flex align-items-end">
                                        <div class="filter-date-wrapper mr-2">
                                            <label>Rentang Tanggal Ibadah:</label>
                                            <div class="input-group">
                                                <input type="date" name="tanggal_mulai" id="tanggal_mulai"
                                                    class="form-control" placeholder="Tanggal mulai">
                                                <div class="input-group-append input-group-prepend">
                                                    <span class="input-group-text">s.d</span>
                                                </div>
                                                <input type="date" name="tanggal_selesai" id="tanggal_selesai"
                                                    class="form-control" placeholder="Tanggal selesai">
                                            </div>
                                        </div>

                                        <button type="button" id="btnFilterPresensi"
                                                class="btn btn-primary btn-filter mt-2 mt-md-0 ml-md-2">
                                            SEARCH
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </form>

                        <hr>

                        <!-- Tombol Aksi -->
                        <div class="row">
                            <div class="col-12">
                                <div class="presensi-actions mb-3">
                                    <button id="btnTambahPresensi"
                                            class="btn btn-presensi-primary"
                                            data-toggle="tooltip"
                                            title="Tambah presensi">
                                        <i class="fas fa-plus"></i>
                                    </button>

                                    <button id="btnImportPresensi"
                                            class="btn btn-presensi-secondary"
                                            data-toggle="tooltip"
                                            title="Upload file presensi">
                                        <i class="fas fa-upload"></i> 
                                    </button>
                                    <input type="file" id="fileImportPresensi" accept=".csv,.xlsx" style="display:none;">

                                    <button id="btnHapusImport"
                                            class="btn btn-presensi-danger"
                                            data-toggle="tooltip"
                                            title="Hapus file import">
                                        <i class="fas fa-trash"></i> 
                                    </button>
                                </div>
                            </div>
                        </div>

                        <hr>

                        <!-- Tabel Presensi -->
                        <div class="panel-card-body">
                            <div class="table-responsive">
                                <table class="table table-striped nowrap" id="datatable" style="width:100%">
                                    <thead>
                                        <tr>
                                            <th class="text-center">Nama</th>
                                            <th class="text-center">Jenis Ibadah</th>
                                            <th class="text-center">Tanggal</th>
                                            <th class="text-center">NIM</th>
                                            <th class="text-center">Sumber</th> 
                                            <th class="text-center">Action</th>
                                        </tr>
                                    </thead>
                                </table>
                            </div>
                        </div>

                        <!-- Modal Foto (Bootstrap) -->
                        <div class="modal fade" id="fotoModal" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content">
                            <div class="modal-body text-center">
                                <img id="modalFoto" class="img-fluid" alt="Foto Presensi">
                            </div>
                            </div>
                        </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Tambah Presensi Manual -->
<div class="modal fade" id="modalTambahPresensi" tabindex="-1" aria-labelledby="modalTambahPresensiLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <form id="formTambahPresensi" method="POST">
        <div class="modal-header">
          <h5 class="modal-title" id="modalTambahPresensiLabel">Tambah Presensi Manual</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span>&times;</span>
          </button>
        </div>
        <div class="modal-body">
            <div class="form-group">
                <label for="jenis_ibadah_manual">Jenis Ibadah</label>
                <select id="jenis_ibadah_manual" name="jenis_ibadah_manual" class="form-control">
                    <option value="">-- Pilih Jenis Ibadah --</option>
                    <?php foreach ($data['jenis_ibadah'] as $jenis): ?>
                        <option value="<?= $jenis['kode_jenis_ibadah'] ?>"><?= $jenis['nama_jenis_ibadah'] ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group mt-2">
                <label for="tanggal_manual">Tanggal</label>
                <input type="date" class="form-control" id="tanggal_manual" name="tanggal_manual" required>
            </div>

            <div class="form-group mt-2">
                <label for="mahasiswa_select">Cari Mahasiswa</label>
                <select id="mahasiswa_select" name="mahasiswa_select" class="form-control"></select>
            </div>
        </div>
        <div class="modal-footer d-flex justify-content-between">
            <button type="button" class="btn btn-secondary" data-dismiss="modal" style="min-width:120px;">Batal</button>
            <button type="submit" class="btn btn-success" style="min-width:120px;">Simpan</button>
        </div>

      </form>
    </div>
  </div>
</div>

<!-- Modal Pilihan Jenis Ibadah -->
<div class="modal fade" id="modalPilihIbadah" tabindex="-1" aria-labelledby="modalPilihIbadahLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modalPilihIbadahLabel">Pilih Jenis Ibadah</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span>&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <p class="mb-3">Silakan pilih jenis ibadah yang ingin diimpor datanya:</p>
        <select id="jenisImport" class="form-control">
          <option value="">-- Pilih Jenis Ibadah --</option>
          <?php foreach ($data['jenis_ibadah'] as $jenis): ?>
            <option value="<?= $jenis['kode_jenis_ibadah'] ?>">
              <?= $jenis['nama_jenis_ibadah'] ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
        <button type="button" class="btn btn-success" id="btnKonfirmasiJenis">Lanjutkan</button>
      </div>
    </div>
  </div>
</div>

<!-- Modal Hapus Import -->
<div class="modal fade" id="modalHapusImport" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title">Hapus Data Import</h5>
        <button type="button" class="close" data-dismiss="modal">&times;</button>
      </div>

      <div class="modal-body">

        <label>Pilih Jenis Ibadah:</label>
        <select id="hapusJenisIbadah" class="form-control mb-3">
          <option value="">-- Semua Ibadah --</option>
          <?php foreach ($data['jenis_ibadah'] as $jenis): ?>
            <option value="<?= $jenis['kode_jenis_ibadah'] ?>">
                <?= $jenis['nama_jenis_ibadah'] ?>
            </option>
          <?php endforeach; ?>
        </select>

        <label>Pilih File Import:</label>
        <div id="listBatchImport" class="mt-2">
            <p>Loading...</p>
        </div>

      </div>

      <div class="modal-footer">
        <button class="btn btn-secondary" data-dismiss="modal">Batal</button>
        <button class="btn btn-danger" id="btnKonfirmasiHapus">Hapus</button>
      </div>

    </div>
  </div>
</div>

<!-- Modal Kode Verifikasi FULLSCREEN -->
<div class="modal fade" id="modalKodeVerifikasi" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-kode-full">
    <div class="modal-content">
      <div class="kode-modal-wrapper text-center">
        <h2 class="kode-title mb-4">Kode Verifikasi</h2>

        <div id="kode-verifikasi-modal" class="kode-display mb-3">
          MEMUAT...
        </div>

        <div id="timer-kode-modal" class="kode-timer mb-2">
          (30 detik lagi)
        </div>

        <p class="kode-subtitle mb-4">
          Pembaruan otomatis setiap 30 detik
        </p>

        <button type="button" class="kode-btn-close" data-dismiss="modal">
          TUTUP
        </button>
      </div>
    </div>
  </div>
</div>


<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
let datatable;
$(document).ready(function() {
    $('[data-toggle="tooltip"]').tooltip();

    datatable = $('#datatable').DataTable({
        processing: true,
        serverSide: false,
        autoWidth: false,

        responsive: {
            details: {
                type: 'inline',
                target: 'td.dtr-control'
            }
        },

        ajax: {
            url: "<?= BASE_URL ?>admin/presensi/getPresensi",
            type: "POST",
            data: function(d) {
                d.kode_jenis_ibadah = $('#jenis_ibadah').val();
                d.tanggal_mulai     = $('#tanggal_mulai').val();
                d.tanggal_selesai   = $('#tanggal_selesai').val();

                console.log('filter dikirim:', d.tanggal_mulai, d.tanggal_selesai);
            },
            dataSrc: "data"
        },

        columns: [
            { data: "nama" },                // 0 - Nama
            { data: "nama_jenis_ibadah" },   // 1 - Jenis Ibadah
            { data: "tanggal_presensi" },    // 2 - Tanggal
            { data: "nim" },                 // 3 - NIM
            {
                data: "is_import",
                className: "text-center",
                render: function (val) {
                    if (val === 1 || val === "1") {
                        return `<span class="badge badge-info">Import</span>`;
                    }
                    return `<span class="badge badge-secondary">Manual</span>`;
                }
            },
            {
                data: null,
                className: "text-center",
                orderable: false,
                render: function(data, type, row) {
                    let safeFoto = encodeURIComponent(row.foto || '');
                    return `
                        <button class="btn btn-info btn-sm m-1 btn-foto" data-foto="${safeFoto}">Lihat Foto</button>
                        <button class="btn btn-success btn-sm m-1 btn-approve" data-id="${row.id_presensi}">Approve</button>
                        <button class="btn btn-danger btn-sm m-1 btn-reject" data-id="${row.id_presensi}">Reject</button>
                    `;
                }
            }
        ],

        columnDefs: [
            { className: 'dtr-control', targets: 0 },

            { responsivePriority: 1, targets: 0 },  // Nama
            { responsivePriority: 2, targets: 5 },  // Action
            { responsivePriority: 3, targets: 2 },  // Tanggal
            { responsivePriority: 4, targets: 1 },  // Jenis Ibadah
            { responsivePriority: 5, targets: 3 },  // NIM
            { responsivePriority: 6, targets: 4 }   // Sumber
        ]
    });

    // toggleResponsive();
    // $(window).on('resize', function() {
    //     toggleResponsive();
    // });

    // $('#filterPresensiForm').on('submit', function(e) {
    //     e.preventDefault();
    //     datatable.ajax.reload();
    // });

    $('#btnFilterPresensi').on('click', function () {
        console.log(
            'klik filter =>',
            $('#jenis_ibadah').val(),
            $('#tanggal_mulai').val(),
            $('#tanggal_selesai').val()
        );
        datatable.ajax.reload();
    });

    // klik lihat foto
    $('#datatable').on('click', '.btn-foto', function () {
        const encodedPath = $(this).data('foto');
        console.log('btn-foto clicked, encodedPath = ', encodedPath);
        window.showFoto(encodedPath || ''); 
    });

    $('#btnTambahPresensi').on('click', function() {
        $('#modalTambahPresensi').modal('show');
    });

    $('#formTambahPresensi').on('submit', function(e) {
        e.preventDefault();
        $.ajax({
            url: '<?= BASE_URL ?>admin/presensi/tambahManual',
            type: 'POST',
            data: $(this).serialize(),
            dataType: 'json',
            success: function(response) {
                Swal.fire({
                    icon: response.status ? 'success' : 'error',
                    title: response.status ? 'Berhasil' : 'Gagal',
                    text: response.msg
                }).then(() => {
                    if (response.status) {
                        $('#modalTambahPresensi').modal('hide');
                        $('#formTambahPresensi')[0].reset();
                        datatable.ajax.reload();
                    }
                });
            }
        });
    });

    // === Import Presensi ===
    // 1. buka modal pilih ibadah
    $('#btnImportPresensi').on('click', function () {
        $('#modalPilihIbadah').modal('show');
    });

    // 2. konfirmasi jenis, lalu trigger input file
    let selectedJenis = '';

    $('#btnKonfirmasiJenis').on('click', function () {
        selectedJenis = $('#jenisImport').val();
        if (!selectedJenis) {
            Swal.fire('Peringatan', 'Silakan pilih jenis ibadah terlebih dahulu.', 'warning');
            return;
        }
        $('#modalPilihIbadah').modal('hide');
        $('#fileImportPresensi').val('');  
        $('#fileImportPresensi').click();
    });

    // 3. kalau file sudah dipilih → kirim ke backend
    $('#fileImportPresensi').on('change', function () {
        const file = this.files[0];
        if (!file) return;

        if (!selectedJenis) {
            Swal.fire('Error', 'Jenis ibadah belum dipilih.', 'error');
            return;
        }

        const formData = new FormData();
        formData.append('file', file);
        formData.append('kode_jenis_ibadah', selectedJenis);

        Swal.fire({
            title: 'Mengimpor data...',
            allowOutsideClick: false,
            didOpen: () => Swal.showLoading()
        });

        $.ajax({
            url: '<?= BASE_URL ?>admin/presensi/import',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json',
            success: function (response) {
                Swal.close();
                Swal.fire(
                    response.status ? 'Berhasil' : 'Gagal',
                    response.msg,
                    response.status ? 'success' : 'error'
                );
                selectedJenis = '';
                $('#fileImportPresensi').val('');
                datatable.ajax.reload();
            },
            error: function () {
                Swal.close();
                Swal.fire('Error', 'Gagal mengimpor data.', 'error');
            }
        });
    });

    // === HAPUS IMPORT PER FILE ===
    $('#btnHapusImport').on('click', function() {

        $('#modalHapusImport').modal('show');

        // Reset dropdown dulu
        $('#hapusJenisIbadah').val('');

        // Tampilkan pesan awal
        $('#listBatchImport').html('<p>Silakan pilih jenis ibadah terlebih dahulu.</p>');
    });

    //hapus jenis ibadah
    $('#hapusJenisIbadah').on('change', function() {
        let jenis = $(this).val();

        if (!jenis) {
            $('#listBatchImport').html('<p>Silakan pilih jenis ibadah terlebih dahulu.</p>');
            return;
        }

        loadBatchList(jenis);
    });

    // === KONFIRMASI HAPUS ===
    $('#btnKonfirmasiHapus').on('click', function() {

        let jenis = $('#hapusJenisIbadah').val();

        let selectedBatch = [];
        $('.batch-check:checked').each(function() {
            selectedBatch.push($(this).val());
        });

        if (selectedBatch.length == 0) {
            Swal.fire('Peringatan', 'Pilih minimal satu file import untuk dihapus!', 'warning');
            return;
        }

        Swal.fire({
            title: 'Hapus data import?',
            text: 'Data yang dipilih akan dihapus permanen.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, hapus',
            cancelButtonText: 'Batal',
            confirmButtonColor: '#d33'
        }).then((res) => {
            if (res.isConfirmed) {

                $.ajax({
                    url: '<?= BASE_URL ?>admin/presensi/hapusImport',
                    type: 'POST',
                    data: {
                        kode_jenis_ibadah: jenis,
                        batches: selectedBatch
                    },
                    dataType: 'json',
                    success: function(response) {
                        Swal.fire({
                            icon: response.status ? 'success' : 'error',
                            title: response.msg
                        });

                        if (response.status) {
                            $('#modalHapusImport').modal('hide');
                            datatable.ajax.reload();
                        }
                    }
                });
            }
        });
    });

    // === Approve & Reject Presensi ===
    function ajaxError(xhr, status, err) {
        console.log("AJAX Error:", status, err);
        console.log("HTTP:", xhr.status);
        console.log("Response:", xhr.responseText);

        Swal.fire({
            icon: 'error',
            title: 'Server Error',
            html: `<pre style="text-align:left;white-space:pre-wrap;max-height:220px;overflow:auto">${xhr.responseText}</pre>`
        });
        }

        $('#datatable').on('click', '.btn-approve', function() {
        const id = $(this).data('id');

        Swal.fire({
            title: 'Setujui Presensi?',
            text: 'Data akan disetujui.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Ya, Setujui',
            cancelButtonText: 'Batal',
            confirmButtonColor: '#28a745'
        }).then((result) => {
            if (!result.isConfirmed) return;

            $.ajax({
                url: '<?= BASE_URL ?>admin/presensi/approve',
                type: 'POST',
                data: { id_presensi: id },
                dataType: 'json',
                success: function(res) {
                    Swal.fire({
                        icon: res.status ? 'success' : 'error',
                        title: res.status ? 'Disetujui!' : 'Gagal',
                        text: res.msg
                    });
                    if (res.status) datatable.ajax.reload(null, false);
                },
                error: ajaxError
            });
        });
        });

        $('#datatable').on('click', '.btn-reject', function() {
        const id = $(this).data('id');

        Swal.fire({
            title: 'Tolak Presensi?',
            text: 'Data ini akan dihapus.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, Tolak',
            cancelButtonText: 'Batal',
            confirmButtonColor: '#d33'
        }).then((result) => {
            if (!result.isConfirmed) return;

            $.ajax({
                url: '<?= BASE_URL ?>admin/presensi/reject',
                type: 'POST',
                data: { id_presensi: id },
                dataType: 'json',
                success: function(res) {
                    Swal.fire({
                    icon: res.status ? 'success' : 'error',
                    title: res.status ? 'Ditolak!' : 'Gagal',
                    text: res.msg
                    });
                    if (res.status) datatable.ajax.reload(null, false);
                },
                error: function(xhr, status, err) {
                    console.log("AJAX ERROR:", status, err);
                    console.log("HTTP:", xhr.status);
                    console.log("RESPONSE TEXT:", xhr.responseText); 

                    Swal.fire(
                    'Error',
                    'Server tidak mengirim JSON yang valid. Cek Console (responseText).',
                    'error'
                    );
                }
            });
        });
        });

    // === Foto Modal ===
    window.showFoto = function(encodedPath) {
        let fotoPath = decodeURIComponent(encodedPath || '').trim();
        if (!fotoPath) {
            Swal.fire('Info', 'Foto tidak tersedia.', 'info');
            return;
        }

        let src;

        // 1. Kalau link Google Drive ada parameter id=
        if (fotoPath.includes('id=')) {
            const driveId = fotoPath.split('id=')[1].split('&')[0];
            src = 'http://localhost/framework_chatlive/drive_image.php?id=' + driveId;
        }
        // 2. Kalau sudah full URL (http / https)
        else if (fotoPath.startsWith('http')) {
            src = fotoPath;
        }
        // 3. File lokal di folder uploads
        else {
            src = '<?= BASE_URL ?>uploads/' + fotoPath;
        }

        $('#modalFoto').attr('src', src);
        $('#fotoModal').modal('show');
    };

    // === Kode Verifikasi (Manual Trigger) ===
    let waktuSisa = 30;
    let intervalTimer;
    let kodeAktif = false;
    
    const timerModalElement = document.getElementById("timer-kode-modal");
    const kodeModalElement  = document.getElementById("kode-verifikasi-modal");

    function updateTimerText() {
        const text = `(${waktuSisa} detik lagi)`;

        if (timerModalElement) {
            timerModalElement.innerText = text;
            timerModalElement.style.color = waktuSisa <= 5 ? "#ff6b6b" : "#cccccc";
        }
    }

    function restartTimer() {
        clearInterval(intervalTimer);
        intervalTimer = setInterval(() => {
            waktuSisa--;
            if (waktuSisa <= 0) {
                clearInterval(intervalTimer);
                timerModalElement.innerText = "(memperbarui...)";
                loadKode();
            } else {
                updateTimerText();
            }
        }, 1000);
    }

    function loadKode() {
        fetch('<?= BASE_URL ?>admin/presensi/kodeValid')
            .then(res => res.json())
            .then(data => {
                const kode = data.kode || '-';

                if (kodeModalElement) {
                    kodeModalElement.innerText = kode;
                }

                waktuSisa = 30;
                updateTimerText();
                restartTimer();
            })
            .catch(() => {
                if (kodeModalElement) {
                    kodeModalElement.innerText = "Gagal memuat kode";
                }
                if (timerModalElement) {
                    timerModalElement.innerText = "(error koneksi)";
                }
            });
    }

    $('#btnMulaiIbadah').on('click', function() {
        // kalau sudah pernah start, sekarang tombol cuma buat buka modal lagi
        if (kodeAktif) {
            $('#modalKodeVerifikasi').modal('show');
            return;
        }

        Swal.fire({
            title: 'Kode Verifikasi',
            text: 'Kode verifikasi akan aktif selama 30 detik dan diperbarui otomatis.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Ya, Mulai',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                fetch('<?= BASE_URL ?>admin/presensi/generateKodeManual')
                    .then(res => res.json())
                    .then(data => {
                        if (data.status) {
                            // Tampilkan area kode kecil di header
                            $('#kode-container').fadeIn(300);

                            // Sembunyikan tombol start
                            // $('#btnMulaiIbadah').fadeOut(300);

                            kodeAktif = true; 

                            // Muat kode + timer
                            loadKode();

                            // Tampilkan alert sukses, lalu buka modal besar
                            Swal.fire('Berhasil', 'Kode verifikasi telah diaktifkan.', 'success')
                                .then(() => {
                                    $('#modalKodeVerifikasi').modal('show');
                                });
                        } else {
                            Swal.fire('Gagal', 'Tidak dapat membuat kode baru.', 'error');
                        }
                    })
                    .catch(() => {
                        Swal.fire('Error', 'Koneksi gagal.', 'error');
                    });
            }
        });
    });

    function formatTanggalIndo(datetimeStr) {
        if (!datetimeStr) return '-';

        // ubah ke format ISO biar aman diparse
        const date = new Date(datetimeStr.replace(' ', 'T'));

        if (isNaN(date)) return datetimeStr; 

        return date.toLocaleDateString('id-ID', {
            day: '2-digit',
            month: 'long',
            year: 'numeric'
        });
    }

    function loadBatchList(jenis = '') {
        $('#listBatchImport').html('<p>Sedang memuat...</p>');

        $.ajax({
            url: '<?= BASE_URL ?>admin/presensi/getBatchImportList',
            type: 'GET',
            data: { kode_jenis_ibadah: jenis },
            dataType: 'json',
            success: function(res) {

                if (res.length === 0) {
                    $('#listBatchImport').html('<p class="text-danger">Tidak ada file import</p>');
                    return;
                }

                let html = '';
                res.forEach(row => {
                    html += `
                        <div class="form-check mb-2">
                            <input type="checkbox" class="form-check-input batch-check" value="${row.import_batch}">
                            <label class="form-check-label">
                                File Import: ${row.import_filename || row.import_batch}<br>
                                <small>${formatTanggalIndo(row.created_on)}</small>
                            </label>
                        </div>
                        <hr>
                    `;
                });

                $('#listBatchImport').html(html);
            }
        });
    }

    // INIT SELECT2
    $('#mahasiswa_select').select2({
        placeholder: 'Ketik nama atau NIM...',
        width: '100%',
        ajax: {
            url: '<?= BASE_URL ?>admin/presensi/searchMahasiswa',
            dataType: 'json',
            delay: 300,
            data: function (params) {
                return { q: params.term };
            },
            processResults: function (data) {
                return {
                    results: data
                };
            }
        }
    });

    // Ketika mahasiswa dipilih
    $('#modalTambahPresensi').on('shown.bs.modal', function () {
        $('#mahasiswa_select').select2({
            placeholder: 'Ketik nama atau NIM...',
            dropdownParent: $('#modalTambahPresensi'),
            width: '100%',
            ajax: {
                url: '<?= BASE_URL ?>admin/presensi/searchMahasiswa',
                dataType: 'json',
                delay: 300,
                data: function (params) {
                    return { q: params.term };
                },
                processResults: function (data) {
                    return { results: data };
                }
            }
        });
    });

});
</script>
