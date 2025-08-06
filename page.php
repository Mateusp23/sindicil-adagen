<?php
/**
 * Template para páginas estáticas
 */

get_header(); ?>

<div class="container mx-auto px-4 py-8">
    <div class="max-w-4xl mx-auto">
        
        <?php while (have_posts()): the_post(); ?>
            
            <article id="post-<?php the_ID(); ?>" <?php post_class('bg-white rounded-lg shadow-lg overflow-hidden'); ?>>
                
                <!-- Featured Image -->
                <?php if (has_post_thumbnail()): ?>
                    <div class="relative overflow-hidden">
                        <?php the_post_thumbnail('large', array('class' => 'w-full h-64 md:h-96 object-cover')); ?>
                        <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent"></div>
                        <div class="absolute bottom-0 left-0 right-0 p-8 text-white">
                            <h1 class="text-3xl md:text-5xl font-bold leading-tight">
                                <?php the_title(); ?>
                            </h1>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="p-8 border-b border-gray-200">
                        <h1 class="text-3xl md:text-4xl font-bold text-gray-800 leading-tight">
                            <?php the_title(); ?>
                        </h1>
                    </div>
                <?php endif; ?>
                
                <!-- Content -->
                <div class="p-8 md:p-12">
                    <div class="prose prose-lg prose-blue max-w-none">
                        <?php
                        the_content();
                        
                        wp_link_pages(array(
                            'before' => '<div class="page-links mt-8 p-4 bg-gray-50 rounded-lg"><span class="font-semibold">Páginas:</span>',
                            'after'  => '</div>',
                            'link_before' => '<span class="inline-block mx-1 px-3 py-1 bg-blue-600 text-white rounded hover:bg-blue-700 transition-colors">',
                            'link_after'  => '</span>',
                        ));
                        ?>
                    </div>
                    
                    <!-- Meta Informações -->
                    <?php if (get_the_modified_date() !== get_the_date()): ?>
                        <div class="mt-8 pt-6 border-t border-gray-200 text-sm text-gray-500">
                            <p>Última atualização: <time datetime="<?php echo get_the_modified_date('c'); ?>"><?php echo get_the_modified_date(); ?></time></p>
                        </div>
                    <?php endif; ?>
                </div>
                
            </article>
            
            <!-- Comentários -->
            <?php
            if (comments_open() || get_comments_number()):
                echo '<div class="mt-8">';
                comments_template();
                echo '</div>';
            endif;
            ?>
            
        <?php endwhile; ?>
        
    </div>
</div>

<!-- Páginas Relacionadas -->
<?php
$related_pages = get_pages(array(
    'parent' => $post->post_parent ? $post->post_parent : $post->ID,
    'exclude' => $post->ID,
    'number' => 3,
    'sort_column' => 'menu_order'
));

if ($related_pages):
?>
    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-4">
            <h2 class="text-2xl md:text-3xl font-bold text-gray-800 mb-8 text-center">
                Páginas Relacionadas
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 max-w-4xl mx-auto">
                <?php foreach ($related_pages as $page): ?>
                    <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-shadow duration-300">
                        <?php if (has_post_thumbnail($page->ID)): ?>
                            <div class="relative overflow-hidden">
                                <a href="<?php echo get_permalink($page->ID); ?>">
                                    <?php echo get_the_post_thumbnail($page->ID, 'medium', array('class' => 'w-full h-40 object-cover transform hover:scale-105 transition-transform duration-300')); ?>
                                </a>
                            </div>
                        <?php endif; ?>
                        
                        <div class="p-6">
                            <h3 class="text-lg font-bold text-gray-800 mb-3 leading-tight">
                                <a href="<?php echo get_permalink($page->ID); ?>" class="hover:text-sindicil-red transition-colors">
                                    <?php echo get_the_title($page->ID); ?>
                                </a>
                            </h3>
                            
                            <?php if ($page->post_excerpt): ?>
                                <p class="text-gray-600 mb-4 leading-relaxed">
                                    <?php echo wp_trim_words($page->post_excerpt, 15); ?>
                                </p>
                            <?php endif; ?>
                            
                            <a href="<?php echo get_permalink($page->ID); ?>" 
                               class="inline-flex items-center text-sindicil-red hover:text-blue-800 font-medium transition-colors">
                                Saiba mais
                                <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                </svg>
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
<?php endif; ?>

<?php get_footer(); ?>