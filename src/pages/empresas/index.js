import $ from "jquery";
import Splide from "@splidejs/splide"
import { AutoScroll } from '@splidejs/splide-extension-auto-scroll';


if($('#splide-empresas').length > 0){
    const splide_empresas= new Splide("#splide-empresas", {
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