<?php 
require_once __DIR__ . '/../config/conexao.php'; //__DIR__ entrega o caminho completo até a pasta atual e /../sai da pasta views e volta para a pasta principal
?>
<!doctype html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#37283a">
  <title>Criar conta | Doki Literaturas</title>
  <link rel="stylesheet" href="cadastro_login.css">
</head>
<body>
  <main class="auth-shell">
    <section class="auth-art" aria-label="Boas-vindas ao clube de literatura">
      <a class="auth-brand" href="home.php">Doki <span>Literaturas</span></a>
      <div class="auth-art-copy">
        <p class="auth-eyebrow">Clube de leitura compartilhada</p>
        <h1>Crie sua conta</h1>
        <p>Entre para os clubes e acompanhe as leituras do grupo.</p>
        <p class="auth-art-note">Você pode editar suas preferências depois.</p>
      </div>
    </section>

    <section class="auth-card" aria-labelledby="cadastro-title">
      <a class="auth-back" href="home.php">← Voltar ao catálogo</a>
      <p class="auth-eyebrow">Comece por aqui</p>
      <h2 id="cadastro-title">Criar sua conta</h2>
      <p class="auth-intro">Use seu e-mail para criar a conta e participar dos clubes.</p>

     <!-- MUDANÇA: Aponta para o Controller e usa método POST para não expor a senha na URL -->
<form class="auth-form" id="formCadastro" action="../controller/UsuarioController.php" method="POST">
    
    <!-- MUDANÇA: Campo oculto que avisa o Controller que esta requisição é um cadastro -->
    <input type="hidden" name="acao" value="cadastrar">

    
    <div class="auth-field">
    <label for="nome">Nome de usuário</label>
    <!-- MUDANÇA: Adicionado atributo name="nome" -->
     <input type="text" id="nome" name="nome" placeholder="Como podemos chamar você?" maxlength="40" autocomplete="nickname" required>
    </div>

    
    <div class="auth-field">
    <label for="email">E-mail</label>
    <!-- MUDANÇA: Adicionado atributo name="email" -->
     <input type="email" id="emailCadastro" name="email" placeholder="voce@exemplo.com" autocomplete="email" required>
    </div>

    <div class="auth-field">
    <label for="senha">Senha</label>
    <!-- MUDANÇA: Adicionado atributo name="senha" -->
    <input type="password" id="senhaCadastro" name="senha" placeholder="Crie uma senha" minlength="8" autocomplete="new-password" required>
    </div>
    
    <div class="auth-field">
    <label for="confirmar_senha">Confirmar senha</label>
    <!-- MUDANÇA: Adicionado atributo name="confirmar_senha" -->
    <input type="password" id="confirmar_senha" name="confirmar-senha" placeholder="Digite a senha novamente" minlength="8" autocomplete="new-password" required>
    </div>


    <label>
        <!-- MUDANÇA (LGPD): Checkbox obrigatório com name="aceite_lgpd" -->
        <input type="checkbox" name="aceite_lgpd" required>
         <span>Li o <a href="privacidade.html">aviso de privacidade</a> e entendo como meus dados serão usados.</span>
        </label>

     <button class="auth-button" type="submit">Criar Conta<span aria-hidden="true">→</span></button>
</form>

      <p class="auth-switch">Já possui uma conta? <a href="login.php">Entrar</a></p>
      <p class="auth-footnote"></p>
    </section>
  </main>
<script src="app.js"></script></body>
</html>
