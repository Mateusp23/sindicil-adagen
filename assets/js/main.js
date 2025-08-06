/**
 * JavaScript principal do tema
 */

(function($) {
    'use strict';

    // Aguardar carregamento do DOM
    $(document).ready(function() {
        
        // Inicializar funcionalidades
        initMobileMenu();
        initSmoothScroll();
        initBackToTop();
        initNewsletterForm();
        initSearchForm();
        initPostViews();
        
    });

    /**
     * Menu Mobile
     */
    function initMobileMenu() {
        const $toggle = $('#mobile-menu-toggle');
        const $menu = $('#mobile-menu');
        const $close = $('#menu-close');
        
        $toggle.on('click', function() {
            const isExpanded = $(this).attr('aria-expanded') === 'true';
            
            $(this).attr('aria-expanded', !isExpanded);
            $menu.toggleClass('hidden');
            
            // Alterar ícone
            const $icon = $(this).find('svg');
            if (isExpanded) {
                $icon.html('<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>');
                $(this).removeClass('bg-blue-50 text-blue-600').addClass('text-gray-600');
            } else {
                $icon.html('<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>');
                $(this).removeClass('text-gray-600').addClass('bg-blue-50 text-blue-600');
            }
        });

        // Fechar menu ao clicar no botão de fechar
        $close.on('click', function() {
            $menu.addClass('hidden');
            $toggle.attr('aria-expanded', 'false');
            $toggle.find('svg').html('<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>');
            $toggle.removeClass('bg-blue-50 text-blue-600').addClass('text-gray-600');
        });
        
        // Fechar menu ao clicar fora
        $(document).on('mousedown touchstart', function(e) {
            if ($menu.is(':visible')) {
                const $card = $menu.find('.max-w-xs');
                if (!$card.is(e.target) && $card.has(e.target).length === 0 && !$toggle.is(e.target) && !$toggle.has(e.target).length) {
                    $menu.addClass('hidden');
                    $toggle.attr('aria-expanded', 'false');
                    $toggle.find('svg').html('<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>');
                    $toggle.removeClass('bg-blue-50 text-blue-600').addClass('text-gray-600');
                }
            }
        });
        
        // Fechar menu ao redimensionar para desktop
        $(window).on('resize', function() {
            if ($(window).width() >= 1024) {
                $menu.addClass('hidden');
                $toggle.attr('aria-expanded', 'false');
                $toggle.find('svg').html('<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>');
                $toggle.removeClass('bg-blue-50 text-blue-600').addClass('text-gray-600');
            }
        });
    }

    /**
     * Scroll Suave
     */
    function initSmoothScroll() {
        $('a[href^="#"]').on('click', function(e) {
            const target = $(this.getAttribute('href'));
            
            if (target.length) {
                e.preventDefault();
                $('html, body').animate({
                    scrollTop: target.offset().top - 100
                }, 800);
            }
        });
    }

    /**
     * Botão Voltar ao Topo
     */
    function initBackToTop() {
        // Criar botão se não existir
        if (!$('#back-to-top').length) {
            $('body').append(`
                <button id="back-to-top" 
                        class="fixed bottom-6 right-6 w-12 h-12 bg-sindicil-red hover:bg-red-700 text-white rounded-full shadow-lg transition-all duration-300 opacity-0 invisible z-50"
                        aria-label="Voltar ao topo">
                    <svg class="w-6 h-6 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"></path>
                    </svg>
                </button>
            `);
        }
        
        const $backToTop = $('#back-to-top');
        
        // Mostrar/ocultar baseado no scroll
        $(window).on('scroll', function() {
            if ($(this).scrollTop() > 300) {
                $backToTop.removeClass('opacity-0 invisible').addClass('opacity-100 visible');
            } else {
                $backToTop.removeClass('opacity-100 visible').addClass('opacity-0 invisible');
            }
        });
        
        // Ação do clique
        $backToTop.on('click', function() {
            $('html, body').animate({
                scrollTop: 0
            }, 600);
        });
    }

    /**
     * Formulário Newsletter
     */
    function initNewsletterForm() {
        $('.newsletter-form').on('submit', function(e) {
            e.preventDefault();
            
            const $form = $(this);
            const $email = $form.find('input[name="newsletter_email"]');
            const $button = $form.find('button[type="submit"]');
            const email = $email.val();
            
            // Validação básica
            if (!isValidEmail(email)) {
                showNotification('Por favor, insira um email válido.', 'error');
                return;
            }
            
            // Simular envio (substituir por integração real)
            $button.prop('disabled', true).text('Enviando...');
            
            setTimeout(function() {
                showNotification('Obrigado! Você foi inscrito na nossa newsletter.', 'success');
                $form[0].reset();
                $button.prop('disabled', false).text('Inscrever-se');
            }, 2000);
        });
    }

    /**
     * Formulário de Busca
     */
    function initSearchForm() {
        $('.search-form input[type="search"]').on('keyup', function() {
            const query = $(this).val();
            
            if (query.length >= 3) {
                // Implementar busca instantânea aqui se necessário
                console.log('Buscando por:', query);
            }
        });
    }

    /**
     * Contador de Visualizações de Posts
     */
    function initPostViews() {
        if ($('body').hasClass('single-post')) {
            const postId = $('article').attr('id').replace('post-', '');
            
            $.ajax({
                url: adagen_ajax.ajax_url,
                type: 'POST',
                data: {
                    action: 'adagen_update_post_views',
                    post_id: postId,
                    nonce: adagen_ajax.nonce
                }
            });
        }
    }

    /**
     * Funções Utilitárias
     */
    function isValidEmail(email) {
        const regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return regex.test(email);
    }

    function showNotification(message, type = 'info') {
        const bgColor = type === 'success' ? 'bg-green-500' : 
                       type === 'error' ? 'bg-red-500' : 'bg-blue-500';
        
        const $notification = $(`
            <div class="fixed top-4 right-4 ${bgColor} text-white px-6 py-3 rounded-lg shadow-lg z-50 transform translate-x-full transition-transform duration-300">
                ${message}
            </div>
        `);
        
        $('body').append($notification);
        
        setTimeout(() => {
            $notification.removeClass('translate-x-full');
        }, 100);
        
        setTimeout(() => {
            $notification.addClass('translate-x-full');
            setTimeout(() => {
                $notification.remove();
            }, 300);
        }, 3000);
    }

})(jQuery);

/**
 * Funções Vanilla JavaScript para performance
 */

// Lazy Loading de Imagens
document.addEventListener('DOMContentLoaded', function() {
    if ('IntersectionObserver' in window) {
        const imageObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const img = entry.target;
                    img.src = img.dataset.src;
                    img.classList.remove('lazy');
                    imageObserver.unobserve(img);
                }
            });
        });

        document.querySelectorAll('img[data-src]').forEach(img => {
            imageObserver.observe(img);
        });
    }
});

// Performance: Defer non-critical CSS
function loadCSS(href) {
    const link = document.createElement('link');
    link.rel = 'stylesheet';
    link.href = href;
    document.head.appendChild(link);
}

// Detectar suporte a WebP
function supportsWebP() {
    return new Promise(resolve => {
        const webP = new Image();
        webP.onload = webP.onerror = () => {
            resolve(webP.height === 2);
        };
        webP.src = 'data:image/webp;base64,UklGRjoAAABXRUJQVlA4IC4AAACyAgCdASoCAAIALmk0mk0iIiIiIgBoSygABc6WWgAA/veff/0PP8bA//LwYAAA';
    });
}

// Aplicar WebP se suportado
supportsWebP().then(supported => {
    if (supported) {
        document.documentElement.classList.add('webp');
    }
});