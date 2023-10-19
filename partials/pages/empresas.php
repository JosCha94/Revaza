<?php
// BANNER
$titulo_ban = get_field("titulo_principal");
$texto_ban = get_field("texto_descriptivo");
$texto_ban_mov = get_field("texto_descriptivo_mobile");
// EMPRESAS
$empresas = get_field("listado_de_empresas");
$e1 = 0;
$e2 = 0;
?>
<main class="mb-menos-140">
    <section class="container-main section-empresas">
        <div class="splide h-auto w-auto ocultar-mov banner-carrucel-empresas">
            <div class="splide__track">
                <ul class="splide__list">
                    <?php if (get_field("listado_de_banners")) : ?>
                        <?php foreach (get_field("listado_de_banners") as $imagen) : ?>
                            <?php if ($imagen['dispositivo'] == 'Desktop') : ?>
                                <?php $e1++; ?>
                                <li class="splide__slide empresas-desk">
                                    <img src="<?= $imagen['imagen_de_fondo']['url'] ?>" alt="<?= $imagen['imagen_de_fondo']['alt'] ?>" class="img-banners-2">
                                    <div class="gradient-overlay-empresas"></div>
                                </li>
                            <?php endif; ?>
                        <?php endforeach ?>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
        <div class="splide h-auto w-auto mostrar-mov banner-carrucel-empresas">
            <div class="splide__track">
                <ul class="splide__list">
                    <?php if (get_field("listado_de_banners")) : ?>
                        <?php foreach (get_field("listado_de_banners") as $imagen) : ?>
                            <?php if ($imagen['dispositivo'] == 'Mobile') : ?>
                                <?php $e2++; ?>
                                <li class="splide__slide empresas-mov">
                                    <img src="<?= $imagen['imagen_de_fondo']['url'] ?>" alt="<?= $imagen['imagen_de_fondo']['alt'] ?>" class="img-banners-2">
                                    <div class="gradient-overlay-empresas"></div>
                                </li>
                            <?php endif; ?>
                        <?php endforeach ?>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
        <?php if ($e1 != 0) : ?>
            <div class="box-white ocultar-mov">
                <h1><?php echo $titulo_ban; ?></h1>
                <p class="ocultar-mov color-brown "><?php echo $texto_ban; ?></p>
                <p class="mostrar-mov color-brown "><?php echo $texto_ban_mov; ?></p>
            </div>
        <?php endif; ?>
        <?php if ($e2 != 0) : ?>
            <div class="box-white mostrar-mov">
                <h1><?php echo $titulo_ban; ?></h1>
                <p class="ocultar-mov color-brown "><?php echo $texto_ban; ?></p>
                <p class="mostrar-mov color-brown "><?php echo $texto_ban_mov; ?></p>
            </div>
        <?php endif; ?>
    </section>
    <div class="ocultar-mov <?= ($e1 != 0) ? '' : 'pt-120' ?>">
        <div class="row-slider ocultar-mov">
            <?php
            if (have_rows('slider_logos_empresas')) :
                while (have_rows('slider_logos_empresas')) : the_row();
                    $logo = get_sub_field('logos');
                    $logo_dorado = get_sub_field('logo_dorado');
            ?>
                    <div class="row-slider-div">
                        <img class="logo-b" src="<?php echo $logo['url']; ?> " alt="">
                        <img class="logo-d" src="<?php echo $logo_dorado['url']; ?> " alt="">
                    </div>

            <?php
                endwhile;
            endif;
            ?>
        </div>
    </div>
    <div class="mostrar-mov <?= ($e2 != 0) ? '' : 'pt-120' ?>">
        <div class="row-slider splide" id="splide-empresas">
            <div class="splide__track">
                <ul class="splide__list">
                    <?php foreach (get_field("slider_logos_empresas") as $imagen) : ?>
                        <li class="splide__slide">
                            <div class="div-empresa">
                                <img class="logo-b" src="<?= $imagen['logos']['url']; ?> " alt="<?= $imagen['logos']['alt']; ?>">
                                <img class="logo-d" src="<?= $imagen['logo_dorado']['url']; ?> " alt="<?= $imagen['logo_dorado']['url']; ?>">
                            </div>

                        </li>

                    <?php endforeach ?>
                </ul>
            </div>
        </div>
    </div>
    <section class="container-main list-empresas">
        <div class="container empresas">
            <?php
            if (have_rows('listado_de_empresas')) :
                while (have_rows('listado_de_empresas')) : the_row();
                    $nombre = get_sub_field('nombre');
                    $detalle = get_sub_field('detalle');
                    $url = get_sub_field('url_de_la_empresa');
                    $logo_de_la_empresa = get_sub_field('logo_de_la_empresa');
            ?>
                    <div class="box-empresas relative">
                        <div class="texto-empresa">
                            <p class="title-empresa"><?php echo $nombre; ?></p>
                            <p class="subtitle-empresa"><?php echo $detalle; ?></p>
                            <?php if ($url) : ?>
                                <a class="btn-ir" href="<?php echo $url; ?>">IR A SITIO
                                    <svg width="16" height="20" viewBox="0 0 16 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M16 10L0.249999 19.0933L0.25 0.906733L16 10Z" fill="white" />
                                    </svg>
                                </a>
                            <?php endif; ?>
                        </div>
                        <div class="logo-empresa">
                            <img src="<?php echo $logo_de_la_empresa['url']; ?>" alt="">
                        </div>
                        <?php if ($url == '') : ?>
                            <div class="absolute overlay-box-empresas">
                                <h1>PROXIMAMENTE</h1>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endwhile; ?>
            <?php else :
            // Do something...
            endif;
            ?>
        </div>
    </section>
</main>