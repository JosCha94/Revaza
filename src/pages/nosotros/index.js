import $ from "jquery";
import Splide from "@splidejs/splide"
import { AutoScroll } from '@splidejs/splide-extension-auto-scroll';
if($('#banner_nosotros').length > 0){
const splide_nosotros = new Splide("#banner_nosotros", {
  type: "loop",
  speed: 5000,
  autoplay: true,
  // start: 3000,
  interval: 6000,
  pauseOnHover: false,
  pagination: false,
  arrows: false,
  isNavigation: false,
  perPage: 1,
  perMove: 1,
  // autoScroll: {
  //   speed: 3,
  //   // autoStart: boolean = true,
  // },
  // breakpoints: {
  //   768: {
  //     interval: 3000,
  //     speed: 2000,
  //   },
  // },
});
splide_nosotros.mount();
}

if($('#banner_nosotros2').length > 0){
  const splide_nosotros2 = new Splide("#banner_nosotros2", {
    type: "loop",
    speed: 2000,
    autoplay: true,
    interval: 3000,
    pauseOnHover: false,
    pagination: false,
    arrows: false,
    isNavigation: false,
    perPage: 1,
    perMove: 1,
    // breakpoints: {
    //   768: {
    //     interval: 3000,
    //     speed: 2000,
    //   },
    // },
  });
  splide_nosotros2.mount();
  }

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