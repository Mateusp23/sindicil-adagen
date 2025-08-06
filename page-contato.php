<?php
/* Template Name: Contato */
get_header(); ?>

<!-- Hero Section -->
<?php
get_template_part('template-parts/heroPageInside', null, [
  'bg' => get_template_directory_uri() . '/assets/images/bg-hero-contato.jpg',
  'titulo'    => 'Contato',
  'texto'     => '', // Deixe vazio para não mostrar texto
  'btn1_text' => 'ENTRE EM CONTATO',
  'btn1_link' => '#contato',
  'btn2_text' => 'SOBRE NÓS',
  'btn2_link' => '/sobre',
]);
?>

<!-- Seção de Contato -->
<section class="w-full py-24 bg-white">
  <div class="max-w-6xl mx-auto px-4">
    <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-2">Entre em contato conosco.</h2>
    <p class="text-lg text-gray-500 mb-12 max-w-2xl">Nossa equipe estará preparada para tirar todas suas dúvidas e lhe atender da melhor forma.</p>

    <!-- Localização + Contato -->
    <div class="flex flex-col md:flex-row items-start gap-8 mb-8">
      <!-- Coluna esquerda: título -->
      <div class="flex-1">
        <span class="block text-red-600 font-semibold mb-1 text-base">Localização</span>
        <h3 class="text-3xl font-bold text-gray-900 mb-3">Sindicil - Sindicato Trabalhadores</h3>
      </div>
      <!-- Coluna direita: endereço e telefone -->
      <div class="flex-1 flex flex-col gap-6">
        <div class="flex items-center gap-4">
          <span class="inline-flex items-center justify-center w-12 h-12 rounded-xl bg-red-600">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/locale.svg" alt="Localização" class="w-6 h-6" />
          </span>
          <span class="text-lg md:text-xl font-semibold text-gray-900">Rua Coronel Pacheco 873, Torres, RS, 95560-000</span>
        </div>
        <div class="flex items-center gap-4">
          <span class="inline-flex items-center justify-center w-12 h-12 rounded-xl bg-red-600">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/wpp-icon.svg" alt="WhatsApp" class="w-6 h-6" />
          </span>
          <a href="tel:+555136261228" class="text-lg md:text-xl font-semibold text-gray-900 underline">(51) 3626-1228</a>
        </div>
      </div>
    </div>


    <!-- Google Maps -->
    <div class="w-full h-[370px] rounded-lg overflow-hidden shadow-sm">
      <iframe
        class="w-full h-full border-0"
        style="min-height:370px"
        loading="lazy"
        allowfullscreen
        referrerpolicy="no-referrer-when-downgrade"
        src="https://www.google.com/maps?q=Rua+Coronel+Pacheco+873,+Torres,+RS,+95560-000&output=embed">
      </iframe>
    </div>
  </div>
</section>

<?php get_footer(); ?>