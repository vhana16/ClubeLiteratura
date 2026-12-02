<!doctype html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#37283a">
  <title>Entrar | Doki Literaturas</title>
  <link rel="stylesheet" href="cadastro_login.css">
</head>
<body>
  <main class="auth-shell">
    <section class="auth-art" aria-label="Boas-vindas ao clube de literatura">
      <a class="auth-brand" href="home.php">Doki <span>Literaturas</span></a>
      <div class="auth-art-copy">
        <p class="auth-eyebrow">Bem-vindo de volta</p>
        <h1>Histórias ficam melhores quando são compartilhadas.</h1>
        <p>Encontre leitores com os mesmos interesses, participe de clubes e descubra novas obras para a sua estante.</p>
        <p class="auth-art-note"></p>
      </div>
    </section>

    <section class="auth-card" aria-labelledby="login-title">
      <a class="auth-back" href="home.php">← Voltar ao catálogo</a>
      <p class="auth-eyebrow">Que bom ter você de volta</p>
      <h2 id="login-title">Entrar na conta</h2>
      <p class="auth-intro">Veja seus clubes e o cronograma de leitura.</p>

      <form class="auth-form" id="formLogin" action="#" method="post">

      <!-- MUDANÇA: Exibe alerta simples caso o usuário tenha acabado de se cadastrar ou errado a senha -->
<?php if (isset($_GET['cadastro']) && $_GET['cadastro'] === 'sucesso'): ?>
    <p style="color: green;">Conta criada com sucesso! Faça seu login.</p>
<?php endif; ?>

<?php if (isset($_GET['erro'])): ?>
    <p style="color: red;">E-mail ou senha incorretos.</p>
<?php endif; ?>

<!-- MUDANÇA: Aponta para o mesmo Controller, mas com acao="login" -->
<form action="../controller/UsuarioController.php" method="POST">
    <input type="hidden" name="acao" value="login">


    <div class="auth-field">
    <label for="email">E-mail</label>
    <input type="email" id="email" name="email" required>
    </div>

    <div class="auth-field">
    <label for="senha">Senha</label>
    <input type="password" id="senha" name="senha" required>
    </div>
   
        <div class="auth-helper-row">
          <span>Entre com o e-mail e a senha da sua conta.</span>
          <a href="#recuperar-senha">Esqueci minha senha</a>
        </div>
   <button class="auth-button" type="submit">Entrar na comunidade <span aria-hidden="true">→</span></button>
      </form>

      <p class="auth-switch">Ainda não tem uma conta? <a href="cadastro.php">Criar conta</a></p>
      <p class="auth-footnote"></p>
    </section>
  </main>
<script src="app.js"></script></body>
</html>
