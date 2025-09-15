<?php
  $folder = ucfirst($data['folder']);
  $name = ucfirst($data['class']);
?>

<nav aria-label="breadcrumb">
    <ol class="breadcrumb">                    
        <li class="breadcrumb-item" aria-current="page">
          <?php
            echo '<div id="folder" style="color: #6c757d;">'.$folder.'</div>';
          ?>
        </li>
        <li class="breadcrumb-item active"><?= $name ?></li>
    </ol>
    <div class="dropdown dp-user">
      <a class="btn btn-link dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
        <i class="fas fa-user-circle"></i> <?php echo $_SESSION['full_name']; ?>
      </a>
      <div class="dropdown-menu dropdown-menu-right" aria-labelledby="dropdownMenuButton">
        <a class="dropdown-item" href="<?php echo BASE_URL; ?>logoutd.php">Logout</a>
      </div>
    </div>    
</nav>