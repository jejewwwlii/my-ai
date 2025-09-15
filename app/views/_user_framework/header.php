<!DOCTYPE html>
<html>

<head>

    <meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Unit Pengembangan Spiritualitas - UKRIDA</title>

    <!-- Favicon -->
	<link rel="shortcut icon" href="<?php echo BASE_URL; ?>images/ukrida.ico">

    <!-- Bootstrap CSS -->
	<link rel="stylesheet" href="<?php echo BASE_URL; ?>_lib/bootstrap-4.0.0-dist/css/bootstrap.min.css">

    <!-- Font Awesome CSS -->
	<link rel="stylesheet" href="<?php echo BASE_URL; ?>_lib/fontawesome/css/all.css">

    <!-- css -->
	<link href="<?php echo BASE_URL; ?>_lib/css/cssuserfix.css?v=<?php echo time(); ?>" rel="stylesheet" type="text/css" />

</head>

<body>
    <header>
        <div class="navbar d-flex justify-content-between align-items-center px-3 py-2 border-bottom">
            
            <!-- Logo -->
            <div class="logo d-flex align-items-center">
                <img src="<?php echo BASE_URL; ?>images/logoups.png" 
                     alt="Logo UPS" 
                     style="height:60px; width:auto;" />
            </div>

            <!-- Navigation -->
            <div class="nav-links d-flex align-items-center">
                <a href="<?php echo BASE_URL; ?>user/home" class="mx-2">Home</a>
                <a href="<?php echo BASE_URL; ?>user/calendar" class="mx-2">Calendar</a>
                <a href="<?php echo BASE_URL; ?>user/chatlive" class="mx-2">Chat Live</a>
                <a href="<?php echo BASE_URL; ?>user/about" class="mx-2">About Us</a>

                <!-- Profile -->
                <a href="<?php echo BASE_URL; ?>user/profile" class="profile-link">
                    <i class="fas fa-user"></i>
                    <span>Profile</span>
                </a>
            </div>

        </div>
    </header>
</body>
</html>
