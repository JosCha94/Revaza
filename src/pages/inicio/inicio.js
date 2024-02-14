import $ from "jquery";
import Splide from "@splidejs/splide"

if ($('#banner-home').length > 0) {
    var splideHome = new Splide("#banner-home", {
        type: "fade",
        perPage: 1,
        arrows: true,
        pagination: false,
        autoplay: true,
        interval: 3000,
        speed: 3000,
        rewind: true,
        rewindSpeed: 1000,
        breakpoints: {
            768: {
                arrows: false,
                pagination: false,
            },
        },
    });
    splideHome.mount();
}

$('.sec-t1 .form select option:first-child').text('Seleccione una opción');