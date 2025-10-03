/**
 * Floating WhatsApp Button for Amir Travel Europe
 * Adds a floating WhatsApp button with pulse animation
 */

(function($) {
    'use strict';
    
    $(document).ready(function() {
        // Get WhatsApp number from WordPress (passed via wp_localize_script)
        var whatsappNumber = amirWhatsApp.number || '+971565598682';
        var defaultMessage = amirWhatsApp.message || 'مرحباً، أرغب في الاستفسار عن خدماتكم';
        
        // Create floating WhatsApp button
        var whatsappHTML = '<a href="https://wa.me/' + whatsappNumber.replace(/\+/g, '').replace(/\s/g, '') + 
                          '?text=' + encodeURIComponent(defaultMessage) + '" ' +
                          'class="floating-whatsapp" ' +
                          'target="_blank" ' +
                          'rel="noopener noreferrer" ' +
                          'aria-label="تواصل معنا عبر الواتساب">' +
                          '<i class="fab fa-whatsapp"></i>' +
                          '</a>';
        
        // Append to body
        $('body').append(whatsappHTML);
        
        // Add custom inquiry message for tour pages
        if ($('.single-tour').length || $('.tour-detail').length) {
            var tourTitle = $('.tour-title').text() || $('h1.entry-title').text();
            if (tourTitle) {
                var tourMessage = 'مرحباً، أرغب في الاستفسار عن رحلة: ' + tourTitle;
                $('.floating-whatsapp').attr('href', 
                    'https://wa.me/' + whatsappNumber.replace(/\+/g, '').replace(/\s/g, '') + 
                    '?text=' + encodeURIComponent(tourMessage)
                );
            }
        }
        
        // Smooth scroll up functionality
        $('.floating-whatsapp').on('click', function(e) {
            // Track WhatsApp click (if analytics is available)
            if (typeof gtag !== 'undefined') {
                gtag('event', 'click', {
                    'event_category': 'WhatsApp',
                    'event_label': 'Floating Button'
                });
            }
        });
        
        // Hide on scroll down, show on scroll up
        var lastScrollTop = 0;
        $(window).scroll(function() {
            var scrollTop = $(this).scrollTop();
            
            if (scrollTop > lastScrollTop && scrollTop > 300) {
                $('.floating-whatsapp').css('opacity', '0.5');
            } else {
                $('.floating-whatsapp').css('opacity', '1');
            }
            
            lastScrollTop = scrollTop;
        });
    });
    
})(jQuery);
