import "./style.scss";
// @ts-ignore
import $ from "jquery";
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
import "./pages";

