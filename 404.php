<?php
//Template name: Home
get_header();
?>
<main class="main-404">
      <div>
            <h1>404</h1>
            <p>Página no encontrada</p>
            <a href="<?= home_url() ?>">Regresar al home</a>
      </div>
</main>

<?php
get_footer();
?>