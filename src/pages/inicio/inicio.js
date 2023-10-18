import $ from "jquery";
import Splide from "@splidejs/splide"

if ($('#banner-home').length > 0) {
    var splideHome = new Splide("#banner-home", {
        type: "fade",
        perPage: 1,
        arrows: false,
        pagination: true,
        autoplay: true,
        rewind: true,
        rewindSpeed: 1000,
        breakpoints: {
            768: {
                pagination: false,
            },
          },
    });
    splideHome.mount();
}

$('.sec-t1 .form select option:first-child').text('Seleccione una opción');