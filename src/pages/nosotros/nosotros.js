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

    $('.card-socio').each(function () {
      let socioPosition = $(this).offset().top;
      if (scrollPosition > (socioPosition - 400)) {
        $(this).addClass('cssanimation sequence fadeInBottom');
      }
    });

    $('.card-pilar').each(function () {
      let pilarPosition = $(this).offset().top;
      if (scrollPosition >= (pilarPosition - 600)) {
        $(this).addClass('cssanimation sequence fadeInBottom');
      }
    });

    $('.subdiv-perfil').each(function () {
      let perfilPosition = $(this).offset().top;
      if (scrollPosition >= (perfilPosition - 600)) {
        $(this).addClass('cssanimation sequence fadeInBottom');
      }
    });

    $('.subdiv-perfil').each(function () {
      let perfilPosition = $(this).offset().top;
      if (scrollPosition >= (perfilPosition - 600)) {
        $(this).addClass('cssanimation sequence fadeInBottom');
      }
    });

    let disPosition = $('.img-discurso').offset().top;
    if (scrollPosition >= (disPosition - 600)) {
      $('.img-discurso').addClass('cssanimation sequence fadeInBottom');
    }

  });
});