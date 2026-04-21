/**
 * JavaScript pour la page Nos Marques
 */

$(document).ready(function() {
    // Smooth scroll pour les ancres du sommaire
    $('.nosmarques-toc a[href^="#letter-"]').on('click', function(e) {
        e.preventDefault();
        
        var targetId = $(this).attr('href');
        var $target = $(targetId);
        
        if ($target.length) {
            var offsetTop = $target.offset().top - 20;
            
            $('html, body').animate({
                scrollTop: offsetTop
            }, 500, 'swing');
        }
    });
    
    // Smooth scroll pour les liens "Retour au sommaire"
    $('.back-to-top').on('click', function(e) {
        e.preventDefault();
        
        $('html, body').animate({
            scrollTop: 0
        }, 500, 'swing');
    });
    
    // Highlight de la lettre active dans le sommaire lors du scroll
    var $sections = $('.brand-letter-section');
    var $tocLinks = $('.nosmarques-toc a');
    
    if ($sections.length && $tocLinks.length) {
        $(window).on('scroll', function() {
            var scrollTop = $(window).scrollTop();
            var windowHeight = $(window).height();
            
            $sections.each(function() {
                var $section = $(this);
                var sectionTop = $section.offset().top - 100;
                var sectionHeight = $section.outerHeight();
                var letter = $section.attr('id').replace('letter-', '');
                
                if (scrollTop >= sectionTop && scrollTop < sectionTop + sectionHeight) {
                    $tocLinks.each(function() {
                        if ($(this).attr('href') === '#letter-' + letter) {
                            $(this).addClass('active');
                        } else {
                            $(this).removeClass('active');
                        }
                    });
                }
            });
        });
    }
    
    // Animation d'apparition des cartes de marques au scroll
    if ('IntersectionObserver' in window) {
        var observer = new IntersectionObserver(function(entries) {
            entries.forEach(function(entry) {
                if (entry.isIntersecting) {
                    $(entry.target).addClass('visible');
                }
            });
        }, {
            threshold: 0.1
        });
        
        $('.brand-card').each(function() {
            observer.observe(this);
        });
    }
    
    // Ajouter la classe CSS pour l'animation
    $('.brand-card').css({
        'opacity': '0',
        'transform': 'translateY(20px)',
        'transition': 'opacity 0.5s ease, transform 0.5s ease'
    });
    
    $('.brand-card.visible').css({
        'opacity': '1',
        'transform': 'translateY(0)'
    });
    
    // Gestion du clic sur une marque pour développer la description
    $('.brand-card').each(function() {
        var $card = $(this);
        var $description = $card.find('.brand-description');
        
        if ($description.length && $description.height() > 150) {
            $description.css({
                'max-height': '150px',
                'overflow': 'hidden',
                'position': 'relative'
            });
            
            var $expandBtn = $('<button class="expand-btn">' + 
                nosmarques.expandText + 
                '</button>');
            
            $expandBtn.insertAfter($description);
            
            $expandBtn.on('click', function() {
                if ($description.hasClass('expanded')) {
                    $description.removeClass('expanded');
                    $description.animate({
                        'max-height': '150px'
                    }, 300);
                    $(this).text(nosmarques.expandText);
                } else {
                    $description.addClass('expanded');
                    $description.css('max-height', $description[0].scrollHeight + 'px');
                    $(this).text(nosmarques.collapseText);
                }
            });
        }
    });
    
    // Sticky sommaire
    var $toc = $('.nosmarques-toc');
    
    if ($toc.length) {
        var tocOffset = $toc.offset().top;
        var tocHeight = $toc.outerHeight();
        
        $(window).on('scroll', function() {
            var scrollTop = $(window).scrollTop();
            
            if (scrollTop > tocOffset) {
                $toc.css({
                    'position': 'fixed',
                    'top': '0',
                    'left': '0',
                    'right': '0',
                    'z-index': '1000',
                    'box-shadow': '0 2px 10px rgba(0,0,0,0.1)'
                });
            } else {
                $toc.css({
                    'position': 'relative',
                    'top': 'auto',
                    'box-shadow': 'none'
                });
            }
        });
    }
});