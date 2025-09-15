<nav class="navbar navbar-expand-lg navbar-dark fixed-top small-brand-nav">
  <a class="navbar-brand logo-navbar" href="#">
    <img src="<?php echo BASE_URL; ?>images/UKRIDA.png" class="d-inline-block align-top mr-4 small-img" alt="">
  </a>
  <a class="navbar-brand toggle-navbar" id="menu-toggle" href="#menu-toggle"><i class="fas fa-bars fa-lg"></i></a>

    <ul class="navbar-nav ml-auto" id="nav-role">
        <li class="nav-item dropdown">
            <div class="role"><?= Controller::sidebar()['priv'][0]['grup_user_name'] ?></div>
        </li>    
    </ul>
</nav>

<div id="wrapper" class="toggled">
    <div id="theme_toggle" class="mx-auto pt-2">
        <label id="switch" class="switch mx-auto" data-toggle="tooltip" title="Switch theme to dark or light">
        <input type="checkbox" onchange="toggleTheme()" id="chg_Themes">
        <span class="ns-slider round"></span>
        </label>
    </div>
