// Provice Page Builder - Frontend JavaScript

(function($) {
    'use strict';

    var ProvidePBFrontend = {
        init: function() {
            this.setupSliders();
            this.setupAccordions();
            this.setupForms();
        },

        setupSliders: function() {
            var self = this;
            $('.ppb-slider').each(function() {
                var $slider = $(this);
                var $items = $slider.find('.ppb-slider-item');
                var currentIndex = 0;
                var autoplay = $slider.data('autoplay') !== false;
                var interval = $slider.data('interval') || 5000;

                if ($items.length === 0) return;

                $items.first().addClass('active');
                self.updateSliderDots($slider, currentIndex);

                var nextSlide = function() {
                    $items.eq(currentIndex).removeClass('active');
                    currentIndex = (currentIndex + 1) % $items.length;
                    $items.eq(currentIndex).addClass('active');
                    self.updateSliderDots($slider, currentIndex);
                };

                var prevSlide = function() {
                    $items.eq(currentIndex).removeClass('active');
                    currentIndex = (currentIndex - 1 + $items.length) % $items.length;
                    $items.eq(currentIndex).addClass('active');
                    self.updateSliderDots($slider, currentIndex);
                };

                $slider.find('.ppb-slider-next').click(nextSlide);
                $slider.find('.ppb-slider-prev').click(prevSlide);
                $slider.find('.ppb-slider-dot').click(function() {
                    $items.eq(currentIndex).removeClass('active');
                    currentIndex = $(this).index();
                    $items.eq(currentIndex).addClass('active');
                    self.updateSliderDots($slider, currentIndex);
                });

                if (autoplay) {
                    setInterval(nextSlide, interval);
                }
            });
        },

        updateSliderDots: function($slider, index) {
            $slider.find('.ppb-slider-dot').removeClass('active').eq(index).addClass('active');
        },

        setupAccordions: function() {
            $('.ppb-accordion-header').click(function() {
                var $header = $(this);
                var $content = $header.next('.ppb-accordion-content');
                var $item = $header.closest('.ppb-accordion-item');

                $header.toggleClass('active');
                $content.stop().slideToggle();

                // Close other accordions in the same group if needed
                // (Uncomment to make accordion mutually exclusive)
                // $item.closest('.ppb-accordion').find('.ppb-accordion-header').not($header).removeClass('active');
            });
        },

        setupForms: function() {
            $('.ppb-form').on('submit', function(e) {
                e.preventDefault();
                var $form = $(this);
                var formData = $form.serializeArray();

                // Here you can add form submission logic
                console.log('Form submitted:', formData);
                alert('Thank you for your submission!');
                $form.trigger('reset');
            });
        }
    };

    $(document).ready(function() {
        ProvidePBFrontend.init();
    });

})(jQuery);