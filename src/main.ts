import "./style.scss";
//import $ from "jquery";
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



