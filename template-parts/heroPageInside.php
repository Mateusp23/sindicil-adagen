<?php
$bg      = $args['bg'] ?? '/wp-content/themes/sua-tema/banner-fake.jpg';
$titulo  = $args['titulo'] ?? 'Título padrão';
$texto   = $args['texto'] ?? 'Texto de exemplo do hero.';
$btn1_text = $args['btn1_text'] ?? '';
$btn1_link = $args['btn1_link'] ?? '#';
$btn2_text = $args['btn2_text'] ?? '';
$btn2_link = $args['btn2_link'] ?? '#';
?>

<section class="relative flex items-center min-h-[700px] pt-[130px] pb-20" style="background: url('<?php echo $bg; ?>') center/cover no-repeat;">
    <div class="absolute inset-0 bg-black bg-opacity-70"></div>
    <div class="relative z-10 max-w-7xl mx-auto px-8 text-center">
        <h1 class="text-5xl md:text-6xl font-normal text-white leading-tight mb-4">
            <?php echo $titulo; ?>
        </h1>
        <p class="text-lg text-white mb-10 max-w-2xl mx-auto">
            <?php echo $texto; ?>
        </p>
        <div class="flex flex-col sm:flex-row gap-4 md:gap-6 w-full sm:w-auto justify-center">
            <a href="<?php echo $btn1_link; ?>" class="bg-red-600 hover:bg-red-700 text-white font-bold py-3 px-8 rounded-2xl shadow-lg transition-all text-center w-full sm:w-auto text-base tracking-wide"><?php echo $btn1_text; ?></a>
            <a href="<?php echo $btn2_link; ?>" class="bg-white hover:bg-gray-100 text-gray-900 font-bold py-3 px-8 rounded-2xl shadow-lg transition-all text-center w-full sm:w-auto text-base tracking-wide"><?php echo $btn2_text; ?></a>
        </div>
    </div>
</section> 