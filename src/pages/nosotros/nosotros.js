import $ from "jquery";
import Splide from "@splidejs/splide"
// import { AutoScroll } from '@splidejs/splide-extension-auto-scroll';

$('.banner-carrucel-nosotros').each(function (index, element) {
  const desk_nst = $('.nosotros-desk')
  const Slides_nst_d = desk_nst.length;
  const mov_nst = $('.nosotros-mov')
  const Slides_nst_m = mov_nst.length;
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
    drag: (Slides_nst_d > 1) ? true : false,
    breakpoints: {
      768: {
        interval: 3000,
        speed: 2000,
        drag: (Slides_nst_m > 1) ? true : false,
      },
    },
  });
  splide_banner.mount();
});

if ($('#splide_pilares').length > 0) {
  const splide_pilares = new Splide("#splide_pilares", {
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

$(document).ready(function () {
  $('.card-socio').mouseenter(function () {
    $(this).find('.socio-a').css('display', 'none');
    $(this).find('.socio-b').css('display', 'block');
  });

  $('.card-socio').mouseleave(function () {
    $(this).find('.socio-a').css('display', 'block');
    $(this).find('.socio-b').css('display', 'none');
  });

  $(window).scroll(function () {
    let scrollPosition = $(window).scrollTop();
    let socioPosition = $('.card-socio').offset().top;
    if (scrollPosition > (socioPosition - 400)) {
      $('.card-socio').addClass('cssanimation sequence fadeInBottom');
    }

    let pilarPosition0 = $('.pilar0').offset().top;
    if (scrollPosition >= (pilarPosition0 - 600)) {
      $('.pilar0').addClass('cssanimation sequence fadeInBottom');

    }

    let pilarPosition1 = $('.pilar1').offset().top;
    if (scrollPosition >= (pilarPosition1 - 600)) {
      $('.pilar1').addClass('cssanimation sequence fadeInBottom');
    }

    let pilarPosition2 = $('.pilar2').offset().top;
    if (scrollPosition >= (pilarPosition2 - 600)) {
      $('.pilar2').addClass('cssanimation sequence fadeInBottom');
    }

    let pilarPosition3 = $('.pilar3').offset().top;
    if (scrollPosition >= (pilarPosition3 - 600)) {
      $('.pilar3').addClass('cssanimation sequence fadeInBottom');
    }
  });
});