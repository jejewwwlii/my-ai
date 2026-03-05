<?php
$pimpinan = array_values(array_filter($struktur, function($x) {
    return $x['jenis'] == 'pimpinan';
}));

$anggota = array_values(array_filter($struktur, function($x) {
    return $x['jenis'] == 'anggota';
}));
?>

<div id="page-content-wrapper">
  <div class="container-fluid">
    <div class="row">
      <div class="col-md-12">

        <!-- === Panel Utama UPS === -->
        <div class="panel-card">
          <div class="panel-card-header">
            <div class="row">
              <div class="col-md-6">
                <h4 class="card-title">UPS</h4>
                <p>Unit Pengembangan Spiritualitas</p>
              </div>
            </div>
          </div>

          <div class="panel-card-body">
            
          <div class="row px-2 align-items-stretch">

            <div class="col-12 col-sm-6 col-md-4 ns-info-card mb-3">
                <div class="ns-card ns-info-red h-100">
                    <div class="ns-card-icon">
                        <i class="fa-solid fa-user-tie fa-fw"></i>
                    </div>
                    <div class="ns-card-detail">
                        <p class="ns-small-text"><?= $pimpinan[0]['role'] ?? 'Kepala Unit'; ?></p>
                        <p class="ns-text"><?= $pimpinan[0]['nama'] ?? '-'; ?></p>
                    </div>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-md-4 ns-info-card mb-3">
                <div class="ns-card ns-info-yellow h-100">
                    <div class="ns-card-icon">
                        <i class="fa-solid fa-user fa-fw"></i>
                    </div>
                    <div class="ns-card-detail">
                        <p class="ns-small-text"><?= $anggota[0]['role'] ?? 'Karyawan Unit'; ?></p>
                        <p class="ns-text"><?= $anggota[0]['nama'] ?? '-'; ?></p>
                    </div>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-md-4 ns-info-card mb-3">
                <div class="ns-card ns-info-green h-100">
                    <div class="ns-card-icon">
                        <i class="fa-solid fa-users fa-fw"></i>
                    </div>
                    <div class="ns-card-detail">
                        <p class="ns-small-text">Volunteer UPS</p>
                        <p class="ns-text"><?= count($volunteer) ?> Orang</p>
                    </div>
                </div>
            </div>

        </div>

        <!-- === Organisasi di Bawah Naungan UPS === -->
        <div class="panel-card">
          <div class="panel-card-header">
            <h4 class="card-title"><i class="fa-solid fa-sitemap"></i> Organisasi di Bawah Naungan UPS</h4>
            <p>Unit dan komunitas yang berperan aktif dalam pengembangan spiritualitas</p>
          </div>

          <div class="panel-card-body">
            <div class="row">

              <!-- VOXA -->
              <div class="col-12 col-md-6 mb-4">
                <div class="ns-group-outline p-3">

                  <div class="d-flex justify-content-between align-items-center">
                    <div class="ns-group-title">
                      <span class="ns-title-blue">
                        <i class="fa-solid fa-music"></i> VOXA - Paduan Suara
                      </span>
                    </div>
                  </div>

                  <div class="ns-group-body mt-2">
                    <p class="ns-tmuted">Melayani melalui musik dan nyanyian pujian.</p>

                    <button class="btn btn-sm btn-main addOrganisasi mb-3"
                            data-unit="VOXA" data-toggle="modal" data-target="#modal_organisasi">
                      <i class="fa-solid fa-plus"></i> Add
                    </button>
                  </div>

                  <div class="ns-group-body mt-2">
                    <div class="table-responsive">
                      <table class="table table-white table-sm mt-3">
                        <thead class="fix-color">
                          <tr>
                            <th>Divisi</th>
                            <th>Jabatan</th>
                            <th>Nama</th>
                            <th class="text-center">Aksi</th>
                          </tr>
                        </thead>
                        <tbody>
                          <?php foreach ($voxa as $v): ?>
                          <tr>
                            <td><?= htmlspecialchars($v['divisi']); ?></td>
                            <td><?= htmlspecialchars($v['jabatan']); ?></td>
                            <td><?= htmlspecialchars($v['nama_anggota']); ?></td>
                            <td class="text-center">
                              <button class="btn btn-warning btn-sm btnEditOrg"
                                      data-id="<?= $v['id_organisasi']; ?>"
                                      data-nama="<?= htmlspecialchars($v['nama_anggota']); ?>"
                                      data-jabatan="<?= htmlspecialchars($v['jabatan']); ?>"
                                      data-divisi="<?= htmlspecialchars($v['divisi']); ?>"
                                      data-ukm="<?= htmlspecialchars($v['nama_ukm']); ?>">
                                <i class="fa-solid fa-pen-to-square"></i>
                              </button>
                              <button class="btn btn-danger btn-sm btnDeleteOrg"
                                      data-id="<?= $v['id_organisasi']; ?>">
                                <i class="fa-solid fa-trash"></i>
                              </button>
                            </td>
                          </tr>
                          <?php endforeach; ?>
                        </tbody>
                      </table>
                    </div>
                  </div>

                </div>
              </div>

              <!-- PM -->
              <div class="col-12 col-md-6 mb-4">
                <div class="ns-group-outline p-3">

                  <div class="d-flex justify-content-between align-items-center">
                    <div class="ns-group-title">
                      <span class="ns-title-yellow">
                        <i class="fa-solid fa-hand-holding-heart"></i> Persekutuan Mahasiswa (PM)
                      </span>
                    </div>
                  </div>

                  <div class="ns-group-body mt-2">
                    <p class="ns-tmuted">Wadah pembinaan iman dan komunitas rohani mahasiswa Ukrida.</p>

                    <button class="btn btn-sm btn-main addOrganisasi mb-3"
                            data-unit="PM" data-toggle="modal" data-target="#modal_organisasi">
                      <i class="fa-solid fa-plus"></i> Add
                    </button>
                  </div>

                  <div class="ns-group-body mt-2">
                    <div class="table-responsive">
                      <table class="table table-white table-sm mt-3">
                        <thead class="fix-color">
                          <tr>
                            <th>Divisi</th>
                            <th>Jabatan</th>
                            <th>Nama</th>
                            <th class="text-center">Aksi</th>
                          </tr>
                        </thead>
                        <tbody>
                          <?php foreach ($pm as $p): ?>
                          <tr>
                            <td><?= htmlspecialchars($p['divisi']); ?></td>
                            <td><?= htmlspecialchars($p['jabatan']); ?></td>
                            <td><?= htmlspecialchars($p['nama_anggota']); ?></td>
                            <td class="text-center">
                              <button class="btn btn-warning btn-sm btnEditOrg"
                                      data-id="<?= $p['id_organisasi']; ?>"
                                      data-nama="<?= htmlspecialchars($p['nama_anggota']); ?>"
                                      data-jabatan="<?= htmlspecialchars($p['jabatan']); ?>"
                                      data-divisi="<?= htmlspecialchars($p['divisi']); ?>"
                                      data-ukm="<?= htmlspecialchars($p['nama_ukm']); ?>">
                                <i class="fa-solid fa-pen-to-square"></i>
                              </button>
                              <button class="btn btn-danger btn-sm btnDeleteOrg"
                                      data-id="<?= $p['id_organisasi']; ?>">
                                <i class="fa-solid fa-trash"></i>
                              </button>
                            </td>
                          </tr>
                          <?php endforeach; ?>
                        </tbody>
                      </table>
                    </div>
                  </div>

                </div>
              </div>

            </div>
          </div>
        </div>

        <!-- === Daftar Volunteer UPS === -->
        <div class="panel-card">
          <div class="panel-card-header d-flex flex-wrap justify-content-between align-items-center">
            <div>
              <h4 class="card-title"><i class="fa-solid fa-handshake-angle"></i> Daftar Volunteer UPS</h4>
              <p>Daftar data lengkap volunteer UPS 2025/2026</p>
            </div>
            <button id="btnAddVolunteer" class="btn btn-main mt-2" data-toggle="modal" data-target="#modal_volunteer">
              <i class="fa-solid fa-plus"></i> Add Volunteer
            </button>
          </div>

          <div class="panel-card-body">
            <div class="table-responsive">
              <div class="volunteer-list">

                <?php foreach ($volunteer as $v): ?>
                <div class="vol-item">

                    <button class="vol-header">
                      <span><?= htmlspecialchars($v['nama']); ?></span>
                      <i class="fa fa-chevron-down"></i>
                    </button>

                    <div class="vol-body">
                      <p><strong>NIM:</strong> <?= htmlspecialchars($v['nim']); ?></p>
                      <p><strong>Status:</strong> 
                          <?php if ($v['status'] == 'Aktif'): ?>
                            <span class="badge bg-success">Active</span>
                          <?php else: ?>
                            <span class="badge bg-warning">On Leave</span>
                          <?php endif; ?>
                      </p>

                      <div class="vol-action">
                        <button class="btn btn-warning btn-sm btnEditVolunteer"
                                data-id="<?= $v['id_volunteer']; ?>"
                                data-nama="<?= htmlspecialchars($v['nama']); ?>"
                                data-nim="<?= htmlspecialchars($v['nim']); ?>"
                                data-status="<?= htmlspecialchars($v['status']); ?>">
                          <i class="fa-solid fa-pen-to-square"></i> Edit
                        </button>

                        <button class="btn btn-danger btn-sm btnDelete" data-id="<?= $v['id_volunteer']; ?>">
                          <i class="fa-solid fa-trash"></i> Delete
                        </button>
                      </div>
                    </div>
                </div>
                <?php endforeach; ?>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- === MODAL VOLUNTEER (ADD/EDIT) === -->
<div class="modal fade" id="modal_volunteer" tabindex="-1" role="dialog">
  <div class="modal-dialog modal-md" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title">Tambah Volunteer UPS</h4>
        <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
      </div>
      <form id="form-volunteer" method="POST">
        <div class="modal-body">
          <input type="hidden" name="id_volunteer" id="id_volunteer">
          <div class="form-group">
            <label>Nama Lengkap</label>
            <input type="text" name="nama" id="vol_nama" class="form-control" required>
          </div>
          <div class="form-group">
            <label>NIM</label>
            <input type="text" name="nim" id="vol_nim" class="form-control"  inputmode="numeric" pattern="\d+" required>
          </div>
          <div class="form-group">
            <label>Status</label>
            <select name="status" id="vol_status" class="form-control" required>
              <option value="Aktif">Aktif</option>
              <option value="Cuti">Cuti</option>
            </select>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-main">Simpan</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- === MODAL ORGANISASI (ADD/EDIT) === -->
<div class="modal fade" id="modal_organisasi" tabindex="-1" role="dialog">
  <div class="modal-dialog modal-md" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title">Tambah Anggota Organisasi</h4>
        <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
      </div>
      <form id="form-organisasi" method="POST">
        <div class="modal-body">
          <input type="hidden" name="id_organisasi" id="id_organisasi">
          <input type="hidden" name="nama_ukm" id="nama_ukm" value="">
          <div class="form-group">
            <label>Divisi</label>
            <input type="text" name="divisi" id="org_divisi" class="form-control" required>
          </div>
          <div class="form-group">
            <label>Jabatan</label>
            <input type="text" name="jabatan" id="org_jabatan" class="form-control" required>
          </div>
          <div class="form-group">
            <label>Nama</label>
            <input type="text" name="nama_anggota" id="org_nama" class="form-control" required>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-main">Simpan</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
$(document).ready(function() {

    // Hanya boleh angka di kolom NIM
    $('#vol_nim').on('input', function () {
        // replace semua yang bukan digit dengan kosong
        this.value = this.value.replace(/\D/g, '');
    });

    $(document).on("click", "#btnAddVolunteer", function() {
        $('#id_volunteer').val('');
        $('#form-volunteer')[0].reset();
        $('#modal_volunteer .modal-title').text('Tambah Volunteer UPS');
    });

    $(document).on("click", ".btnEditVolunteer", function() {
        $('#id_volunteer').val($(this).data('id'));
        $('#vol_nama').val($(this).data('nama'));
        $('#vol_nim').val($(this).data('nim'));
        $('#vol_status').val($(this).data('status'));
        $('#modal_volunteer .modal-title').text('Edit Volunteer');
        $('#modal_volunteer').modal('show');
    });

    $(document).on("submit", "#form-volunteer", function(e) {
        e.preventDefault();

        Swal.fire({
            title: 'Simpan data ini?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Ya, simpan!'
        }).then((result) => {
            if (result.isConfirmed) {

                let formData = new FormData($('#form-volunteer')[0]);
                const id = $('#id_volunteer').val();
                const url = id
                    ? '<?= BASE_URL ?>dashboard/home/updateVolunteer'
                    : '<?= BASE_URL ?>dashboard/home/storeVolunteer';

                $.ajax({
                    url: url,
                    type: 'POST',
                    data: formData,
                    contentType: false,
                    processData: false,
                    dataType: 'json',
                    success: function(res) {
                        if (res.status === 'success') {
                            Swal.fire("Berhasil!", "Data volunteer disimpan.", "success")
                            .then(() => location.reload());
                        } else {
                            Swal.fire("Gagal!", res.message, "error");
                        }
                    }
                });

            }
        });
    });

    $(document).on("click", ".addOrganisasi", function() {
        $('#id_organisasi').val('');
        $('#form-organisasi')[0].reset();
        $('#nama_ukm').val($(this).data('unit'));
        $('#modal_organisasi .modal-title').text('Tambah Anggota Organisasi');
        $('#modal_organisasi').modal('show');
    });

    $(document).on("click", ".btnEditOrg", function() {
        $('#id_organisasi').val($(this).data('id'));
        $('#org_divisi').val($(this).data('divisi'));
        $('#org_jabatan').val($(this).data('jabatan'));
        $('#org_nama').val($(this).data('nama'));
        $('#nama_ukm').val($(this).data('ukm'));

        $('#modal_organisasi .modal-title').text('Edit Anggota Organisasi');
        $('#modal_organisasi').modal('show');
    });

    $(document).on("submit", "#form-organisasi", function(e) {
        e.preventDefault();

        Swal.fire({
            title: 'Simpan data?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Ya, simpan!'
        }).then(result => {

            if (!result.isConfirmed) return;

            let formData = new FormData(this);
            const id = $('#id_organisasi').val();
            const url = id 
                ? '<?= BASE_URL ?>dashboard/home/updateOrganisasi' 
                : '<?= BASE_URL ?>dashboard/home/storeOrganisasi';

            $.ajax({
                url: url,
                type: "POST",
                data: formData,
                contentType: false,
                processData: false,
                dataType: "json",
                success: function(res) {
                    console.log("SERVER RESPONSE:", res);
                    if (res.status === 'success') {
                        Swal.fire("Berhasil!", res.message || "Disimpan!", "success")
                            .then(() => location.reload());
                    } else {
                        Swal.fire("Gagal!", res.message || "Server error!", "error");
                    }
                },
                error: function(xhr) {
                    console.log("RAW ERROR:", xhr.responseText);
                    Swal.fire("Error!", "Server tidak merespon JSON!", "error");
                }
            });
        });
    });

    $(document).on("click", ".btnDelete", function() {
        const id = $(this).data("id");

        Swal.fire({
            title: 'Hapus data ini?',
            text: "Data volunteer akan dihapus permanen.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, hapus!'
        }).then((result) => {
            if (result.isConfirmed) {

                $.ajax({
                    url: '<?= BASE_URL ?>dashboard/home/deleteVolunteer/' + id,
                    type: 'POST',
                    dataType: 'json',
                    success: function(res) {
                        if (res.status === 'success') {
                            Swal.fire("Dihapus!", "Data volunteer berhasil dihapus.", "success")
                            .then(() => location.reload());
                        } else {
                            Swal.fire("Gagal!", res.message, "error");
                        }
                    }
                });
            }
        });
    });

    $(document).on("click", ".btnDeleteOrg", function() {
        let id = $(this).data("id");

        Swal.fire({
            title: "Hapus anggota?",
            icon: "warning",
            showCancelButton: true,
            confirmButtonText: "Ya!"
        }).then(r => {
            if (!r.isConfirmed) return;
            $.ajax({
                url: '<?= BASE_URL ?>dashboard/home/deleteOrganisasi/' + id,
                type: "POST",
                dataType: "json",
                success: function(res) {
                    console.log("SERVER RESPONSE:", res);
                    if (res.status === "success") {
                        Swal.fire("Dihapus!", res.message, "success")
                            .then(() => location.reload());
                    } else {
                        Swal.fire("Gagal!", res.message || "Server gagal menghapus!", "error");
                    }
                },
                error: function(xhr) {
                    console.log("RAW ERROR:", xhr.responseText);
                    Swal.fire("Error!", "Server tidak mengirim JSON!", "error");
                }
            });
        });
    });

    /* TOGGLE VOLUNTEER DETAIL */
    $(document).on("click", ".vol-header", function () {
        $(this).closest(".vol-item").toggleClass("active");
    });

});
</script>
