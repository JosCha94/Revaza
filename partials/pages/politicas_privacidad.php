<?php
// POLITICAS DE PRIVACIDAD
$titulo = get_field("titulo");
$texto = get_field("texto");
$contenido = get_field("contenido");

?>
<main class="container mb-menos-140">
    <section class="sec-p1 text-justify">
        <h1 class="text-center"><?= $titulo ?></h1>
        <div class="p-24"><?= $texto ?></div>
    </section>
    <section class="sec-p2 p-24 text-justify">
        <?= $contenido ?>
    </section>
</main>