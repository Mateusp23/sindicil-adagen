<?php
get_header();

// Detecta ordem da query (asc ou desc)
$order = (isset($_GET['order']) && $_GET['order'] === 'asc') ? 'asc' : 'desc';

// Monta nova query, mas mantém outros parâmetros da URL (busca, etc)
$paged = get_query_var('paged') ? get_query_var('paged') : 1;
$query_args = [
    'post_type'      => 'post',
    'posts_per_page' => get_option('posts_per_page'),
    'paged'          => $paged,
    'orderby'        => 'date',
    'order'          => $order,
];
// Mantém a busca, se houver
if (!empty($_GET['s'])) {
    $query_args['s'] = sanitize_text_field($_GET['s']);
}
$wp_query = new WP_Query($query_args);
?>

<!-- Hero Section -->
<?php
get_template_part('template-parts/heroPageInside', null, [
    'bg' => get_template_directory_uri() . '/assets/images/bg-hero-noticias.jpg',
    'titulo'    => 'Notícias',
    'texto'     => '',
    'btn1_text' => 'ENTRE EM CONTATO',
    'btn1_link' => '/contato',
    'btn2_text' => 'SOBRE NÓS',
    'btn2_link' => '/sobre',
]);
?>

<div class="max-w-6xl mx-auto px-4 py-16">

  <!-- Top Controls: Search + Order -->
  <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-6 mb-8">
    <!-- Busca -->
    <form role="search" method="get" action="<?php echo home_url('/'); ?>" class="w-full max-w-xs">
      <div class="relative">
        <input
          type="search"
          name="s"
          value="<?php echo esc_attr(get_search_query()); ?>"
          placeholder="Pesquisar"
          class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500 outline-none transition-colors text-base"
        >
        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
          </svg>
        </span>
      </div>
      <input type="hidden" name="post_type" value="post">
    </form>
    <!-- Botão de Alternância de Ordem -->
    <div class="w-full max-w-xs md:w-auto">
      <?php
        $new_order = ($order === 'desc') ? 'asc' : 'desc';
        $order_label = ($order === 'desc') ? 'Mais Recentes' : 'Mais Antigos';

        // Mantém busca na URL, se houver
        $base_url = get_permalink(get_option('page_for_posts'));
        $args = $_GET;
        $args['order'] = $new_order;
        $button_url = add_query_arg($args, $base_url);
      ?>
      <a href="<?php echo esc_url($button_url); ?>"
        class="w-full flex items-center justify-between px-4 py-3 border border-gray-300 rounded-lg bg-white hover:bg-gray-50 transition-colors"
      >
        <span class="text-gray-700 text-base"><?php echo esc_html($order_label); ?></span>
        <svg class="w-4 h-4 ml-2 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
        </svg>
      </a>
    </div>
  </div>

  <!-- Grid de Posts -->
  <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
    <?php if ($wp_query->have_posts()): while ($wp_query->have_posts()): $wp_query->the_post(); ?>
      <article class="bg-white rounded-2xl border border-gray-200 overflow-hidden shadow-sm transition hover:shadow-md flex flex-col">
        <div class="relative">
          <a href="<?php the_permalink(); ?>">
            <?php if (has_post_thumbnail()): ?>
              <?php the_post_thumbnail('large', ['class' => 'w-full h-52 object-cover']); ?>
            <?php else: ?>
              <div class="w-full h-52 bg-gray-100"></div>
            <?php endif; ?>
            <div class="absolute bottom-0 left-0 w-full flex justify-between items-center px-6 py-3 bg-gradient-to-t from-black/50 to-transparent">
              <span class="text-sm text-white opacity-90">
                <?php echo get_the_date('d M Y'); ?>
              </span>
              <?php $cat = get_the_category(); if ($cat): ?>
                <span class="text-sm text-white font-semibold opacity-90"><?php echo esc_html($cat[0]->name); ?></span>
              <?php endif; ?>
            </div>
          </a>
        </div>
        <div class="p-6 flex-1 flex flex-col">
          <h2 class="text-xl font-bold text-gray-900 mb-2">
            <a href="<?php the_permalink(); ?>" class="hover:text-red-600 transition">
              <?php the_title(); ?>
            </a>
          </h2>
          <p class="text-gray-600 mb-4 text-base flex-1">
            <?php echo get_the_excerpt(); ?>
          </p>
          <a href="<?php the_permalink(); ?>"
             class="inline-flex items-center text-red-600 font-semibold text-sm mt-auto hover:text-red-800 transition">
            Ler mais
            <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
            </svg>
          </a>
        </div>
      </article>
    <?php endwhile; else: ?>
      <div class="col-span-2 text-center py-24">
        <p class="text-xl text-gray-400">Nenhuma notícia encontrada.</p>
      </div>
    <?php endif; ?>
  </div>

  <!-- Paginação -->
  <div class="flex justify-center items-center mt-12">
    <?php
      echo paginate_links([
        'total'   => $wp_query->max_num_pages,
        'mid_size'=> 2,
        'prev_text' => '<span class="flex items-center"><svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>Anterior</span>',
        'next_text' => '<span class="flex items-center">Próxima<svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg></span>',
        'type'      => 'list',
        'add_args'  => ['order' => $order], // Mantém ordem ao navegar
      ]);
      wp_reset_postdata();
    ?>
  </div>
</div>

<?php get_footer(); ?>
