<?php
// CONTACTO
$titulo = get_field("titulo");
$formulario = get_field("formulario");
$titulo_redes = get_field("titulo_redes");
$redes = get_field("redes");
?>

<main class="contacto mb-menos-140">
    <section class="sec-c1 text-justify container">
        <h1 class="text-center color-white"><?= $titulo ?></h1>
        <div class="form">
            <?php echo do_shortcode(get_field('formulario')); ?>
        </div>
    </section>
    <section class="sec-c2 p-24 text-center container">
        <!-- <h2 class="color-white"><?= $titulo_redes ?></h2>
        <div class="redes flex">
            <?php if ($redes) : ?>
                <?php foreach ($redes as $red) : ?>
                    <a href="<?= $red['link_red'] ?>" target="_blank">
                        <?= $red['icono_red'] ?>
                    </a>
                <?php endforeach; ?>
            <?php endif; ?>
        </div> -->
    </section>
</main>