<div id="page-content-wrapper">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <?php Flasher::flash(); ?>
                <div class="panel-card">
                    <div class="panel-card-header">
                        <h4 class="card-title">Surat Keterangan Ibadah</h4>
                        <p>Filter data berdasarkan tahun angkatan dan status ibadah</p>
                    </div>
                    <div class="panel-card-body">

                        <!-- Form Filter -->
                        <form id="filter-form">
                            <div class="form-row align-items-end">
                                <div class="form-group col-md-4">
                                    <label for="tahun">Tahun Angkatan</label>
                                    <select name="tahun" id="tahun" class="form-control select2">
                                        <option value="">Semua Angkatan</option>
                                        <?php if (!empty($data['tahun_angkatan'])): ?>
                                            <?php foreach ($data['tahun_angkatan'] as $tahun): ?>
                                                <option value="<?= $tahun ?>"><?= $tahun ?></option>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </select>
                                </div>

                                <div class="form-group col-md-4">
                                    <label for="status_ibadah">Status Ibadah</label>
                                    <select name="status_ibadah" id="status_ibadah" class="form-control select2">
                                        <option value="">Semua Status</option>
                                        <option value="memenuhi">Memenuhi</option>
                                        <option value="tidak_memenuhi">Belum Memenuhi</option>
                                    </select>
                                </div>

                                <div class="form-group col-md-4 d-flex align-items-end">
                                    <button type="submit" class="btn btn-primary btn-filter-surat">
                                        Search
                                    </button>
                                </div>
                            </div>
                        </form>

                        <hr>

                        <!-- Table hasil filter -->
                        <div class="panel-card-body">
                            <table class="table" id="datatable">
                                <thead>
                                    <tr>
                                        <th class="text-center">NIM</th>
                                        <th class="text-center">Nama Mahasiswa</th>
                                        <th class="text-center">Prodi</th>
                                        <th class="text-center">Status Ibadah</th>
                                        <th class="text-center">Action</th>
                                    </tr>
                                </thead>
                            </table>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Tambah Nomor Surat -->
<div class="modal fade" id="modalNomorSurat" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-md" role="document">
        <div class="modal-content">
            <form id="form-nomor-surat" method="POST" action="<?= BASE_URL ?>admin/surat/storeNomorSurat">
                <div class="modal-header">
                    <h5 class="modal-title">Tambahkan Nomor Surat</h5>
                    <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="nama" id="nama_hidden">
                    <input type="hidden" name="nim" id="nim_nomor">
                    <div class="form-group">
                        <label>Nama Mahasiswa</label>
                        <input type="text" id="nama_nomor" class="form-control" disabled>
                    </div>
                    <div class="form-group">
                        <label>Nomor Surat</label>
                        <input type="text" name="nomor_surat" class="form-control"
                            placeholder="Contoh: 015/UKKW/UPS/X/2025" required>

                        <?php if (!empty($data['nomor_terakhir'])): ?>
                            <small class="text-muted d-block mt-1">
                                Nomor surat terakhir: <b><?= htmlspecialchars($data['nomor_terakhir']) ?></b>
                            </small>
                        <?php else: ?>
                            <small class="text-muted d-block mt-1">
                                Nomor surat terakhir: <i>Belum ada data</i>
                            </small>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-success">Simpan Nomor Surat</button>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
let datatable;
$(document).ready(function () {
    // === INIT SELECT2 UNTUK FILTER ===
    $('.select2').each(function () {
        $(this).select2({
            theme: 'bootstrap',
            width: '100%',                 
            dropdownAutoWidth: false,      
            dropdownParent: $(this).closest('.form-group'), 
            placeholder: $(this).find('option:first').text(),
            allowClear: true
        });
    });

    datatable = $('#datatable').DataTable({
        "processing": true,
        "serverSide": false,
        "ajax": {
            "url": "<?= BASE_URL ?>admin/surat/get_surat",
            "type": "POST",
            "data": function (d) {
                d.tahun = $('#tahun').val();
                d.status_ibadah = $('#status_ibadah').val();
            },
            "dataSrc": function(json) {
                return json.data;
            }
        },
        "columns": [
            { "data": "nim" },
            { "data": "nama" },
            { "data": "prodi" },
            { 
                "data": "status_ibadah",
                "render": function (data, type, row) {
                    if (data === 'memenuhi') {
                        return 'Memenuhi';
                    } else if (data === 'tidak_memenuhi') {
                        return 'Belum Memenuhi';
                    }
                    return data || '-';
                }
            },
            {
                data: null,
                render: function (data, type, row) {

                    if (row.surat === 'sudah_diterbitkan') {
                        return `<span class="badge badge-success">Sudah Diterbitkan</span>`;
                    }

                    const disabledNomor   = row.nomor_surat ? 'disabled' : '';
                    const disabledNoNomor = !row.nomor_surat ? 'disabled tabindex="-1" aria-disabled="true"' : '';

                    return `
                        <div class="dropdown d-inline-block">
                            <button class="btn btn-sm dropdown-toggle btn-action-surat"
                                    type="button"
                                    id="aksi_${row.nim}"
                                    data-toggle="dropdown"
                                    aria-haspopup="true"
                                    aria-expanded="false">
                                <i class="fa fa-bars" aria-hidden="true"></i>
                            </button>

                            <div class="dropdown-menu dropdown-menu-right dropdown-surat" aria-labelledby="aksi_${row.nim}">
                                <button class="dropdown-item btn-nomor"
                                        data-nim="${row.nim}"
                                        data-nama="${row.nama}"
                                        ${disabledNomor}>
                                    <i class="fa fa-plus-circle mr-2"></i> Tambah Nomor Surat
                                </button>

                                <a href="<?= BASE_URL ?>admin/surat/lihat_surat/${row.nim}"
                                target="_blank"
                                class="dropdown-item ${!row.nomor_surat ? 'disabled' : ''}"
                                ${disabledNoNomor}>
                                    <i class="fa fa-eye mr-2"></i> Lihat
                                </a>

                                <button class="dropdown-item btn-terbitkan"
                                        data-nim="${row.nim}"
                                        data-nama="${row.nama}"
                                        ${!row.nomor_surat ? 'disabled' : ''}>
                                    <i class="fa fa-check mr-2"></i> Terbitkan
                                </button>
                            </div>
                        </div>
                    `;
                }
            }
        ],
        "columnDefs": [{ className: 'text-center', targets: '_all' }],
        "iDisplayLength": 10,
        "responsive": true
    });

    // === FILTER HANDLER ===
    $('#filter-form').on('submit', function (e) {
        e.preventDefault();
        datatable.ajax.reload();
    });

    // === MODAL TAMBAH NOMOR SURAT ===
    $('#datatable tbody').on('click', '.btn-nomor', function() {
        const nim = $(this).data('nim');
        const nama = $(this).data('nama');
        $('#nim_nomor').val(nim);
        $('#nama_nomor').val(nama);
        $('#nama_hidden').val(nama);
        $('#modalNomorSurat').modal('show');
    });

    // === SUBMIT FORM NOMOR SURAT ===
    $('#form-nomor-surat').on('submit', function(e) {
        e.preventDefault();
        $.ajax({
            url: $(this).attr('action'),
            type: 'POST',
            data: $(this).serialize(),
            dataType: 'json',
            success: function(response) {
            if (response.status) {
                Swal.fire({
                icon: 'success',
                title: 'Berhasil',
                text: response.msg
                });
                $('#modalNomorSurat').modal('hide');
                datatable.ajax.reload();
            } else {
                Swal.fire({
                icon: 'error',
                title: 'Gagal',
                text: response.msg || 'Gagal menyimpan nomor surat.'
                });
            }
            },
            error: function() {
            Swal.fire('Error', 'Terjadi kesalahan koneksi.', 'error');
            }
        });
    });

    // === TERBITKAN SURAT ===
    $('#datatable tbody').on('click', '.btn-terbitkan', function() {
        let nim = $(this).data('nim');
        let nama = $(this).data('nama');

        Swal.fire({
            title: `Terbitkan surat untuk ${nama}?`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Ya, Terbitkan',
            cancelButtonText: 'Batal',
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#aaa'
        }).then((result) => {
            if (result.isConfirmed) {
            $.ajax({
                url: '<?= BASE_URL ?>admin/surat/terbitkan',
                type: 'POST',
                data: { nim: nim, nama: nama },
                dataType: 'json',
                success: function(response) {
                Swal.fire({
                    icon: response.status ? 'success' : 'error',
                    title: response.msg
                });
                datatable.ajax.reload();
                },
                error: function() {
                Swal.fire('Error', 'Terjadi kesalahan koneksi.', 'error');
                }
            });
            }
        });
    });
});
</script>

