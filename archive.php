<?php
/**
 * Template para páginas de arquivo (categorias, tags, etc.)
 */

get_header(); ?>

<div class="container mx-auto px-4 py-8">
    
    <!-- Header do Arquivo -->
    <header class="archive-header text-center mb-12">
        <div class="max-w-3xl mx-auto">
            
            <?php if (is_category()): ?>
                <div class="mb-4">
                    <span class="inline-block px-4 py-2 bg-blue-100 text-blue-800 text-sm font-medium rounded-full">
                        Categoria
                    </span>
                </div>
                <h1 class="text-3xl md:text-4xl font-bold text-gray-800 mb-4">
                    <?php single_cat_title(); ?>
                </h1>
                <?php if (category_description()): ?>
                    <p class="text-lg text-gray-600 leading-relaxed">
                        <?php echo category_description(); ?>
                    </p>
                <?php endif; ?>
                
            <?php elseif (is_tag()): ?>
                <div class="mb-4">
                    <span class="inline-block px-4 py-2 bg-green-100 text-green-800 text-sm font-medium rounded-full">
                        Tag
                    </span>
                </div>
                <h1 class="text-3xl md:text-4xl font-bold text-gray-800 mb-4">
                    #<?php single_tag_title(); ?>
                </h1>
                <?php if (tag_description()): ?>
                    <p class="text-lg text-gray-600 leading-relaxed">
                        <?php echo tag_description(); ?>
                    </p>
                <?php endif; ?>
                
            <?php elseif (is_author()): ?>
                <?php $author = get_queried_object(); ?>
                <div class="mb-4">
                    <span class="inline-block px-4 py-2 bg-purple-100 text-purple-800 text-sm font-medium rounded-full">
                        Autor
                    </span>
                </div>
                <div class="flex flex-col items-center mb-6">
                    <?php echo get_avatar($author->ID, 120, '', $author->display_name, array('class' => 'rounded-full mb-4')); ?>
                    <h1 class="text-3xl md:text-4xl font-bold text-gray-800 mb-2">
                        <?php echo $author->display_name; ?>
                    </h1>
                    <?php if ($author->description): ?>
                        <p class="text-lg text-gray-600 leading-relaxed">
                            <?php echo $author->description; ?>
                        </p>
                    <?php endif; ?>
                </div>
                
            <?php elseif (is_date()): ?>
                <div class="mb-4">
                    <span class="inline-block px-4 py-2 bg-orange-100 text-orange-800 text-sm font-medium rounded-full">
                        Arquivo por Data
                    </span>
                </div>
                <h1 class="text-3xl md:text-4xl font-bold text-gray-800 mb-4">
                    <?php
                    if (is_year()) {
                        echo get_the_date('Y');
                    } elseif (is_month()) {
                        echo get_the_date('F Y');
                    } elseif (is_day()) {
                        echo get_the_date('j F Y');
                    }
                    ?>
                </h1>
                
            <?php else: ?>
                <h1 class="text-3xl md:text-4xl font-bold text-gray-800 mb-4">
                    Arquivo
                </h1>
            <?php endif; ?>
            
            <!-- Contador de posts -->
            <div class="text-sm text-gray-500">
                <?php
                global $wp_query;
                $total = $wp_query->found_posts;
                if ($total == 1) {
                    echo '1 post encontrado';
                } else {
                    echo $total . ' posts encontrados';
                }
                ?>
            </div>
        </div>
    </header>
    
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <!-- Conteúdo Principal -->
        <div class="lg:col-span-2">
            
            <?php if (have_posts()): ?>
                
                <!-- Grid de Posts -->
                <section class="posts-grid">
                    <div class="grid grid-cols-1 gap-6">
                        <?php while (have_posts()): the_post(); ?>
                            
                            <article id="post-<?php the_ID(); ?>" <?php post_class('bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-shadow duration-300'); ?>>
                                
                                <div class="md:flex">
                                    
                                    <!-- Thumbnail -->
                                    <?php if (has_post_thumbnail()): ?>
                                        <div class="md:w-1/3 relative overflow-hidden">
                                            <a href="<?php the_permalink(); ?>" class="block">
                                                <?php the_post_thumbnail('medium', array('class' => 'w-full h-48 md:h-full object-cover transform hover:scale-105 transition-transform duration-300')); ?>
                                            </a>
                                            <div class="absolute top-4 left-4">
                                                <?php
                                                $categories = get_the_category();
                                                if (!empty($categories)):
                                                ?>
                                                    <span class="inline-block px-3 py-1 bg-blue-600 text-white text-xs font-medium rounded-full">
                                                        <?php echo esc_html($categories[0]->name); ?>
                                                    </span>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <!-- Conteúdo -->
                                    <div class="<?php echo has_post_thumbnail() ? 'md:w-2/3' : 'w-full'; ?> p-6">
                                        
                                        <header class="entry-header mb-4">
                                            <h2 class="text-xl md:text-2xl font-bold text-gray-800 mb-3 leading-tight">
                                                <a href="<?php the_permalink(); ?>" class="hover:text-blue-600 transition-colors">
                                                    <?php the_title(); ?>
                                                </a>
                                            </h2>
                                            
                                            <div class="flex flex-wrap items-center gap-4 text-sm text-gray-500">
                                                <div class="flex items-center">
                                                    <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                        <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"/>
                                                    </svg>
                                                    <time datetime="<?php echo get_the_date('c'); ?>">
                                                        <?php echo get_the_date(); ?>
                                                    </time>
                                                </div>
                                                
                                                <div class="flex items-center">
                                                    <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                        <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/>
                                                    </svg>
                                                    <span>Por <?php the_author(); ?></span>
                                                </div>
                                                
                                                <?php if (function_exists('adagen_reading_time')): ?>
                                                    <div class="flex items-center">
                                                        <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
                                                        </svg>
                                                        <span><?php echo adagen_reading_time(); ?> min</span>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                        </header>
                                        
                                        <div class="entry-summary mb-4">
                                            <p class="text-gray-600 leading-relaxed">
                                                <?php echo wp_trim_words(get_the_excerpt(), 25); ?>
                                            </p>
                                        </div>
                                        
                                        <footer class="entry-footer flex items-center justify-between">
                                            <a href="<?php the_permalink(); ?>" 
                                               class="inline-flex items-center text-blue-600 hover:text-blue-800 font-medium transition-colors">
                                                Leia mais
                                                <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                                </svg>
                                            </a>
                                            
                                            <!-- Tags -->
                                            <?php
                                            $tags = get_the_tags();
                                            if ($tags && count($tags) <= 2):
                                            ?>
                                                <div class="flex flex-wrap gap-1">
                                                    <?php foreach (array_slice($tags, 0, 2) as $tag): ?>
                                                        <a href="<?php echo get_tag_link($tag->term_id); ?>" 
                                                           class="inline-block px-2 py-1 bg-gray-100 text-gray-600 text-xs rounded hover:bg-gray-200 transition-colors">
                                                            #<?php echo esc_html($tag->name); ?>
                                                        </a>
                                                    <?php endforeach; ?>
                                                </div>
                                            <?php endif; ?>
                                        </footer>
                                    </div>
                                </div>
                            </article>
                            
                        <?php endwhile; ?>
                    </div>
                </section>
                
                <!-- Paginação -->
                <?php
                $pagination = paginate_links(array(
                    'type' => 'array',
                    'prev_text' => '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>',
                    'next_text' => '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>',
                ));
                
                if ($pagination):
                ?>
                    <nav class="mt-12" aria-label="Navegação de posts">
                        <ul class="flex justify-center space-x-2">
                            <?php foreach ($pagination as $page): ?>
                                <li>
                                    <?php echo str_replace('page-numbers', 'page-numbers px-4 py-2 rounded-lg border border-gray-300 hover:bg-blue-50 hover:border-blue-300 transition-colors flex items-center justify-center', $page); ?>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </nav>
                <?php endif; ?>
                
            <?php else: ?>
                
                <!-- Nenhum post encontrado -->
                <div class="text-center py-16">
                    <svg class="w-16 h-16 mx-auto text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    <h2 class="text-2xl font-bold text-gray-800 mb-2">Nenhum post encontrado</h2>
                    <p class="text-gray-600 mb-6">Não foram encontrados posts para os critérios selecionados.</p>
                    <a href="<?php echo home_url(); ?>" class="btn-primary">
                        Voltar ao Início
                    </a>
                </div>
                
            <?php endif; ?>
        </div>
        
        <!-- Sidebar -->
        <aside class="lg:col-span-1">
            <?php get_sidebar(); ?>
        </aside>
    </div>
</div>

<?php get_footer(); ?>