<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="profile" href="https://gmpg.org/xfn/11">
    <?php wp_head(); ?>
</head>

<body <?php body_class('antialiased'); ?>>
<?php wp_body_open(); ?>

<div id="page" class="site min-h-screen flex flex-col">
    
    <!-- Header Figma Style -->
   <header class="absolute top-0 left-0 w-full z-50 mt-2 md:mt-12">
  <div class="flex justify-center items-center w-full pt-4 pb-2 px-2">
    <div class="flex items-center w-full max-w-7xl mx-auto px-6 py-3 bg-transparent border border-white rounded-full backdrop-blur-lg">
      <!-- Logo -->
      <a href="/">
        <div class="flex items-center flex-shrink-0 mr-6">
            <img src="/wp-content/themes/sindicil-adagen/assets/images/logo-sindicil.png" alt="SINDICIL" class="w-16 h-16 object-contain" />
        </div>
      </a>
      <!-- Desktop Menu -->
      <nav class="hidden lg:flex flex-1 justify-center">
        <ul class="flex space-x-8 xl:space-x-10 text-base font-semibold items-center">
            <li>
                <a href="/" class="<?php if (is_front_page()) { echo 'text-sindicil-red font-bold'; } else { echo 'text-white hover:text-red-500'; } ?> transition whitespace-nowrap">Home</a>
            </li>
            <li>
                <a href="/sobre" class="<?php if (is_page('sobre')) { echo 'text-sindicil-red font-bold'; } else { echo 'text-white hover:text-red-500'; } ?> transition whitespace-nowrap">Sobre</a>
            </li>
            <li>
                <a href="/servicos" class="<?php if (is_page('servicos')) { echo 'text-sindicil-red font-bold'; } else { echo 'text-white hover:text-red-500'; } ?> transition whitespace-nowrap">Serviços</a>
            </li>
            <li>
                <a href="/noticias" class="<?php if (is_home() || is_archive() || is_singular('post')) { echo 'text-sindicil-red font-bold'; } else { echo 'text-white hover:text-red-500'; } ?> transition whitespace-nowrap">Notícias</a>
            </li>
            <li>
                <a href="/convencoes" class="<?php if (is_page('convencoes')) { echo 'text-sindicil-red font-bold'; } else { echo 'text-white hover:text-red-500'; } ?> transition whitespace-nowrap">Convenções</a>
            </li>
            <li>
                <a href="/juridico" class="<?php if (is_page('juridico')) { echo 'text-sindicil-red font-bold'; } else { echo 'text-white hover:text-red-500'; } ?> transition whitespace-nowrap">Jurídico</a>
            </li>
            <li>
                <a href="/contato" class="<?php if (is_page('contato')) { echo 'text-sindicil-red font-bold'; } else { echo 'text-white hover:text-red-500'; } ?> transition whitespace-nowrap focus:outline-none focus:ring-0 active:outline-none active:ring-0">Contato</a>
            </li>
            <li>
                <a href="/associe-se" class="<?php if (is_page('associe-se')) { echo 'text-sindicil-red font-bold'; } else { echo 'text-white hover:text-red-500'; } ?> transition whitespace-nowrap">Associe-se</a>
            </li>
        </ul>
      </nav>
      <!-- CTA Button -->
      <div class="hidden lg:flex items-center flex-shrink-0 ml-6">
        <a href="https://sweb.diretasistemas.com.br/prosindweb/index.php?sind=1906" target="_blank" class="bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-8 rounded-full transition-all text-base whitespace-nowrap">
          Emissão das Guias
        </a>
      </div>
      <!-- Mobile Burger -->
      <button class="lg:hidden ml-auto text-white" id="mobile-menu-toggle" aria-label="Abrir menu">
        <svg class="w-10 h-10" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" d="M4 8h16M4 16h16"/>
        </svg>
      </button>
    </div>
  </div>
  <!-- Mobile Menu Overlay -->
  <div id="mobile-menu" class="fixed inset-0 z-50 hidden lg:hidden flex items-center justify-center transition backdrop-blur-xl bg-black/70">
    <div class="relative w-full max-w-xs mx-auto bg-white/10 rounded-2xl shadow-xl p-8 flex flex-col items-center animate-fade-in">
      <button class="absolute top-4 right-4 text-white bg-black/40 hover:bg-black/70 rounded-full p-2 transition" id="menu-close" aria-label="Fechar menu">
        <svg class="w-9 h-9" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
        </svg>
      </button>
      <ul class="flex flex-col w-full space-y-4 text-xl font-semibold mt-8 mb-6">
        <li><a href="/" class="block rounded-lg px-4 py-3 text-center transition text-gray-100 hover:bg-white/20 hover:text-sindicil-red <?php if (is_front_page()) { echo 'text-sindicil-red bg-white/20'; } ?>">Home</a></li>
        <li><a href="/sobre" class="block rounded-lg px-4 py-3 text-center transition text-gray-100 hover:bg-white/20 hover:text-sindicil-red <?php if (is_page('sobre')) { echo 'text-sindicil-red bg-white/20'; } ?>">Sobre</a></li>
        <li><a href="/servicos" class="block rounded-lg px-4 py-3 text-center transition text-gray-100 hover:bg-white/20 hover:text-sindicil-red <?php if (is_page('servicos')) { echo 'text-sindicil-red bg-white/20'; } ?>">Serviços</a></li>
        <li><a href="/noticias" class="block rounded-lg px-4 py-3 text-center transition text-gray-100 hover:bg-white/20 hover:text-sindicil-red <?php if (is_home() || is_archive() || is_singular('post')) { echo 'text-sindicil-red bg-white/20'; } ?>">Notícias</a></li>
        <li><a href="/convencoes" class="block rounded-lg px-4 py-3 text-center transition text-gray-100 hover:bg-white/20 hover:text-sindicil-red <?php if (is_page('convencoes')) { echo 'text-sindicil-red bg-white/20'; } ?>">Convenções</a></li>
        <li><a href="/juridico" class="block rounded-lg px-4 py-3 text-center transition text-gray-100 hover:bg-white/20 hover:text-sindicil-red <?php if (is_page('juridico')) { echo 'text-sindicil-red bg-white/20'; } ?>">Jurídico</a></li>
        <li><a href="/contato" class="block rounded-lg px-4 py-3 text-center transition text-gray-100 hover:bg-white/20 hover:text-sindicil-red <?php if (is_page('contato')) { echo 'text-sindicil-red bg-white/20'; } ?>">Contato</a></li>
        <li><a href="/associe-se" class="block rounded-lg px-4 py-3 text-center transition text-gray-100 hover:bg-white/20 hover:text-sindicil-red <?php if (is_page('associe-se')) { echo 'text-sindicil-red bg-white/20'; } ?>">Associe-se</a></li>
      </ul>
      <a href="#" class="block w-full bg-red-600 hover:bg-red-700 text-white font-bold py-4 rounded-full text-lg text-center transition-all shadow-lg">
        Emissão das Guias
      </a>
    </div>
  </div>
</header>

    <!-- Main Content Start -->
    <main id="primary" class="site-main flex-grow">