
$(function () {
              if ($(this).scrollTop() > 24) {
                    $('.header-bottom').addClass("header-fix");
                } else {
                    $('.header-bottom').removeClass("header-fix");
                }
            $(window).scroll(function () {
                if ($(this).scrollTop() > 24) {
                    $('.header-bottom').addClass("header-fix");
                } else {
                    $('.header-bottom').removeClass("header-fix");
                }
                
          if ($(this).scrollTop() > 100) {
                    $('#back-top').fadeIn();
                } else {
                    $('#back-top').fadeOut();
                }
            });
    
            // scroll body to 0px on click
            $('#back-top a').click(function () {
                $('body,html').animate({
                    scrollTop: 0
                }, 800);
                return false;
            });
        });
// AOS
// =============================================
AOS.init({
	delay: 200,
	easing: 'ease-out-expo',
	once: true,
	disable: 'mobile'
});

window.addEventListener('load', AOS.refresh); // Yes we need this

