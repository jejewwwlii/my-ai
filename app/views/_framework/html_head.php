<!DOCTYPE html>
<html>

<head>

	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">

	<title>PTIK Software - UKRIDA</title>

	<!-- Favicon -->
	<link rel="shortcut icon" href="<?php echo BASE_URL; ?>images/ukrida.ico">

	<!-- Bootstrap CSS -->
	<link rel="stylesheet" href="<?php echo BASE_URL; ?>_lib/bootstrap-4.0.0-dist/css/bootstrap.min.css">


    <!-- Font Awesome CSS -->
	<link rel="stylesheet" href="<?php echo BASE_URL; ?>_lib/fontawesome/css/all.css">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />

	<!-- Vendor -->
	<link rel="stylesheet" href="<?php echo BASE_URL; ?>_lib/fontawesome/css/fontawesome.css">
	<link rel="stylesheet" href="<?php echo BASE_URL; ?>_lib/metismenu/dist/metisMenu.min.css">
	<link rel="stylesheet" href="<?php echo BASE_URL; ?>_lib/select2/css/select2-bootstrap.css">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>_lib/select2/css/select2.min.css">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>_lib/pacejs/themes/green/pace-theme-minimal.css">

	<!-- css -->
	<link href="<?php echo BASE_URL; ?>_lib/css/ns-framework.css" rel="stylesheet" type="text/css" />
	<link href="<?php echo BASE_URL; ?>_lib/css/ns-color.css" rel="stylesheet" type="text/css" />
	
	<!-- Custom CSS -->
	<link href="<?php echo BASE_URL; ?>_lib/css/ns-style.css" rel="stylesheet" type="text/css" />
	<link href="<?php echo BASE_URL; ?>_lib/css/r.css" rel="stylesheet" type="text/css" />
	<link href="<?php echo BASE_URL; ?>_lib/css/tam.css" rel="stylesheet" type="text/css" />
	<link href="<?php echo BASE_URL; ?>_lib/css/custom_css.css" rel="stylesheet" type="text/css" />

	<!-- ck editor 5 -->
	<script src="<?php echo BASE_URL; ?>_lib/ckeditor5-build-classic-15.0.0/ckeditor.js"></script>

	<!-- Script Js -->
	<script src="<?php echo BASE_URL; ?>_lib/jquery/jquery.js"></script>
	<script src="<?php echo BASE_URL; ?>_lib/jquery/jquery.cookie.js"></script>
	<script src="<?php echo BASE_URL; ?>_lib/jquery/popper.min.js"></script>
	<script src="<?php echo BASE_URL; ?>_lib/bootstrap-4.0.0-dist/js/bootstrap.js"></script>
	<script src="<?php echo BASE_URL; ?>_lib/metismenu/dist/metisMenu.min.js"></script>
	<script src="<?php echo BASE_URL; ?>_lib/select2/js/select2.full.min.js"></script>
	<script src="<?php echo BASE_URL; ?>_lib/pacejs/pace.min.js"></script>
	<script src="<?php echo BASE_URL; ?>_lib/js/app.js"></script>
	<script src="<?php echo BASE_URL; ?>_lib/js/general.js"></script>
	<script src="<?php echo BASE_URL; ?>_lib/js/number.js"></script>

	<script src="<?php echo BASE_URL; ?>_lib/js/moment.js"></script>
	
	<!-- tempus dominus js => plugin for input date -->
	<script type="text/javascript" src="<?php echo BASE_URL; ?>_lib/tempusdominus-bootstrap-4-5.0.0/js/tempusdominus-bootstrap-4.min.js"></script>
	<!-- tempus dominus css => plugin for input date -->
	<link rel="stylesheet" type="text/css" href="<?php echo BASE_URL; ?>_lib/tempusdominus-bootstrap-4-5.0.0/css/tempusdominus-bootstrap-4.min.css"/>

	<!-- DataTables -->
	<link rel="stylesheet" href="<?php echo BASE_URL; ?>_lib/datatables/datatables.min.css">
	<script src="<?php echo BASE_URL; ?>_lib/datatables/datatables.min.js"></script>

	<link rel="stylesheet" href="<?php echo BASE_URL; ?>_lib/sweetalert/dist/sweetalert2.min.css">
	<script src="<?php echo BASE_URL; ?>_lib/sweetalert/dist/sweetalert2.all.min.js"></script>

	<!-- DataTables Responsive (Bootstrap 4) -->
	<link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap4.min.css">

	<!-- DataTables Responsive JS -->
	<script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
	<script src="https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap4.min.js"></script>

	<!-- Highcharts JS -->
	<script src="<?php echo BASE_URL; ?>_lib/highcharts/highcharts.src.js"></script>
	<script src="<?php echo BASE_URL; ?>_lib/highcharts/highcharts-more.js"></script>
	<script src="<?php echo BASE_URL; ?>_lib/highcharts/modules/solid-gauge.js"></script>
	<script src="<?php echo BASE_URL; ?>_lib/highcharts/modules/exporting.js"></script>
	<script src="<?php echo BASE_URL; ?>_lib/highcharts/modules/export-data.js"></script>
	<script src="<?php echo BASE_URL; ?>_lib/highcharts/modules/accessibility.js"></script>
	
	<style>
	.dt-button-collection {
	    width: 350px !important;
	    background-color: #101010 !important;
	    border-radius: 3px !important;
	    box-shadow: 0 4px 20px 0px rgba(0, 0, 0, 0.14), 0 7px 10px -5px rgba(55, 66, 25, 0.4) !important;
	}
	.buttons-columnVisibility,
	.buttons-colvisRestore {
		font-size: 11px !important;
	    width: 45% !important;
	    float: left !important;
	    margin: 5px 7px;
	}
	.buttons-colvisRestore {
		background-color: red !important;
		background-image: none !important;
		color: #fff !important;
		border: 1px solid red !important;
	}

	.swal2-title {
		font-size: 1.2rem !important;
	}
	</style>

</head>
<body>