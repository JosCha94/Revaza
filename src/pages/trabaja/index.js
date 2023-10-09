import $ from "jquery";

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

