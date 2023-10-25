import $ from "jquery";
import Splide from "@splidejs/splide"
import { AutoScroll } from '@splidejs/splide-extension-auto-scroll';

$('.banner-carrucel-empresas').each(function (index, element) {
  const desk_emp = $('.empresas-desk')
  const Slides_emp_d = desk_emp.length;
  const mov_emp = $('.empresas-mov')
  const Slides_emp_m = mov_emp.length;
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
    drag: (Slides_emp_d > 1) ? true : false,
    breakpoints: {
      768: {
        interval: 3000,
        speed: 2000,
        drag: (Slides_emp_m > 1) ? true : false,
      },
    },
  });
  splide_banner.mount();
});


if ($('#splide-empresas').length > 0) {
  const splide_empresas = new Splide("#splide-empresas", {
    type: "loop",
    drag: "free",
    focus: "center",
    perPage: 1,
    pagination: false,
    arrows: false,
    // height: "100vh",
    autoHeight: true,
    wheel: false,
    gap: "0",
    autoScroll: {
      speed: 1,
      pauseOnHover: false,
      autoStart: true,
    },
  });
  splide_empresas.mount({ AutoScroll });
}

$(document).ready(function () {
  $('.row-slider-div').mouseenter(function () {
    $(this).find('.logo-b').css('display', 'none');
    $(this).find('.logo-d').css('display', 'block');
  });

  $('.row-slider-div').mouseleave(function () {
    $(this).find('.logo-b').css('display', 'block');
    $(this).find('.logo-d').css('display', 'none');
  });
});


$(window).scroll(function () {
  let scrollPosition = $(window).scrollTop();

  $('.box-empresas').each(function () {
    let boxPosition = $(this).offset().top;
    if (scrollPosition >= (boxPosition - 600)) {
      $(this).addClass('cssanimation sequence fadeInBottom');
    }
  });
});

$(document).ready(function () {

  $('.div-no-ir').each(function () {
    $(this).mouseenter(function () {
      $(this).find('.btn-no-ir').css('display', 'none');
      $(this).find('.btn-no-ir2').css('display', 'flex');
    });

    $(this).mouseleave(function () {
      $(this).find('.btn-no-ir').css('display', 'flex');
      $(this).find('.btn-no-ir2').css('display', 'none');
    });
  });
  // $('.div-no-ir').mouseenter(function () {
  //   $(this).find('.btn-no-ir').css('display', 'none');
  //   $(this).find('.btn-no-ir2').css('display', 'flex');
  // });

  // $('.div-no-ir').mouseleave(function () {
  //   $(this).find('.btn-no-ir').css('display', 'flex');
  //   $(this).find('.btn-no-ir2').css('display', 'none');
  // });
});
