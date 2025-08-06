<?php
/**
 * Funções do tema Adagen Sindicato
 */

// Segurança - evita acesso direto
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Configuração do tema
 */
function adagen_theme_setup() {
    // Suporte a funcionalidades do WordPress
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
    ));
    add_theme_support('customize-selective-refresh-widgets');
    
    // Suporte a logo customizado
    add_theme_support('custom-logo', array(
        'height'      => 100,
        'width'       => 300,
        'flex-height' => true,
        'flex-width'  => true,
    ));
    
    // Registrar menus
    register_nav_menus(array(
        'primary' => 'Menu Principal',
        'footer'  => 'Menu do Rodapé',
    ));
    
    // Tamanhos de imagens personalizados
    add_image_size('hero-banner', 1920, 800, true);
    add_image_size('news-card', 400, 250, true);
    add_image_size('news-featured', 800, 400, true);
}
add_action('after_setup_theme', 'adagen_theme_setup');

/**
 * Enfileirar scripts e estilos
 */
function adagen_scripts() {
    // CSS do tema
    wp_enqueue_style('adagen-style', get_template_directory_uri() . '/dist/style.css', array(), '1.0');
    
    // CSS adicional se necessário
    // wp_enqueue_style('adagen-additional', get_template_directory_uri() . '/assets/css/additional.css', array('adagen-style'), '1.0');
    
    // JavaScript do tema
    wp_enqueue_script('adagen-script', get_template_directory_uri() . '/assets/js/main.js', array('jquery'), '1.0', true);
    
    // Localizar script para AJAX
    wp_localize_script('adagen-script', 'adagen_ajax', array(
        'ajax_url' => admin_url('admin-ajax.php'),
        'nonce'    => wp_create_nonce('adagen_nonce'),
    ));
}
add_action('wp_enqueue_scripts', 'adagen_scripts');

/**
 * Registrar áreas de widgets
 */
function adagen_widgets_init() {
    register_sidebar(array(
        'name'          => 'Sidebar Principal',
        'id'            => 'sidebar-1',
        'description'   => 'Adicione widgets aqui.',
        'before_widget' => '<section id="%1$s" class="widget bg-white p-6 rounded-lg shadow-md mb-6 %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h3 class="widget-title text-xl font-bold text-gray-800 mb-4">',
        'after_title'   => '</h3>',
    ));
    
    register_sidebar(array(
        'name'          => 'Rodapé - Coluna 1',
        'id'            => 'footer-1',
        'description'   => 'Primeira coluna do rodapé',
        'before_widget' => '<div class="widget %2$s" id="%1$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4 class="text-lg font-semibold text-white mb-4">',
        'after_title'   => '</h4>',
    ));
    
    register_sidebar(array(
        'name'          => 'Rodapé - Coluna 2',
        'id'            => 'footer-2',
        'description'   => 'Segunda coluna do rodapé',
        'before_widget' => '<div class="widget %2$s" id="%1$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4 class="text-lg font-semibold text-white mb-4">',
        'after_title'   => '</h4>',
    ));
    
    register_sidebar(array(
        'name'          => 'Rodapé - Coluna 3',
        'id'            => 'footer-3',
        'description'   => 'Terceira coluna do rodapé',
        'before_widget' => '<div class="widget %2$s" id="%1$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4 class="text-lg font-semibold text-white mb-4">',
        'after_title'   => '</h4>',
    ));
}
add_action('widgets_init', 'adagen_widgets_init');

/**
 * Customizar excerpt
 */
function adagen_excerpt_length($length) {
    return 25;
}
add_filter('excerpt_length', 'adagen_excerpt_length', 999);

function adagen_excerpt_more($more) {
    return '...';
}
add_filter('excerpt_more', 'adagen_excerpt_more');

/**
 * Adicionar campos customizados para opções do tema
 */
function adagen_customize_register($wp_customize) {
    // Seção de informações de contato
    $wp_customize->add_section('adagen_contact_info', array(
        'title'    => 'Informações de Contato',
        'priority' => 120,
    ));
    
    // Telefone
    $wp_customize->add_setting('adagen_phone');
    $wp_customize->add_control('adagen_phone', array(
        'label'   => 'Telefone',
        'section' => 'adagen_contact_info',
        'type'    => 'text',
    ));
    
    // Email
    $wp_customize->add_setting('adagen_email');
    $wp_customize->add_control('adagen_email', array(
        'label'   => 'Email',
        'section' => 'adagen_contact_info',
        'type'    => 'email',
    ));
    
    // Endereço
    $wp_customize->add_setting('adagen_address');
    $wp_customize->add_control('adagen_address', array(
        'label'   => 'Endereço',
        'section' => 'adagen_contact_info',
        'type'    => 'textarea',
    ));
    
    // Horário de funcionamento
    $wp_customize->add_setting('adagen_hours');
    $wp_customize->add_control('adagen_hours', array(
        'label'   => 'Horário de Funcionamento',
        'section' => 'adagen_contact_info',
        'type'    => 'text',
    ));
    
    // URL da área do associado
    $wp_customize->add_setting('adagen_member_portal_url');
    $wp_customize->add_control('adagen_member_portal_url', array(
        'label'   => 'URL da Área do Associado',
        'section' => 'adagen_contact_info',
        'type'    => 'url',
    ));
    
    // URL da página de contato
    $wp_customize->add_setting('adagen_contact_url');
    $wp_customize->add_control('adagen_contact_url', array(
        'label'   => 'URL da Página de Contato',
        'section' => 'adagen_contact_info',
        'type'    => 'url',
    ));
    
    // Redes sociais
    $social_networks = array('facebook', 'instagram', 'linkedin', 'youtube');
    
    foreach ($social_networks as $network) {
        $wp_customize->add_setting('adagen_' . $network);
        $wp_customize->add_control('adagen_' . $network, array(
            'label'   => ucfirst($network),
            'section' => 'adagen_contact_info',
            'type'    => 'url',
        ));
    }
}
add_action('customize_register', 'adagen_customize_register');

/**
 * Incluir arquivos adicionais
 */
require get_template_directory() . '/inc/custom-walker.php';

/**
 * Função para exibir breadcrumbs
 */
function adagen_breadcrumbs() {
    if (is_home() || is_front_page()) return;
    
    echo '<nav class="breadcrumbs py-4 text-sm text-gray-600">';
    echo '<div class="container mx-auto px-4">';
    echo '<a href="' . home_url() . '" class="hover:text-blue-600">Início</a>';
    
    if (is_category() || is_single()) {
        echo ' <span class="mx-2">/</span> ';
        the_category(' <span class="mx-2">/</span> ');
        if (is_single()) {
            echo ' <span class="mx-2">/</span> ';
            echo '<span class="text-gray-800">' . get_the_title() . '</span>';
        }
    } elseif (is_page()) {
        echo ' <span class="mx-2">/</span> ';
        echo '<span class="text-gray-800">' . get_the_title() . '</span>';
    }
    
    echo '</div>';
    echo '</nav>';
}
?>