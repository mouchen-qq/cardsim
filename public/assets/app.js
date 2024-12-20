$(function () {
    $('html').on('click','.get-menu',function(){
 
        $('.mobile-overlows').fadeIn();     
        $('.home-menu').addClass('show');


    });
    $('html').on('click','.mobile-overlows',function(){
        $('.mobile-overlows').fadeOut();     
        $('.home-menu').removeClass('show');

    });
    $('#slide_menu').on('click',function(){
        $('body').toggleClass('sidebarleft');
    });
    $('html').on('click','.copy_to',function(){
        $('.tooltip').remove();
        var textToCopy = $(this).text().trim();
        var tempTextarea = $('<textarea>');
        $('body').append(tempTextarea);
        tempTextarea.val(textToCopy).select();
        document.execCommand('copy');
        tempTextarea.remove();
        $(this).append('<span class="tooltip">تم نسخ المحتوى</span>');
        $('.tooltip').fadeIn();
        setTimeout(() => {
            $('.tooltip').fadeOut();
        }, 1000);
    });
    //---- menu
    if($(window).width() < 1024) {
        $('body').addClass('sidebarleft');
    }else{
        $('body').removeClass('sidebarleft');
    }
    if($(window).width() < 370) {
        $('.all-products').removeClass('grid-cols-3');
        $('.all-products').addClass('grid-cols-2');
    }else{
        $('.all-products').removeClass('grid-cols-2');
        $('.all-products').addClass('grid-cols-3');
    }
    
    //-------dropdown
    $('.dropdown').on('click',function(e){
        e.stopPropagation();
        $('.dropdown').next().not($(this).next()).addClass('hidden');
        $(this).next().toggleClass('hidden');
    });
    $('.close_this').on('click',function(){
        $(this).closest('.this_dropdown').addClass('hidden');
    });
    $('body').on('click',function(e){
        $('.dropdown').next().addClass('hidden');
    });
    //------DARK MODE
  

    
    $('html').on('click','.plus',function () {
        var getval = $(this).prev().val(),
            getmax = $(this).prev().attr("max");
           
            if (parseInt(getval) < parseInt(getmax)) {
                $(this).prev().val(parseInt(getval) + 1);    
            }
    });
    $('html').on('click','.minus',function () {
        var getval = $(this).next().val();
        if (getval > 1) {
            $(this).next().val(parseInt(getval) - 1);
        }
    });
    $('html').on('change click keyup','.product_price_radio, .checkout_quantity, .minus, .plus',function(){
        var price = $('.product_price_radio:checked').data('price');
        var qty = $('.checkout_quantity').val();
        var t = parseFloat(price) * parseInt(qty);
        $('.total_price_checkout').val(parseFloat(t.toFixed(7)));
    });

    
    function base64ToArrayBuffer(base64) {
        const binaryString = window.atob(base64);
        const len = binaryString.length;
        const bytes = new Uint8Array(len);
        for (let i = 0; i < len; i++) {
            bytes[i] = binaryString.charCodeAt(i);
        }
        return bytes.buffer;
    }
    function arrayBufferToBase64(buffer) {
        let binary = '';
        const bytes = new Uint8Array(buffer);
        const len = bytes.byteLength;
        for (let i = 0; i < len; i++) {
            binary += String.fromCharCode(bytes[i]);
        }
        return window.btoa(binary);
    }
    
});