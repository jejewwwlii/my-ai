    <div id="page-content-wrapper">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="panel-card">
                        <div class="panel-card-header">
                            <div class="row">
                                <div class="col-md-6">
                                    <h4 class="card-title">Card</h4>
                                    <p>
                                        Design dengan menggunakan card
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="panel-card-body">
                            <div id="cardOptionArea" class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12 d-flex flex-wrap px-0" style="max-height: 300px;">
                                <div class="col-12 col-sm-12 col-md-4 col-lg-4 col-xl-4 ns-info-card cursor-pointer" onclick="displayCard(1)">
                                    <div class="ns-card" style="background-color: #d1c5a5; color: #423e34;">
                                        <div class="ns-card-icon">
                                            <i class="fas fa-info-circle fa-fw"></i>
                                        </div>
                                        <div class="ns-card-detail">
                                            <p class="ns-small-text">Card</p>
                                            <p class="ns-text">Info Card</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12 col-sm-12 col-md-4 col-lg-4 col-xl-4 ns-info-card cursor-pointer" onclick="displayCard(2)">
                                    <div class="ns-card" style="background-color: #9EC6B8; color: #34403c;">
                                        <div class="ns-card-icon">
                                            <i class="fas fa-receipt fa-fw"></i>
                                        </div>
                                        <div class="ns-card-detail">
                                            <p class="ns-small-text">Card</p>
                                            <p class="ns-text">Receipt Card</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12 col-sm-12 col-md-4 col-lg-4 col-xl-4 ns-info-card cursor-pointer" onclick="displayCard(3)">
                                    <div class="ns-card" style="background-color: #a5c1d1; color: #384248;">
                                        <div class="ns-card-icon">
                                            <i class="fas fa-angle-double-down fa-fw"></i>
                                        </div>
                                        <div class="ns-card-detail">
                                            <p class="ns-small-text">Card</p>
                                            <p class="ns-text">Dropdown Card</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div id="cardDisplayArea" class="mt-5"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- /#page-content-wrapper -->
</div>
<!-- /#wrappers -->
<!-- bg #f8e4c1 color #71695c -->
<script>
    function displayCard(id) {
        if(id == 1) {
            displayInfoCard();
        } else if(id == 2) {
            displayReceiptCard();
        } else if(id == 3) {
            displayDropdownCard();
        } else {
            $('#cardDisplayArea').html('');
        }
    }

    function displayInfoCard() {
        $('#cardDisplayArea').html('');
        
        let cardDesign = `
            <div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12 px-0">
                <p class="h5 mb-1">Info card</p>
                <hr class="my-0" style="background-color: inherit;">
                <hr class="mt-1">
            </div>
        `;
        $('#cardDisplayArea').append(cardDesign);
        displayInfoCardV1();
    }

    function displayReceiptCard() {
        $('#cardDisplayArea').html('');

        let cardDesign = `
            <div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12 px-0">
                <p class="h5 mb-1">Receipt card</p>
                <hr class="my-0" style="background-color: inherit;">
                <hr class="mt-1">
            </div>
        `;
        $('#cardDisplayArea').html(cardDesign);
        displayVerticalReceiptCardV1();
        displayHorizontalReceiptCardV1();
        displayHorizontalReceiptCardV2();
    }

    function displayDropdownCard() {
        $('#cardDisplayArea').html('');

        let cardDesign = `
            <div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12 px-0">
                <p class="h5 mb-1">Dropdown card</p>
                <hr class="my-0" style="background-color: inherit;">
                <hr class="mt-1">
                <!-- <p>Design card ini bisa digunakan untuk menampilkan form atau detail pada bagian card body.</p> -->
            </div>
        `;
        $('#cardDisplayArea').append(cardDesign);
        displayDropdownCardV1();
        displayDropdownCardV2();
        displayDropdownCardV3();
    }

    function displayInfoCardV1() {
        let cardDesign = `
            <div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12 mt-4">
                <div class="d-block">
                    <p class="h6">Info Card V.1</p>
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

    function displayVerticalReceiptCardV1() {
        let cardDesign = `
            <div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12 mt-4">
                <div class="d-block">
                    <p class="h6">Receipt Card (Vertical) V.1</p>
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

    function displayHorizontalReceiptCardV1() {
        let cardDesign = `
            <div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12 mt-4">
                <div class="d-block">
                    <p class="h6">Receipt Card (Horizontal) V.1</p>
                </div>
            </div>
            <div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12 ns-tab-v1">
                <div id="optionCodeArea2002" class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12 ns-tab-header">
                    <div id="btnHTML2002" class="col-3 ns-tab-element ns-tab-element-first" onclick="showHTML(2002, 2002)">HTML</div>
                    <div id="btnCSS2002" class="col-3 ns-tab-element" onclick="showCSS(2002, 2002)">CSS</div>
                    <div id="btnJS2002" class="col-3 ns-tab-element" onclick="showJS(2002, 2002)">JS</div>
                    <div id="btnOutput2002" class="col-3 ns-tab-element ns-tab-element-last" onclick="showOutput(2002, 2002)">Result</div>
                </div>
                <div id="displayCodeArea2002" class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12 ns-tab-body"></div>
            </div>
        `;
        $('#cardDisplayArea').append(cardDesign);
        showOutput(2002, 2002);
    }

    function displayHorizontalReceiptCardV2() {
        let cardDesign = `
            <div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12 mt-4">
                <div class="d-block">
                    <p class="h6">Receipt Card (Horizontal) V.2</p>
                </div>
            </div>
            <div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12 ns-tab-v1">
                <div id="optionCodeArea2003" class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12 ns-tab-header">
                    <div id="btnHTML2003" class="col-3 ns-tab-element ns-tab-element-first" onclick="showHTML(2003, 2003)">HTML</div>
                    <div id="btnCSS2003" class="col-3 ns-tab-element" onclick="showCSS(2003, 2003)">CSS</div>
                    <div id="btnJS2003" class="col-3 ns-tab-element" onclick="showJS(2003, 2003)">JS</div>
                    <div id="btnOutput2003" class="col-3 ns-tab-element ns-tab-element-last" onclick="showOutput(2003, 2003)">Result</div>
                </div>
                <div id="displayCodeArea2003" class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12 ns-tab-body"></div>
            </div>
        `;
        $('#cardDisplayArea').append(cardDesign);
        showOutput(2003, 2003);
    }

    function displayDropdownCardV1() {
        let cardDesign = `
            <div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12 mt-4">
                <div class="d-block">
                    <p class="h6">Dropdown Card V.1</p>
                </div>
            </div>
            <div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12 ns-tab-v1">
                <div id="optionCodeArea3001" class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12 ns-tab-header">
                    <div id="btnHTML3001" class="col-3 ns-tab-element ns-tab-element-first" onclick="showHTML(3001, 3001)">HTML</div>
                    <div id="btnCSS3001" class="col-3 ns-tab-element" onclick="showCSS(3001, 3001)">CSS</div>
                    <div id="btnJS3001" class="col-3 ns-tab-element" onclick="showJS(3001, 3001)">JS</div>
                    <div id="btnOutput3001" class="col-3 ns-tab-element ns-tab-element-last" onclick="showOutput(3001, 3001)">Result</div>
                </div>
                <div id="displayCodeArea3001" class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12 ns-tab-body"></div>
            </div>
        `;
        $('#cardDisplayArea').append(cardDesign);
        showOutput(3001, 3001);
    }

    function displayDropdownCardV2() {
        let cardDesign = `
            <div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12 mt-4">
                <div class="d-block">
                    <p class="h6">Dropdown Card V.2</p>
                </div>
            </div>
            <div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12 ns-tab-v1">
                <div id="optionCodeArea3002" class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12 ns-tab-header">
                    <div id="btnHTML3002" class="col-3 ns-tab-element ns-tab-element-first" onclick="showHTML(3002, 3002)">HTML</div>
                    <div id="btnCSS3002" class="col-3 ns-tab-element" onclick="showCSS(3002, 3002)">CSS</div>
                    <div id="btnJS3002" class="col-3 ns-tab-element" onclick="showJS(3002, 3002)">JS</div>
                    <div id="btnOutput3002" class="col-3 ns-tab-element ns-tab-element-last" onclick="showOutput(3002, 3002)">Result</div>
                </div>
                <div id="displayCodeArea3002" class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12 ns-tab-body"></div>
            </div>
        `;
        $('#cardDisplayArea').append(cardDesign);
        showOutput(3002, 3002);
    }

    function displayDropdownCardV3() {
        let cardDesign = `
            <div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12 mt-4">
                <div class="d-block">
                    <p class="h6">Dropdown Card V.3</p>
                </div>
            </div>
            <div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12 ns-tab-v1">
                <div id="optionCodeArea3003" class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12 ns-tab-header">
                    <div id="btnHTML3003" class="col-3 ns-tab-element ns-tab-element-first" onclick="showHTML(3003, 3003)">HTML</div>
                    <div id="btnCSS3003" class="col-3 ns-tab-element" onclick="showCSS(3003, 3003)">CSS</div>
                    <div id="btnJS3003" class="col-3 ns-tab-element" onclick="showJS(3003, 3003)">JS</div>
                    <div id="btnOutput3003" class="col-3 ns-tab-element ns-tab-element-last" onclick="showOutput(3003, 3003)">Result</div>
                </div>
                <div id="displayCodeArea3003" class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12 ns-tab-body"></div>
            </div>
        `;
        $('#cardDisplayArea').append(cardDesign);
        showOutput(3003, 3003);
    }

    function showHTML(id, idArea) {
        let viewHTML = '';
        if(id == 1001) {
            viewHTML = `
                <textarea disabled="true">
                    <div class="d-flex flex-wrap">
                        <div class="col-12 col-sm-12 col-md-4 col-lg-4 col-xl-4 ns-info-card">
                            <div class="ns-card ns-info-red">
                                <div class="ns-card-icon">
                                    <i class="fas fa-laptop-code fa-fw"></i>
                                </div>
                                <div class="ns-card-detail">
                                    <p class="ns-small-text">Karyawan PTIK-S</p>
                                    <p class="ns-text">8 Orang</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-sm-12 col-md-4 col-lg-4 col-xl-4 ns-info-card">
                            <div class="ns-card ns-info-yellow">
                                <div class="ns-card-icon">
                                    <i class="fas fa-server fa-fw"></i>
                                </div>
                                <div class="ns-card-detail">
                                    <p class="ns-small-text">Karyawan PTIK-H</p>
                                    <p class="ns-text">4 Orang</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-sm-12 col-md-4 col-lg-4 col-xl-4 ns-info-card">
                            <div class="ns-card ns-info-green">
                                <div class="ns-card-icon">
                                    <i class="fas fa-users fa-fw"></i>
                                </div>
                                <div class="ns-card-detail">
                                    <p class="ns-small-text">Karyawan PTIK</p>
                                    <p class="ns-text">13 Orang</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </textarea>
            `;
        } else if(id == 2001) {
            viewHTML = `
                <textarea disabled="true">
                    <div class="col-12 col-sm-12 col-md-5 col-lg-5 col-xl-5 ns-vreceipt-card">
                        <div class="ns-card-title">
                            <p class="h5 mb-2">Tagihan</p>
                            <hr class="separator-line-top">
                            <hr class="separator-line">
                        </div>
                        <div class="ns-card-body">
                            <div class="d-block">
                                <p class="mb-0"><small>NIM</small></p>
                                <p class=""><b>412016003</b></p>
                            </div>
                            <div class="d-block">
                                <p class="mb-0"><small>Nama Mahasiswa</small></p>
                                <p class=""><b>Novianti Setiawan</b></p>
                            </div>
                            <div class="d-block">
                                <p class="mb-0"><small>Jumlah Tagihan</small></p>
                                <p class=""><b>Rp. 9.000.000,-</b></p>
                            </div>
                            <div class="d-block">
                                <p class="mb-0"><small>Potongan</small></p>
                                <p class=""><b>Rp. 2.000.000,-</b></p>
                            </div>
                            <div class="d-block">
                                <p class="mb-0"><small>Keterangan Tagihan</small></p>
                                <p class="mb-0"><b>Biaya semesteran</b></p>
                            </div>
                        </div>
                    </div>
                </textarea>
            `;
        } else if(id == 2002) {
            viewHTML = `
                <textarea disabled="true">
                    <div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12 ns-hreceipt-card-1">
                        <div class="col-12 col-sm-12 col-md-8 col-lg-8 col-xl-8 ns-left-area">
                            <div class="w-100 d-md-inline-flex">
                                <div class="col-12 col-sm-12 col-md-6 col-lg-6 col-xl-6 px-0 d-block">
                                    <p class="mb-0"><small>Nama Bank</small></p>
                                    <p class=""><b>Bank BCA</b></p>
                                </div>
                                <div class="col-12 col-sm-12 col-md-6 col-lg-6 col-xl-6 px-0 d-block">
                                    <p class="mb-0"><small>Account Number</small></p>
                                    <p class=""><b>123.456.789</b></p>
                                </div>
                            </div>
                            <div class="w-100 d-md-inline-flex">
                                <div class="col-12 col-sm-12 col-md-6 col-lg-6 col-xl-6 px-0 d-block">
                                    <p class="mb-0"><small>Jumlah Pembayaran</small></p>
                                    <p class=""><b>Rp. 3.000.000,-</b></p>
                                </div>
                                <div class="col-12 col-sm-12 col-md-6 col-lg-6 col-xl-6 px-0 d-block">
                                    <p class="mb-0"><small>Tanggal Pembayaran</small></p>
                                    <p class=""><b>24 August 2021</b></p>
                                </div>
                            </div>
                            <div class="w-100 pt-1">
                                <p class="h4 text-center ns-icon">
                                    <i class="fa fa-check-circle fa-2x fa-fw text-success"></i>
                                    <span>LUNAS</span>
                                </p>
                            </div>
                        </div>
                        <div class="col-12 col-sm-12 col-md-4 col-lg-4 col-xl-4 ns-right-area">
                            <div class="w-100 d-block">
                                <p class="mb-0"><small>Total Tagihan</small></p>
                                <p class=""><b>Rp. 3.000.000,-</b></p>
                            </div>
                            <div class="w-100 d-block">
                                <p class="mb-0"><small>Pembayaran</small></p>
                                <p class=""><b>Rp. 3.000.000,-</b></p>
                            </div>
                            <div class="w-100 d-block">
                                <p class="mb-0"><small>Sisa Tagihan</small></p>
                                <p class=""><b>Rp. 0,-</b></p>
                            </div>
                        </div>
                    </div>

                    <!-- Belum Lunas -->
                    <div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12 ns-hreceipt-card-1">
                        <div class="col-12 col-sm-12 col-md-8 col-lg-8 col-xl-8 ns-left-area">
                            <div class="w-100 d-md-inline-flex">
                                <div class="col-12 col-sm-12 col-md-6 col-lg-6 col-xl-6 px-0 d-block">
                                    <p class="mb-0"><small>Nama Bank</small></p>
                                    <p class=""><b>Bank BCA</b></p>
                                </div>
                                <div class="col-12 col-sm-12 col-md-6 col-lg-6 col-xl-6 px-0 d-block">
                                    <p class="mb-0"><small>Account Number</small></p>
                                    <p class=""><b>123.456.789</b></p>
                                </div>
                            </div>
                            <div class="w-100 d-md-inline-flex">
                                <div class="col-12 col-sm-12 col-md-6 col-lg-6 col-xl-6 px-0 d-block">
                                    <p class="mb-0"><small>Jumlah Pembayaran</small></p>
                                    <p class=""><b>Rp. 3.000.000,-</b></p>
                                </div>
                                <div class="col-12 col-sm-12 col-md-6 col-lg-6 col-xl-6 px-0 d-block">
                                    <p class="mb-0"><small>Tanggal Pembayaran</small></p>
                                    <p class=""><b>24 August 2021</b></p>
                                </div>
                            </div>
                            <div class="w-100 pt-1">
                                <p class="h4 text-center ns-icon">
                                    <i class="fa fa-times-circle fa-2x fa-fw text-danger"></i>
                                    <span>BELUM LUNAS</span>
                                </p>
                            </div>
                        </div>
                        <div class="col-12 col-sm-12 col-md-4 col-lg-4 col-xl-4 ns-right-area">
                            <div class="w-100 d-block">
                                <p class="mb-0"><small>Total Tagihan</small></p>
                                <p class=""><b>Rp. 5.000.000,-</b></p>
                            </div>
                            <div class="w-100 d-block">
                                <p class="mb-0"><small>Pembayaran</small></p>
                                <p class=""><b>Rp. 3.000.000,-</b></p>
                            </div>
                            <div class="w-100 d-block">
                                <p class="mb-0"><small>Sisa Tagihan</small></p>
                                <p class=""><b>Rp. 2.000.000,-</b></p>
                            </div>
                        </div>
                    </div>
                </textarea>
            `;
        } else if(id == 2003) {
            viewHTML = `
                <textarea disabled="true">
                    <div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12 ns-hreceipt-card-2">
                        <div class="col-12 col-sm-12 col-md-8 col-lg-8 col-xl-8 ns-left-area">
                            <div class="w-100 d-md-inline-flex">
                                <div class="col-12 col-sm-12 col-md-6 col-lg-6 col-xl-6 px-0 d-block">
                                    <p class="mb-0"><small>Nama Bank</small></p>
                                    <p class=""><b>Bank BCA</b></p>
                                </div>
                                <div class="col-12 col-sm-12 col-md-6 col-lg-6 col-xl-6 px-0 d-block">
                                    <p class="mb-0"><small>Account Number</small></p>
                                    <p class=""><b>123.456.789</b></p>
                                </div>
                            </div>
                            <div class="w-100 d-md-inline-flex">
                                <div class="col-12 col-sm-12 col-md-6 col-lg-6 col-xl-6 px-0 d-block">
                                    <p class="mb-0"><small>Jumlah Pembayaran</small></p>
                                    <p class=""><b>Rp. 2.000.000,-</b></p>
                                </div>
                                <div class="col-12 col-sm-12 col-md-6 col-lg-6 col-xl-6 px-0 d-block">
                                    <p class="mb-0"><small>Tanggal Pembayaran</small></p>
                                    <p class=""><b>24 August 2021</b></p>
                                </div>
                            </div>
                            <div class="w-100 d-md-inline-flex">
                                <div class="col-12 col-sm-12 col-md-6 col-lg-6 col-xl-6 px-0 d-block">
                                    <p class="mb-0"><small>No. Invoice</small></p>
                                    <p class="pr-1 mb-0" style="word-break: break-word;"><b>20210123456789</b></p>
                                </div>
                                <div class="col-12 col-sm-12 col-md-6 col-lg-6 col-xl-6 px-0 d-block">
                                    <p class="mb-0"><small>Keterangan</small></p>
                                    <p class="pr-1 mb-0" style="word-break: break-word;"><b>Biaya semester</b></p>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-sm-12 col-md-4 col-lg-4 col-xl-4 ns-right-area">
                            <div class="w-100 d-block">
                                <p class="mb-0"><small>Total Tagihan</small></p>
                                <p class=""><b>Rp. 2.000.000,-</b></p>
                            </div>
                            <div class="w-100 d-block">
                                <p class="mb-0"><small>Pembayaran</small></p>
                                <p class=""><b>Rp. 2.000.000,-</b></p>
                            </div>
                            <div class="w-100 d-block">
                                <p class="mb-0"><small>Sisa Tagihan</small></p>
                                <p class=""><b>Rp. 0,-</b></p>
                            </div>
                        </div>
                        <div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12 ns-icon">
                            <div class="w-100 pt-1">
                                <p class="h4 text-center" style="letter-spacing: 6px;">
                                    <i class="fa fa-check-circle fa-2x fa-fw text-success"></i>
                                    <span>LUNAS</span>
                                </p>
                            </div>
                        </div>
                    </div>
                </textarea>
            `;
        } else if(id == 3001) {
            viewHTML = `
                <textarea disabled="true">
                    <div id="lh-2" class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12 px-0 nscard-v1">
                        <div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12">
                            <div id="header-2" class="ns-header border" onclick="showCardBody2('2')">
                                <div class="w-100 d-md-inline-flex">
                                    <div class="col-10 col-sm-10 col-md-10 col-lg-10 col-xl-10 text-left pl-0">
                                        <p class="text-muted mb-1"><small>PTIK - Software</small></p>
                                    </div>
                                    <div class="col-2 col-sm-2 col-md-2 col-lg-2 col-xl-2 px-0 text-right">
                                        <p class="font-weight-bold mb-1 text-dark"><i class="far fa-grin fa-fw"></i> APPROVED</p>
                                    </div>
                                </div>
                                <hr class="text-dark mb-2 mt-0">
                                <p class="h6 mb-2 text-dark">1980 - Novianti Setiawan</p>
                            </div>
                        </div>
                        <div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12 px-3">
                            <form id="form-2" method="POST" enctype="multipart/form-data" src="">
                                <div id="body-2" style="display: none;" class="ns-body">
                                    <div class="d-md-inline-flex w-100 mt-2">
                                        <div class="col-12 col-sm-12 col-md-6 col-lg-6 col-xl-6">
                                            <div class="d-block">
                                                <p class="text-muted mb-1"><small>Tanggal Laporan</small></p>
                                                <hr class="ns-line mt-0 mb-2">
                                                <p class="h6">${new Date('2020-08-25').toLocaleDateString('id-ID', { day : 'numeric', month : 'short', year : 'numeric' })}</p>
                                            </div>
                                        </div>
                                        <div class="col-12 col-sm-12 col-md-6 col-lg-6 col-xl-6">
                                            <div class="d-block">
                                                <p class="text-muted mb-1"><small>Jenis Pekerjaan</small></p>
                                                <hr class="ns-line mt-0 mb-2">
                                                <p class="h6">WFH (Work from Home)</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="w-100">
                                        <div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12">
                                            <div class="d-block">
                                                <p class="text-muted mb-1"><small>Uraian Tugas / Pekerjaan / Target Kerja</small></p>
                                                <hr class="ns-line mt-0 mb-2">
                                                <p class="h6">Membuat aplikasi</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="w-100">
                                        <div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12">
                                            <div class="d-block">
                                                <p class="text-muted mb-1"><small>Kendala / Kesulitan / Hambatan dan Solusi</small></p>
                                                <hr class="ns-line mt-0 mb-2">
                                                <p class="h6"><p>Tidak ada kendala</p></p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="w-100">
                                        <div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12">
                                            <div class="d-block">
                                                <p class="text-muted mb-1"><small>Tanggal Pengisian Laporan Harian</small></p>
                                                <hr class="ns-line mt-0 mb-2">
                                                <div class="h6">25 August 2021 14:00</div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="w-100 mt-3">
                                        <div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12">
                                            <div class="d-block">
                                                <p class="text-muted mb-1"><small>Feedback</small></p>
                                                <hr class="ns-line mt-0 mb-2">
                                                <div class="h6"><p>-</p></div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="w-100 text-center mx-2 my-3">
                                        <div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12 text-center">
                                            <button id="btnApprove-1" class="btn btn-lg btn-success ripple-effect" style="background-color: #00af91;" data-tooltip="tooltip" data-placement="top" title="Laporan harian ini telah disetujui oleh atasan">Status : <i class="fas fa-check-circle fa-fw text-white"></i> Approved</button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </textarea>
            `;
        } else if(id == 3002) {
            viewHTML = `
                <textarea disabled="true">
                    <div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12">
                        <div id="nscard-1" class="w-100 nscard-v2 mx-auto mb-3">
                            <div id="header-1" class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12 d-md-inline-flex ns-header" onclick="showCardBody('1', '#ffe5eb')">
                                <div id="left_area" class="col-12 col-sm-12 col-md-3 col-lg-3 col-xl-3 left-area">
                                    <img src="<?= IMAGE_DEFAULT ?>ns-emp-0.jpg" class="w-100">
                                </div>
                                <div id="right_area" class="col-12 col-sm-12 col-md-9 col-lg-9 col-xl-9 right-area py-3" style="background-color: #ffe5eb !important;">
                                    <div class="d-block">
                                        <div class="mb-3 text-center">
                                            <p style="border-bottom: 1px solid #a8aaab;" class="h5 font-weight-bold text-center pb-2"><i class="fas fa-venus fa-fw mr-2"></i> Novianti Setiawan</p>
                                        </div>
                                        <div class="mb-1 d-md-inline-flex">
                                            <div class="col d-block">
                                                <p class="h6 font-weight-light text-left">
                                                    <i class="fas fa-user-tie fa-fw mr-2"></i> Pendukung Akademik
                                                </p>
                                                <p class="h6 font-weight-light text-left">
                                                    <i class="fas fa-sitemap fa-fw mr-2"></i> PTIK
                                                </p>
                                                <p class="h6 font-weight-light text-left">
                                                    <i class="fas fa-briefcase fa-fw mr-2"></i> Software
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div id="body-1" class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12 ns-body px-3 py-2" style="display: none;">
                                <div class="w-100 d-block mt-2 mb-4 pb-2">
                                    <p class="h4 font-weight-bold text-center">Laporan harian ${new Date().toLocaleDateString('id-ID', { month: 'long', year: 'numeric' })}</p>
                                    <hr class="ns-line">
                                </div>
                                <div class="w-100 d-md-inline-flex">
                                    <div id="menu_area-1" class="col-1 col-sm-1 col-md-1 col-lg-1 col-xl-1 ns-vfloating">
                                        <div class="cFloating w-100">
                                            <button id="btnViewTbl-1" class="mFloating" onclick="showTableView('1')"><i class="fas fa-table fa-fw"></i></button>
                                            <button id="btnViewGraph-1" class="mFloating" onclick="showGraphView('1')"><i class="far fa-chart-bar fa-fw"></i></button>
                                        </div>
                                    </div>
                                    <div id="show_area-1" class="col-11 col-sm-11 col-md-11 col-lg-11 col-xl-11">
                                        <div id="tblViewSumm-1"></div>
                                        <div id="graphViewSumm-1" style="display: none;"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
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
                    .ns-info-card {
                        padding-left: 0.25rem;
                        padding-right: 0.25rem;
                    }

                    .ns-info-card .ns-card {
                        padding: 1rem;
                        margin-top: .25rem;
                        margin-bottom: .25rem;
                        border-radius: 6px;
                        border: 1px solid var(--nsc-info-card-2);
                        box-shadow: 2px 2px 1px 0px var(--nsc-info-card-1);
                    }

                    .ns-info-card .ns-info-red {
                        background-color: #ffcac2;
                        color: #de0b0b;
                    }

                    .ns-info-card .ns-info-yellow {
                        background-color: #fff3b2;
                        color: #84731f;
                    }

                    .ns-info-card .ns-info-green {
                        background-color: #cee6b4;
                        color: #226521;
                    }

                    .ns-info-card .ns-card-icon {
                        opacity: 0.4;
                        font-size: 3rem;
                        position: absolute;
                        right: 3%;
                        top: 13%;
                        margin-top: auto;
                        margin-bottom: auto;
                        padding-top: 0;
                    }

                    .ns-info-card .ns-card-detail {
                        display: block;
                    }

                    .ns-card-detail .ns-small-text {
                        font-size: 80%;
                        font-weight: 400;
                        margin-bottom: .25rem;
                        color: #6c757d;
                    }

                    .ns-card-detail .ns-text {
                        font-size: 1.25rem;
                        font-weight: 500;
                        line-height: 1.2;
                        margin-bottom: 0;
                        margin-top: .5rem;
                        color: #343a40;
                        text-shadow: 0px 1px 1px #827c7c;
                    }
                </textarea>
            `;
        } else if(id == 2001) {
            viewCSS = `
                <textarea disabled="true">
                    .ns-vreceipt-card {
                        padding: 1.5rem;
                        border-radius: 6px;
                        border: 1px solid #afafae;
                        background-color: #f1e8b4;
                        box-shadow: 2px 2px 3px #929292;
                    }

                    .ns-vreceipt-card .ns-card-title .separator-line {
                        margin-top: 0;
                        background-color: #b5b5b5;
                    }

                    .ns-vreceipt-card .ns-card-title .separator-line-top {
                        margin-top: 0;
                        margin-bottom: .20rem;
                        background-color: #b5b5b5;
                    }
                </textarea>
            `;
        } else if(id == 2002) {
            viewCSS = `
                <textarea disabled="true">
                    .ns-hreceipt-card-1 {
                        display: inline-flex !important;
                        padding: 1.5rem;
                        margin-top: .5rem;
                        margin-bottom: .5rem;
                        border-radius: 6px;
                        border: 1px solid #b3aba2;
                        background-color: #ded4c8;
                        box-shadow: 2px 2px 3px #756d65;
                    }

                    .ns-hreceipt-card-1 .ns-left-area {
                        border-right: 1px dashed #928f8f;
                    }

                    .ns-hreceipt-card-1 .ns-right-area {
                        border-left: 1px dashed #928f8f;
                    }

                    .ns-hreceipt-card-1 .ns-left-area .ns-icon {
                        text-shadow: 2px 2px 3px #9a8872;
                    }

                    .ns-hreceipt-card-1 .ns-left-area .ns-icon span {
                        vertical-align: super;
                        color: #312d2d;
                    }
                </textarea>
            `;
        } else if(id == 2003) {
            viewCSS = `
                <textarea disabled="true">
                    .ns-hreceipt-card-2 {
                        display: flex;
                        flex-wrap: wrap;
                        padding: 1.5rem;
                        margin-top: .5rem;
                        margin-bottom: .5rem;
                        border-radius: 6px;
                        border: 1px solid #b3aba2;
                        background-color: #ded4c8;
                        box-shadow: 2px 2px 3px #756d65;
                    }

                    .ns-hreceipt-card-1 .ns-left-area {
                        border-right: 1px dashed #928f8f;
                    }

                    .ns-hreceipt-card-1 .ns-right-area {
                        border-left: 1px dashed #928f8f;
                    }

                    .ns-hreceipt-card-2 .ns-icon {
                        margin-top: .5rem;
                        letter-spacing: 6px;
                        text-shadow: 2px 2px 3px #9a8872;
                    }

                    .ns-hreceipt-card-2 .ns-icon span {
                        vertical-align: super;
                        color: #312d2d;
                    }
                </textarea>
            `;
        } else if(id == 3001) {
            viewCSS = `
                <textarea disabled="true">
                    .nscard-v1 .ns-header {
                        display: block;
                        cursor: pointer;
                        border-radius: 8px;
                        padding: 1rem .5rem;
                        border-color: #a7a7a7 !important;
                        background-image: linear-gradient(to top, #c1dfc4 0%, #deecdd 100%);
                    }

                    .nscard-v1 .ns-body {
                        padding: 1rem .5rem;
                        border-bottom-left-radius: 8px;
                        border-bottom-right-radius: 8px;
                        border-style: solid;
                        border-width: 0 1px 1px 1px;
                        border-color: #e6e0e0  !important;
                    }

                    .nscard-v1 .ns-body .ns-line {
                        background-color: var(--nsc-line);
                    }
                </textarea>
            `;
        } else if(id == 3002) {
            viewCSS = `
                <textarea disabled="true">
                    .nscard-v2 {
                        width: 450px;
                        max-width: 850px;
                        box-shadow: 0 8px 16px -8px rgba(0,0,0,0.4);
                        border-radius: 6px;
                        background: transparent;
                    }

                    .nscard-v2 .ns-header {
                        padding-right: 0px;
                        padding-left: 0px;
                        cursor: pointer;
                        color: #343a40;
                    }

                    .nscard-v2 .left-area {
                        display: flex;
                        align-self: stretch;
                        justify-content: stretch;
                        padding-left: 0px;
                        padding-right: 0px;
                        margin-left: 0px;
                        margin-right: 0px;
                        border-top-left-radius: 6px;
                        border-bottom-left-radius: 6px;
                        background: linear-gradient(#92bCa6, #A2CCB6);
                    }

                    .nscard-v2 .left-area img {
                        width: -webkit-fill-available;
                        border-top-left-radius: 6px;
                        border-bottom-left-radius: 6px;
                        object-fit: cover;
                        margin-right: 0px;
                        margin-left: 0px;
                        padding-right: 0px;
                        padding-left: 0px;
                    }

                    .nscard-v2 .right-area {
                        border-top-right-radius: 6px;
                        border-bottom-right-radius: 6px;
                        /* background: #c5d3fb; */
                        /* green : #e8ffe5; pink: #ffe5eb; yellow: #fdfbd5, #fffee5; blue green : #e5ffff; purple: #ffe5fc; tan: #ffedd2; dark-tan: #ffe9c1; */
                        /* background: linear-gradient(#c5d3fb, #e2eaff); */
                        background-color: linear-gradient(#c5d3fb, #baccff);
                    }

                    .nscard-v2 .ns-body {
                        border-bottom-left-radius: 6px;
                        border-bottom-right-radius: 6px;
                        border: 1px solid var(--nsc-7);
                        box-shadow: 0 8px 16px -8px rgba(0,0,0,0.4);
                        background-color: var(--nsc-7);
                    }

                    .nscard-v2 .ns-line {
                        background-color: #5d5d5d;
                    }
                </textarea>
            `;
        } else if(id == 3003) {
            viewCSS = `
                <textarea disabled="true">
                    /* NS Dropdown card V3 */
                    .nscard-v3 {
                        display: flex;
                        flex-wrap: wrap;
                    }

                    .nscard-v3 .ns-header {
                        cursor: pointer;
                        border-radius: 6px;
                        padding: 1rem .5rem;
                        display: inline-flex;
                        background-color: #acd1c0;
                        border: 1px solid #9d9e9d; color: #2b2b2b;
                    }

                    .nscard-v3 .ns-body {
                        padding: 1rem;
                        background-color: #efefef;
                        border-bottom-left-radius: 6px;
                        border-bottom-right-radius: 6px;
                        border: 1px solid #9d9e9d; color: #2b2b2b;
                    }
                    /* END NS Dropdown card V3 */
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
        if(id == 3001) {
            viewJS = `
                <textarea disabled="true">
                    function showCardBody2(idHeader) {
                        if($('#body-' + idHeader).is(':visible')) {
                            $('#body-' + idHeader).hide();
                        } else {
                            $('#body-' + idHeader).show();
                        }
                    }
                </textarea>
            `;
        } else if(id == 3002) {
            viewJS = `
                <textarea disabled="true">
                    function showCardBody(idHeader, cardColor) {
                        if($('#body-' + idHeader).is(':visible')) {
                            $('#nscard-' + idHeader).css('background-color', 'transparent');
                            $('#body-' + idHeader).hide();
                        } else {
                            $('#body-' + idHeader).show();
                            $('#nscard-' + idHeader).css('background-color', cardColor);
                        }
                    }
                </textarea>
            `;
        } else if(id == 3003) {
            viewJS = `
                <textarea disabled="true">
                    function showFilterBody(id) {
                        if($('#body-' + id).is(':visible')) {
                            $('#body-' + id).hide();
                            $('#header-' + id).css('border-bottom-left-radius', '6px');
                            $('#header-' + id).css('border-bottom-right-radius', '6px');
                        } else {
                            $('#body-' + id).show();
                            $('#header-' + id).css('border-bottom-left-radius', '0px');
                            $('#header-' + id).css('border-bottom-right-radius', '0px');
                        }
                    }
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
                    <div class="d-flex flex-wrap px-2">
                        <div class="col-12 col-sm-12 col-md-4 col-lg-4 col-xl-4 ns-info-card">
                            <div class="ns-card ns-info-red">
                                <div class="ns-card-icon">
                                    <i class="fas fa-laptop-code fa-fw"></i>
                                </div>
                                <div class="ns-card-detail">
                                    <p class="ns-small-text">Karyawan PTIK-S</p>
                                    <p class="ns-text">8 Orang</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-sm-12 col-md-4 col-lg-4 col-xl-4 ns-info-card">
                            <div class="ns-card ns-info-yellow">
                                <div class="ns-card-icon">
                                    <i class="fas fa-server fa-fw"></i>
                                </div>
                                <div class="ns-card-detail">
                                    <p class="ns-small-text">Karyawan PTIK-H</p>
                                    <p class="ns-text">4 Orang</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-sm-12 col-md-4 col-lg-4 col-xl-4 ns-info-card">
                            <div class="ns-card ns-info-green">
                                <div class="ns-card-icon">
                                    <i class="fas fa-users fa-fw"></i>
                                </div>
                                <div class="ns-card-detail">
                                    <p class="ns-small-text">Karyawan PTIK</p>
                                    <p class="ns-text">13 Orang</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            `;
        } else if(id == 2001) {
            viewOutput = `
                <div class="py-4 d-flex justify-content-center" style="height: 300px; overflow: auto;">
                    <div class="col-12 col-sm-12 col-md-5 col-lg-5 col-xl-5 ns-vreceipt-card">
                        <div class="ns-card-title">
                            <p class="h5 mb-2">Tagihan</p>
                            <hr class="separator-line-top">
                            <hr class="separator-line">
                        </div>
                        <div class="ns-card-body">
                            <div class="d-block">
                                <p class="mb-0"><small>NIM</small></p>
                                <p class=""><b>412016003</b></p>
                            </div>
                            <div class="d-block">
                                <p class="mb-0"><small>Nama Mahasiswa</small></p>
                                <p class=""><b>Novianti Setiawan</b></p>
                            </div>
                            <div class="d-block">
                                <p class="mb-0"><small>Jumlah Tagihan</small></p>
                                <p class=""><b>Rp. 9.000.000,-</b></p>
                            </div>
                            <div class="d-block">
                                <p class="mb-0"><small>Potongan</small></p>
                                <p class=""><b>Rp. 2.000.000,-</b></p>
                            </div>
                            <div class="d-block">
                                <p class="mb-0"><small>Keterangan Tagihan</small></p>
                                <p class="mb-0"><b>Biaya semesteran</b></p>
                            </div>
                        </div>
                    </div>
                </div>
            `;
        } else if(id == 2002) {
            viewOutput = `
                <div class="py-4 px-3" style="height: 300px; overflow: auto;">
                    <div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12 ns-hreceipt-card-1">
                        <div class="col-12 col-sm-12 col-md-8 col-lg-8 col-xl-8 ns-left-area">
                            <div class="w-100 d-md-inline-flex">
                                <div class="col-12 col-sm-12 col-md-6 col-lg-6 col-xl-6 px-0 d-block">
                                    <p class="mb-0"><small>Nama Bank</small></p>
                                    <p class=""><b>Bank BCA</b></p>
                                </div>
                                <div class="col-12 col-sm-12 col-md-6 col-lg-6 col-xl-6 px-0 d-block">
                                    <p class="mb-0"><small>Account Number</small></p>
                                    <p class=""><b>123.456.789</b></p>
                                </div>
                            </div>
                            <div class="w-100 d-md-inline-flex">
                                <div class="col-12 col-sm-12 col-md-6 col-lg-6 col-xl-6 px-0 d-block">
                                    <p class="mb-0"><small>Jumlah Pembayaran</small></p>
                                    <p class=""><b>Rp. 3.000.000,-</b></p>
                                </div>
                                <div class="col-12 col-sm-12 col-md-6 col-lg-6 col-xl-6 px-0 d-block">
                                    <p class="mb-0"><small>Tanggal Pembayaran</small></p>
                                    <p class=""><b>24 August 2021</b></p>
                                </div>
                            </div>
                            <div class="w-100 pt-1">
                                <p class="h4 text-center ns-icon">
                                    <i class="fa fa-check-circle fa-2x fa-fw text-success"></i>
                                    <span>LUNAS</span>
                                </p>
                            </div>
                        </div>
                        <div class="col-12 col-sm-12 col-md-4 col-lg-4 col-xl-4 ns-right-area">
                            <div class="w-100 d-block">
                                <p class="mb-0"><small>Total Tagihan</small></p>
                                <p class=""><b>Rp. 3.000.000,-</b></p>
                            </div>
                            <div class="w-100 d-block">
                                <p class="mb-0"><small>Pembayaran</small></p>
                                <p class=""><b>Rp. 3.000.000,-</b></p>
                            </div>
                            <div class="w-100 d-block">
                                <p class="mb-0"><small>Sisa Tagihan</small></p>
                                <p class=""><b>Rp. 0,-</b></p>
                            </div>
                        </div>
                    </div>

                    <!-- Belum Lunas -->
                    <div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12 ns-hreceipt-card-1">
                        <div class="col-12 col-sm-12 col-md-8 col-lg-8 col-xl-8 ns-left-area">
                            <div class="w-100 d-md-inline-flex">
                                <div class="col-12 col-sm-12 col-md-6 col-lg-6 col-xl-6 px-0 d-block">
                                    <p class="mb-0"><small>Nama Bank</small></p>
                                    <p class=""><b>Bank BCA</b></p>
                                </div>
                                <div class="col-12 col-sm-12 col-md-6 col-lg-6 col-xl-6 px-0 d-block">
                                    <p class="mb-0"><small>Account Number</small></p>
                                    <p class=""><b>123.456.789</b></p>
                                </div>
                            </div>
                            <div class="w-100 d-md-inline-flex">
                                <div class="col-12 col-sm-12 col-md-6 col-lg-6 col-xl-6 px-0 d-block">
                                    <p class="mb-0"><small>Jumlah Pembayaran</small></p>
                                    <p class=""><b>Rp. 3.000.000,-</b></p>
                                </div>
                                <div class="col-12 col-sm-12 col-md-6 col-lg-6 col-xl-6 px-0 d-block">
                                    <p class="mb-0"><small>Tanggal Pembayaran</small></p>
                                    <p class=""><b>24 August 2021</b></p>
                                </div>
                            </div>
                            <div class="w-100 pt-1">
                                <p class="h4 text-center ns-icon">
                                    <i class="fa fa-times-circle fa-2x fa-fw text-danger"></i>
                                    <span>BELUM LUNAS</span>
                                </p>
                            </div>
                        </div>
                        <div class="col-12 col-sm-12 col-md-4 col-lg-4 col-xl-4 ns-right-area">
                            <div class="w-100 d-block">
                                <p class="mb-0"><small>Total Tagihan</small></p>
                                <p class=""><b>Rp. 5.000.000,-</b></p>
                            </div>
                            <div class="w-100 d-block">
                                <p class="mb-0"><small>Pembayaran</small></p>
                                <p class=""><b>Rp. 3.000.000,-</b></p>
                            </div>
                            <div class="w-100 d-block">
                                <p class="mb-0"><small>Sisa Tagihan</small></p>
                                <p class=""><b>Rp. 2.000.000,-</b></p>
                            </div>
                        </div>
                    </div>
                </div>
            `;
        } else if(id == 2003) {
            viewOutput = `
                <div class="py-4 px-3" style="height: 300px; overflow: auto;">
                    <div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12 ns-hreceipt-card-2">
                        <div class="col-12 col-sm-12 col-md-8 col-lg-8 col-xl-8 ns-left-area">
                            <div class="w-100 d-md-inline-flex">
                                <div class="col-12 col-sm-12 col-md-6 col-lg-6 col-xl-6 px-0 d-block">
                                    <p class="mb-0"><small>Nama Bank</small></p>
                                    <p class=""><b>Bank BCA</b></p>
                                </div>
                                <div class="col-12 col-sm-12 col-md-6 col-lg-6 col-xl-6 px-0 d-block">
                                    <p class="mb-0"><small>Account Number</small></p>
                                    <p class=""><b>123.456.789</b></p>
                                </div>
                            </div>
                            <div class="w-100 d-md-inline-flex">
                                <div class="col-12 col-sm-12 col-md-6 col-lg-6 col-xl-6 px-0 d-block">
                                    <p class="mb-0"><small>Jumlah Pembayaran</small></p>
                                    <p class=""><b>Rp. 2.000.000,-</b></p>
                                </div>
                                <div class="col-12 col-sm-12 col-md-6 col-lg-6 col-xl-6 px-0 d-block">
                                    <p class="mb-0"><small>Tanggal Pembayaran</small></p>
                                    <p class=""><b>24 August 2021</b></p>
                                </div>
                            </div>
                            <div class="w-100 d-md-inline-flex">
                                <div class="col-12 col-sm-12 col-md-6 col-lg-6 col-xl-6 px-0 d-block">
                                    <p class="mb-0"><small>No. Invoice</small></p>
                                    <p class="pr-1 mb-0" style="word-break: break-word;"><b>20210123456789</b></p>
                                </div>
                                <div class="col-12 col-sm-12 col-md-6 col-lg-6 col-xl-6 px-0 d-block">
                                    <p class="mb-0"><small>Keterangan</small></p>
                                    <p class="pr-1 mb-0" style="word-break: break-word;"><b>Biaya semester</b></p>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-sm-12 col-md-4 col-lg-4 col-xl-4 ns-right-area">
                            <div class="w-100 d-block">
                                <p class="mb-0"><small>Total Tagihan</small></p>
                                <p class=""><b>Rp. 2.000.000,-</b></p>
                            </div>
                            <div class="w-100 d-block">
                                <p class="mb-0"><small>Pembayaran</small></p>
                                <p class=""><b>Rp. 2.000.000,-</b></p>
                            </div>
                            <div class="w-100 d-block">
                                <p class="mb-0"><small>Sisa Tagihan</small></p>
                                <p class=""><b>Rp. 0,-</b></p>
                            </div>
                        </div>
                        <div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12 ns-icon">
                            <div class="w-100 pt-1">
                                <p class="h4 text-center" style="letter-spacing: 6px;">
                                    <i class="fa fa-check-circle fa-2x fa-fw text-success"></i>
                                    <span>LUNAS</span>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            `;
        } else if(id == 3001) {
            viewOutput = `
                <div class="py-4" style="height: 300px; overflow: auto;">
                    <div id="lh-2" class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12 px-0 nscard-v1">
                        <div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12">
                            <div id="header-2" class="ns-header border" onclick="showCardBody2('2')">
                                <div class="w-100 d-md-inline-flex">
                                    <div class="col-10 col-sm-10 col-md-10 col-lg-10 col-xl-10 text-left pl-0">
                                        <p class="text-muted mb-1"><small>PTIK - Software</small></p>
                                    </div>
                                    <div class="col-2 col-sm-2 col-md-2 col-lg-2 col-xl-2 px-0 text-right">
                                        <p class="font-weight-bold mb-1 text-dark"><i class="far fa-grin fa-fw"></i> APPROVED</p>
                                    </div>
                                </div>
                                <hr class="text-dark mb-2 mt-0">
                                <p class="h6 mb-2 text-dark">1980 - Novianti Setiawan</p>
                            </div>
                        </div>
                        <div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12 px-3">
                            <form id="form-2" method="POST" enctype="multipart/form-data" src="">
                                <div id="body-2" style="display: none;" class="ns-body">
                                    <div class="d-md-inline-flex w-100 mt-2">
                                        <div class="col-12 col-sm-12 col-md-6 col-lg-6 col-xl-6">
                                            <div class="d-block">
                                                <p class="text-muted mb-1"><small>Tanggal Laporan</small></p>
                                                <hr class="ns-line mt-0 mb-2">
                                                <p class="h6">${new Date('2020-08-25').toLocaleDateString('id-ID', { day : 'numeric', month : 'short', year : 'numeric' })}</p>
                                            </div>
                                        </div>
                                        <div class="col-12 col-sm-12 col-md-6 col-lg-6 col-xl-6">
                                            <div class="d-block">
                                                <p class="text-muted mb-1"><small>Jenis Pekerjaan</small></p>
                                                <hr class="ns-line mt-0 mb-2">
                                                <p class="h6">WFH (Work from Home)</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="w-100">
                                        <div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12">
                                            <div class="d-block">
                                                <p class="text-muted mb-1"><small>Uraian Tugas / Pekerjaan / Target Kerja</small></p>
                                                <hr class="ns-line mt-0 mb-2">
                                                <p class="h6">Membuat aplikasi</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="w-100">
                                        <div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12">
                                            <div class="d-block">
                                                <p class="text-muted mb-1"><small>Kendala / Kesulitan / Hambatan dan Solusi</small></p>
                                                <hr class="ns-line mt-0 mb-2">
                                                <p class="h6"><p>Tidak ada kendala</p></p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="w-100">
                                        <div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12">
                                            <div class="d-block">
                                                <p class="text-muted mb-1"><small>Tanggal Pengisian Laporan Harian</small></p>
                                                <hr class="ns-line mt-0 mb-2">
                                                <div class="h6">25 August 2021 14:00</div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="w-100 mt-3">
                                        <div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12">
                                            <div class="d-block">
                                                <p class="text-muted mb-1"><small>Feedback</small></p>
                                                <hr class="ns-line mt-0 mb-2">
                                                <div class="h6"><p>-</p></div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="w-100 text-center mx-2 my-3">
                                        <div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12 text-center">
                                            <button id="btnApprove-1" class="btn btn-lg btn-success ripple-effect" style="background-color: #00af91;" data-tooltip="tooltip" data-placement="top" title="Laporan harian ini telah disetujui oleh atasan">Status : <i class="fas fa-check-circle fa-fw text-white"></i> Approved</button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            `;
        } else if(id == 3002) {
            viewOutput = `
                <div class="py-4" style="height: 300px; overflow: auto;">
                    <div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12">
                        <div id="nscard-2" class="w-100 nscard-v2 mx-auto mb-3">
                            <div id="header-2" class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12 d-md-inline-flex ns-header" onclick="showCardBody('2', '#ffe5eb')">
                                <div id="left_area" class="col-12 col-sm-12 col-md-3 col-lg-3 col-xl-3 left-area">
                                    <img src="<?= IMAGE_DEFAULT ?>ns-emp-0.jpg" class="w-100">
                                </div>
                                <div id="right_area" class="col-12 col-sm-12 col-md-9 col-lg-9 col-xl-9 right-area py-3" style="background-color: #ffe5eb !important;">
                                    <div class="d-block">
                                        <div class="mb-3 text-center">
                                            <p style="border-bottom: 1px solid #a8aaab;" class="h5 font-weight-bold text-center pb-2"><i class="fas fa-venus fa-fw mr-2"></i> Novianti Setiawan</p>
                                        </div>
                                        <div class="mb-1 d-md-inline-flex">
                                            <div class="col d-block">
                                                <p class="h6 font-weight-light text-left">
                                                    <i class="fas fa-user-tie fa-fw mr-2"></i> Pendukung Akademik
                                                </p>
                                                <p class="h6 font-weight-light text-left">
                                                    <i class="fas fa-sitemap fa-fw mr-2"></i> PTIK
                                                </p>
                                                <p class="h6 font-weight-light text-left">
                                                    <i class="fas fa-briefcase fa-fw mr-2"></i> Software
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div id="body-2" class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12 ns-body px-3 py-2" style="display: none;">
                                <div class="w-100 d-block mt-2 mb-4 pb-2">
                                    <p class="h4 font-weight-bold text-center">Laporan harian ${new Date().toLocaleDateString('id-ID', { month: 'long', year: 'numeric' })}</p>
                                    <hr class="ns-line">
                                </div>
                                <div class="w-100 d-md-inline-flex">
                                    <div id="menu_area-1" class="col-1 col-sm-1 col-md-1 col-lg-1 col-xl-1 ns-vfloating">
                                        <div class="cFloating w-100">
                                            <button id="btnViewTbl-1" class="mFloating" onclick="showTableView('1')"><i class="fas fa-table fa-fw"></i></button>
                                            <button id="btnViewGraph-1" class="mFloating" onclick="showGraphView('1')"><i class="far fa-chart-bar fa-fw"></i></button>
                                        </div>
                                    </div>
                                    <div id="show_area-1" class="col-11 col-sm-11 col-md-11 col-lg-11 col-xl-11">
                                        <div id="tblViewSumm-2"></div>
                                        <div id="graphViewSumm-2" style="display: none;"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            `;
        } else if(id == 3003) {
            viewOutput = `
                <div class="py-4 px-3" style="height: 300px; overflow: auto;">
                    <div id="nscard-3" class="w-100 nscard-v3 mb-5">
                        <div id="header-3" class="w-100 ns-header" onclick="showFilterBody(3)">
                            <div class="col-11">
                                <p class="h6 mb-0"><i class="fas fa-filter fa-fw"></i> Filter data kemitraan</p>
                            </div>
                            <div class="col-1">
                                <p class="text-right mb-0"><i class="fas fa-chevron-down fa-fw"></i></p>
                            </div>
                        </div>
                        <div id="body-3" class="w-100 ns-body" style="display: none;">
                            <div class="col-12 col-sm-12 col-md-6 col-lg-6 col-xl-6">
                                <div class="form-group">
                                    <label for="#">Filter</label>
                                    <input type="text" id="filterField" name="filterField" class="form-control" data-tooltip="tooltip" data-placement="top" title="Filter Field">
                                </div>
                            </div>
                            <div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12">
                                <button type="submit" id="btnFilter" class="btn btn-lg btn-main ripple-effect" data-tooltip="tooltip" data-placement="top" title="Submit / Update the data">Filter</button>
                            </div>
                        </div>
                    </div>
                </div>
            `;
        } else {
            viewOutput = `
                <div class="py-2" style="height: 300px; overflow: auto;"></div>
            `;
        }
        $('#displayCodeArea' + idArea).html(viewOutput);

        $('#btnHTML' + id).css('background-color', '#dcdcdc');
        $('#btnCSS' + id).css('background-color', '#dcdcdc');
        $('#btnJS' + id).css('background-color', '#dcdcdc');
        $('#btnOutput' + id).css('background-color', '#d2d2d2');
    }

    function showCardBody(idHeader, cardColor) {
        if($('#body-' + idHeader).is(':visible')) {
            $('#nscard-' + idHeader).css('background-color', 'transparent');
            $('#body-' + idHeader).hide();
        } else {
            // showLaporanHarianEmployee(idHeader);
            $('#body-' + idHeader).show();
            $('#nscard-' + idHeader).css('background-color', cardColor);
        }
    }

    function showCardBody2(idHeader) {
        if($('#body-' + idHeader).is(':visible')) {
            // $('#nscard-' + idHeader).css('background-color', 'transparent');
            $('#body-' + idHeader).hide();
        } else {
            // showLaporanHarianEmployee(idHeader);
            $('#body-' + idHeader).show();
            // $('#nscard-' + idHeader).css('background-color', cardColor);
        }
    }

    function showFilterBody(idHeader) {
        if($('#body-' + idHeader).is(':visible')) {
            $('#body-' + idHeader).hide();
            $('#header-' + idHeader).css('border-bottom-left-radius', '6px');
            $('#header-' + idHeader).css('border-bottom-right-radius', '6px');
        } else {
            $('#body-' + idHeader).show();
            $('#header-' + idHeader).css('border-bottom-left-radius', '0px');
            $('#header-' + idHeader).css('border-bottom-right-radius', '0px');
        }
    }

</script>