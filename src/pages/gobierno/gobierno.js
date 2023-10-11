import $ from "jquery";
import Splide from "@splidejs/splide"
// import { AutoScroll } from '@splidejs/splide-extension-auto-scroll';

$('.banner-carrucel-gobierno').each(function(index, element) {
  const desk_gob = $('.gobierno-desk')
  const Slides_gob_d = desk_gob.length;
  const mov_gob = $('.gobierno-mov')
  const Slides_gob_m = mov_gob.length;
  const splide_banner = new Splide(element, {
    type: "loop",
    speed: 5000,
    autoplay: true,
    interval: 6000,
    pauseOnHover: false,
    pagination: false,
    arrows: false,
    isNavigation: false,
    perPage: 1,
    perMove: 1,
    drag: (Slides_gob_d > 1)? true : false,
    breakpoints: {
      768: {
        interval: 3000,
        speed: 2000,
        drag: (Slides_gob_m > 1)? true : false,
      },
    },
  });
  splide_banner.mount();
});