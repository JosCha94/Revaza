import "./style.scss";
// @ts-ignore
import $ from "jquery";
// @ts-ignore
jQuery(document).ready(function () {
  // @ts-ignore
  jQuery(".open-menu").on("click", function () {
    // @ts-ignore
    jQuery(".overlay").addClass("open");
    // @ts-ignore
    jQuery(".nav-pri").css("opacity", 0);
        // @ts-ignore
    jQuery(".nav-pri").css("transition", "opacity 0.5s ease-in-out");
  });
  // @ts-ignore
  jQuery(".close-menu").on("click", function () {
    // @ts-ignore
    jQuery(".overlay").removeClass("open");
    // @ts-ignore
    jQuery(".nav-pri").css("opacity", 1);
    // @ts-ignore
    jQuery(".nav-pri").css("transition", "opacity 0.8s linear");
  });
});

import "@splidejs/splide/css";
import "@splidejs/splide/css/default";
import "@splidejs/splide/css/core";
import "./pages";
