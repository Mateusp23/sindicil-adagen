<?php
/**
 * Sidebar do tema
 */

if (!is_active_sidebar('sidebar-1')) {
    return;
}
?>

<div class="sidebar space-y-6">
    
    <!-- Busca -->
    <div class="widget bg-white p-6 rounded-lg shadow-md">
        <h3 class="widget-title text-xl font-bold text-gray-800 mb-4">Pesquisar</h3>
        <form role="search" method="get" action="<?php echo home_url('/'); ?>" class="search-form">
            <div class="relative">
                <input type="search" 
                       name="s" 
                       value="<?php echo get_search_query(); ?>"
                       placeholder="Digite sua busca..."
                       class="w-full pl-4 pr-12 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500 outline-none transition-colors">
                <button type="submit" 
                        class="absolute right-2 top-1/2 transform -translate-y-1/2 p-2 text-gray-400 hover:text-red-600 transition-colors"
                        aria-label="Buscar">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </button>
            </div>
        </form>
    </div>
    
    <!-- Posts Recentes -->
    <div class="widget bg-white p-6 rounded-lg shadow-md">
        <h3 class="widget-title text-xl font-bold text-gray-800 mb-4">Posts Recentes</h3>
        <?php
        $recent_posts = new WP_Query(array(
            'posts_per_page' => 5,
            'post_status' => 'publish'
        ));
        
        if ($recent_posts->have_posts()):
        ?>
            <div class="space-y-4">
                <?php while ($recent_posts->have_posts()): $recent_posts->the_post(); ?>
                    <article class="flex space-x-3">
                        <?php if (has_post_thumbnail()): ?>
                            <div class="flex-shrink-0">
                                <a href="<?php the_permalink(); ?>" class="block">
                                    <?php the_post_thumbnail('thumbnail', array('class' => 'w-16 h-16 object-cover rounded-lg')); ?>
                                </a>
                            </div>
                        <?php endif; ?>
                        
                        <div class="flex-1 min-w-0">
                            <h4 class="text-sm font-medium text-gray-800 leading-tight mb-1">
                                <a href="<?php the_permalink(); ?>" class="hover:text-red-600 transition-colors">
                                    <?php echo wp_trim_words(get_the_title(), 8); ?>
                                </a>
                            </h4>
                            <time class="text-xs text-gray-500" datetime="<?php echo get_the_date('c'); ?>">
                                <?php echo get_the_date(); ?>
                            </time>
                        </div>
                    </article>
                <?php endwhile; ?>
            </div>
        <?php 
        endif;
        wp_reset_postdata();
        ?>
    </div>
    
    <!-- Categorias -->
    <div class="widget bg-white p-6 rounded-lg shadow-md">
        <h3 class="widget-title text-xl font-bold text-gray-800 mb-4">Categorias</h3>
        <?php
        $categories = get_categories(array(
            'orderby' => 'count',
            'order' => 'DESC',
            'number' => 8,
            'hide_empty' => true
        ));
        
        if ($categories):
        ?>
            <div class="space-y-2">
                <?php foreach ($categories as $category): ?>
                    <a href="<?php echo get_category_link($category->term_id); ?>" 
                       class="flex items-center justify-between p-3 rounded-lg hover:bg-gray-50 transition-colors group">
                        <span class="text-gray-700 group-hover:text-red-600 transition-colors">
                            <?php echo esc_html($category->name); ?>
                        </span>
                        <span class="bg-gray-100 text-gray-600 text-xs px-2 py-1 rounded-full group-hover:bg-red-100 group-hover:text-red-600 transition-colors">
                            <?php echo $category->count; ?>
                        </span>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
    
    <!-- Tags Populares -->
    <?php
    $popular_tags = get_tags(array(
        'orderby' => 'count',
        'order' => 'DESC',
        'number' => 15,
        'hide_empty' => true
    ));
    
    if ($popular_tags):
    ?>
        <div class="widget bg-white p-6 rounded-lg shadow-md">
            <h3 class="widget-title text-xl font-bold text-gray-800 mb-4">Tags Populares</h3>
            <div class="flex flex-wrap gap-2">
                <?php foreach ($popular_tags as $tag): ?>
                    <a href="<?php echo get_tag_link($tag->term_id); ?>" 
                       class="inline-block px-3 py-1 bg-gray-100 text-gray-700 text-sm rounded-full hover:bg-blue-100 hover:text-red-600 transition-colors">
                        #<?php echo esc_html($tag->name); ?>
                        <span class="ml-1 text-xs opacity-75">(<?php echo $tag->count; ?>)</span>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>
    
    <!-- Widget Dinâmico -->
    <?php dynamic_sidebar('sidebar-1'); ?>
    
    <!-- Newsletter -->
    <div class="widget bg-gradient-to-br from-red-600 to-red-700 text-white p-6 rounded-lg shadow-md">
        <h3 class="widget-title text-xl font-bold mb-4">Newsletter</h3>
        <p class="text-blue-100 mb-4 text-sm leading-relaxed">
            Receba as últimas notícias e atualizações do sindicato diretamente no seu email.
        </p>
        
        <form class="newsletter-form" action="#" method="post">
            <div class="space-y-3">
                <input type="email" 
                       name="newsletter_email" 
                       placeholder="Seu email"
                       required
                       class="w-full px-4 py-2 rounded-lg bg-white/10 border border-white/20 text-white placeholder-blue-200 focus:bg-white/20 focus:border-white focus:outline-none transition-colors">
                
                <button type="submit" 
                        class="w-full bg-white text-blue-600 font-semibold py-2 px-4 rounded-lg hover:bg-blue-50 transition-colors">
                    Inscrever-se
                </button>
            </div>
        </form>
    </div>
    
    <!-- Links Úteis -->
    <div class="widget bg-white p-6 rounded-lg shadow-md">
        <h3 class="widget-title text-xl font-bold text-gray-800 mb-4">Links Úteis</h3>
        <div class="space-y-2">
            <?php
            $useful_links = array(
                array('title' => 'Portal do Trabalhador', 'url' => 'https://portaldomptrabalhador.gov.br/', 'external' => true),
                array('title' => 'Receita Federal', 'url' => 'https://www.gov.br/receitafederal/', 'external' => true),
                array('title' => 'INSS', 'url' => 'https://www.inss.gov.br/', 'external' => true),
                array('title' => 'Ministério do Trabalho', 'url' => 'https://www.gov.br/trabalho-e-previdencia/', 'external' => true),
                array('title' => 'Tribunal Regional do Trabalho', 'url' => '#', 'external' => true)
            );
            
            foreach ($useful_links as $link):
            ?>
                <a href="<?php echo esc_url($link['url']); ?>" 
                   <?php echo $link['external'] ? 'target="_blank" rel="noopener noreferrer"' : ''; ?>
                   class="flex items-center justify-between p-2 rounded hover:bg-gray-50 transition-colors group">
                    <span class="text-gray-700 group-hover:text-blue-600 transition-colors text-sm">
                        <?php echo esc_html($link['title']); ?>
                    </span>
                    <?php if ($link['external']): ?>
                        <svg class="w-4 h-4 text-gray-400 group-hover:text-blue-600 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                        </svg>
                    <?php endif; ?>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
    
</div>