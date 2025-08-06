<?php get_header(); ?>

<?php
// Pega a imagem destacada da convenção ou define uma imagem padrão
$hero_bg = get_the_post_thumbnail_url(get_the_ID(), 'full') ?: get_template_directory_uri() . '/assets/images/bg-hero-home.jpg';

get_template_part('template-parts/heroPageInside', null, [
    'bg'        => $hero_bg,
    'titulo'    => get_the_title(),
    'texto'     => '', // get_the_excerpt() se quiser uma descrição
    'btn1_text' => 'VOLTAR',
    'btn1_link' => '/convencoes',
    'btn2_text' => 'SOBRE NÓS',
    'btn2_link' => '/sobre',
]);
?>

<div class="max-w-3xl mx-auto px-4 py-12">
    <?php if (have_posts()): while (have_posts()): the_post(); ?>
        <!-- Opcional: descrição da convenção -->
        <?php if (get_the_content()): ?>
            <div class="prose prose-lg mb-10">
                <?php the_content(); ?>
            </div>
        <?php endif; ?>
        
        <?php
        // Busca documentos relacionados a essa convenção
        $docs = new WP_Query([
            'post_type'      => 'documento',
            'posts_per_page' => -1,
            'meta_query'     => [[
                'key'     => 'convencao_relacionada',
                'value'   => get_the_ID(),
                'compare' => '='
            ]],
            'orderby'        => 'title',
            'order'          => 'DESC',
        ]);
        ?>
        <?php if ($docs->have_posts()): ?>
            <ul class="space-y-6">
                <?php while ($docs->have_posts()): $docs->the_post(); ?>
                    <?php
                    $ano = get_field('anoperiodo');
                    $pdf = get_field('pdf_arquivo');
                    ?>
                    <li class="flex items-center space-x-6">
                        <span class="text-xl font-bold text-red-700 min-w-[110px]">
                            <?php echo esc_html($ano); ?>
                        </span>
                        <?php if ($pdf): ?>
                            <a
                                href="<?php echo esc_url($pdf['url']); ?>"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="text-xl font-bold text-red-700 hover:underline transition"
                            >
                                <?php the_title(); ?>
                            </a>
                        <?php else: ?>
                            <span class="text-gray-400">PDF não disponível</span>
                        <?php endif; ?>
                    </li>
                <?php endwhile; wp_reset_postdata(); ?>
            </ul>
        <?php else: ?>
            <div class="text-gray-500 text-lg mt-10">Nenhuma convenção cadastrada para esta categoria ainda.</div>
        <?php endif; ?>
    <?php endwhile; endif; ?>
</div>

<?php get_footer(); ?>
