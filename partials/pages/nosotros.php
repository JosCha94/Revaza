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
<style>
    .vh100 {
        height: 100vh;
    }

    .vw100 {
        width: 100vh;
    }

    .p-24 {
        font-size: calc(100vw*(24/1920));
    }

    .p-36 {
        font-size: calc(100vw*(36/1920));
    }

    .relative {
        position: relative;
    }

    .absolute {
        position: absolute;
    }

    .h-auto {
        height: auto;
    }

    .w-auto {
        width: auto;
    }

    .h-full {
        height: 100%;
    }

    .w-full {
        width: 100%;
    }

    .bg-white {
        background-color: #FFF;
    }

    .mr-auto {
        margin-right: auto;
    }

    .ml-auto {
        margin-left: auto;
    }

    .text-center {
        text-align: center;
    }
.flex{
    display: flex;
}
    /* /////////// */

    .mt-186 {
        margin-top: calc(100vw*(186/1920));
    }

    .mb-34 {
        margin-bottom: calc(100vw*(34/1920));
    }

    .h-660 {
        height: calc(100vw*(660/1920));
    }

    .w-660 {
        width: calc(100vw*(660/1920));
    }

    .top-118 {
        top: calc(100vw*(118/1920))
    }

    .left-110 {
        left: calc(100vw*(110/1920))
    }

    .pl-57 {
        padding-left: calc(100vw*(57/1920))
    }

    .pt-240 {
        padding-top: calc(100vw*(240/1920))
    }

    .pb-240 {
        padding-bottom: calc(100vw*(240/1920))
    }

    .h-462 {
        height: calc(100vw*(462/1920));
    }

    .w-462 {
        width: calc(100vw*(462/1920));
    }

    .h-131 {
        height: calc(100vw*(131/1920));
    }

    .pt-24 {
        padding-top: calc(100vw*(24/1920));
    }

    .pb-24 {
        padding-bottom: calc(100vw*(24/1920));
    }

    .h-794 {
        height: calc(100vw*(794/1920));
    }

    .top-218 {
        top: calc(100vw*(218/1920))
    }

    .left-446 {
        left: calc(100vw*(446/1920))
    }

    .pt-133 {
        padding-top: calc(100vw*(133/1920))
    }

    .pb-133 {
        padding-bottom: calc(100vw*(133/1920))
    }
    .pt-135 {
        padding-top: calc(100vw*(135/1920))
    }

    .pb-135 {
        padding-bottom: calc(100vw*(135/1920))
    }
    .pt-100 {
        padding-top: calc(100vw*(100/1920))
    }

    .pb-100 {
        padding-bottom: calc(100vw*(100/1920))
    }
    .h-850 {
        height: calc(100vw*(850/1920));
    }

    .w-850 {
        width: calc(100vw*(850/1920));
    }

</style>
<main>
    <section class="relative">
        <div class="h-auto; w-auto;">
            <img src="https://img.freepik.com/foto-gratis/textura-pared-estuco-azul-marino-relieve-decorativo-abstracto-grunge-fondo-color-rugoso-gran-angular_1258-28311.jpg" class="h-full w-full" alt="">
        </div>
        <div class="h-660 w-660 bg-white absolute top-118 left-110 pl-57">
            <h1 class="p-24 mt-186 mb-34">tttttt <?= $titulo_ban ?></h1>
            <p>testo testo<br>texto texto <br>testo testo<br>texto texto<?= $texto_ban ?></p>
        </div>
    </section>
    <section class="pt-240 pb-240">
        <h2>SOCIOS</h2>
        <div class="mr-auto ml-auto ">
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