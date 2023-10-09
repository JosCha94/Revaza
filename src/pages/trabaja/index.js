import $ from "jquery";
// function displayFileName() {
//     const fileInput = document.getElementById("fileInput");
//     const selectedFileName = document.getElementById("selectedFileName");
//     if (fileInput.files.length > 0) {
//         selectedFileName.textContent = "Archivo seleccionado: " + fileInput.files[0].name;
//     } else {
//         selectedFileName.textContent = "";
//     }
// }

// const file = $('.fancy-file')
// const file = document.querySelectorAll('.fancy-file')
// Array.from(file).forEach(
//     f => {
//         f.addEventListener('change',e =>{
//             const span = document.querySelector('.fancy-file-name > span')
//            span.innerHTML = 'f.files[0].name';
//         })
//     }
// )

$('.fancy-file').each(function() {
    $(this).on('change', function(e) {
        const span = $('.fancy-file-name');
        span.html($(this).prop('files')[0].name);
        console.log($(this).prop('files')[0].name);
    });
});

$(document).ready(function(){
    $('.fancy-file-label br').remove();
    $('.fancy-file-button br').remove();
    $('.fancy-file-name br').remove();
  });

$('.btn-x').on('click', function(){
    $('.fancy-file').val('');
    $('.fancy-file-name').html('<span class="span-out">Ningún archivo subido.</span>');
})

