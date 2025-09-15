    <div id="page-content-wrapper">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12 col-lg-12 col-sm-12 col">
                <?php Flasher::flash(); ?>
                    <div class="panel-card">
                        <div class="panel-card-header">
                            <div class="row">
                                <div class="col-md-6">
                                    <h4 class="card-title">Jenis Identitas</h4>
                                    <p>
                                        List jenis identitas
                                    </p>
                                </div>
                                <div id="btn_add_area" class="col-md-6 text-right">
                                    <?php
                                        if($data['allowed']['insert']) {
                                            echo '
                                                <button class="btn btn-main ripple-effect addData" data-toggle="modal" data-target="#modal" data-tooltip="tooltip" data-placement="top" title="Tambah jenis identitas baru">
                                                    <i class="fas fa-plus"></i> TAMBAH JENIS IDENTITAS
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
                                        <th class="text-center" width="10%">#</th>
                                        <th class="text-center">Jenis Identitas</th>
                                        <th class="text-center" width="25%">Action</th>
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

<div class="modal fade" id="modal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content modal-md">
            <div class="modal-header">
                <h4 class="modal-title" id="myModalLabel">Tambah Jenis Identitas</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            </div>
            <form id="form-modal" method="POST" enctype="multipart/form-data">
                <div class="modal-body">
                    <div class="form-group">
                        <label for="#">Jenis Identitas</label>
                        <input type="text" id="jenis_identitas" name="jenis_identitas" class="form-control" data-tooltip="tooltip" data-placement="top" title="Jenis identitas" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" id="sub" class="btn btn-lg btn-main ripple-effect" data-tooltip="tooltip" data-placement="top" title="Submit / Update the data">Submit</button>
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
            $("#myModalLabel").html('Tambah Jenis Identitas');
            $("#form-modal").attr('action', '<?php echo BASE_URL; ?>master/jenis_identitas/storeNewData');
            $("#sub").text('SUBMIT');
            $("#form-modal").trigger("reset");
        });

        $(document).on("click", ".ubah", function () {
            $("#myModalLabel").html('Edit Jenis Identitas');
            $("#sub").text('UPDATE');
            var id = $(this).data("id");
            $("#form-modal").attr('action', '<?php echo BASE_URL; ?>master/jenis_identitas/updateData/'+id);
            
            $.ajax({
                type: "POST",
                url: "<?= BASE_URL ?>master/jenis_identitas/singleJenisIdentitas/"+id,
                data: {
                    'kode_jenis_identitas': id
                },
                dataType: "JSON",
                success: function (response) {
                    
                    $('#jenis_identitas').val(response.jenis_identitas);
                    
                }
            });
        });

        $('#datatable').DataTable( {
            "processing": true,
            "ajax": {
                "url": "<?php echo BASE_URL; ?>master/jenis_identitas/jenisIdentitas",
                "type": "POST"
            },
            "columnDefs":[
                { className: 'text-center', targets: [0, 2]}
            ],
            "columns": [
                { "data": "number" },
                { "data": "jenis_identitas" },
                { 
                    render: function (data, type, row) {
                        var btnEdit = '<button class="btn btn-warning m-1 ubah" data-toggle="modal" data-target="#modal" data-id="'+row['kd_jenis_identitas']+'" data-tooltip="tooltip" data-placement="top" title="Edit jenis identitas"><i class="fas fa-pencil-alt fa-fw"></i></button>';
                        var btnDelete = '<a href="<?= BASE_URL ?>master/jenis_identitas/deleteData/' + row['kd_jenis_identitas'] + '" onclick="return confirm(`ANDA YAKIN UNTUK MENGHAPUS RECORD INI?`)" class="btn btn-danger m-1" data-tooltip="tooltip" data-placement="top" title="Delete this data"><i class="fas fa-trash-alt fa-fw"></i></a>';
                        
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