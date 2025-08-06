<?php
/* Template Name: Convenções */
get_header(); ?>

<!-- Hero Section -->
<?php
get_template_part('template-parts/heroPageInside', null, [
  'bg' => get_template_directory_uri() . '/assets/images/bg-hero-convencoes.jpg',
  'titulo'    => 'Convenções',
  'texto'     => '',
  'btn1_text' => 'ENTRE EM CONTATO',
  'btn1_link' => '/contato',
  'btn2_text' => 'SOBRE NÓS',
  'btn2_link' => '/sobre',
]);
?>

<div class="container mx-auto px-4 py-16">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        <?php
        // Query do CPT 'convencao'
        $convencoes = new WP_Query([
            'post_type' => 'convencao',
            'posts_per_page' => -1,
            'orderby' => 'menu_order title',
            'order' => 'ASC'
        ]);
        if ($convencoes->have_posts()) :
            while ($convencoes->have_posts()) : $convencoes->the_post(); ?>
                <div class="bg-white rounded-2xl overflow-hidden shadow-md hover:shadow-lg transition">
                    <a href="<?php the_permalink(); ?>" class="block group">
                        <?php if (has_post_thumbnail()) : ?>
                            <div class="h-56 w-full overflow-hidden">
                                <?php the_post_thumbnail('large', ['class' => 'w-full h-full object-cover group-hover:scale-105 transition']); ?>
                            </div>
                        <?php endif; ?>
                        <div class="p-6">
                            <h2 class="text-xl font-bold mb-1 text-gray-900"><?php the_title(); ?></h2>
                            <span class="text-sindicil-red font-semibold inline-flex items-center gap-1 mt-2">
                                Ver Convenções
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"></path>
                                </svg>
                            </span>
                        </div>
                    </a>
                </div>
            <?php endwhile;
            wp_reset_postdata();
        else: ?>
            <div class="col-span-2 text-center text-gray-500">Nenhuma convenção encontrada.</div>
        <?php endif; ?>
    </div>
</div>

<?php get_footer(); ?>
