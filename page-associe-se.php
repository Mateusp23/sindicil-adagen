<?php
/* Template Name: Associe-se */
get_header(); ?>

<!-- Hero Section -->
<?php
get_template_part('template-parts/heroPageInside', null, [
  'bg' => get_template_directory_uri() . '/assets/images/bg-hero-associe.jpg',
  'titulo'    => 'Associe-se',
  'texto'     => '', // Deixe vazio para não mostrar texto
  'btn1_text' => 'ENTRE EM CONTATO',
  'btn1_link' => '/contato',
  'btn2_text' => 'SOBRE NÓS',
  'btn2_link' => '/sobre',
]);
?>

<?php
// Processamento do formulário
$form_success = false;
$form_error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['associe_form'])) {
    $cnpj = trim($_POST['cnpj'] ?? '');
    $endereco = trim($_POST['endereco'] ?? '');
    $contato = trim($_POST['contato'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $n_trabalhadores = trim($_POST['n_trabalhadores'] ?? '');
    $contabilidade = trim($_POST['contabilidade'] ?? '');
    $contato_contab = trim($_POST['contato_contab'] ?? '');
    $email_contab = trim($_POST['email_contab'] ?? '');

    // Validação simples
    if (!$cnpj || !$endereco || !$contato || !$email || !$n_trabalhadores || !$contabilidade || !$contato_contab || !$email_contab) {
        $form_error = 'Preencha todos os campos.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || !filter_var($email_contab, FILTER_VALIDATE_EMAIL)) {
        $form_error = 'E-mail inválido.';
    } elseif (!preg_match('/^[0-9]{10,15}$/', preg_replace('/\D/', '', $contato))) {
        $form_error = 'Número para contato inválido.';
    } elseif (!preg_match('/^[0-9\+\-\(\)\s]{10,20}$/', $contato_contab)) {
        $form_error = 'Número para contato com o escritório inválido.';
    } else {
        $to = 'mateuspaulart@gmail.com';
        $subject = 'Cadastro de Empresa - Associe-se';
        $body = "<b>CNPJ:</b> $cnpj<br>"
              ."<b>Endereço:</b> $endereco<br>"
              ."<b>Número para Contato:</b> $contato<br>"
              ."<b>E-mail:</b> $email<br>"
              ."<b>Número de Trabalhadores:</b> $n_trabalhadores<br>"
              ."<b>Contabilidade Responsável:</b> $contabilidade<br>"
              ."<b>Número para contato com o escritório:</b> $contato_contab<br>"
              ."<b>E-mail da Contabilidade:</b> $email_contab<br>";
        $headers = [
            'Content-Type: text/html; charset=UTF-8',
            'From: Associe-se <no-reply@sindicil.com>'
        ];
        if (wp_mail($to, $subject, $body, $headers)) {
            $form_success = true;
        } else {
            $form_error = 'Erro ao enviar. Tente novamente.';
        }
    }
}
?>

<!-- forms cadastre sua empresa -->
<div class="w-full py-16 bg-white">
  <div class="max-w-3xl mx-auto px-4">
    <div class="text-center mb-10">
      <span class="block text-sindicil-red font-semibold mb-2">Associe-se conosco</span>
      <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-2">Cadastre sua empresa</h2>
      <p class="text-gray-500 text-lg">Preencha os dados abaixo corretamente para realizarmos os cadastro da sua empresa no nosso sistema.</p>
    </div>
  </div>
    <?php if ($form_success): ?>
      <div class="bg-green-100 text-green-800 rounded-lg p-4 text-center mb-8 font-semibold">Cadastro enviado com sucesso! Entraremos em contato.</div>
    <?php elseif ($form_error): ?>
      <div class="bg-red-100 text-red-800 rounded-lg p-4 text-center mb-8 font-semibold"><?php echo esc_html($form_error); ?></div>
    <?php endif; ?>
  <div class="max-w-xl mx-auto px-4">
    <form method="post" class="space-y-6">
      <input type="hidden" name="associe_form" value="1" />
      <div>
        <label class="block text-gray-500 text-base font-semibold mb-1">CNPJ</label>
        <input type="text" name="cnpj" class="form-input" placeholder="00.000.000/0000-00" value="<?php echo esc_attr($_POST['cnpj'] ?? ''); ?>" required />
      </div>
      <div>
        <label class="block text-gray-500 text-base font-semibold mb-1">Endereço</label>
        <input type="text" name="endereco" class="form-input" placeholder="Nome da Rua - Número" value="<?php echo esc_attr($_POST['endereco'] ?? ''); ?>" required />
      </div>
      <div>
        <label class="block text-gray-500 text-base font-semibold mb-1">Número para Contato</label>
        <input type="text" name="contato" class="form-input" placeholder="51999999999" value="<?php echo esc_attr($_POST['contato'] ?? ''); ?>" required />
      </div>
      <div>
        <label class="block text-gray-500 text-base font-semibold mb-1">E-mail</label>
        <input type="email" name="email" class="form-input" placeholder="empresa@email.com" value="<?php echo esc_attr($_POST['email'] ?? ''); ?>" required />
      </div>
      <div>
        <label class="block text-gray-500 text-base font-semibold mb-1">Número de Trabalhadores</label>
        <input type="text" name="n_trabalhadores" class="form-input" placeholder="20, 40, 100, 500" value="<?php echo esc_attr($_POST['n_trabalhadores'] ?? ''); ?>" required />
      </div>
      <div>
        <label class="block text-gray-500 text-base font-semibold mb-1">Contabilidade Responsável</label>
        <input type="text" name="contabilidade" class="form-input" placeholder="Nome do escritório responsável pela empresa" value="<?php echo esc_attr($_POST['contabilidade'] ?? ''); ?>" required />
      </div>
      <div>
        <label class="block text-gray-500 text-base font-semibold mb-1">Número para contato com o escritório</label>
        <input type="text" name="contato_contab" class="form-input" placeholder="+55 (51) 0 0000-0000" value="<?php echo esc_attr($_POST['contato_contab'] ?? ''); ?>" required />
      </div>
      <div>
        <label class="block text-gray-500 text-base font-semibold mb-1">E-mail da Contabilidade</label>
        <input type="email" name="email_contab" class="form-input" placeholder="contabilidade@email.com" value="<?php echo esc_attr($_POST['email_contab'] ?? ''); ?>" required />
      </div>
      <button type="submit" class="w-full bg-sindicil-red hover:bg-red-700 text-white font-bold py-4 rounded-full text-lg mt-4 transition-all">ENVIAR</button>
    </form>
  </div>
</div>

<!-- Últimas Notícias -->
<?php 
  get_template_part('template-parts/ultimas-noticias', null, [
      'titulo' => 'Últimas notícias',
      'subtitulo' => 'Confira as novidades e informações mais recentes.',
      'posts_per_page' => 2 // ou qualquer número desejado
  ]);
?>

<?php get_footer('associe-se'); ?>