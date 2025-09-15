<div id="page-content-wrapper">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12 col-lg-12 col-sm-12 col">
                <?php Flasher::flash(); ?>
                <div class="panel-card">
                    <div class="panel-card-header">
                        <div class="row">
                            <div class="col-md-6">
                                <h4 class="card-title">Presensi</h4>
                                <p>Presensi Ibadah</p>
                            </div>
                        </div>
                    </div>
                    <div class="panel-card-body">

                        <!-- Form Filter -->
                        <form id="filterPresensiForm" method="POST">
                             <div class="form-group">
                                <label for="jenis_ibadah">Jenis Ibadah:</label>
                                <select name="jenis_ibadah" id="jenis_ibadah" class="form-control" required>
                                    <option value="">-- Pilih Jenis Ibadah --</option>
                                    <?php foreach ($data['jenis_ibadah'] as $jenis): ?>
                                        <option value="<?= $jenis['kode_jenis_ibadah'] ?>">
                                            <?= $jenis['nama_jenis_ibadah'] ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            <button type="submit" name="search" class="btn btn-primary mt-2">Search</button>
                        </form>

                        <hr>

                        <!-- Tabel Presensi -->
                        <div class="panel-card-body">
                            <table class="table" id="datatable">
                                <thead>
                                    <tr>
                                        <th class="text-center">Jenis Ibadah</th>
                                        <th class="text-center">Tanggal</th>
                                        <th class="text-center">Nim</th>
                                        <th class="text-center">Nama</th>
                                        <th class="text-center">Action</th>
                                    </tr>
                                </thead>
                            </table>
                        </div>

                        <!-- Modal Foto -->
                        <div id="fotoModal" class="modal-foto">
                            <span class="close-foto" onclick="closeModal()">&times;</span>
                            <img class="modal-foto-img" id="modalFoto" alt="Foto Presensi">
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    let table = $('#datatable').DataTable({
        "processing": true,
        "serverSide": false, 
        "ajax": {
            "url": "<?= BASE_URL ?>admin/presensi/getPresensi",
            "type": "POST",
            "data": function(d) {
                d.kode_jenis_ibadah = $('#jenis_ibadah').val();
            }
        },
        "columns": [
            { "data": "nama_jenis_ibadah" },
            { "data": "tanggal_presensi" },
            { "data": "nim" },
            { "data": "nama" },
            { 
                "data": null,
                "className": "text-center",
                "render": function (data, type, row) {
                    let fotoBtn = `<button class="btn btn-info btn-sm m-1" onclick="showFoto('${row.foto}')">Lihat Foto</button>`;
                    let approveBtn = `<button class="btn btn-success btn-sm m-1 btn-approve" data-id="${row.id_presensi}">Approve</button>`;
                    let rejectBtn = `<button class="btn btn-danger btn-sm m-1 btn-reject" data-id="${row.id_presensi}">Reject</button>`;
                    return fotoBtn + approveBtn + rejectBtn;
                },
            }
        ],
        "responsive": true,
        // "iDisplayLength": 10
    });

    $('#filterPresensiForm').on('submit', function(e) {
        e.preventDefault();
        table.ajax.reload(); 
    });

    $('#datatable tbody').on('click', '.btn-approve', function() {
        let id_presensi = $(this).data('id');
        
        if (confirm('Anda yakin ingin menyetujui presensi ini?')) {
            $.ajax({
                url: '<?= BASE_URL ?>admin/presensi/approve',
                type: 'POST',
                data: { id_presensi: id_presensi },
                dataType: 'json',
                success: function(response) {
                    if (response.status) {
                        alert(response.msg);
                        table.ajax.reload(); 
                    } else {
                        alert('Error: ' + response.msg);
                    }
                },
                error: function() {
                    alert('Terjadi kesalahan koneksi.');
                }
            });
        }
    });

    $('#datatable tbody').on('click', '.btn-reject', function() {
        let id_presensi = $(this).data('id');
        
        if (confirm('Anda yakin ingin MENOLAK presensi ini?')) {
            $.ajax({
                url: '<?= BASE_URL ?>admin/presensi/reject', 
                type: 'POST',
                data: { id_presensi: id_presensi },
                dataType: 'json',
                success: function(response) {
                    if (response.status) {
                        alert(response.msg);
                        table.ajax.reload(); 
                    } else {
                        alert('Error: ' + response.msg);
                    }
                },
                error: function() {
                    alert('Terjadi kesalahan koneksi.');
                }
            });
        }
    });

    window.showFoto = function(fotoPath) {
        const modal = document.getElementById('fotoModal');
        const modalImg = document.getElementById('modalFoto');
        modal.style.display = 'flex';
        modalImg.src = '<?= BASE_URL ?>uploads/' + fotoPath;
    }

    window.closeModal = function() {
        document.getElementById('fotoModal').style.display = 'none';
    }

    window.onclick = function(e) {
        const modal = document.getElementById('fotoModal');
        if (e.target === modal) {
            closeModal();
        }
    };
});
</script>
