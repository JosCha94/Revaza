<?php
// BANNER
$titulo_ban = get_field("titulo_principal");
$banner_desktop = get_field("banner_desktop");
$banner_mobile = get_field("banner_mobile");
// EMPRESAS
$empresas = get_field("listado_de_empresas");
?>
<main class="mb-menos-140">
    <section class="container-main section-empresas">
        <?php if ($banner_desktop['imagen']): ?>
            <div class="img-banners-2 ocultar-mov"
                style="background-image:linear-gradient(0deg, rgba(0, 0, 0, 0.21) 0%, rgba(0, 0, 0, 0.21) 100%),url(<?= $banner_desktop['imagen']['url']; ?>)">
            </div>
        <?php endif; ?>
        <?php if ($banner_mobile['imagen']): ?>
            <div class="img-banners-2 mostrar-mov"
                style="background-image:linear-gradient(0deg, rgba(0, 0, 0, 0.21) 0%, rgba(0, 0, 0, 0.21) 100%),url(<?= $banner_mobile['imagen']['url']; ?>)">
            </div>
        <?php endif; ?>
        <div class="box-white">
            <h1>
                <?= $titulo_ban; ?>
            </h1>
            <p class="ocultar-mov color-brown ">
                <?= $banner_desktop['texto_descriptivo']; ?>
            </p>
            <p class="mostrar-mov color-brown ">
                <?= $banner_mobile['texto_descriptivo']; ?>
            </p>
        </div>
    </section>
    <div class="ocultar-mov <?= ($banner_desktop['imagen']) ? '' : 'pt-120' ?>">
        <div class="row-slider ocultar-mov">
            <?php
            if (have_rows('slider_logos_empresas')):
                while (have_rows('slider_logos_empresas')):
                    the_row();
                    $logo = get_sub_field('logos');
                    $logo_dorado = get_sub_field('logo_dorado');
                    $url = get_sub_field('url');
                    ?><a href="<?= $url ?>" <?= ($url) ? '' : 'onclick="return false"' ?> target="_blank">
                        <div class="row-slider-div">
                            <img class="logo-b" src="<?php echo $logo['url']; ?> " alt="">
                            <img class="logo-d" src="<?php echo $logo_dorado['url']; ?> " alt="">
                        </div>
                    </a>
                    <?php
                endwhile;
            endif;
            ?>
        </div>
    </div>
    <div class="mostrar-mov <?= ($banner_mobile['imagen']) ? '' : 'pt-120' ?>">
        <div class="row-slider splide" id="splide-empresas">
            <div class="splide__track">
                <ul class="splide__list">
                    <?php foreach (get_field("slider_logos_empresas") as $imagen): ?>
                        <li class="splide__slide">
                            <div class="div-empresa">
                                <img class="logo-b" src="<?= $imagen['logos']['url']; ?> "
                                    alt="<?= $imagen['logos']['alt']; ?>">
                                <img class="logo-d" src="<?= $imagen['logo_dorado']['url']; ?> "
                                    alt="<?= $imagen['logo_dorado']['url']; ?>">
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
            if (have_rows('listado_de_empresas')):
                while (have_rows('listado_de_empresas')):
                    the_row();
                    $nombre = get_sub_field('nombre');
                    $detalle = get_sub_field('detalle');
                    $url = get_sub_field('url_de_la_empresa');
                    $logo_de_la_empresa = get_sub_field('logo_de_la_empresa');
                    $id_tag = get_sub_field('id_tag');
                    ?>
                    <div class="box-empresas relative">
                        <div class="texto-empresa">
                            <p class="title-empresa">
                                <?php echo $nombre; ?>
                            </p>
                            <p class="subtitle-empresa">
                                <?php echo $detalle; ?>
                            </p>
                            <?php if ($url): ?>
                                <a id="<?= $id_tag ?>" class="btn-ir" target="_blank" href="<?= $url; ?>">IR A SITIO
                                    <svg width="16" height="20" viewBox="0 0 16 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M16 10L0.249999 19.0933L0.25 0.906733L16 10Z" fill="white" />
                                    </svg>
                                </a>
                            <?php else: ?>
                                <div class="div-no-ir">
                                    <a id="<?= $id_tag ?>" class="btn-no-ir" onclick="return false" href="">IR A SITIO
                                        <svg width="16" height="20" viewBox="0 0 16 20" fill="none"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <path d="M16 10L0.249999 19.0933L0.25 0.906733L16 10Z" fill="white" />
                                        </svg>
                                    </a>
                                    <a class="btn-no-ir2 ocultar" onclick="return false" href="#">Web en desarrollo</a>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="logo-empresa">
                            <img src="<?php echo $logo_de_la_empresa['url']; ?>" alt="">
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else:
                // Do something...
            endif;
            ?>
        </div>
    </section>
</main>