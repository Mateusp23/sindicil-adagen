<?php
/* Template Name: Juridico */
get_header(); ?>

<!-- Hero Section -->
<?php
get_template_part('template-parts/heroPageInside', null, [
  'bg' => get_template_directory_uri() . '/assets/images/bg-hero-juridico.jpg',
  'titulo'    => 'Jurídico',
  'texto'     => '',
  'btn1_text' => 'ENTRE EM CONTATO',
  'btn1_link' => '/contato',
  'btn2_text' => 'SOBRE NÓS',
  'btn2_link' => '/sobre',
]);
?>

<!-- conheça seus direitos ... -->
<section class="w-full py-24 bg-white">
  <div class="max-w-6xl mx-auto px-4">
    <h2 class="text-4xl md:text-5xl font-semibold text-gray-900 mb-8 leading-tight">Conheça seus direitos, entre em<br class='hidden md:block'> contato conosco pelo Whatsapp.</h2>
    <p class="text-xl text-gray-400 mb-10 max-w-2xl">Nossa equipe estará preparada para tirar todas suas duvidas e lhe atender da melhor forma.</p>
    <a href="https://wa.me/555136261228" target="_blank" class="focus:outline-none focus:ring-0 active:outline-none active:ring-0">
      <div class="flex items-center gap-4">
        <!-- Ícone WhatsApp -->
        <span class="inline-flex items-center justify-center w-14 h-14 rounded-xl bg-red-600">
          <img src="<?php echo get_template_directory_uri(); ?>/assets/images/wpp-icon.svg" alt="WhatsApp" class="w-8 h-8" />
        </span>
        <p class="text-xl md:text-xl font-bold text-gray-900 underline"> (51) 3626-1228</p>
      </div>
    </a>
  </div>
</section>

<?php get_footer(); ?>