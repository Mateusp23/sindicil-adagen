<?php
// template-parts/hero.php
$bg      = $args['bg'] ?? '/wp-content/themes/sua-tema/banner-fake.jpg';
$titulo  = $args['titulo'] ?? 'Título padrão';
$texto   = $args['texto'] ?? 'Texto de exemplo do hero.';
$btn1_text = $args['btn1_text'] ?? '';
$btn1_link = $args['btn1_link'] ?? '#';
$btn2_text = $args['btn2_text'] ?? '';
$btn2_link = $args['btn2_link'] ?? '#';
?>

<section class="relative flex items-center min-h-[700px] pt-36 md:pt-[130px] pb-16 md:pb-20" style="background: url('<?php echo $bg; ?>') center/cover no-repeat;">
    <div class="absolute inset-0 bg-black bg-opacity-70"></div>
    <div class="relative z-10 max-w-7xl mx-auto text-left px-4 sm:px-8">
        <h1 class="text-4xl md:text-6xl font-extrabold text-white leading-tight mb-3 md:mb-4">
            <?php echo $titulo; ?>
        </h1>
        <div class="w-52 md:w-[334px] h-1 bg-white mb-4 md:mb-6"></div>
        <p class="text-base md:text-lg text-white mb-8 md:mb-10"><?php echo $texto; ?></p>
        <div class="flex flex-col sm:flex-row gap-4 md:gap-6 w-full max-w-xs sm:max-w-none">
            <a href="<?php echo $btn1_link; ?>" class="bg-red-600 hover:bg-red-700 text-base text-white font-bold py-3 px-8 rounded-2xl shadow-lg transition-all text-center"><?php echo $btn1_text; ?></a>
            <a href="<?php echo $btn2_link; ?>" class="bg-white hover:bg-gray-300 text-base text-gray-900 font-bold py-3 px-8 rounded-2xl shadow-lg transition-all text-center"><?php echo $btn2_text; ?></a>
        </div>
    </div>
</section>

