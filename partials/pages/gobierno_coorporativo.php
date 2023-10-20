<?php
// BANNER
$titulo_ban = get_field("titulo_principal");
$texto_ban = get_field("texto_descriptivo");
$texto_ban_mov = get_field("texto_descriptivo_mov");
$imagenes_ban = get_field("listado_de_banners");
// ORGANIGRAMA
$texto = get_field("texto");
$titulo = get_field("titulo");
$directorio = get_field("directorio");
$circulo_negro = get_field("circulos_negros");
$circulo_dorado = get_field("circulo_dorado");
$circulo_plomo = get_field("circulos_plomos");
$comercial = get_field("comercial");
$ventas = get_field("ventas");
$financiero = get_field("financiero");

// POLITICAS
$politicas = get_field("listado_de_documentos");
$gb1 = 0;
$gb2 = 0;
?>
<main class="">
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
            <div class="relative chart">
                <h3 class="color-brown text-center"><?= $titulo ?></h3>
                <div class="row-1">
                </div>
                <div class="flex-row">
                    <?php foreach ($directorio as $persona) : ?>
                        <div class="card">
                            <h3 class="color-brown text-center"><?= $persona['nombre'] ?></h3>
                            <p><?= $persona['cargo'] ?></p>
                            <div class="div-img-organigrama">
                                <img src="<?= $persona['foto']['url'] ?>" alt="<?= $persona['nombre'] ?>">
                            </div>
                        </div>
                    <?php endforeach; ?>

                </div>
                <div class="row-2"></div>
                <div class="col-1"></div>
                <div class="flex-row-2">
                    <div class="ball-black"><?= ($circulo_negro['texto_1']) ? $circulo_negro['texto_1'] : '' ?></div>
                    <div class="row-3"></div>
                    <div class="ball-black"><?= ($circulo_negro['texto_2']) ? $circulo_negro['texto_2'] : '' ?></div>
                </div>
                <div class="ball-dorada"><?= $circulo_dorado ?></div>
                <div class="col-2"></div>
                <div class="flex row-x3">
                    <div class="row-4"></div>
                    <div class="row-4"></div>
                    <div class="row-5"></div>
                </div>
                <div class="flex-row-3 relative">
                    <div class="ball-gray"><?= ($circulo_plomo['text_col_1']) ? $circulo_plomo['text_col_1'] : '' ?></div>
                    <div class="flex-col ">
                        <div class="ball-gray"><?= ($circulo_plomo['text_col_2']) ? $circulo_plomo['text_col_2'] : '' ?></div>
                        <div class="jefatura-comercial absolute">
                            <div class="col-3 ext"></div>
                            <div class="flex-col ext-2">
                                <span class="first-span"><?= ($comercial['titulo']) ? $comercial['titulo'] : '' ?></span>
                                <div class="col-3 ext extx"></div>
                            </div>
                            <div class="flex row-x3  sub-row">
                                <div class="row-4"></div>
                                <div class="row-4"></div>
                                <div class="row-4"></div>
                            </div>
                            <div class="flex-row-3 sub-row2">
                                <span class="text-span"><?= ($comercial['jefaturas']['jefatura_1']) ? $comercial['jefaturas']['jefatura_1'] : '' ?></span>
                                <span class="text-span"><?= ($comercial['jefaturas']['jefatura_2']) ? $comercial['jefaturas']['jefatura_2'] : '' ?></span>
                                <span class="text-span"><?= ($comercial['jefaturas']['jefatura_3']) ? $comercial['jefaturas']['jefatura_3'] : '' ?></span>
                                <span class="text-span"><?= ($comercial['jefaturas']['jefatura_4']) ? $comercial['jefaturas']['jefatura_4'] : '' ?></span>
                            </div>
                            <div class="rows-ventas">
                                <div class="col-3"></div>
                                <div class="row-4"></div>
                                <div class="flex-row-3 ">
                                    <span class="text-span"><?= ($ventas['texto_ventas_1']) ? $ventas['texto_ventas_1'] : '' ?></span>
                                    <span class="text-span"><?= ($ventas['texto_ventas_2']) ? $ventas['texto_ventas_2'] : '' ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="flex-col div-rh">
                        <div class="col-3"></div>
                        <span class="text-span w-span"><?= ($circulo_plomo['text_col_3']) ? $circulo_plomo['text_col_3'] : '' ?></span>
                    </div>
                    <div class="flex-col div-financiero">
                        <div class="ball-gray"><?= ($circulo_plomo['text_col_4']) ? $circulo_plomo['text_col_4'] : '' ?></div>
                        <div class="rows-financiero absolute">
                            <div class="col-3"></div>
                            <div class="flex">
                                <div class="row-4"></div>
                                <div class="row-4"></div>
                            </div>
                            <div class="flex-row-3 ">
                                <span class="text-span"><?= ($financiero['texto_financiero_1']) ? $financiero['texto_financiero_1'] : '' ?></span>
                                <span class="text-span"><?= ($financiero['texto_financiero_2']) ? $financiero['texto_financiero_2'] : '' ?></span>
                                <span class="text-span"><?= ($financiero['texto_financiero_3']) ? $financiero['texto_financiero_3'] : '' ?></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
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
                                <a href="<?= $url ? $url['url'] : '' ?>" <?= $url ? 'download="' . $nombre . '.pdf"' : '' ?>>DESCARGAR
                                    <svg width="19" height="17" viewBox="0 0 19 17" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M9.5 16.4922L0.406736 0.742186L18.5933 0.742187L9.5 16.4922Z" fill="white" />
                                    </svg>
                                </a>
                            </div>
                            <p class="ocultar-mov"><?php echo $nombre; ?></p>
                            <img src="<?php echo get_home_url(); ?>/wp-content/uploads/2023/10/POLITICA-ANTICORRUPCION-1-1.webp" alt="documento">
                            <a href="<?= $url ? $url['url'] : '' ?>" <?= $url ? 'download="' . $nombre . '.pdf"' : '' ?> class="ocultar-mov">DESCARGAR
                                <svg width="19" height="17" viewBox="0 0 19 17" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M9.5 16.4922L0.406736 0.742186L18.5933 0.742187L9.5 16.4922Z" fill="white" />
                                </svg>
                            </a>
                        </div>
                    <?php endwhile; ?>
                <?php else :
                // Do something...
                endif;
                ?>
            </div>
        </div>
    </section>
</main>