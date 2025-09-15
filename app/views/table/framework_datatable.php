    <div id="page-content-wrapper">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12 col-lg-12 col-sm-12 col">
                <?php Flasher::flash(); ?>
                    <div class="panel-card">
                        <div class="panel-card-header">
                            <div class="row">
                                <div class="col-md-6">
                                    <h4 class="card-title">Datatable</h4>
                                    <p>
                                        Contoh penggunaan datatable di framework PTIK Software
                                    </p>
                                </div>
                                <div id="btn_add_area" class="col-md-6 text-right">
                                    <?php
                                        if($data['allowed']['insert']) {
                                            echo '
                                                <button class="btn btn-main ripple-effect addData" data-toggle="modal" data-target="#modal" data-tooltip="tooltip" data-placement="top" title="Tambah data baru">
                                                    <i class="fas fa-plus"></i> TAMBAH DATA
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
                                        <th class="text-center">Tanggal</th>
                                        <th class="text-center">Level Kerjasama (English)</th>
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
                <h4 class="modal-title" id="myModalLabel">Tambah Data Baru</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            </div>
            <form id="form" method="POST" enctype="multipart/form-data">
                <div class="modal-body">
                    <div class="form-group">
                        <label for="#">Input text</label>
                        <input type="text" id="input_text" name="input_text" class="form-control" data-tooltip="tooltip" data-placement="top" title="Input text" required>
                    </div>
                    <div class="form-group">
                        <label for="#">Input tanggal</label>
                        <input type="text" class="form-control datetimepicker-input" id="input_tanggal" name="input_tanggal" data-toggle="datetimepicker" data-target="#input_tanggal" data-tooltip="tooltip" data-placement="top" title="Input tanggal menggunakan plugin" readonly/>
                    </div>
                    <div class="form-group">
                        <label for="#">Text area</label>
                        <textarea name="input_ck_editor" id="input_ck_editor" class="form-control" data-tooltip="tooltip" data-placement="top" title="Text area menggunakan ck editor"></textarea>
                    </div>
                    <div class="form-group col-12 col-sm-12 col-md-6 col-lg-6 col-xl-6">
                        <label for="#">Input select2</label>
                        <select id="input_select2" name="input_select2" class="form-control select2-exampleData" data-tooltip="tooltip" data-placement="top" title="Pilih salah satu option"></select>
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
    const priv_edit = <?= $data['allowed']['update'] ?>;
    const priv_delete = <?= $data['allowed']['delete'] ?>;

    $(document).ready(function () {

        const today = moment().format("DD MM YYYY");
        const minimumDate = moment().subtract(14,'days').format("DD MM YYYY");

        /* to set input date using plugin */
        $('#input_tanggal').datetimepicker({
            format: 'DD MMM YYYY',
            defaultDate: moment(today, "DD MM YYYY"),
            minDate : moment(minimumDate, "DD MM YYYY"),
            maxDate : moment(today, "DD MM YYYY"),
            ignoreReadonly : true,
        });

        /* to fetch data that will be displayed in select2 input */
        $(".select2-jenisPekerjaan").select2({
            placeholder: 'Pilih jenis pekerjaan',
            ajax: {
                dataType: 'json',
                type: 'post',
                url: '<?= BASE_URL ?>master/select/selectJenisPekerjaan',
                data: function(params) {
                    return {
                        search: params.term
                    }
                },
                processResults: function (data, page) {
                    return {
                        results: data
                    };
                },
            },
            dropdownParent: $("#modal")
        });

        $(document).on("click", ".addData", function () {
            $("#myModalLabel").html('Tambah Data Baru');
            $("#form").attr('action', '<?php echo BASE_URL; ?>table/framework_datatable/storeNewData');
            $("#sub").text('SUBMIT');
            $("#form").trigger("reset");
        });

        $(document).on("click", ".ubah", function () {
            $("#myModalLabel").html('Edit Data');
            $("#sub").text('UPDATE');
            var id = $(this).data("id");
            $("#form").attr('action', '<?php echo BASE_URL; ?>table/framework_datatable/updateData/'+id);
            
            $.ajax({
                type: "POST",
                url: "<?= BASE_URL ?>table/framework_datatable/singleLevelKerjasama/"+id,
                data: {
                    'kode_level_kerjasama': id
                },
                dataType: "JSON",
                success: function (response) {
                    
                    $('#level_kerjasama').val(response.level_kerma);
                    $('#level_kerjasama_eng').val(response.level_kerma_eng);
                    
                }
            });
        });

        $('#datatable').DataTable( {
            "processing": true,
            "ajax": {
                "url": "<?php echo BASE_URL; ?>master/level_kerma/levelKerjasama",
                "type": "POST"
            },
            "columnDefs":[
                { className: 'text-center', targets: [0, 3]}
            ],
            "columns": [
                { "data": "number" },
                { "data": "level_kerma" },
                { "data": "level_kerma_eng" },
                { 
                    render: function (data, type, row) {
                        var btnEdit = '<button class="btn btn-warning m-1 ubah" data-toggle="modal" data-target="#modal" data-id="'+row['kd_level_kerma']+'" data-tooltip="tooltip" data-placement="top" title="Edit level kerjasama"><i class="fas fa-pencil-alt fa-fw"></i></button>';
                        var btnDelete = '<a href="<?= BASE_URL ?>master/level_kerma/deleteData/' + row['kd_level_kerma'] + '" onclick="return confirm(`ANDA YAKIN UNTUK MENGHAPUS RECORD INI?`)" class="btn btn-danger m-1" data-tooltip="tooltip" data-placement="top" title="Delete this data"><i class="fas fa-trash-alt fa-fw"></i></a>';
                        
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