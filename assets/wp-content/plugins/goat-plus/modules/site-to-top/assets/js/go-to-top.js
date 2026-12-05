(function ($) {
    "use strict";
    $(document).ready(function () {
        var $back_to_top = $("#back-to-top");

        if( $back_to_top.length) {

            var $min         = 200;
            var $inDelay     = 600;
            var $outDelay    = 400;
            var $easingType  = 'linear';

            $( $back_to_top ).hide().on("click",function(e){
                // The browser's own smooth scroll. It keeps moving even while the page
                // is busy, unlike a script animation. Do not add a jQuery scrollTop
                // animation here: it fights the CSS "scroll-behavior: smooth" and lags.
                var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
                window.scrollTo({ top: 0, behavior: reduce ? 'instant' : 'smooth' });
                $('#back-to-top-hover').stop().animate({'opacity': 0 }, $inDelay, $easingType);
                return false;
            }).hover(function(){
                $('#back-to-top-hover').stop().animate({
                    'opacity': 1
                }, 600, 'linear');
            },function(){
                $('#back-to-top-hover').stop().animate({
                    'opacity': 0
                }, 700, 'linear');
            });

            // Fade only when visibility actually changes, so scroll events don't
            // queue up a long backlog of animations.
            var $shown = false;
            $(window).scroll(function(){
                var show = $(window).scrollTop() > $min;
                if (show === $shown) return;
                $shown = show;
                $back_to_top.stop(true, true)[show ? 'fadeIn' : 'fadeOut'](show ? $inDelay : $outDelay);
            });
        }
    });
})(jQuery);  