import "./style.scss";
// @ts-ignore
jQuery(document).ready(function () {
    // @ts-ignore
    jQuery(".open-menu").on("click", function () {
        // @ts-ignore
        jQuery(".overlay").addClass("open");
    });
// @ts-ignore
    jQuery(".close-menu").on("click", function () {
        // @ts-ignore
        jQuery(".overlay").removeClass("open");
    });
});

import "@splidejs/splide/css";
import "@splidejs/splide/css/default";
import "@splidejs/splide/css/core";
import Splide from "@splidejs/splide";

var splideHome = new Splide(".banner-home", {
    type: "fade",
    perPage: 1,
    arrows: false,
    pagination: false,
    autoplay: true,
    rewind     : true,
    rewindSpeed: 1000,

});
splideHome.mount();
