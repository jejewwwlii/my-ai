    <div id="page-content-wrapper">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12 col-lg-12 col-sm-12 col">
                <?php Flasher::flash(); ?>
                    <div class="panel-card">
                        <div class="panel-card-header">
                            <div class="row">
                                <div class="col-md-6">
                                    <h4 class="card-title">Normal Form</h4>
                                    <p>
                                        Contoh penggunaan default form
                                    </p>
                                </div>
                                <div class="col-md-6 text-right">
                                </div>
                            </div>
                        </div>

                        <div class="panel-card-body">
                        <div id="cardOptionArea" class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12 d-flex flex-wrap px-0" style="max-height: 300px;">
                                <div class="col-12 col-sm-12 col-md-4 col-lg-4 col-xl-4 ns-info-card cursor-pointer" onclick="displayCard(1)">
                                    <div class="ns-card" style="background-color: #f0f0d8; color: #717166;">
                                        <div class="ns-card-icon">
                                            <i class="fas fa-clipboard-list fa-fw"></i>
                                        </div>
                                        <div class="ns-card-detail">
                                            <p class="ns-small-text">Form</p>
                                            <p class="ns-text">Classic Form</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12 col-sm-12 col-md-4 col-lg-4 col-xl-4 ns-info-card cursor-pointer" onclick="displayCard(2)">
                                    <div class="ns-card" style="background-color: #ebd8b7; color: #585145;">
                                        <div class="ns-card-icon">
                                            <i class="fas fa-magic fa-fw"></i>
                                        </div>
                                        <div class="ns-card-detail">
                                            <p class="ns-small-text">Form</p>
                                            <p class="ns-text">Stylish Form</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12 col-sm-12 col-md-4 col-lg-4 col-xl-4 ns-info-card cursor-pointer" onclick="displayCard(3)"> <!-- #efc0b5 #384248 -->
                                    <div class="ns-card" style="background-color: #d5d2c8; color: #4a3e3c;">
                                        <div class="ns-card-icon">
                                            <i class="far fa-window-maximize fa-fw"></i>
                                        </div>
                                        <div class="ns-card-detail">
                                            <p class="ns-small-text">Form</p>
                                            <p class="ns-text">Modal Form</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div id="cardDisplayArea" class="mt-5"></div>

                            <!-- <form id="form">
                                <div id="riwayat_diri" class="mb-4">
                                    <div class="row">
                                        <div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12">
                                            <p class="h5 mb-0"><i class="fas fa-user fa-fw mr-1"></i> Riwayat Diri</p>
                                            <hr class="text-dark mt-1">
                                        </div>
                                    </div>
                                    <div class="row d-flex flex-wrap">
                                        <div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12">
                                            <div class="form-group">
                                                <label for="#">Nama Lengkap</label>
                                                <input type="text" id="nama_lengkap" name="nama_lengkap" class="form-control" data-tooltip="tooltip" data-placement="top" title="Contoh penggunaan input text">
                                            </div>
                                        </div>
                                        <div class="col-12 col-sm-12 col-md-6 col-lg-6 col-xl-6">
                                            <div class="form-group">
                                                <label for="#">Tanggal Lahir</label>
                                                <input type="text" class="form-control datetimepicker-input" id="tgl_lahir" name="tgl_lahir" data-toggle="datetimepicker" data-target="#tgl_lahir" data-tooltip="tooltip" data-placement="top" title="Contoh penggunaan plugin untuk input date" readonly/>
                                            </div>
                                        </div>
                                        <div class="col-12 col-sm-12 col-md-6 col-lg-6 col-xl-6">
                                            <div class="form-group">
                                                <label for="#">Jenis Kelamin</label>
                                                <select id="gender" name="gender" class="form-control select2-gender" data-tooltip="tooltip" data-placement="top" title="Pilih salah satu jenis kelamin"></select>
                                            </div>
                                        </div>
                                        <div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12">
                                            <div class="form-group">
                                                <label for="#">Alamat</label>
                                                <textarea name="alamat" id="alamat" class="form-control" data-tooltip="tooltip" data-placement="top" title="Alamat"></textarea>
                                            </div>
                                        </div>
                                        <div class="col-12 col-sm-12 col-md-5 col-lg-5 col-xl-5">
                                            <div class="form-group">
                                                <label for="#">Kota</label>
                                                <select id="kota" name="kota" class="form-control select2-kota" data-tooltip="tooltip" data-placement="top" title="Pilih salah satu kota tempat tinggal"></select>
                                            </div>
                                        </div>
                                        <div class="col-6 col-sm-6 col-md-2 col-lg-2 col-xl-2">
                                            <div class="form-group">
                                                <label for="#">RT</label>
                                                <input type="text" id="rt" name="rt" class="form-control" data-tooltip="tooltip" data-placement="top" title="RT di alamat tempat tinggal.">
                                            </div>
                                        </div>
                                        <div class="col-6 col-sm-6 col-md-2 col-lg-2 col-xl-2">
                                            <div class="form-group">
                                                <label for="#">RW</label>
                                                <input type="text" id="rw" name="rw" class="form-control" data-tooltip="tooltip" data-placement="top" title="RW di alamat tempat tinggal.">
                                            </div>
                                        </div>
                                        <div class="col-6 col-sm-6 col-md-3 col-lg-3 col-xl-3">
                                            <div class="form-group">
                                                <label for="#">Kode Pos</label>
                                                <input type="text" id="zip_code" name="zip_code" class="form-control" data-tooltip="tooltip" data-placement="top" title="Kode pos di alamat tempat tinggal.">
                                            </div>
                                        </div>
                                        <div class="col-12 col-sm-12 col-md-6 col-lg-6 col-xl-6">
                                            <div class="form-group">
                                                <label for="#">Email</label>
                                                <input type="email" id="email" name="email" class="form-control" data-tooltip="tooltip" data-placement="top" title="Email aktif">
                                            </div>
                                        </div>
                                        <div class="col-12 col-sm-12 col-md-6 col-lg-6 col-xl-6">
                                            <div class="form-group">
                                                <label for="#">No. Telpon</label>
                                                <input type="text" id="phone" name="phone" class="form-control" data-tooltip="tooltip" data-placement="top" title="Nomor telpon yang dapat dihubungi.">
                                            </div>
                                        </div>
                                        <div class="col-12 col-sm-12 col-md-6 col-lg-6 col-xl-6">
                                            <div class="form-group">
                                                <label for="#">Tanggal Input Data</label>
                                                <input type="text" class="form-control datetimepicker-input" id="tgl_input" name="tgl_input" data-toggle="datetimepicker" data-target="#tgl_input" data-tooltip="tooltip" data-placement="top" title="Contoh penggunaan plugin untuk input date dengan range waktu tertentu" readonly/>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="identifikasi_diri">
                                    <div class="row">
                                        <div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12">
                                            <p class="h5 mb-0"><i class="fas fa-id-card fa-fw mr-1"></i> Identitas Diri</p>
                                            <hr class="text-dark mt-1">
                                        </div>
                                    </div>
                                    <div class="row d-flex flex-wrap">
                                        <div class="col-12 col-sm-12 col-md-6 col-lg-6 col-xl-6">
                                            <div class="form-group">
                                                <label for="#">Jenis Identitas</label>
                                                <select id="jenis_identitas" name="jenis_identitas" class="form-control select2-jenisIdentitas" data-tooltip="tooltip" data-placement="top" title="Pilih salah satu jenis identitas"></select>
                                            </div>
                                        </div>
                                        <div class="col-12 col-sm-12 col-md-6 col-lg-6 col-xl-6">
                                            <div class="form-group">
                                                <label for="#">Nomor Identitas</label>
                                                <input type="text" id="nomor_identitas" name="nomor_identitas" class="form-control" data-tooltip="tooltip" data-placement="top" title="Nomor identitas diri.">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form> -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- /#page-content-wrapper -->
</div>

<script>
    // const priv_edit = <?= $data['allowed']['update'] ?>;
    // const priv_delete = <?= $data['allowed']['delete'] ?>;

    $(document).ready(function () {

        const today = moment().format("DD MM YYYY");
        const minimumDate = moment().subtract(7,'days').format("DD MM YYYY");

        /* to set input date using plugin */
        $('#tgl_lahir').datetimepicker({
            format: 'DD MMM YYYY',
            defaultDate: moment(today, "DD MM YYYY"),
            ignoreReadonly : true,
        });

        $('#tgl_input').datetimepicker({
            format: 'DD MMM YYYY',
            defaultDate: moment(today, "DD MM YYYY"),
            minDate : moment(minimumDate, "DD MM YYYY"),
            maxDate : moment(today, "DD MM YYYY"),
            ignoreReadonly : true,
        });

        /* used for select2 from specified array */
        var dataGender = [
            {
                id: "M",
                text: "Laki-laki / Male"
            },
            {
                id: "F",
                text: "Perempuan / Female"
            }
        ];
        $(".select2-gender").select2({
            data: dataGender
        });

        /* to fetch data from database that will be displayed in select2 input */
        $(".select2-jenisIdentitas").select2({
            placeholder: 'Pilih jenis identitas',
            ajax: {
                dataType: 'json',
                type: 'post',
                url: '<?= BASE_URL ?>master/select/selectJenisIdentitas',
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
            }
        });

        $(".select2-kota").select2({
            placeholder: 'Pilih salah satu kota',
            ajax: {
                dataType: 'json',
                type: 'post',
                url: '<?= BASE_URL ?>master/select/selectKota',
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
            }
        });

        /* Declare for ckeditor */
        $ckeditor = ClassicEditor
        .create( document.querySelector( '#alamat' ) )
        .catch( error => {});

    });

    function displayCard(id) {
        if(id == 1) {
            displayClassicForm();
        } else if(id == 2) {
            displayStylishForm();
        } else if(id == 3) {
            displayModalForm();
        } else {
            $('#cardDisplayArea').html('');
        }
    }

    function displayClassicForm() {
        $('#cardDisplayArea').html('');
        
        let cardDesign = `
            <div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12 px-0">
                <p class="h5 mb-1">Classic Form</p>
                <hr class="my-0" style="background-color: inherit;">
                <hr class="mt-1">
            </div>
        `;
        $('#cardDisplayArea').append(cardDesign);
        displayClassicFormV1();
    }

    function displayStylishForm() {
        $('#cardDisplayArea').html('');

        let cardDesign = `
            <div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12 px-0">
                <p class="h5 mb-1">Stylish Form</p>
                <hr class="my-0" style="background-color: inherit;">
                <hr class="mt-1">
            </div>
        `;
        $('#cardDisplayArea').append(cardDesign);
        displayStylishFormV1();
    }

    function displayClassicFormV1() {
        let cardDesign = `
            <div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12 mt-4">
                <div class="d-block">
                    <p class="h6">Classic Form V.1</p>
                </div>
            </div>
            <div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12 ns-tab-v1">
                <div id="optionCodeArea1001" class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12 ns-tab-header">
                    <div id="btnHTML1001" class="col-3 ns-tab-element ns-tab-element-first" onclick="showHTML(1001, 1001)">HTML</div>
                    <div id="btnCSS1001" class="col-3 ns-tab-element" onclick="showCSS(1001, 1001)">CSS</div>
                    <div id="btnJS1001" class="col-3 ns-tab-element" onclick="showJS(1001, 1001)">JS</div>
                    <div id="btnOutput1001" class="col-3 ns-tab-element ns-tab-element-last" onclick="showOutput(1001, 1001)">Result</div>
                </div>
                <div id="displayCodeArea1001" class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12 ns-tab-body"></div>
            </div>
        `;
        $('#cardDisplayArea').append(cardDesign);
        showOutput(1001, 1001);
    }

    function displayStylishFormV1() {
        let cardDesign = `
            <div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12 mt-4">
                <div class="d-block">
                    <p class="h6">Stylish Form V.1</p>
                </div>
            </div>
            <div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12 ns-tab-v1">
                <div id="optionCodeArea2001" class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12 ns-tab-header">
                    <div id="btnHTML2001" class="col-3 ns-tab-element ns-tab-element-first" onclick="showHTML(2001, 2001)">HTML</div>
                    <div id="btnCSS2001" class="col-3 ns-tab-element" onclick="showCSS(2001, 2001)">CSS</div>
                    <div id="btnJS2001" class="col-3 ns-tab-element" onclick="showJS(2001, 2001)">JS</div>
                    <div id="btnOutput2001" class="col-3 ns-tab-element ns-tab-element-last" onclick="showOutput(2001, 2001)">Result</div>
                </div>
                <div id="displayCodeArea2001" class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12 ns-tab-body"></div>
            </div>
        `;
        $('#cardDisplayArea').append(cardDesign);
        showOutput(2001, 2001);
    }

    function showHTML(id, idArea) {
        let viewHTML = '';
        if(id == 1001) {
            viewHTML = `
                <textarea disabled="true">
                    <form id="ns_classic_form_v1">
                        <div id="riwayat_diri" class="mb-4">
                            <div class="row">
                                <div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12">
                                    <p class="h5 mb-0"><i class="fas fa-user fa-fw mr-1"></i> Riwayat Diri</p>
                                    <hr class="text-dark mt-1">
                                </div>
                            </div>
                            <div class="row d-flex flex-wrap">
                                <div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12">
                                    <div class="form-group">
                                        <label for="#">Nama Lengkap</label>
                                        <input type="text" id="nama_lengkap" name="nama_lengkap" class="form-control" data-tooltip="tooltip" data-placement="top" title="Contoh penggunaan input text">
                                    </div>
                                </div>
                                <div class="col-12 col-sm-12 col-md-6 col-lg-6 col-xl-6">
                                    <div class="form-group">
                                        <label for="#">Tanggal Lahir</label>
                                        <input type="text" class="form-control datetimepicker-input" id="tgl_lahir" name="tgl_lahir" data-toggle="datetimepicker" data-target="#tgl_lahir" data-tooltip="tooltip" data-placement="top" title="Contoh penggunaan plugin untuk input date" readonly/>
                                    </div>
                                </div>
                                <div class="col-12 col-sm-12 col-md-6 col-lg-6 col-xl-6">
                                    <div class="form-group">
                                        <label for="#">Jenis Kelamin</label>
                                        <select id="gender" name="gender" class="form-control select2-gender" data-tooltip="tooltip" data-placement="top" title="Pilih salah satu jenis kelamin"></select>
                                    </div>
                                </div>
                                <div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12">
                                    <div class="form-group">
                                        <label for="#">Alamat</label>
                                        <textarea name="alamat" id="alamat" class="form-control" data-tooltip="tooltip" data-placement="top" title="Alamat">&lt;/textarea&gt;
                                    </div>
                                </div>
                                <div class="col-12 col-sm-12 col-md-6 col-lg-6 col-xl-6">
                                    <div class="form-group">
                                        <label for="#">Kota</label>
                                        <select id="kota" name="kota" class="form-control select2-kota" data-tooltip="tooltip" data-placement="top" title="Pilih salah satu kota tempat tinggal"></select>
                                    </div>
                                </div>
                                <div class="col-6 col-sm-6 col-md-1 col-lg-1 col-xl-1">
                                    <div class="form-group">
                                        <label for="#">RT</label>
                                        <input type="text" id="rt" name="rt" class="form-control" data-tooltip="tooltip" data-placement="top" title="RT di alamat tempat tinggal.">
                                    </div>
                                </div>
                                <div class="col-6 col-sm-6 col-md-1 col-lg-1 col-xl-1">
                                    <div class="form-group">
                                        <label for="#">RW</label>
                                        <input type="text" id="rw" name="rw" class="form-control" data-tooltip="tooltip" data-placement="top" title="RW di alamat tempat tinggal.">
                                    </div>
                                </div>
                                <div class="col-6 col-sm-6 col-md-4 col-lg-4 col-xl-4">
                                    <div class="form-group">
                                        <label for="#">Kode Pos</label>
                                        <input type="text" id="zip_code" name="zip_code" class="form-control" data-tooltip="tooltip" data-placement="top" title="Kode pos di alamat tempat tinggal.">
                                    </div>
                                </div>
                                <div class="col-12 col-sm-12 col-md-6 col-lg-6 col-xl-6">
                                    <div class="form-group">
                                        <label for="#">Email</label>
                                        <input type="email" id="email" name="email" class="form-control" data-tooltip="tooltip" data-placement="top" title="Email aktif">
                                    </div>
                                </div>
                                <div class="col-12 col-sm-12 col-md-6 col-lg-6 col-xl-6">
                                    <div class="form-group">
                                        <label for="#">No. Telpon</label>
                                        <input type="text" id="phone" name="phone" class="form-control" data-tooltip="tooltip" data-placement="top" title="Nomor telpon yang dapat dihubungi.">
                                    </div>
                                </div>
                                <div class="col-12 col-sm-12 col-md-6 col-lg-6 col-xl-6">
                                    <div class="form-group">
                                        <label for="#">Tanggal Input Data</label>
                                        <input type="text" class="form-control datetimepicker-input" id="tgl_input" name="tgl_input" data-toggle="datetimepicker" data-target="#tgl_input" data-tooltip="tooltip" data-placement="top" title="Contoh penggunaan plugin untuk input date dengan range waktu tertentu" readonly/>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </textarea>
            `;
        } else if(id == 2001) {
            viewHTML = `
                <textarea disabled="true">
                    <form id="form_stylish_v1" method="POST" enctype="multipart/form-data">
                        <div id="generalInfo" class="ns-group-outline w-100 d-block mt-2 mb-5 px-2 pb-2">
                            <div class="ns-group-title">
                                <p class="ns-title-plain ns-text-blue h6 px-2 mb-0"><i class="fas fa-info-circle fa-fw mr-1"></i>GENERAL INFO</p>
                            </div>
                            <div class="ns-group-body d-flex flex-wrap px-2 pt-3">
                                <div class="col-12 col-sm-12 col-md-8 col-lg-8 col-xl-6">
                                    <div class="form-group">
                                        <label id="lbl_manual_dasarkerma" for="#">Dasar Dokumen Kerjasama (Manual Input) <span class="text-danger">*</span></label>
                                        <input type="text" id="manual_dasar_kerma" name="manual_dasar_kerma" class="form-control" data-toggle="tooltip" title="Silahkan masukan nomor dokumen yang digunakan sebagai dasar kerjasama">
                                    </div>
                                </div>
                                <div class="col-12 col-sm-12 col-md-8 col-lg-8 col-xl-6">
                                    <div class="form-group">
                                        <label for="#">Nomor Dokumen <span class="text-danger">*</span></label>
                                        <input type="text" id="nomor_doc" name="nomor_doc" class="form-control" data-toggle="tooltip" title="Nomor dokumen Implementation Arrangement" required>
                                    </div>
                                </div>
                                <div class="col-12 col-sm-12 col-md-8 col-lg-8 col-xl-6">
                                    <div class="form-group">
                                        <label for="#">Judul Kerjasama <span class="text-danger">*</span></label>
                                        <input type="text" id="judul_kerma" name="judul_kerma" class="form-control" data-toggle="tooltip" title="Judul kerjasama" required>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </textarea>
            `;
        } else {
            viewHTML = `
                <textarea disabled="true" class="w-100" style="min-height: 300px; white-space: pre;">
                </textarea>
            `;
        }
        $('#displayCodeArea' + idArea).html(viewHTML);

        $('#btnHTML' + id).css('background-color', '#d2d2d2');
        $('#btnCSS' + id).css('background-color', '#dcdcdc');
        $('#btnJS' + id).css('background-color', '#dcdcdc');
        $('#btnOutput' + id).css('background-color', '#dcdcdc');
    }

    function showCSS(id, idArea) {
        let viewCSS = '';
        if(id == 1001) {
            viewCSS = `
                <textarea disabled="true">
                </textarea>
            `;
        } else if(id == 2001) {
            viewCSS = `
                <textarea disabled="true">
                    /* ns group box outline border */
                    .ns-group-outline {
                        border-radius: 6px;
                        border: 1px solid var(--ns-gb-1);
                    }

                    .ns-group-outline .ns-group-title {
                        position: relative;
                        top: -9px;
                    }

                    .ns-group-outline .ns-group-title .ns-title-plain {
                        width: fit-content;
                        font-weight: 700;
                        background-color: var(--ns-gb-2);
                    }

                    .ns-group-outline .ns-group-title .ns-title-red {
                        width: fit-content;
                        font-weight: 700;
                        background-color: var(--ns-gb-2);
                        color: var(--ns-gb-3);
                    }

                    .ns-group-outline .ns-group-title .ns-title-green {
                        width: fit-content;
                        font-weight: 700;
                        background-color: var(--ns-gb-2);
                        color: var(--ns-gb-4);
                    }

                    .ns-group-outline .ns-group-title .ns-title-yellow {
                        width: fit-content;
                        font-weight: 700;
                        background-color: var(--ns-gb-2);
                        color: var(--ns-gb-5);
                    }

                    .ns-group-outline .ns-group-title .ns-title-blue {
                        width: fit-content;
                        font-weight: 700;
                        background-color: var(--ns-gb-2);
                        color: var(--ns-gb-6);
                    }

                    .ns-group-outline .ns-group-body {
                        color: var(--ns-gb-7);
                    }

                    .ns-group-outline .ns-group-body .ns-tmuted {
                        color: var(--ns-gb-8);
                    }
                    /* END ns group box outline border */

                    .ns-text-red {
                        color: var(--nss-red);
                    }

                    .ns-text-green {
                        color: var(--nss-green);
                    }

                    .ns-text-blue {
                        color: var(--nss-blue);
                    }

                    .ns-text-yellow {
                        color: var(--nss-yellow);
                    }

                    .ns-text-purple {
                        color: var(--nss-purple);
                    }

                    .ns-text-brown {
                        color: var(--nss-brown);
                    }

                    .ns-text-pink {
                        color: var(--nss-pink);
                    }
                </textarea>
            `;
        } else {
            viewCSS = `
                <textarea disabled="true">
                </textarea>
            `;
        }
        $('#displayCodeArea' + idArea).html(viewCSS);

        $('#btnHTML' + id).css('background-color', '#dcdcdc');
        $('#btnCSS' + id).css('background-color', '#d2d2d2');
        $('#btnJS' + id).css('background-color', '#dcdcdc');
        $('#btnOutput' + id).css('background-color', '#dcdcdc');
    }

    function showJS(id, idArea) {
        let viewJS = '';
        if(id == 1001) {
            viewJS = `
                <textarea disabled="true">
                    const today = moment().format("DD MM YYYY");
                    const minimumDate = moment().subtract(7,'days').format("DD MM YYYY");

                    /* to set input date using plugin */
                    $('#tgl_lahir').datetimepicker({
                        format: 'DD MMM YYYY',
                        defaultDate: moment(today, "DD MM YYYY"),
                        ignoreReadonly : true,
                    });

                    $('#tgl_input').datetimepicker({
                        format: 'DD MMM YYYY',
                        defaultDate: moment(today, "DD MM YYYY"),
                        minDate : moment(minimumDate, "DD MM YYYY"),
                        maxDate : moment(today, "DD MM YYYY"),
                        ignoreReadonly : true,
                    });

                    /* used for select2 from specified array */
                    var dataGender = [
                        {
                            id: "M",
                            text: "Laki-laki / Male"
                        },
                        {
                            id: "F",
                            text: "Perempuan / Female"
                        }
                    ];
                    $(".select2-gender").select2({
                        data: dataGender
                    });

                    /* to fetch data from database that will be displayed in select2 input */
                    $(".select2-jenisIdentitas").select2({
                        placeholder: 'Pilih jenis identitas',
                        ajax: {
                            dataType: 'json',
                            type: 'post',
                            url: '<?= BASE_URL ?>master/select/selectJenisIdentitas',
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
                        }
                    });

                    $(".select2-kota").select2({
                        placeholder: 'Pilih salah satu kota',
                        ajax: {
                            dataType: 'json',
                            type: 'post',
                            url: '<?= BASE_URL ?>master/select/selectKota',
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
                        }
                    });

                    /* Declare for ckeditor */
                    $ckeditor = ClassicEditor
                    .create( document.querySelector( '#alamat' ) )
                    .catch( error => {});
                </textarea>
            `;
        } else {
            viewJS = `
                <textarea disabled="true">
                </textarea>
            `;
        }
        $('#displayCodeArea' + idArea).html(viewJS);

        $('#btnHTML' + id).css('background-color', '#dcdcdc');
        $('#btnCSS' + id).css('background-color', '#dcdcdc');
        $('#btnJS' + id).css('background-color', '#d2d2d2');
        $('#btnOutput' + id).css('background-color', '#dcdcdc');
    }

    function showOutput(id, idArea) {
        let viewOutput = '';
        if(id == 1001) {
            viewOutput = `
                <div class="py-2" style="height: 300px; overflow: auto;">
                    <div class="w-100 py-3 px-5">
                        <form id="ns_classic_form_v1">
                            <div id="riwayat_diri" class="mb-4">
                                <div class="row">
                                    <div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12">
                                        <p class="h5 mb-0"><i class="fas fa-user fa-fw mr-1"></i> Riwayat Diri</p>
                                        <hr class="text-dark mt-1">
                                    </div>
                                </div>
                                <div class="row d-flex flex-wrap">
                                    <div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12">
                                        <div class="form-group">
                                            <label for="#">Nama Lengkap</label>
                                            <input type="text" id="nama_lengkap" name="nama_lengkap" class="form-control" data-tooltip="tooltip" data-placement="top" title="Contoh penggunaan input text">
                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-12 col-md-6 col-lg-6 col-xl-6">
                                        <div class="form-group">
                                            <label for="#">Tanggal Lahir</label>
                                            <input type="text" class="form-control datetimepicker-input" id="tgl_lahir" name="tgl_lahir" data-toggle="datetimepicker" data-target="#tgl_lahir" data-tooltip="tooltip" data-placement="top" title="Contoh penggunaan plugin untuk input date" readonly/>
                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-12 col-md-6 col-lg-6 col-xl-6">
                                        <div class="form-group">
                                            <label for="#">Jenis Kelamin</label>
                                            <select id="gender" name="gender" class="form-control select2-gender" data-tooltip="tooltip" data-placement="top" title="Pilih salah satu jenis kelamin"></select>
                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12">
                                        <div class="form-group">
                                            <label for="#">Alamat</label>
                                            <textarea name="alamat" id="alamat" class="form-control" data-tooltip="tooltip" data-placement="top" title="Alamat"></textarea>
                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-12 col-md-6 col-lg-6 col-xl-6">
                                        <div class="form-group">
                                            <label for="#">Kota</label>
                                            <select id="kota" name="kota" class="form-control select2-kota" data-tooltip="tooltip" data-placement="top" title="Pilih salah satu kota tempat tinggal"></select>
                                        </div>
                                    </div>
                                    <div class="col-6 col-sm-6 col-md-1 col-lg-1 col-xl-1">
                                        <div class="form-group">
                                            <label for="#">RT</label>
                                            <input type="text" id="rt" name="rt" class="form-control" data-tooltip="tooltip" data-placement="top" title="RT di alamat tempat tinggal.">
                                        </div>
                                    </div>
                                    <div class="col-6 col-sm-6 col-md-1 col-lg-1 col-xl-1">
                                        <div class="form-group">
                                            <label for="#">RW</label>
                                            <input type="text" id="rw" name="rw" class="form-control" data-tooltip="tooltip" data-placement="top" title="RW di alamat tempat tinggal.">
                                        </div>
                                    </div>
                                    <div class="col-6 col-sm-6 col-md-4 col-lg-4 col-xl-4">
                                        <div class="form-group">
                                            <label for="#">Kode Pos</label>
                                            <input type="text" id="zip_code" name="zip_code" class="form-control" data-tooltip="tooltip" data-placement="top" title="Kode pos di alamat tempat tinggal.">
                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-12 col-md-6 col-lg-6 col-xl-6">
                                        <div class="form-group">
                                            <label for="#">Email</label>
                                            <input type="email" id="email" name="email" class="form-control" data-tooltip="tooltip" data-placement="top" title="Email aktif">
                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-12 col-md-6 col-lg-6 col-xl-6">
                                        <div class="form-group">
                                            <label for="#">No. Telpon</label>
                                            <input type="text" id="phone" name="phone" class="form-control" data-tooltip="tooltip" data-placement="top" title="Nomor telpon yang dapat dihubungi.">
                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-12 col-md-6 col-lg-6 col-xl-6">
                                        <div class="form-group">
                                            <label for="#">Tanggal Input Data</label>
                                            <input type="text" class="form-control datetimepicker-input" id="tgl_input" name="tgl_input" data-toggle="datetimepicker" data-target="#tgl_input" data-tooltip="tooltip" data-placement="top" title="Contoh penggunaan plugin untuk input date dengan range waktu tertentu" readonly/>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            `;
        } else if(id == 2001) {
            viewOutput = `
                <div class="p-4" style="height: 300px; overflow: auto;">
                    <form id="form_stylish_v1" method="POST" enctype="multipart/form-data">
                        <div id="generalInfo" class="ns-group-outline w-100 d-block mt-2 mb-5 px-2 pb-2">
                            <div class="ns-group-title">
                                <p class="ns-title-plain ns-text-blue h6 px-2 mb-0" style="background-color: #e1ebec;"><i class="fas fa-info-circle fa-fw mr-1"></i>GENERAL INFO</p>
                            </div>
                            <div class="ns-group-body d-flex flex-wrap px-2 pt-3">
                                <div class="col-12 col-sm-12 col-md-8 col-lg-8 col-xl-6">
                                    <div class="form-group">
                                        <label id="lbl_manual_dasarkerma" for="#">Dasar Dokumen Kerjasama (Manual Input) <span class="text-danger">*</span></label>
                                        <input type="text" id="manual_dasar_kerma" name="manual_dasar_kerma" class="form-control" data-toggle="tooltip" title="Silahkan masukan nomor dokumen yang digunakan sebagai dasar kerjasama">
                                    </div>
                                </div>
                                <div class="col-12 col-sm-12 col-md-8 col-lg-8 col-xl-6">
                                    <div class="form-group">
                                        <label for="#">Nomor Dokumen <span class="text-danger">*</span></label>
                                        <input type="text" id="nomor_doc" name="nomor_doc" class="form-control" data-toggle="tooltip" title="Nomor dokumen Implementation Arrangement" required>
                                    </div>
                                </div>
                                <div class="col-12 col-sm-12 col-md-8 col-lg-8 col-xl-6">
                                    <div class="form-group">
                                        <label for="#">Judul Kerjasama <span class="text-danger">*</span></label>
                                        <input type="text" id="judul_kerma" name="judul_kerma" class="form-control" data-toggle="tooltip" title="Judul kerjasama" required>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div id="periodeKerjasama" class="ns-group-outline w-100 d-block mt-2 mb-5 px-2 pb-2">
                            <div class="ns-group-title">
                                <p class="ns-title-plain ns-text-green h6 px-2 mb-0" style="background-color: #e1ebec;"><i class="far fa-calendar-alt fa-fw mr-1"></i>PERIODE KERJASAMA</p>
                            </div>
                            <div class="ns-group-body d-flex flex-wrap px-2 pt-3">
                                <div class="col-12 col-sm-12 col-md-6 col-lg-6 col-xl-6">
                                    <div class="form-group">
                                        <label for="#">Tanggal Kerjasama Dimulai <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control datetimepicker-input" id="tgl_mulai" name="tgl_mulai" data-toggle="datetimepicker" data-target="#tgl_mulai" onchange="tempusChange(event, this.id,'tgl_akhir')" data-tooltip="tooltip" title="Tanggal kerjasama berakhir" required readonly/>
                                    </div>
                                </div>
                                <div class="col-12 col-sm-12 col-md-6 col-lg-6 col-xl-6">
                                    <div class="form-group mb-1">
                                        <label id="lbl_tgl_akhir" for="#">Tanggal Kerjasama Berakhir <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control datetimepicker-input" id="tgl_akhir" name="tgl_akhir" data-toggle="datetimepicker" data-target="#tgl_akhir" data-tooltip="tooltip" title="Tanggal kerjasama berakhir" required readonly/>
                                    </div>
                                    <div class="form-check mb-2">
                                        <input type="checkbox" class="form-check-input" name="no_tgl_akhir" id="no_tgl_akhir" value="1" onchange="blockEndDate()">
                                        <label class="form-check-label" for="no_tgl_akhir">Tidak ada tanggal berakhir</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            `;
        } else {
            viewOutput = `
                <div class="py-2" style="min-height: 300px;"></div>
            `;
        }
        $('#displayCodeArea' + idArea).html(viewOutput);

        if(id == 1001) {
            executeJS(1001);
        }

        $('#btnHTML' + id).css('background-color', '#dcdcdc');
        $('#btnCSS' + id).css('background-color', '#dcdcdc');
        $('#btnJS' + id).css('background-color', '#dcdcdc');
        $('#btnOutput' + id).css('background-color', '#d2d2d2');
    }

    function executeJS(id) {
        if(id == 1001) {
            const today = moment().format("DD MM YYYY");
            const minimumDate = moment().subtract(7,'days').format("DD MM YYYY");

            /* to set input date using plugin */
            $('#tgl_lahir').datetimepicker({
                format: 'DD MMM YYYY',
                defaultDate: moment(today, "DD MM YYYY"),
                ignoreReadonly : true,
            });

            $('#tgl_input').datetimepicker({
                format: 'DD MMM YYYY',
                defaultDate: moment(today, "DD MM YYYY"),
                minDate : moment(minimumDate, "DD MM YYYY"),
                maxDate : moment(today, "DD MM YYYY"),
                ignoreReadonly : true,
            });

            /* used for select2 from specified array */
            var dataGender = [
                {
                    id: "M",
                    text: "Laki-laki / Male"
                },
                {
                    id: "F",
                    text: "Perempuan / Female"
                }
            ];
            $(".select2-gender").select2({
                data: dataGender
            });

            /* to fetch data from database that will be displayed in select2 input */
            $(".select2-jenisIdentitas").select2({
                placeholder: 'Pilih jenis identitas',
                ajax: {
                    dataType: 'json',
                    type: 'post',
                    url: '<?= BASE_URL ?>master/select/selectJenisIdentitas',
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
                }
            });

            $(".select2-kota").select2({
                placeholder: 'Pilih salah satu kota',
                ajax: {
                    dataType: 'json',
                    type: 'post',
                    url: '<?= BASE_URL ?>master/select/selectKota',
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
                }
            });

            /* Declare for ckeditor */
            $ckeditor = ClassicEditor
            .create( document.querySelector( '#alamat' ) )
            .catch( error => {});
        }
    }

</script>