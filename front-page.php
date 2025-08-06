<?php
/**
 * Template da página inicial
 */

get_header(); ?>

<!-- Hero Section -->
<?php
get_template_part('template-parts/hero', null, [
    'bg' => get_template_directory_uri() . '/assets/images/bg-hero-home.jpg',
    'titulo'    => 'Atuando para valorizar o <br> trabalhador',
    'texto'     => 'O SINDICIL – Sindicato dos Trabalhadores nas Indústrias da Construção e do Mobiliário de Torres/RS começou a atuar no ano de 1994, após um grupo de trabalhadores buscar melhorias nas condições de trabalho das classes que integram as indústrias da construção civil, madeira e serraria, moveleira, pedreiras, marmorarias, olarias, entre outras que são representadas por esta entidade sindical.',
    'btn1_text' => 'ENTRE EM CONTATO',
    'btn1_link' => '/contato',
    'btn2_text' => 'SOBRE NÓS',
    'btn2_link' => '/sobre',
    // NÃO envie 'centered' na home!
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
            <a href="/sobre"
               class="inline-block text-base font-semibold text-gray-900 px-6 py-3 border-2 border-neutral-200 rounded-full bg-white hover:bg-neutral-100 transition-all shadow-none">
                SAIBA MAIS SOBRE NÓS
            </a>
        </div>
    </div>
</section>

<!-- Conheça Nossos Serviços -->
<section id="servicos" class="py-20 bg-white">
  <div class="container mx-auto px-4 flex flex-col lg:flex-row items-center justify-between">
    <!-- Texto à esquerda -->
    <div class="w-full lg:w-1/2 mb-16 lg:mb-0">
      <span class="block text-sindicil-red font-semibold mb-3 text-lg">Venha com a gente!</span>
      <h2 class="text-4xl md:text-5xl font-extrabold text-neutral-900 mb-6 leading-tight">
        Conheça nossos serviços
      </h2>
      <p class="text-lg text-neutral-700 mb-10 max-w-xl">
        O SINDICIL, sindicato dos trabalhadores da construção e do mobiliário de Torres/RS, oferece serviços aos trabalhadores, atuando na defesa de seus direitos, na melhoria das condições de trabalho e nas negociações salariais e de benefícios.
      </p>
      <a href="/servicos"
        class="inline-block bg-sindicil-red hover:bg-red-700 text-white font-bold text-base px-8 py-4 rounded-full transition-all shadow-lg">
        CONHECER OS SERVIÇOS
      </a>
    </div>

    <div class="w-full lg:w-1/2 flex justify-center relative min-h-[380px] lg:min-h-[420px]">
        <div class="relative w-[410px] h-[410px]">
            <!-- Linha de cima: 2 fotos -->
            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/services.jpg"
                alt="Serviço 1"
                class="absolute left-0 top-0 w-[145px] h-[150px] rounded-lg object-cover shadow-lg" />
            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/services2.jpg"
                alt="Serviço 2"
                class="absolute right-0 top-0 w-[110px] h-[170px] rounded-lg object-cover shadow-lg" />

            <!-- Linha de baixo: 3 fotos -->
             <img src="<?php echo get_template_directory_uri(); ?>/assets/images/services5.jpg"
                alt="Serviço 5"
                class="absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 w-[140px] h-[140px] rounded-lg object-cover shadow-lg z-10" />
            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/services3.jpg"
                alt="Serviço 3"
                class="absolute left-0 bottom-0 w-[145px] h-[135px] rounded-lg object-cover shadow-lg" />
            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/services4.jpg"
                alt="Serviço 4"
                class="absolute right-0 bottom-0 w-[135px] h-[115px] rounded-lg object-cover shadow-lg" />
            
        </div>
    </div>

  </div>
</section>


<!-- Últimas Notícias -->
<?php 
    get_template_part('template-parts/ultimas-noticias', null, [
        'titulo' => 'Últimas notícias',
        'subtitulo' => 'Confira as novidades e informações mais recentes.',
        'posts_per_page' => 2 // ou qualquer número desejado
    ]);
?>

<!-- div cinza -->
<section id="contato" class="py-10 bg-sindicil-gray text-white">
</section>

<?php get_footer(); ?>