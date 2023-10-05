import $ from "jquery";
import Splide from "@splidejs/splide"

if ($('#banner-home').length > 0) {
    var splideHome = new Splide("#banner-home", {
        type: "fade",
        perPage: 1,
        arrows: false,
        pagination: false,
        autoplay: true,
        rewind: true,
        rewindSpeed: 1000,
    });
    splideHome.mount();
}

