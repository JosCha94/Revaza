import "./style.scss";
//import $ from "jquery";
jQuery(document).ready(function () {
    jQuery(".open-menu").on("click", function () {
        jQuery(".overlay").addClass("open");
    });

    jQuery(".close-menu").on("click", function () {
        jQuery(".overlay").removeClass("open");
    });
});
// Default theme
import "@splidejs/splide/css";
// or other themes
import "@splidejs/splide/css/default";
// or only core styles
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
