import "./style.scss";
import "./pages/nosotros/index.js";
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


var splideHome = new Splide("#banner-home", {
    type: "fade",
    perPage: 1,
    arrows: false,
    pagination: false,
    autoplay: true,
    rewind     : true,
    rewindSpeed: 1000,

});
splideHome.mount();

const splide_nosotros = new Splide('#ban_nosotros', {
    type: "loop",
    speed: 2000,
    autoplay: false,
    interval: 6000,
    pauseOnHover: false,
    pagination: false,

    isNavigation: false,
    perPage: 1,
    perMove: 1,

  });
  splide_nosotros.mount();



