        <div id="page-content-wrapper">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12 col-lg-12 col-sm-12 col">
                    <?php Flasher::flash(); ?>
                        <div class="panel-card">
                            <div class="panel-card-header">
                                <div class="row">
                                    <div class="col-md-6">
                                        <h4 class="card-title">Schedule</h4>
                                        <p>
                                            Worship Schedule Management
                                        </p>
                                    </div>
                                    <div id="btn_add_area" class="col-md-6 text-right">
                                        <?php
                                            if($data['allowed']['insert']) {
                                                echo '
                                                    <button class="btn btn-main ripple-effect addData" data-toggle="modal" data-target="#modal_jadwal" data-tooltip="tooltip" data-placement="top" title="Tambah jenis identitas baru">
                                                        <i class="fas fa-plus"></i> Add Schedule
                                                    </button>'
                                                ;
                                            }
                                        ?>
                                    </div>
                                </div>
                            </div>

                            <div class="panel-card-body">
                                <div class="table-responsive">
                                    <table class="table" id="datatable">
                                        <thead>
                                            <tr>
                                                <th class="text-center" width="5%">No</th>
                                                <th class="text-center">Title</th>
                                                <th class="text-center">Description</th>
                                                <th class="text-center">Date</th>
                                                <th class="text-center">Poster</th>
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
        <!-- /#page-content-wrapper -->
    </div>

    <div class="modal fade" id="modal_jadwal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content modal-md">
                <div class="modal-header">
                    <h4 class="modal-title" id="myModalLabel">Add Schedule</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                </div>
                <form id="form-modaljadwal" method="POST" action="<?= BASE_URL ?>admin/jadwal/storeNewData" enctype="multipart/form-data">
                    <input type="hidden" id="id_jadwal" name="id_jadwal" value="">
                    <input type="hidden" id="poster_lama" name="poster_lama">
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="#">Title</label>
                            <input type="text" id="title" name="title" class="form-control" data-tooltip="tooltip" data-placement="top" title="Title">
                        </div>

                        <div class="form-group">
                            <label for="kode_jenis_ibadah">Worship Type</label>
                            <select name="kode_jenis_ibadah" id="kode_jenis_ibadah" class="form-control" required>
                                <option value="">Select Worship Type</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Description</label>
                            <textarea id="description" name="description" class="form-control" rows="3" required></textarea>
                        </div>

                        <div class="form-group">
                            <label for="#">Date</label>
                            <input type="date" id="date" name="date" class="form-control" data-tooltip="tooltip" data-placement="top" title="Date">
                        </div>

                        <div class="form-group">
                            <label for="poster"class="label-poster">Poster</label>

                            <!-- input file disembunyikan -->
                            <input type="file" id="poster" name="poster" class="d-none" accept=".jpg,.jpeg,.png">

                            <button type="button"
                                    id="btn_change_poster"
                                    class="btn btn-sm btn-poster-chooser">
                                Choose / Change
                            </button>

                            <div id="poster_name" class="text-info mt-1"></div>

                            <img id="poster_preview" src="#" alt="Preview Poster"
                                style="display:none; max-width:200px; margin-top:10px;">

                            <small class="form-text text-muted">
                                Allowed formats: JPEG, JPG, dan PNG (max 2MB)
                            </small>
                        </div>

                    </div>
                    <div class="modal-footer">
                        <button type="submit" id="sub" class="btn btn-lg btn-main ripple-effect" data-tooltip="tooltip"
                            data-placement="top" title="Submit / Update the data">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div id="posterModal" class="modal-foto">
        <span class="close-foto">&times;</span>
        <img class="modal-foto-img" id="posterModalImg">
    </div>

    <script>
        var priv = <?= $_SESSION['priv'] ?>;
        const priv_edit = <?= $data['allowed']['update'] ?>;
        const priv_delete = <?= $data['allowed']['delete'] ?>;
        $(document).ready(function () {
                // let formData = new formData($("#form-modaljadwal")[0]);
                // console.log(formData);
                // $.ajax({
                //     type: "post",
                //     url: "<?= BASE_URL ?>admin/jadwal/",
                //     data: formData,
                //     dataType: "json",
                //     contentType: false,
                //     processData: false,
                //     success: function (response) {
                        
                //     }
                // });
                // $("#myModalLabel").html('Tambah Kota Baru');
                // $("#form-modaljadwal").attr('action', '<?= BASE_URL ?>admin/jadwal/');
                // $("#sub").text('SUBMIT');
                // $("#form-modaljadwal").trigger("reset");

            $(document).on("click", ".addData", function () {
                $('#form-modaljadwal')[0].reset();
                $('#id_jadwal').val('');
                $('#myModalLabel').text('Add Worship Schedule');
                $('#sub').text('Submit');
                $('#poster_preview').attr('src', '').hide();
                $('#poster').val('');
                $("#file_info").text("");

                loadJenisIbadah();
            });

            $('#form-modaljadwal').submit(function (e) { 
                e.preventDefault();
                let formData = new FormData($(this)[0]);
                // formData.append('ukrida_id', <?= $_SESSION['UkridaID']?>);
                $.ajax({
                    type: "POST",
                    url: "<?= BASE_URL ?>admin/jadwal/storeNewData",
                    data: formData,
                    dataType: "JSON",
                    
                    contentType: false,
                    processData: false,
                    success: function (response) {
                        if(response.status) {

                            let isUpdate = $("#id_jadwal").val() !== "";

                            Swal.fire({
                                text: isUpdate ? "Schedule successfully updated!" : "Schedule successfully added!",
                                icon: "success"
                            });

                            $('#form-modaljadwal')[0].reset();
                            $("#modal_jadwal").modal("hide");
                            $('#datatable').DataTable().ajax.reload();
                        } else {
                            Swal.fire({
                                text: "Failed to save schedule!",
                                icon: "error"
                            })
                        }
                    }
                });
            });

            // CLICK THUMBNAIL TO OPEN FULLSCREEN
            $(document).on("click", ".poster-thumb", function() {
                let src = $(this).data("img");

                $("#posterModalImg").attr("src", src);
                $("#posterModal").addClass("active");
            });

            // Close modal
            $(".close-foto").on("click", function () {
                $("#posterModal").removeClass("active");
            });

            // Klik area luar gambar
            $("#posterModal").on("click", function (e) {
                if ($(e.target).is("#posterModal")) {
                    $("#posterModal").removeClass("active");
                }
            });

            $(document).on("click", ".ubah_jadwal", function () {
                $('#form-modaljadwal')[0].reset();
                $('#poster_preview').attr('src', '').hide();
                $('#poster').val('');

                let id_jadwal = $(this).data('id');
                let formData = new FormData();
                formData.append('id_jadwal', id_jadwal);

                $.ajax({
                    type: "POST",
                    url: "<?= BASE_URL ?>admin/jadwal/getSingleJadwal",
                    data: formData,
                    dataType: "JSON",
                    contentType: false,
                    processData: false,
                    success: function (response) {
                        if (response.status) {
                            let d = response.data;
                            $('#id_jadwal').val(d.id_jadwal);
                            $('#title').val(d.title);
                            $('#description').val(d.description);
                            $('#date').val(d.date);
                            $('#kode_jenis_ibadah').val(d.kode_jenis_ibadah);
                            $('#myModalLabel').text('Edit Schedule');
                            $('#sub').text('Update');

                            // load options + set selected ibadah
                            loadJenisIbadah(d.kode_jenis_ibadah);

                            $('#myModalLabel').text('Edit Schedule');
                            $('#sub').text('Update');

                            $("#poster_input_wrapper").hide();

                            // set poster preview 
                            if (d.poster) {
                                let imgUrl = "<?= BASE_URL ?>uploads/poster/" + d.poster;
                                $('#poster_preview').attr('src', imgUrl).show();
                                $('#poster_name').text('Current file: ' + d.poster); 
                            } else {
                                $('#poster_preview').attr('src', '').hide();
                                $('#poster_name').text('');
                            }
                            $('#poster').val(''); 

                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Failed to load data',
                                text: response.msg || 'Data not found.'
                            });
                        }
                    },
                    error: function() {
                        Swal.fire({
                            icon: 'error',
                            title: 'Connection error',
                            text: 'Unable to load schedule data. Please try again later.'
                        });
                    }
                });
            });

            $(document).on('click', '.hapus_jadwal', function() {

                let id = $(this).data('id');

                Swal.fire({
                    title: "Delete this schedule?",
                    text: "Deleted data cannot be restored!",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonText: "Ya, delete it!",
                    cancelButtonText: "Cancel"
                }).then((result) => {

                    if (result.isConfirmed) {

                        let formData = new FormData();
                        formData.append('id', id);

                        $.ajax({
                            type: "POST",
                            url: "<?= BASE_URL ?>admin/jadwal/deleteJadwal",
                            data: formData,
                            dataType: "JSON",
                            contentType: false,
                            processData: false,
                            success: function (response) {
                                if (response.status) {
                                    Swal.fire({
                                        text: "Schedule successfully deleted!",
                                        icon: "success"
                                    });
                                    $('#datatable').DataTable().ajax.reload();
                                } else {
                                    Swal.fire({
                                        text: "Failed to delete schedule!",
                                        icon: "error"
                                    });
                                }
                            }
                        });
                    }
                });
            });

            $('#datatable').DataTable({
                "processing": true,
                "ajax": {
                    "url": "<?php echo BASE_URL; ?>admin/jadwal/get_jadwal",
                    "type": "POST"
                },
                // responsive: true,
                scrollX: true,    

                "columnDefs": [
                    // Align
                    { className: 'text-center', targets: [0, 2] },

                    // PRIORITAS RESPONSIVE
                    { responsivePriority: 1, targets: 1 },      
                    { responsivePriority: 2, targets: 3 },      
                    { responsivePriority: 3, targets: 5 },      
                    { responsivePriority: 4, targets: 2 },     
                    { responsivePriority: 5, targets: 4 },     
                    { responsivePriority: 100, targets: 0 }    
                ],

                "columns": [
                    {
                        "data": null,
                        "className": "text-center",
                        "render": function (data, type, row, meta) {
                            return meta.row + 1;
                        }
                    },
                    { "data": "title" },
                    { "data": "description" },
                    {
                        "data": "date",
                        render: function (data) {
                            if (!data) return "-";

                            const monthNames = [
                                "January","February","March","April","May","June",
                                "July","August","September","October","November","December"
                            ];

                            let dateObj = new Date(data);
                            let day = dateObj.getDate();
                            let month = monthNames[dateObj.getMonth()];
                            let year = dateObj.getFullYear();

                            return `${day} ${month} ${year}`;
                        }
                    },
                    {
                        "data": "poster",
                        render: function(data, type, row) {
                            if (!row.poster) {
                                return '<span class="text-muted">No Image</span>';
                            }
                            let imgUrl = "<?= BASE_URL ?>uploads/poster/" + row.poster;
                            return `
                                <img src="${imgUrl}" class="poster-thumb" 
                                    data-img="${imgUrl}"
                                    style="width:55px; height:55px; object-fit:cover; border-radius:6px; cursor:pointer;">
                            `;
                        }
                    },
                    {
                        render: function (data, type, row) {
                            var btnEdit   = '<button type="button" class="btn btn-warning m-1 ubah_jadwal" data-toggle="modal" data-target="#modal_jadwal" data-id="'+row['id_jadwal']+'" data-tooltip="tooltip" data-placement="top" title="Edit Schedule"><i class="fas fa-pencil-alt fa-fw"></i></button>';
                            var btnDelete = '<button type="button" class="btn btn-danger  m-1 hapus_jadwal" data-id="'+row['id']+'" data-tooltip="tooltip" data-placement="top" title="Delete this data"><i class="fas fa-trash-alt fa-fw"></i></button>';

                            let returnBtn = '';
                            if (priv_edit)   returnBtn += btnEdit;
                            if (priv_delete) returnBtn += btnDelete;
                            if (returnBtn === '') {
                                returnBtn = '<p class="h6"><i class="fas fa-ban fa-fw text-danger"></i></p>';
                            }
                            return returnBtn;
                        }
                    }
                ],
                "iDisplayLength": 10
            });

            // Load Select2
            $('#kode_jenis_ibadah').select2({
                dropdownParent: $('#modal_jadwal'),
                width: '100%'
            });

            /// Load data dari database
            function loadJenisIbadah(selected = null) {
                $.ajax({
                    url: "<?= BASE_URL ?>admin/jadwal/getJenisIbadah",
                    type: "GET",
                    dataType: "json",
                    success: function(res) {
                        if (res.status) {
                            let $select = $('#kode_jenis_ibadah');
                            $select.empty().append('<option value="">-- Select Worship Type --</option>');

                            res.data.forEach(row => {
                                $select.append(
                                    `<option value="${row.kode_jenis_ibadah}">${row.nama_jenis_ibadah}</option>`
                                );
                            });

                            if (selected) {
                                $select.val(selected).trigger('change'); // penting untuk select2
                            }
                        }
                    }
                });
            }

            // Panggil setiap modal dibuka
            $(document).on("click", ".addData, .ubah_jadwal", function() {
                $('#form-modaljadwal')[0].reset();
                $('#id_jadwal').val('');
                $('#myModalLabel').text('Add Worship Schedule');
                $('#sub').text('Submit');
                $('#poster_preview').attr('src', '').hide();
                $('#poster').val('');
                $("#poster_input_wrapper").show();
                $('#poster').val('');
                $("#file_info").text("");
                $('#poster_preview').hide();

                loadJenisIbadah();
            });

            // tombol kecil untuk membuka dialog file
            $('#btn_change_poster').on('click', function (e) {
                e.preventDefault();          // biar tidak submit form
                $('#poster').trigger('click'); // buka input file yang disembunyikan
            });

            //Preview gambar poster 
            $('#poster').on('change', function() {
                let file = this.files[0];
                let $preview = $("#poster_preview");

                // Kalau tidak ada file (dikosongkan lagi)
                if (!file) {
                    $preview.attr("src", "").hide();
                    $('#poster_name').text(''); 
                    return;
                }

                // Validasi tipe mime
                let allowed = ['image/jpeg', 'image/png', 'image/jpg'];
                if (!allowed.includes(file.type)) {
                    Swal.fire("Invalid file", "Only JPEG, JPG and PNG images are allowed!", "error");
                    $(this).val('');                // reset input file
                    $preview.attr("src", "").hide(); // sembunyikan preview
                    return;
                }

                // Validasi ukuran (maks 2MB)
                if (file.size > 2 * 1024 * 1024) {
                    Swal.fire("Too large!", "Max size is 2MB!", "error");
                    $(this).val('');
                    $preview.attr("src", "").hide();
                    return;
                }

                $('#poster_name').text('Selected: ' + file.name);

                // Kalau lolos semua → baru preview
                let reader = new FileReader();
                reader.onload = function(e) {
                    $preview.attr("src", e.target.result).show();
                }
                reader.readAsDataURL(file);
            });

        });
    </script>