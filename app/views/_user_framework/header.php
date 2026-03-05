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

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />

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

            <!-- Tombol hamburger (muncul hanya di mobile lewat CSS) -->
            <button class="nav-toggle" id="navToggle" aria-label="Toggle navigation">
                <i class="fas fa-bars"></i>
            </button>

            <!-- Navigation -->
            <div class="nav-links d-flex align-items-center" id="navLinks">
                <a href="<?php echo BASE_URL; ?>user/home" class="mx-2">Home</a>
                <a href="<?php echo BASE_URL; ?>user/calendar" class="mx-2">Calendar</a>
                <a href="<?php echo BASE_URL; ?>user/chatlive" class="mx-2">Chat Live</a>
                <a href="<?php echo BASE_URL; ?>user/about" class="mx-2">About Us</a>

                <!-- Profile -->
                <a href="javascript:void(0)" onclick="openProfilePopup()" class="profile-link">
                    <i class="fas fa-user"></i> <span>Profile</span>
                </a>
            </div>

        </div>
    </header>

    <script>
    // Toggle navbar di mobile
    const navToggle = document.getElementById('navToggle');
    const navLinks  = document.getElementById('navLinks');

    if (navToggle && navLinks) {
        navToggle.addEventListener('click', () => {
        navLinks.classList.toggle('open');
        });

        // Tutup menu kalau salah satu link diklik (biar gak ngganggu di HP)
        navLinks.querySelectorAll('a').forEach(link => {
        link.addEventListener('click', () => {
            navLinks.classList.remove('open');
        });
        });
    }
    </script>

</body>
</html>
