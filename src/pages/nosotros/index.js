import $ from "jquery";
import Splide from "@splidejs/splide"
// import { AutoScroll } from '@splidejs/splide-extension-auto-scroll';

$('.banner-carrucel').each(function(index, element) {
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
    breakpoints: {
      768: {
        interval: 3000,
        speed: 2000,
      },
    },
  });
  splide_banner.mount();
});

if($('#splide_pilares').length > 0){
  const splide_pilares= new Splide("#splide_pilares", {
    type: "loop",
    speed: 5000,
    autoplay: true,
    interval: 6000,
    pauseOnHover: false,
    pagination: true,
    arrows: false,
    isNavigation: false,
    perPage: 1,
    perMove: 1,
  });
  splide_pilares.mount();
  }
