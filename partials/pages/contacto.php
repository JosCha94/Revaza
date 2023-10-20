<?php
// CONTACTO
$titulo = get_field("titulo");
$formulario = get_field("formulario");
?>

<main class="contacto mb-menos-140">
    <section class="sec-c1 text-justify container">
        <h1 class="text-center color-white"><?= $titulo ?></h1>
        <div class="form">
            <?php echo do_shortcode(get_field('formulario')); ?>
        </div>
    </section>
    <section class="sec-c2 p-24 text-center container">

    </section>
</main>