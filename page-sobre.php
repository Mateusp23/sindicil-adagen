<?php
/* Template Name: Sobre */
get_header(); ?>

<!-- Hero Section -->
<?php
get_template_part('template-parts/heroPageInside', null, [
  'bg' => get_template_directory_uri() . '/assets/images/bg-hero-sobre.jpg',
  'titulo'    => 'O Sindicil',
  'texto'     => '', // Deixe vazio para não mostrar texto
  'btn1_text' => 'ENTRE EM CONTATO',
  'btn1_link' => '/contato',
  'btn2_text' => 'NOSSA VISÃO',
  'btn2_link' => '#visao',
]);
?>

<!-- O que é Sindicil -->
<section class="py-20 bg-sindicil-gray">
  <div class="container mx-auto px-4">
    <div class="max-w-3xl mx-auto text-center">
        <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-8">
            O que é o Sindicil
        </h2>
        <p class="text-lg md:text-xl text-neutral-600 mb-4 leading-relaxed">
            Reúne, atualmente, inúmeros trabalhadores e baseia sua atuação em princípios estratégicos bem definidos, visando dar apoio integral e proteger os interesses dos trabalhadores da região.
        </p>
        <p class="text-lg md:text-xl text-neutral-600 mb-12 leading-relaxed">
            Sua base territorial abrange cidades do litoral norte gaúcho, sendo sua sede constituída em Torres.
        </p>
    </div>
  </div>
</section>

<!-- Nossa Visão -->
 <section id="visao" class="w-full py-24 bg-white">
  <!-- Linha 1: Visão -->
  <div class="flex flex-col lg:flex-row items-stretch lg:items-center gap-0 lg:gap-24 max-w-[1920px] mx-auto">
    <!-- Texto Visão -->
    <div class="flex-1 flex flex-col justify-center px-8 lg:px-24 py-12 lg:pr-20">
      <div class="flex flex-col items-start mb-6">
        <span class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-gray-100 mb-3">
          <!-- Ícone Visão (eye) -->
          <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path d="M1.5 12S5.5 5 12 5s10.5 7 10.5 7-4 7-10.5 7S1.5 12 1.5 12z"/>
            <circle cx="12" cy="12" r="3.5"/>
          </svg>
        </span>
        <h2 class="text-2xl md:text-3xl font-bold text-gray-900">Nossa Visão</h2>
      </div>
      <p class="text-gray-700 mb-5 max-w-lg text-left">
        Cumprir os direitos sociais individuais e coletivos e buscar melhorias nas condições de trabalho dos trabalhadores, resulta em benefícios para toda a sociedade. Nenhum trabalhador está sozinho.
      </p>
      <ul class="space-y-2 text-left">
        <li class="flex items-start">
          <span class="inline-flex items-center justify-center w-6 h-6 rounded-full bg-gray-100 mr-3 mt-1">
            <svg class="w-4 h-4 text-[#4B5565]" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
            </svg>
          </span>
          <span class="text-gray-700">Lorem ipsum nunc tincidunt in adipiscing mauris.</span>
        </li>
        <li class="flex items-start">
          <span class="inline-flex items-center justify-center w-6 h-6 rounded-full bg-gray-100 mr-3 mt-1">
            <svg class="w-4 h-4 text-[#4B5565]" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
            </svg>
          </span>
          <span class="text-gray-700">Lorem ipsum nunc tincidunt in mauris.</span>
        </li>
        <li class="flex items-start">
          <span class="inline-flex items-center justify-center w-6 h-6 rounded-full bg-gray-100 mr-3 mt-1">
            <svg class="w-4 h-4 text-[#4B5565]" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
            </svg>
          </span>
          <span class="text-gray-700">Lorem ipsum ipiscing mauris.</span>
        </li>
      </ul>
    </div>
    <!-- Imagem Visão -->
    <div class="flex-1 min-h-[350px]">
      <img src="<?php echo get_template_directory_uri(); ?>/assets/images/visao.png" alt="Visão" class="w-full h-full object-cover object-center rounded-none"/>
    </div>
  </div>

  <!-- Linha 2: Missão -->
  <div class="flex flex-col-reverse lg:flex-row items-stretch max-w-[1920px] mx-auto my-24 lg:gap-24">
    <!-- Imagem Missão -->
    <div class="flex-1 min-h-[350px]">
      <img src="<?php echo get_template_directory_uri(); ?>/assets/images/missao.png" alt="Missão" class="w-full h-full object-cover object-center rounded-none"/>
    </div>
    <!-- Texto Missão -->
    <div class="flex-1 flex flex-col justify-center px-8 lg:px-32 py-16 lg:pl-20">
      <div class="flex flex-col items-start mb-6">
        <span class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-gray-100 mb-3">
          <!-- Ícone Missão (zap/bolt/lightning) -->
          <svg class="w-7 h-7 text-gray-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/>
          </svg>
        </span>
        <h2 class="text-2xl md:text-3xl font-bold text-gray-900 text-left w-full">Nossa Missão</h2>
      </div>
      <p class="text-gray-700 max-w-lg ml-0 text-left leading-relaxed text-base lg:text-lg">
        Organizar, representar, fiscalizar e dirigir a luta dos trabalhadores na busca por melhorias nas condições de trabalho, pautando as ações nos valores e crenças que privilegiam os princípios da liberdade, da democracia, da independência de classe e do fortalecimento da entidade sindical, combatendo toda a forma de opressão.
        <br><br>
        Orientar todos os trabalhadores sobre a importância do movimento sindical no cenário histórico do nosso país e como, atualmente, o trabalho contínuo executado por esta entidade sindical alcança benefícios e garantias para as classes representadas, através da <span class="font-bold">Convenção Coletiva de Trabalho ou Acordos Coletivos de Trabalho.</span>
      </p>
    </div>
  </div>

  <!-- Linha 3: Diretoria -->
  <div class="flex flex-col lg:flex-row items-stretch max-w-[1920px] mx-auto lg:gap-24">
    <!-- Texto Diretoria -->
    <div class="flex-1 flex flex-col justify-center px-8 lg:px-24 py-12 lg:pr-20">
      <div class="flex flex-col items-start mb-4">
        <span class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-gray-100 mb-3">
          <!-- Ícone diretoria (building/office) -->
          <svg class="w-7 h-7 text-gray-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <rect x="3" y="7" width="18" height="13" rx="2"/>
            <path d="M16 3v4M8 3v4M9 21V9h6v12"/>
          </svg>
        </span>
        <h2 class="text-2xl md:text-3xl font-bold text-gray-900">Diretoria</h2>
      </div>
      <p class="text-gray-700 mb-5 max-w-lg text-left">
        Lorem ipsum dolor sit amet consectetur. Fermentum mauris feugiat dolor id pharetra tincidunt cursus bibendum. Aliquet ut amet ut montes sed sed tristique lacus consequat. Nunc pharetra aliquet elit et iaculis venenatis.
      </p>
      <ul class="space-y-2 text-left">
        <li class="flex items-start">
          <span class="inline-flex items-center justify-center w-6 h-6 rounded-full bg-gray-100 mr-3 mt-1">
            <svg class="w-4 h-4 text-[#4B5565]" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
            </svg>
          </span>
          <span class="text-gray-700">Lorem ipsum nunc tincidunt in adipiscing mauris.</span>
        </li>
        <li class="flex items-start">
          <span class="inline-flex items-center justify-center w-6 h-6 rounded-full bg-gray-100 mr-3 mt-1">
            <svg class="w-4 h-4 text-[#4B5565]" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
            </svg>
          </span>
          <span class="text-gray-700">Lorem ipsum nunc tincidunt in mauris.</span>
        </li>
        <li class="flex items-start">
          <span class="inline-flex items-center justify-center w-6 h-6 rounded-full bg-gray-100 mr-3 mt-1">
            <svg class="w-4 h-4 text-[#4B5565]" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
            </svg>
          </span>
          <span class="text-gray-700">Lorem ipsum ipiscing mauris.</span>
        </li>
      </ul>
    </div>
    <!-- Imagem Diretoria -->
    <div class="flex-1 min-h-[350px]">
      <img src="<?php echo get_template_directory_uri(); ?>/assets/images/diretoria.png" alt="Diretoria" class="w-full h-full object-cover object-center rounded-none"/>
    </div>
  </div>
</section>

<!-- Conheça Nossos Serviços -->
<section id="servicos" class="py-20 bg-white">
  <div class="container mx-auto px-4 flex flex-col lg:flex-row items-center justify-between">
      <!-- Texto à esquerda -->
      <div class="w-full lg:w-1/2 mb-12 lg:mb-0">
          <span class="block text-sindicil-red font-semibold mb-2 text-lg">Venha com a gente!</span>
          <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4 leading-tight">
              Conheça nossos serviços
          </h2>
          <p class="text-lg text-neutral-700 mb-8 max-w-xl">
              Lorem ipsum felis nisi sagittis bibendum neque quam ante vulputate volutpat risus.
          </p>
          <a href="#"
              class="inline-block bg-sindicil-red hover:bg-red-700 text-white font-bold text-lg px-8 py-4 rounded-full transition-all">
              CONHECER OS SERVIÇOS
          </a>
      </div>
      
      <!-- Grade de imagens à direita -->
      <div class="w-full lg:w-1/2 flex justify-center">
          <div class="grid grid-cols-2 grid-rows-2 gap-4">
              <img src="/path/to/image1.jpg" alt="Serviço 1" class="rounded-lg object-cover w-36 h-44 shadow-soft">
              <img src="/path/to/image2.jpg" alt="Serviço 2" class="rounded-lg object-cover w-36 h-44 shadow-soft">
              <img src="/path/to/image3.jpg" alt="Serviço 3" class="rounded-lg object-cover w-36 h-44 shadow-soft">
              <img src="/path/to/image4.jpg" alt="Serviço 4" class="rounded-lg object-cover w-36 h-44 shadow-soft">
          </div>
      </div>
  </div>
</section>

<?php get_footer(); ?>
