<?php
// TRABAJA CON NOSOTROS
$titulo = get_field("titulo");
$texto = get_field("texto");
$formulario = get_field("formulario");
$titulo_redes = get_field("titulo_redes");
$redes = get_field("redes");
?>
<?= $titulo ?>
<main class="trabaja mb-menos-140">
    <section class="sec-t1 text-justify container">
        <h1 class="text-center color-white"><?= $titulo ?></h1>
        <p class="text-center color-white"><?= $texto ?></p>
        <div class="form">
            <?php echo do_shortcode(get_field('formulario')); ?>
        </div>
    </section>
    <section class="sec-t2 p-24 text-center container">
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