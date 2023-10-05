<?php
// BANNER
$titulo_ban = get_field("titulo_principal");
$texto_ban = get_field("texto_descriptivo");
// EMPRESAS
$empresas = get_field("listado_de_empresas");
?>
<section class="container-main section-empresas">
    <div id="banner-home" class="splide" role="group">
        <div class="splide__track">
            <div class="splide__list">
                <?php
                if (have_rows('listado_de_banners')) :
                    while (have_rows('listado_de_banners')) : the_row();
                        $imagen = get_sub_field('imagen_de_fondo');
                ?>
                        <div class="splide__slide">
                            <div class="img-banners-2" style="background-image: linear-gradient(90deg, #1D1B1A 8.03%, rgba(57, 53, 47, 0.00) 82.97%), url(<?php echo $imagen['url']; ?>)">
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
    <div class="box-white">
        <h1><?php echo $titulo_ban; ?></h1>
        <p><?php echo $texto_ban; ?></p>
    </div>

</section>
<div class="row-slider">
<?php
    if( have_rows('slider_logos_empresas') ):
        while( have_rows('slider_logos_empresas') ) : the_row();
            $logo = get_sub_field('logos');
            $logo_dorado = get_sub_field('logo_dorado');
?>
        <div class="row-slider-div">
            <img class="logo-b" src="<?php echo $logo['url']; ?> " alt="">
            <img class="logo-d" src="<?php echo $logo_dorado['url']; ?> " alt="">       
        </div>

<?php
        endwhile;
    else :
    endif;
    ?>

</div>
<section class="container-main list-empresas">
    <div class="container">
    <?php
        if( have_rows('listado_de_empresas') ):
            while( have_rows('listado_de_empresas') ) : the_row();
                $nombre = get_sub_field('nombre');
                $detalle = get_sub_field('detalle');
                $url = get_sub_field('url_de_la_empresa');
                $logo_de_la_empresa = get_sub_field('logo_de_la_empresa');
                ?>
                        <div class="box-empresas">
                            <div class="texto-empresa">
                                <p class="title-empresa"><?php echo $nombre; ?></p>
                                <p class="subtitle-empresa"><?php echo $detalle; ?></p>
                                <a class="btn-ir" href="<?php echo $url; ?>">IR A SITIO 
                                    <svg width="16" height="20" viewBox="0 0 16 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M16 10L0.249999 19.0933L0.25 0.906733L16 10Z" fill="white"/>
                                    </svg>
                                </a>
                            </div>
                            <div class="logo-empresa">
                                <img src="<?php echo $logo_de_la_empresa['url'];?>" alt="">
                            </div>
                        </div>
                <?php
            endwhile;
        else :
        endif;
        ?>
    </div>
</section>