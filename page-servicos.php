<?php
/* Template Name: Servicos */
get_header(); ?>

<!-- Hero Section -->
<?php
get_template_part('template-parts/heroPageInside', null, [
    'bg' => get_template_directory_uri() . '/assets/images/bg-hero-home.jpg',
    'titulo'    => 'Serviços',
    'texto'     => '', // Deixe vazio para não mostrar texto
    'btn1_text' => 'ENTRE EM CONTATO',
    'btn1_link' => '/contato',
    'btn2_text' => 'NOSSOS SERVIÇOS',
    'btn2_link' => '#servicos',
]);
?>

<!-- Conheça mais sobre nossos serviços -->
<section id="servicos" class="w-full py-24 bg-white">
  <div class="max-w-6xl mx-auto px-4">
    <!-- Título e texto -->
    <div class="mb-12">
      <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-6">Conheça mais sobre nossos serviços</h2>
      <p class="text-lg text-gray-600 max-w-6xl">O SINDICIL – Sindicato dos Trabalhadores nas Indústrias da Construção e do Mobiliário de Torres/RS oferece diversos serviços de atendimento aos trabalhadores, buscando melhorias nas condições de trabalho, proteção dos direitos coletivos e individuais, lutar nos momentos de negociações de salário e benefícios, representando, sempre, o interesse do trabalhador.</p>
    </div>

    <!-- Flex principal: lista + imagem -->
    <div class="flex flex-col lg:flex-row items-stretch gap-0 lg:gap-16">
      <!-- Lista de serviços -->
      <div class="flex-1 flex flex-col justify-center space-y-8">
        
        <!-- Serviço 1 -->
        <div class="flex items-start gap-2">
          <span class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-gray-100 mt-1">
            <!-- Ícone cadeado -->
            <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <rect x="5" y="11" width="14" height="8" rx="2"/>
              <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
            </svg>
          </span>
          <div>
            <h3 class="text-lg font-bold text-gray-900 mb-1">Representação dos Trabalhadores</h3>
            <p class="text-gray-600 mb-2">O SINDICIL organiza, representa e dirige a luta dos trabalhadores da construção civil, mobiliário e indústrias correlatas, buscando melhorias nas condições de trabalho e valorização da categoria.</p>
            <a href="https://wa.me/555136261228" class="text-sindicil-red font-bold flex items-center gap-1 hover:underline">Entre em Contato <span class="ml-1"><svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg></span></a>
          </div>
        </div>

        <!-- Serviço 2 -->
        <div class="flex items-start gap-4">
          <span class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-gray-100 mt-1">
            <!-- Ícone cifrão -->
            <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <circle cx="12" cy="12" r="10"/>
              <path d="M12 8v8M8 12h8"/>
            </svg>
          </span>
          <div>
            <h3 class="text-lg font-bold text-gray-900 mb-1">Defesa dos Direitos Coletivos e Individuais</h3>
            <p class="text-gray-600 mb-2">A entidade atua na proteção dos interesses dos trabalhadores, garantindo o cumprimento dos direitos sociais, individuais e coletivos por meio da fiscalização e da negociação de convenções e acordos coletivos.</p>
            <a href="https://wa.me/555136261228" class="text-sindicil-red font-bold flex items-center gap-1 hover:underline">Entre em Contato <span class="ml-1"><svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg></span></a>
          </div>
        </div>

        <!-- Serviço 3 -->
        <div class="flex items-start gap-4">
          <span class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-gray-100 mt-1">
            <!-- Ícone calendário -->
            <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <rect x="3" y="4" width="18" height="18" rx="2"/>
              <path d="M16 2v4M8 2v4M3 10h18"/>
            </svg>
          </span>
          <div>
            <h3 class="text-lg font-bold text-gray-900 mb-1">Orientação e Apoio Sindical</h3>
            <p class="text-gray-600 mb-2">O sindicato orienta os trabalhadores sobre a importância do movimento sindical e oferece apoio para garantir benefícios e direitos conquistados historicamente para a categoria.</p>
            <a href="https://wa.me/555136261228" class="text-sindicil-red font-bold flex items-center gap-1 hover:underline">Entre em Contato <span class="ml-1"><svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg></span></a>
          </div>
        </div>
      </div>

      <!-- Imagem -->
      <div class="flex-1 flex items-center justify-center mt-12 lg:mt-0">
        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/servicos.png" alt="Serviços" class="w-full max-w-lg object-cover shadow-soft" />
      </div>
    </div>
  </div>
</section>

<!-- FAQ -->
<section class="w-full bg-[#F7F8FA] py-24">
  <div class="max-w-4xl mx-auto px-4">
    <h2 class="text-3xl md:text-4xl font-bold text-center text-gray-900 mb-4">Perguntas frequentes</h2>
    <p class="text-lg text-gray-500 text-center mb-12">Lorem ipsum sapien ultricies gravida tellus massa.</p>
    <div id="faq-list" class="space-y-2">
      <!-- FAQ Item 1 (aberto) -->
      <div class="bg-white rounded-lg">
        <button type="button" class="w-full flex justify-between items-center px-6 py-5 focus:outline-none faq-toggle" aria-expanded="true">
          <span class="text-base md:text-lg font-semibold text-gray-900 text-left">Lorem ipsum dolor sit amet consectetur.</span>
          <span class="ml-4">
            <svg class="w-6 h-6 text-gray-400 faq-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
          </span>
        </button>
        <div class="faq-content px-6 pb-5 text-gray-500 text-base block">
          Lorem ipsum dolor sit amet consectetur. Auctor tristique at in enim mauris magnis blandit. Tristique at imperdiet aliquet augue ac. Mi facilisi eget tempor accumsan. Facilisis elementum at vitae sed.
        </div>
      </div>
      <!-- FAQ Item 2 -->
      <div class="bg-white rounded-lg">
        <button type="button" class="w-full flex justify-between items-center px-6 py-5 focus:outline-none faq-toggle" aria-expanded="false">
          <span class="text-base md:text-lg font-semibold text-gray-900 text-left">Lorem ipsum dolor sit amet consectetur.</span>
          <span class="ml-4">
            <svg class="w-6 h-6 text-gray-400 faq-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m7-7H5"/></svg>
          </span>
        </button>
        <div class="faq-content px-6 pb-5 text-gray-500 text-base hidden">
          Lorem ipsum dolor sit amet consectetur. Auctor tristique at in enim mauris magnis blandit. Tristique at imperdiet aliquet augue ac. Mi facilisi eget tempor accumsan. Facilisis elementum at vitae sed.
        </div>
      </div>
      <!-- FAQ Item 3 -->
      <div class="bg-white rounded-lg">
        <button type="button" class="w-full flex justify-between items-center px-6 py-5 focus:outline-none faq-toggle" aria-expanded="false">
          <span class="text-base md:text-lg font-semibold text-gray-900 text-left">Lorem ipsum dolor sit amet consectetur.</span>
          <span class="ml-4">
            <svg class="w-6 h-6 text-gray-400 faq-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m7-7H5"/></svg>
          </span>
        </button>
        <div class="faq-content px-6 pb-5 text-gray-500 text-base hidden">
          Lorem ipsum dolor sit amet consectetur. Auctor tristique at in enim mauris magnis blandit. Tristique at imperdiet aliquet augue ac. Mi facilisi eget tempor accumsan. Facilisis elementum at vitae sed.
        </div>
      </div>
      <!-- FAQ Item 4 -->
      <div class="bg-white rounded-lg">
        <button type="button" class="w-full flex justify-between items-center px-6 py-5 focus:outline-none faq-toggle" aria-expanded="false">
          <span class="text-base md:text-lg font-semibold text-gray-900 text-left">Lorem ipsum dolor sit amet consectetur.</span>
          <span class="ml-4">
            <svg class="w-6 h-6 text-gray-400 faq-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m7-7H5"/></svg>
          </span>
        </button>
        <div class="faq-content px-6 pb-5 text-gray-500 text-base hidden">
          Lorem ipsum dolor sit amet consectetur. Auctor tristique at in enim mauris magnis blandit. Tristique at imperdiet aliquet augue ac. Mi facilisi eget tempor accumsan. Facilisis elementum at vitae sed.
        </div>
      </div>
      <!-- FAQ Item 5 -->
      <div class="bg-white rounded-lg">
        <button type="button" class="w-full flex justify-between items-center px-6 py-5 focus:outline-none faq-toggle" aria-expanded="false">
          <span class="text-base md:text-lg font-semibold text-gray-900 text-left">Lorem ipsum dolor sit amet consectetur.</span>
          <span class="ml-4">
            <svg class="w-6 h-6 text-gray-400 faq-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m7-7H5"/></svg>
          </span>
        </button>
        <div class="faq-content px-6 pb-5 text-gray-500 text-base hidden">
          Lorem ipsum dolor sit amet consectetur. Auctor tristique at in enim mauris magnis blandit. Tristique at imperdiet aliquet augue ac. Mi facilisi eget tempor accumsan. Facilisis elementum at vitae sed.
        </div>
      </div>
      <!-- FAQ Item 6 -->
      <div class="bg-white rounded-lg">
        <button type="button" class="w-full flex justify-between items-center px-6 py-5 focus:outline-none faq-toggle" aria-expanded="false">
          <span class="text-base md:text-lg font-semibold text-gray-900 text-left">Lorem ipsum dolor sit amet consectetur.</span>
          <span class="ml-4">
            <svg class="w-6 h-6 text-gray-400 faq-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m7-7H5"/></svg>
          </span>
        </button>
        <div class="faq-content px-6 pb-5 text-gray-500 text-base hidden">
          Lorem ipsum dolor sit amet consectetur. Auctor tristique at in enim mauris magnis blandit. Tristique at imperdiet aliquet augue ac. Mi facilisi eget tempor accumsan. Facilisis elementum at vitae sed.
        </div>
      </div>
    </div>
    <!-- CTA -->
    <div class="bg-white rounded-xl shadow-md mt-16 py-10 px-6 md:px-16 flex flex-col items-center text-center">
      <h3 class="text-lg font-bold text-gray-900 mb-2">Ainda ficou com alguma dúvida?</h3>
      <p class="text-gray-500 mb-6">Entre em contato com nossa equipe e tire todas suas dúvidas</p>
      <a href="/contato" class="bg-red-600 hover:bg-red-700 text-white font-bold py-4 px-10 rounded-full transition-all text-base">ENTRE EM CONTATO</a>
    </div>
  </div>
  <script>
    // FAQ accordion logic
    document.addEventListener('DOMContentLoaded', function() {
      const toggles = document.querySelectorAll('.faq-toggle');
      toggles.forEach((btn, idx) => {
        btn.addEventListener('click', function() {
          const expanded = btn.getAttribute('aria-expanded') === 'true';
          // Fecha todos
          toggles.forEach((b, i) => {
            b.setAttribute('aria-expanded', 'false');
            b.querySelector('.faq-icon').innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m7-7H5"/>';
            b.parentElement.querySelector('.faq-content').classList.add('hidden');
            b.parentElement.querySelector('.faq-content').classList.remove('block');
          });
          // Abre o clicado
          if (!expanded) {
            btn.setAttribute('aria-expanded', 'true');
            btn.querySelector('.faq-icon').innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>';
            btn.parentElement.querySelector('.faq-content').classList.remove('hidden');
            btn.parentElement.querySelector('.faq-content').classList.add('block');
          }
        });
      });
    });
  </script>
</section>

<?php get_footer(); ?>