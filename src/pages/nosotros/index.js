import $ from "jquery";
import Splide from "@splidejs/splide"

if($('#banner_nosotros').length > 0){
const splide_nosotros = new Splide("#banner_nosotros", {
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
});
splide_nosotros.mount();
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