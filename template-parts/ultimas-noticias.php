<?php
$titulo = $args['titulo'] ?? 'Últimas notícias';
$subtitulo = $args['subtitulo'] ?? 'Confira as novidades e informações mais recentes.';
$posts_per_page = $args['posts_per_page'] ?? 2;
?>
<section class="py-20 bg-white">
    <div class="container mx-auto px-4">
        <!-- Título e subtítulo -->
        <div class="mb-10">
            <h2 class="text-4xl font-bold text-gray-900 mb-2">
                <?php echo esc_html($titulo); ?>
            </h2>
            <p class="text-lg text-neutral-700">
                <?php echo esc_html($subtitulo); ?>
            </p>
        </div>

        <!-- Grid de notícias -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-16">
            <?php
            $recent_posts = new WP_Query(array(
                'posts_per_page' => $posts_per_page,
                'post_status' => 'publish'
            ));
            
            if ($recent_posts->have_posts()):
                while ($recent_posts->have_posts()): $recent_posts->the_post();
            ?>
                <article class="bg-white rounded-xl overflow-hidden border border-neutral-200 shadow-soft transition transform duration-300 ease-in-out hover:scale-105 hover:shadow-medium animate-fade-in">
                    <?php if (has_post_thumbnail()): ?>
                        <div class="relative overflow-hidden">
                            <a href="<?php the_permalink(); ?>">
                                <?php the_post_thumbnail('news-card', array('class' => 'w-full h-56 object-cover transition-transform duration-300 hover:scale-105')); ?>
                                <!-- Overlay: data e tag -->
                                <div class="absolute bottom-0 left-0 w-full flex justify-between items-center px-6 py-3 bg-gradient-to-t from-black/50 to-transparent">
                                    <span class="text-sm text-white">
                                        <?php echo get_the_date('d M Y'); ?>
                                    </span>
                                    <?php
                                    $categories = get_the_category();
                                    if ($categories) {
                                        echo '<span class="text-sm text-white font-semibold">' . esc_html($categories[0]->name) . '</span>';
                                    }
                                    ?>
                                </div>
                            </a>
                        </div>
                    <?php endif; ?>
                    
                    <div class="p-6">
                        <h3 class="text-xl font-bold text-gray-900 mb-2 leading-tight">
                            <a href="<?php the_permalink(); ?>" class="hover:text-sindicil-red transition-colors">
                                <?php the_title(); ?>
                            </a>
                        </h3>
                        <p class="text-neutral-700 mb-4 leading-relaxed">
                            <?php echo wp_trim_words(get_the_excerpt(), 20); ?>
                        </p>
                        <a href="<?php the_permalink(); ?>" 
                        class="inline-flex items-center text-sindicil-red hover:text-red-800 font-medium transition-colors">
                            Leia mais
                            <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </a>
                    </div>
                </article>
            <?php 
                endwhile;
                wp_reset_postdata();
            endif;
            ?>
        </div>

        <!-- Divider + Botão alinhado à direita -->
        <div class="flex flex-col md:flex-row items-center md:justify-end border-t border-neutral-200 pt-10">
            <a href="<?php echo home_url('/noticias'); ?>" 
               class="bg-sindicil-red hover:bg-red-700 text-white font-bold text-base py-4 px-8 rounded-full transition-all mt-6 md:mt-0 md:ml-auto">
                Veja todas as notícias
            </a>
        </div>
    </div>
</section> 