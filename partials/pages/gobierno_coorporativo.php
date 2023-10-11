<?php
// BANNER
$titulo_ban = get_field("titulo_principal");
$texto_ban = get_field("texto_descriptivo");
$imagenes_ban = get_field("listado_de_banners");
// ORGANIGRAMA
$texto = get_field("texto");
$imagen_organigrama = get_field("imagen_organigrama");
// POLITICAS
$politicas = get_field("listado_de_documentos");
?>
<section class="container-main section-empresas section-gobierno">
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
</section>
<section class="organigrama">
    <div class="container">
        <h2>ORGANIGRAMA</h2>
        <p><?php echo $texto?></p>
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
                ?>
                        <div class="box-document">
                            <p><?php echo $nombre;?></p>
                            <img src="<?php echo get_home_url(); ?>/wp-content/uploads/2023/10/POLITICA-ANTICORRUPCION-1-1.png" alt="">
                            <a href="">DESCARGAR 
                                <svg width="19" height="17" viewBox="0 0 19 17" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M9.5 16.4922L0.406736 0.742186L18.5933 0.742187L9.5 16.4922Z" fill="white"/>
                                </svg>
                            </a>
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
