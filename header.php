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
    <div class="navbar nav-pri">
      <div class="container">
        <a href="<?php echo get_home_url(); ?>/">
          <img class="logo" src="<?php echo get_home_url(); ?>/wp-content/uploads/2023/10/CorpRevazaLogoBiselado-1.webp" alt="Logo" />
        </a>
        <div class="navbar-buttons">
          <!-- <span><img class="open-menu" src="<?php echo get_home_url(); ?>/wp-content/uploads/2023/10/Group-5.png" alt="" /></span> -->
          <svg width="48" height="39" class="open-menu" viewBox="0 0 48 39" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M0 3.12997H48" stroke="#A48054" stroke-width="6" />
            <path d="M0 19.13H48" stroke="#A48054" stroke-width="6" />
            <path d="M0 35.13H48" stroke="#A48054" stroke-width="6" />
          </svg>
        </div>
      </div>
    </div>

    <!-- Overlay Navigation Menu -->
    <div class="overlay">
      <div class="navbar nav-trans">
        <div class="container">
          <a href="<?php echo get_home_url(); ?>/">
            <img class="logo" src="<?php echo get_home_url(); ?>/wp-content/uploads/2023/10/CorpRevazaLogoBiselado-1.webp" alt="Logo" />
          </a>
          <div class="navbar-buttons">
            <svg width="41" height="39" class="close-menu" viewBox="0 0 41 39" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M4.05859 2.52945L37.9997 36.4706" stroke="#A48054" stroke-width="6" />
              <path d="M3 36.8313L36.9411 2.89021" stroke="#A48054" stroke-width="6" />
            </svg>
          </div>
        </div>
      </div>
      <nav class="overlay-menu">
        <ul>
          <li><a href="<?php echo get_home_url(); ?>/">INICIO</a></li>
          <li><a href="<?php echo get_home_url(); ?>/nosotros">NOSOTROS</a></li>
          <li><a href="<?php echo get_home_url(); ?>/empresas">EMPRESAS</a></li>
          <li><a href="<?php echo get_home_url(); ?>/gobierno-corporativo">GOBIERNO CORPORATIVO</a></li>
          <li><a href="<?php echo get_home_url(); ?>/contacto">CONTACTO</a></li>
        </ul>
      </nav>
    </div>
  </header>