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
$detalle_mi = get_field("detalle_mision");
$detalle_vi = get_field("detalle_vision");
// DISCURSO
$titulo_dis = get_field("titulo");
$discurso = get_field("discurso");
$nombre = get_field("nombre");
$puesto = get_field("puesto");
?>
<main>
    <section class="relative">
        <div class="h-auto; w-auto;">
            <img src="https://img.freepik.com/foto-gratis/textura-pared-estuco-azul-marino-relieve-decorativo-abstracto-grunge-fondo-color-rugoso-gran-angular_1258-28311.jpg" class="banner-nosotros" alt="">
        </div>
        <div class="div-banner-nosotros bg-white absolute">
            <h1><?= $titulo_ban ?></h1>
            <p class="p-24"><?= $texto_ban ?></p>
        </div>
    </section>
    <section class="container py-240">
        <h2>SOCIOS</h2>
        <div class="div-socios">
            <div class="h-auto w-auto">
                <img src="https://img.freepik.com/vector-gratis/fondo-geometrico-plano_23-2148967370.jpg" class="h-462 w-462" alt="">
                <div class="h-131 w-462 pt-24 pb-24 text-center" style="background:#cca36e">
                    <h3>NOMBRE</h3>
                    <p>ouesto ouesto</p>
                </div>
            </div>
        </div>
    </section>
    <section class="relative h-auto w-auto">
        <img src="https://img.freepik.com/foto-gratis/textura-pared-estuco-azul-marino-relieve-decorativo-abstracto-grunge-fondo-color-rugoso-gran-angular_1258-28311.jpg" class="h-794 w-full" alt="">
        <div class="p-36 absolute top-218 left-446">
            <?= $texto_ban2 ?>
            <p>testo testo<br>texto texto <br>testo testo<br>texto texto</p>
        </div>
    </section>
    <section class="pt-133 pb-133">
        <div>
            <h2>NUESTROS PILARES</h2>
            <p>testo testo<br>texto texto <br>testo testo<br>texto texto</p>
        </div>
        <div>
            <?= $pilares ?>
        </div>
    </section>
    <section class="pt-135 pb-135">
        <div>
            <h2>Perfil</h2>
        </div>
        <div class="flex">
            <div>
            <?= $detalle_mi ?>
            <h4>Mision</h4>
            <p class="p-24"></p>
            </div>
            <div>
            <?= $detalle_vi ?>
            <h4>Vision</h4>
            <p class="p-24"></p>
            </div>
        </div>
    </section>
    <section class="pt-100 pb-100 flex">
        <div>
            <h2><?= $titulo_dis ?> titulo</h2>
            <p><?= $discurso ?>bla bla</p>
            <p><?= $nombre ?>juanito</p>
            <p><?= $puesto ?>CEO</p>
        </div>
        <img src="https://img.freepik.com/vector-gratis/fondo-geometrico-plano_23-2148967370.jpg" class="h-850 w-850" alt="">
    </section>
</main>