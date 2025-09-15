        <div id="page-content-wrapper">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12 col-lg-12 col-sm-12 col">
                    <?php Flasher::flash(); ?>
                        <div class="panel-card">
                            <div class="panel-card-header">
                                <div class="row">
                                    <div class="col-md-6">
                                        <h4 class="card-title">Jadwal</h4>
                                        <p>
                                            Jadwal Ibadah
                                        </p>
                                    </div>
                                    <div id="btn_add_area" class="col-md-6 text-right">
                                        <?php
                                            if($data['allowed']['insert']) {
                                                echo '
                                                    <button class="btn btn-main ripple-effect addData" data-toggle="modal" data-target="#modal_jadwal" data-tooltip="tooltip" data-placement="top" title="Tambah jenis identitas baru">
                                                        <i class="fas fa-plus"></i> TAMBAH JADWAL 
                                                    </button>'
                                                ;
                                            }
                                        ?>
                                    </div>
                                </div>
                            </div>

                            <div class="panel-card-body">
                                <table class="table" id="datatable">
                                    <thead>
                                        <tr>
                                            <th class="text-center" width="10%">Title</th>
                                            <th class="text-center">Description</th>
                                            <th class="text-center">Date</th>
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
        <!-- /#page-content-wrapper -->
    </div>

    <div class="modal fade" id="modal_jadwal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content modal-md">
                <div class="modal-header">
                    <h4 class="modal-title" id="myModalLabel">Tambah Jadwal Ibadah</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                </div>
                <form id="form-modaljadwal" method="POST" action="<?= BASE_URL ?>admin/jadwal/storeNewData" enctype="multipart/form-data">
                    <input type="hidden" id="id_jadwal" name="id_jadwal" value="">
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="#">Title</label>
                            <input type="text" id="title" name="title" class="form-control" data-tooltip="tooltip" data-placement="top" title="Title">
                        </div>
                        <div class="form-group">
                            <label for="#">Description</label>
                            <input type="text" id="description" name="description" class="form-control" data-tooltip="tooltip" data-placement="top" title="Description">
                        </div>
                        <div class="form-group">
                            <label for="#">Date</label>
                            <input type="date" id="date" name="date" class="form-control" data-tooltip="tooltip" data-placement="top" title="Date">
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



    <script>
        var priv = <?= $_SESSION['priv'] ?>;
        const priv_edit = <?= $data['allowed']['update'] ?>;
        const priv_delete = <?= $data['allowed']['delete'] ?>;
        $(document).ready(function () {
            $(document).on("click", ".addData", function () {
                $('#form-modaljadwal')[0].reset();
            });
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
                            Swal.fire({
                                text: "Jadwal berhasil ditambahkan!",
                                icon: "success"
                            })
                            $('#form-modaljadwal')[0].reset();
                            $("#modal_jadwal").modal("hide");
                            $('#datatable').DataTable().ajax.reload();
                        }else{
                            Swal.fire({
                                text: "Jadwal gagal ditambahkan!",
                                icon: "error"
                            })
                        }
                    }
                });
            });

            // $(document).on("click", ".ubah", function () {
            //     $("#myModalLabel").html('Edit Kota');
            //     $("#sub").text('UPDATE');
            //     var id = $(this).data("id");
            //     $("#form-modal").attr('action', '<?php echo BASE_URL; ?>master/kota/updateData/'+id);
                
            //     $.ajax({
            //         type: "POST",
            //         url: "<?= BASE_URL ?>master/kota/singleKota/"+id,
            //         data: {
            //             'kode_kota': id
            //         },
            //         dataType: "JSON",
            //         success: function (response) {
                        
            //             $('#nama_kota').val(response.kota);
                        
            //         }
            //     });
            // });

            $(document).on("click", ".ubah_jadwal", function () {
                $('#form-modaljadwal')[0].reset();
                let formData = new FormData();
                formData.append('id', $(this).data('id'));
                $.ajax({
                    type: "POST",
                    url: "<?= BASE_URL ?>admin/jadwal/getSingleJadwal",
                    data: formData,
                    dataType: "JSON",
                    contentType: false,
                    processData: false,
                    success: function (response) {
                        if(response.status){
                            $('#form-modaljadwal')[0].reset();

                            // $("#id").val(response.data.id); 
                            $("#id_jadwal").val(response.data.id_jadwal); 
                            $("#title").val(response.data.title);
                            $("#description").val(response.data.description);
                            $("#date").val(response.data.date);
                        }
                    }
                });            
            });

            $(document).on('click', '.hapus_jadwal', function() {
            let formData = new FormData();
            formData.append('id_jadwal', $(this).data('id_jadwal'));
                    $.ajax({
                        type: "POST",
                        url: "<?php echo BASE_URL; ?>admin/jadwal/deleteJadwal",
                        data: formData,
                        dataType: "JSON",
                        contentType: false,
                        processData: false,
                        success: function (response) {
                        if (response.status) {
                            swal.fire({
                                text: "Jadwal BERHASIL dihapus!",
                                icon: "success"
                            })
                            $('#datatable').DataTable().ajax.reload();
                        } else {
                            swal.fire({
                                text: "Jadwal GAGAL dihapus!",
                                icon: "error"
                            })
                        }
                        }
                    });
                
            });

            $('#datatable').DataTable( {
                "processing": true,
                "ajax": {
                    "url": "<?php echo BASE_URL; ?>admin/jadwal/get_jadwal",
                    "type": "POST"
                },
                "columnDefs":[
                    { className: 'text-center', targets: [0, 2]}
                ],
                "columns": [
                    { "data": "title" },
                    { "data": "description" },
                    { "data": "date" },
                    { 
                        render: function (data, type, row) {
                            var btnEdit = '<button class="btn btn-warning m-1 ubah_jadwal" data-toggle="modal" data-target="#modal_jadwal" data-id="'+row['id_jadwal']+'" data-tooltip="tooltip" data-placement="top" title="Edit jadwal"><i class="fas fa-pencil-alt fa-fw"></i></button>';
                            var btnDelete = '<button class="btn btn-danger m-1 hapus_jadwal" data-id="'+row['id_jadwal']+'" data-tooltip="tooltip" data-placement="top" title="Delete this data"><i class="fas fa-trash-alt fa-fw"></i></a>';
                            
                            let returnBtn = '';
                            if(priv_edit) {
                                returnBtn += btnEdit;
                            }

                            if(priv_delete) {
                                returnBtn += btnDelete;
                            }

                            if(returnBtn == '') {
                                returnBtn = '<p class="h6"><i class="fas fa-ban fa-fw text-danger"></i></p>';
                            }

                            return returnBtn;
                        } 
                    }
                ],
                "iDisplayLength": 10,
                "responsive": true
            });
        });
    </script>