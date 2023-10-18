<div class="container-main main-2">
    <div id="banner-home" class="splide" role="group" aria-label="Splide Basic HTML Example">
        <div class="splide__track">
            <div class="splide__list">
                <?php
                if (have_rows('listado_banners')) :
                    while (have_rows('listado_banners')) : the_row();
                        $logo = get_sub_field('logo');
                        $frase = get_sub_field('frase');
                        $imagen = get_sub_field('imagen_de_fondo');
                        $imagen_mov = get_sub_field('imagen_de_fondo_movil');
                ?>
                        <div class="splide__slide">
                            <div class="img-banners ocultar-mov" style="background-image: linear-gradient(90deg, #1D1B1A 8.03%, rgba(57, 53, 47, 0.00) 82.97%), url(<?php echo $imagen['url']; ?>)">
                                <div class="box-inicio">
                                    <h1 class="h1-home"><?= $frase; ?></h1>
                                    <img src="<?php echo $logo['url']; ?>" alt="">
                                </div>
                            </div>
                            <div class="img-banners mostrar-mov" style="background-image: linear-gradient(90deg, #1D1B1A 8.03%, rgba(57, 53, 47, 0.00) 82.97%), url(<?php echo $imagen_mov['url']; ?>)">
                                <div class="box-inicio">
                                    <h1 class="h1-home"><?= $frase; ?></h1>
                                    <img src="<?php echo $logo['url']; ?>" alt="">
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php else :
                // Do something...
                endif;
                ?>
            </div>
        </div>
    </div>
    <div class="menu-barra">
        <a href="<?php echo get_home_url(); ?>/nosotros" class="div-box">Nosotros</a>
        <a href="<?php echo get_home_url(); ?>/empresas" class="div-box">Empresas</a>
        <a href="<?php echo get_home_url(); ?>/gobierno-corporativo" class="div-box">Gobierno corporativo</a>
        <a href="<?php echo get_home_url(); ?>/contacto" class="div-box">Contacto</a>
    </div>
</div>