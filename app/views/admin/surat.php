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
                            <div class="form-group">
                                <label for="tahun">Tahun Angkatan</label>
                                <select name="tahun" id="tahun" class="form-control" required>
                                    <option value="">-- Pilih Tahun --</option>
                                    <?php if (!empty($data['tahun_angkatan'])): ?>
                                        <?php foreach ($data['tahun_angkatan'] as $tahun): ?>
                                            <option value="<?= $tahun ?>"><?= $tahun ?></option>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="status_ibadah">Status Ibadah</label>
                                <select name="status_ibadah" id="status_ibadah" class="form-control" required>
                                    <option value="">-- Pilih Status --</option>
                                    <option value="memenuhi">Memenuhi</option>
                                    <option value="tidak_memenuhi">Belum Memenuhi</option>
                                </select>
                            </div>
                            <button type="submit" class="btn btn-primary mt-2">Search</button>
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

<!-- Modal Upload Surat -->
<div class="modal fade" id="modal_surat" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-md" role="document">
        <div class="modal-content">
            <form id="form-upload-surat" method="POST" action="<?= BASE_URL ?>admin/surat/store" enctype="multipart/form-data">
                <div class="modal-header">
                    <h5 class="modal-title">Upload Surat Keterangan Ibadah</h5>
                    <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="nim" id="modal_nim">
                    <input type="hidden" name="nama" id="modal_nama_hidden">
                    <input type="hidden" name="prodi" id="modal_prodi_hidden">
                    <input type="hidden" name="id_surat" id="modal_id_surat">
                    <div class="form-group">
                        <label>Nama Mahasiswa</label>
                        <input type="text" class="form-control" id="modal_nama" disabled>
                    </div>
                    <div class="form-group">
                        <label>File Surat (PDF)</label>
                        <input type="file" name="file" class="form-control" accept="application/pdf" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-success">Upload</button>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                </div>
            </form>
        </div>
    </div>
</div>


<script>
let datatable;

$(document).ready(function () {
    datatable = $('#datatable').DataTable({
        "processing": true,
        "serverSide": false,
        "ajax": {
            "url": "<?= BASE_URL ?>admin/surat/get_surat",
            "type": "POST",
            "data": function (d) {
                d.tahun = $('#tahun').val();
                d.status_ibadah = $('#status_ibadah').val();
                console.log("FILTERING:", d);
            },
            "dataSrc": function(json) {
                console.log("DATA RETURNED:", json); // ✅ log respon
                return json.data;
            }
        },
        "columns": [
            { "data": "nim" },
            { "data": "nama" },
            { "data": "prodi" },
            { "data": "status_ibadah" },
            {
                "data": null,
                "render": function (data, type, row) {
                    if (row.surat === 'sudah_diterbitkan') { 
                        return `<span class="badge badge-success">Sudah Diterbitkan</span>`;
                    } else {
                        let lihatBtn = `<a href="<?= BASE_URL ?>admin/surat/lihat_surat/${row.nim}" target="_blank" class="btn btn-info btn-sm m-1">Lihat</a>`;
                        let terbitkanBtn = `<button class="btn btn-primary btn-sm m-1 btn-terbitkan" data-nim="${row.nim}" data-nama="${row.nama}">Terbitkan</button>`;
                        return lihatBtn + terbitkanBtn;
                    }
                }
            }
        ],
        "columnDefs": [
            { className: 'text-center', targets: '_all' }
        ],
        "iDisplayLength": 10,
        "responsive": true
    });

    // Submit filter: jangan reload halaman
    $('#filter-form').on('submit', function (e) {
        e.preventDefault(); 
        datatable.ajax.reload(); 
    });

    // $(document).on('click', '.generate_surat', function (e) {
    //     e.preventDefault();

    //     let nim = $(this).data('nim');
    //     let nama = $(this).data('nama');
        
    //     if (!confirm(`Anda yakin ingin membuat surat untuk ${nama}?`)) {
    //         return;
    //     }

    //     $(this).text('Generating...').prop('disabled', true);

    //     $.ajax({
    //         url: '<?= BASE_URL ?>admin/surat/generate',
    //         method: 'POST',
    //         data: { nim: nim, nama: nama },
    //         success: function(response) {
    //             if (response.status) {
    //                 alert(response.msg); // atau pakai notifikasi yang lebih bagus
    //                 datatable.ajax.reload(); // Refresh tabel untuk update tombol
    //             } else {
    //                 alert('Error: ' + response.msg);
    //                 // Kembalikan tombol ke state semula jika gagal
    //                 $('.generate_surat[data-nim="'+nim+'"]').text('Generate Surat').prop('disabled', false);
    //             }
    //         },
    //         error: function() {
    //             alert('Terjadi kesalahan koneksi.');
    //             $('.generate_surat[data-nim="'+nim+'"]').text('Generate Surat').prop('disabled', false);
    //         }
    //     });
    // });

    $('#datatable tbody').on('click', '.btn-terbitkan', function() {
        let nim = $(this).data('nim');
        let nama = $(this).data('nama');
        
        if (confirm(`Anda yakin ingin menerbitkan surat untuk ${nama}?`)) {
            $.ajax({
                url: '<?= BASE_URL ?>admin/surat/terbitkan',
                type: 'POST',
                data: { nim: nim, nama: nama },
                dataType: 'json',
                success: function(response) {
                    if (response.status) {
                        alert(response.msg);
                        datatable.ajax.reload();
                    } else {
                        alert('Error: ' + response.msg);
                    }
                }
            });
        }
    });
});

</script>
