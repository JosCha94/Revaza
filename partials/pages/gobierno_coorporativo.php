<?php
// BANNER
$titulo_ban = get_field("titulo_principal");
$texto_ban = get_field("texto_descriptivo");
$texto_ban_mov = get_field("texto_descriptivo_mov");
$imagenes_ban = get_field("listado_de_banners");
// ORGANIGRAMA
$texto = get_field("texto");
$imagen_organigrama = get_field("imagen_organigrama");
// POLITICAS
$politicas = get_field("listado_de_documentos");
$gb1 = 0;
$gb2 = 0;
?>
<main class="">
    <!-- <section class="container-main section-empresas section-gobierno">
    <div id="banner-home" class="splide" role="group">
        <div class="splide__track">
            <div class="splide__list">
                <?php
                if (have_rows('listado_de_banners')) :
                    while (have_rows('listado_de_banners')) : the_row();
                        $imagen = get_sub_field('imagen_de_fondo');
                ?>
                        <div class="splide__slide">
                            <div class="img-banners-3" style="background-image: linear-gradient(90deg, #1D1B1A 8.03%, rgba(57, 53, 47, 0.00) 82.97%), url(<?php echo $imagen['url']; ?>)">
                            </div>
                        </div>
                <?php
                    endwhile;
                else :
                // Do something...
                endif;
                ?>
            </div>
        </div>
    </div>
    <div class="box-white-1">
        <h1><?php echo $titulo_ban; ?></h1>
        <p><?php echo $texto_ban; ?></p>
    </div>
</section> -->
    <section class="relative">
        <div class="splide h-auto w-auto ocultar-mov banner-carrucel-gobierno">
            <div class="splide__track">
                <ul class="splide__list relative">
                    <?php if ($imagenes_ban) : ?>
                        <?php foreach ($imagenes_ban as $imagen) : ?>
                            <?php if ($imagen['dispositivo'] == 'Desktop') : ?>
                                <?php $gb1++; ?>
                                <li class="splide__slide gobierno-desk">
                                    <img src="<?= $imagen['imagen_de_fondo']['url'] ?>" alt="<?= $imagen['imagen_de_fondo']['alt'] ?>" class="img-banner-gobierno">
                                    <div class="gradient-overlay-gobierno"></div>
                                </li>

                            <?php endif; ?>
                        <?php endforeach ?>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
        <div class="splide h-auto w-auto mostrar-mov banner-carrucel-gobierno">
            <div class="splide__track">
                <ul class="splide__list">
                    <?php if ($imagenes_ban) : ?>
                        <?php foreach ($imagenes_ban as $imagen) : ?>
                            <?php if ($imagen['dispositivo'] == 'Mobile') : ?>
                                <?php $gb2++; ?>
                                <li class="splide__slide gobierno-mov">
                                    <img src="<?= $imagen['imagen_de_fondo']['url'] ?>" alt="<?= $imagen['imagen_de_fondo']['alt'] ?>" class="img-banner-gobierno">
                                    <div class="gradient-overlay-gobierno"></div>
                                </li>
                            <?php endif; ?>
                        <?php endforeach ?>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
        <?php if ($gb1 != 0) : ?>
            <div class="div-banner-gobierno bg-white absolute ocultar-mov">
                <h1><?= $titulo_ban ?></h1>
                <p class="p-24 ocultar-mov color-brown "><?= $texto_ban ?></p>
                <p class="p-24 mostrar-mov color-brown "><?= $texto_ban_mov ?></p>
            </div>
        <?php endif; ?>
        <?php if ($gb2 != 0) : ?>
            <div class="div-banner-gobierno bg-white absolute mostrar-mov">
                <h1><?= $titulo_ban ?></h1>
                <p class="p-24 ocultar-mov color-brown "><?= $texto_ban ?></p>
                <p class="p-24 mostrar-mov color-brown "><?= $texto_ban_mov ?></p>
            </div>
        <?php endif; ?>
    </section>
    <section class="organigrama">
        <div class="container">
            <h2>ORGANIGRAMA</h2>
            <p><?php echo $texto ?></p>
            <img src="<?php echo $imagen_organigrama['url']; ?>" alt="">
        </div>
    </section>
    <section class="listado-documentos">
        <div class="container">
            <h2>POLÍTICAS</h2>
            <div class="listado-box-document">
                <?php
                if (have_rows('listado_de_documentos')) :
                    while (have_rows('listado_de_documentos')) : the_row();
                        $nombre = get_sub_field('nombre');
                        $url = get_sub_field('documento');
                ?>
                        <div class="box-document">
                            <div class="mostrar-mov div-box-gob">
                                <p><?php echo $nombre; ?></p>
                                <?php if ($url) : ?>
                                    <a href="<?= $url['url'] ?>" download="<?= $nombre; ?>.pdf">DESCARGAR
                                        <svg width="19" height="17" viewBox="0 0 19 17" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M9.5 16.4922L0.406736 0.742186L18.5933 0.742187L9.5 16.4922Z" fill="white" />
                                        </svg>
                                    </a>
                                <?php else : ?>
                                    <a href="">DESCARGAR
                                        <svg width="19" height="17" viewBox="0 0 19 17" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M9.5 16.4922L0.406736 0.742186L18.5933 0.742187L9.5 16.4922Z" fill="white" />
                                        </svg>
                                    </a>
                                <?php endif; ?>
                            </div>

                            <p class="ocultar-mov"><?php echo $nombre; ?></p>
                            <img src="<?php echo get_home_url(); ?>/wp-content/uploads/2023/10/POLITICA-ANTICORRUPCION-1-1.png" alt="">
                            <?php if ($url) : ?>
                                <a href="<?= $url['url'] ?>" download="<?= $nombre; ?>.pdf" class="ocultar-mov">DESCARGAR
                                    <svg width="19" height="17" viewBox="0 0 19 17" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M9.5 16.4922L0.406736 0.742186L18.5933 0.742187L9.5 16.4922Z" fill="white" />
                                    </svg>
                                </a>
                            <?php else : ?>
                                <a href="" class="ocultar-mov">DESCARGAR
                                    <svg width="19" height="17" viewBox="0 0 19 17" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M9.5 16.4922L0.406736 0.742186L18.5933 0.742187L9.5 16.4922Z" fill="white" />
                                    </svg>
                                </a>
                            <?php endif; ?>
                        </div>
                <?php
                    endwhile;
                else :
                // Do something...
                endif;
                ?>

            </div>
        </div>
    </section>
</main>