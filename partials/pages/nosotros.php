<?php
// BANNER
$titulo_ban = get_field("titulo_principal");
$texto_ban = get_field("texto_descriptivo");
$imagenes_ban = get_field("listado_de_banners");
// SOCIOS
$socios = get_field("listado_de_socios");
// BANNER2
$texto_ban2 = get_field("texto_descriptivo2");
$imagen_ban2 = get_field("imagen_de_fondo");
// PILARES
$pilares = get_field("listado_de_pilares");
// PERFIL
$detalle_mi = get_field("mision");
$detalle_vi = get_field("vision");
// DISCURSO
$titulo_dis = get_field("titulo");
$subtitulo_dis = get_field("subtitulo");
$discurso = get_field("discurso");
$nombre = get_field("nombre");
$puesto = get_field("puesto");
$imagen_disc = get_field("imagen");
$n1 = 0;
$n2 = 0;
?>
<main class="mb-menos-140">
    <section class="relative">
        <div class="splide h-auto w-auto ocultar-mov banner-carrucel-nosotros">
            <div class="splide__track">
                <ul class="splide__list relative">
                    <?php if ($imagenes_ban) : ?>
                        <?php foreach ($imagenes_ban as $imagen) : ?>
                            <?php if ($imagen['dispositivo'] == 'Desktop') : ?>
                                <?php $n1++; ?>
                                <li class="splide__slide nosotros-desk">
                                    <img src="<?= $imagen['imagen_de_fondo']['url'] ?>" alt="<?= $imagen['imagen_de_fondo']['alt'] ?>" class="img-banner-nosotros">
                                    <div class="gradient-overlay-nosotros"></div>
                                </li>

                            <?php endif; ?>
                        <?php endforeach ?>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
        <div class="splide h-auto w-auto mostrar-mov banner-carrucel-nosotros">
            <div class="splide__track">
                <ul class="splide__list">
                    <?php if ($imagenes_ban) : ?>
                        <?php foreach ($imagenes_ban as $imagen) : ?>
                            <?php if ($imagen['dispositivo'] == 'Mobile') : ?>
                                <?php $n2++; ?>
                                <li class="splide__slide nosotros-mov">
                                    <img src="<?= $imagen['imagen_de_fondo']['url'] ?>" alt="<?= $imagen['imagen_de_fondo']['alt'] ?>" class="img-banner-nosotros">
                                    <div class="gradient-overlay-nosotros"></div>
                                </li>
                            <?php endif; ?>
                        <?php endforeach ?>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
        <?php if ($n1 != 0) : ?>
            <div class="div-banner-nosotros bg-white absolute ocultar-mov">
                <h1><?= $titulo_ban ?></h1>
                <p class="p-24 color-brown "><?= $texto_ban ?></p>
            </div>
        <?php endif; ?>
        <?php if ($n2 != 0) : ?>
            <div class="div-banner-nosotros bg-white absolute mostrar-mov">
                <h1><?= $titulo_ban ?></h1>
                <p class="p-24 color-brown "><?= $texto_ban ?></p>
            </div>
        <?php endif; ?>
    </section>
    <section class="container sec-socios">
        <h2>SOCIOS</h2>
        <div class="div-socios">
            <?php foreach ($socios as $socio) : ?>
                <div class="card-socio h-auto w-auto flex-col">
                    <img class="socio-a" src="<?= $socio['imagen']['url'] ?>" alt="<?= $socio['imagen']['alt'] ?>">
                    <img class="socio-b" src="<?= $socio['imagen_hover']['url'] ?>" alt="<?= $socio['imagen_hover']['alt'] ?>">
                    <div class="div-card text-center">
                        <h3 class="color-white"><?= $socio['nombre'] ?></h3>
                        <p class="color-white p-24"><?= $socio['puesto'] ?></p>
                        <?php if ($socio['linkedin']) : ?>
                            <a href="<?= $socio['linkedin'] ?>" target="_blank">
                                <svg width="32" height="32" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M2 0C0.895431 0 0 0.895431 0 2V30C0 31.1046 0.895431 32 2 32H30C31.1046 32 32 31.1046 32 30V2C32 0.895431 31.1046 0 30 0H2ZM27.3745 18.1V27.375H22.492V18.7475C22.492 18.0977 22.2339 17.4746 21.7744 17.0151C21.315 16.5556 20.6918 16.2975 20.042 16.2975C18.6945 16.2975 17.6095 17.4 17.6095 18.7475V27.375H12.727V12.7275H17.6095V14.67C18.4495 13.305 20.182 12.395 21.6695 12.395C23.1826 12.395 24.6337 12.9961 25.7036 14.066C26.7735 15.1359 27.3745 16.587 27.3745 18.1ZM9.11843 9.11891C8.56707 9.67027 7.81927 9.98002 7.03953 9.98002C5.41203 9.98002 4.08203 8.66752 4.08203 7.04002C4.08203 6.25564 4.39362 5.50339 4.94826 4.94875C5.5029 4.39411 6.25515 4.08252 7.03953 4.08252C8.66703 4.08252 9.97953 5.41252 9.97953 7.04002C9.97953 7.81976 9.66978 8.56756 9.11843 9.11891ZM9.47203 12.7275V27.375H4.62453V12.7275H9.47203Z" fill="white" />
                                </svg>

                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach ?>
        </div>
    </section>
    <section class="relative h-auto w-auto banner2">
        <div class="img-banner2" style="background-image:linear-gradient(0deg, rgba(0, 0, 0, 0.21) 0%, rgba(0, 0, 0, 0.21) 100%),url(<?= $imagen_ban2['url'] ?>)">
        </div>
        <div class="p-36 absolute color-white texto-div text-center">
            <?= $texto_ban2 ?>
        </div>
    </section>
    <section class="pilares container">
        <div class="texto-pilar">
            <h2>NUESTROS PILARES</h2>
            <p class="p-24">Somos un grupo empresarial comprometido con la aceleración del crecimiento económico del país y de nuestra gent</p>
        </div>
        <div class="ocultar-mov">
            <div class="div-pilares">
                <?php foreach ($pilares as $key => $pilar) : ?>
                    <?php if ($key == 0) : ?>
                        <div class="card-pilar h-auto w-auto mt-300 flex-col">
                            <img src="<?= $pilar['imagen']['url'] ?>" alt="<?= $pilar['imagen']['alt'] ?>">
                            <div class="div-card text-center">
                                <h4><?= $pilar['nombre'] ?></h4>
                                <p class="color-white p-20"><?= $pilar['detalle'] ?></p>

                            </div>
                        </div>
                    <? elseif ($key == 1) : ?>
                        <div class="card-pilar h-auto w-auto flex-col">
                            <img src="<?= $pilar['imagen']['url'] ?>" alt="<?= $pilar['imagen']['alt'] ?>">
                            <div class="div-card text-center">
                                <h4><?= $pilar['nombre'] ?></h4>
                                <p class="color-white p-20"><?= $pilar['detalle'] ?></p>

                            </div>
                        </div>
                    <? elseif ($key == 2) : ?>
                        <div class="card-pilar h-auto w-auto mt-300 flex-col">
                            <img src="<?= $pilar['imagen']['url'] ?>" alt="<?= $pilar['imagen']['alt'] ?>">
                            <div class="div-card text-center">
                                <h4><?= $pilar['nombre'] ?></h4>
                                <p class="color-white p-20"><?= $pilar['detalle'] ?></p>

                            </div>
                        </div>
                    <? elseif ($key == 3) : ?>
                        <div class="card-pilar h-auto w-auto ml-581 mt--300 flex-col">
                            <img src="<?= $pilar['imagen']['url'] ?>" alt="<?= $pilar['imagen']['alt'] ?>">
                            <div class="div-card text-center">
                                <h4><?= $pilar['nombre'] ?></h4>
                                <p class="color-white p-20"><?= $pilar['detalle'] ?></p>

                            </div>
                        </div>
                    <?php endif; ?>
                <?php endforeach ?>
            </div>
        </div>
        <div class="mostrar-mov">
            <div id="splide_pilares" class="splide h-auto w-auto div-pilares ">
                <div class="splide__track">
                    <ul class="splide__list">
                        <?php foreach ($pilares as $pilar) : ?>
                            <li class="splide__slide">
                                <div class="card-pilar h-auto w-auto flex-col">
                                    <img src="<?= $pilar['imagen']['url'] ?>" alt="<?= $pilar['imagen']['alt'] ?>">
                                    <div class="div-card text-center">
                                        <h4><?= $pilar['nombre'] ?></h4>
                                        <p class="color-white p-20"><?= $pilar['detalle'] ?></p>

                                    </div>
                                </div>
                            </li>
                        <?php endforeach ?>
                    </ul>
                </div>
            </div>
        </div>
    </section>
    <section class="sec-perfil">
        <div class="container">
            <div>
                <h2>Perfil</h2>
            </div>
            <div class="div-perfil">
                <div class="text-center div-mv subdiv-perfil">
                    <img src="<?= $detalle_mi['imagen_mision']['url'] ?>" class="icon-mv" alt="<?= $detalle_mi['imagen_mision']['alt'] ?>">
                    <h4>Misión</h4>
                    <p class="p-24 color-white mt-40"><?= $detalle_mi['detalle_mision'] ?></p>
                </div>
                <div class="text-center div-mv subdiv-perfil">
                    <img src="<?= $detalle_vi['imagen_vision']['url'] ?>" class="icon-mv" alt="<?= $detalle_vi['imagen_vision']['alt'] ?>">
                    <h4>Visión</h4>
                    <p class="p-24 color-white mt-40"><?= $detalle_vi['detalle_vision'] ?></p>
                </div>
            </div>
        </div>
    </section>
    <section class="sec-discurso container">
        <div>
            <h2><?= $titulo_dis ?></h2>
            <?php if ($subtitulo_dis) : ?>
                <h3><?= $subtitulo_dis ?></h3>
            <?php endif; ?>
            <p class="p-24 p-discurso"><?= $discurso ?></p>
            <p class="p-24 p-np"><?= $nombre ?></p>
            <p class="p-24 p-np"><?= $puesto ?></p>
        </div>
        <img class="img-discurso" src="<?= $imagen_disc['url'] ?>" alt="<?= $imagen_disc['alt'] ?>">
    </section>
</main>