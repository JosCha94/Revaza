<!DOCTYPE html>
<html lang="es">

<head>
  <?php
  wp_head();
  ?>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Lato:ital,wght@0,300;0,400;0,900;1,700&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Lato:ital,wght@0,300;0,400;0,900;1,700&family=Tinos:wght@400;700&display=swap" rel="stylesheet">
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
</head>

<body class="bg-amber-300">

  <header class="container-main">
    <!-- Navbar -->
    <div class="navbar">
      <div class="container">
        <a href="<?php echo get_home_url(); ?>/">
      <img class="logo" src="<?php echo get_home_url(); ?>/wp-content/uploads/2023/10/CorpRevazaLogoBiselado-1.png" alt="Foss Logo" />
      </a>
      <div class="navbar-buttons">
        <span><img class="open-menu" src="<?php echo get_home_url(); ?>/wp-content/uploads/2023/10/Group-5.png" alt="" /></span>
      </div>
      </div>
    </div>

    <!-- Overlay Navigation Menu -->
    <div class="overlay">
      <nav class="overlay-menu">
        <ul>
          <li><a href="<?php echo get_home_url(); ?>/">INICIO</a></li>
          <li><a href="<?php echo get_home_url(); ?>/nosotros">NOSOTROS</a></li>
          <li><a href="<?php echo get_home_url(); ?>/empresas">EMPRESAS</a></li>
          <li><a href="<?php echo get_home_url(); ?>/gobierno-corporativo">GOBIERNO CORPORATIVO</a></li>
          <li><a href="<?php echo get_home_url(); ?>/contacto">CONTACTO</a></li>
          <li><img class="close-menu" src="<?php echo get_home_url(); ?>/wp-content/uploads/2023/10/Frame-18.png" alt="" /></li>
        </ul>
      </nav>
    </div>
  </header>