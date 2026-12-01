<!doctype html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Fórum do clube | Doki Literaturas</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header class="site-header">
    <div class="header-inner">
      <a class="logo" href="home.php">Doki <span>Literaturas</span></a>
      <nav class="primary-nav" aria-label="Navegação principal">
        <a href="home.php">Catálogo</a>
        <a href="avaliacao.php">Avaliações</a>
        <a href="clubes.html">Clubes</a>
        <a href="perfil.html">Meu perfil</a>
        <a class="header-cta" href="cadastro.php">Participar</a>
        <a href="forum.php" aria-current="page">Fórum</a>
        <a href="reunioes.html">Agenda</a>
      </nav>
    </div>
  </header>

  <main class="page-container forum-page">

    <section class="forum-intro">
      <div>
        <p class="eyebrow">Conversa do grupo</p>
        <h1>Fórum do clube</h1>
        <p>Comente a leitura e responda aos outros participantes. No título, indique os capítulos do assunto para ninguém abrir um spoiler antes da hora.</p>
      </div>
    </section>

    <section class="chapter-guide panel" aria-labelledby="chapter-guide-title">
      <div class="section-heading">
        <div>
          <p class="eyebrow">Leitura atual</p>
          <h2 id="chapter-guide-title">Separe a conversa por trecho</h2>
        </div>
        <p>Exemplo de título: <strong>Capítulos 4–6 — a travessia</strong></p>
      </div>
      <div class="chapter-ranges">
        <span>Capítulos 1–3</span>
        <span>Capítulos 4–6</span>
        <span>Capítulos 7–11</span>
        <span>Capítulos 12–19</span>
      </div>
      <details class="spoiler-note">
        <summary>Como evitar spoilers</summary>
        <p>Conte apenas o que acontece até o trecho indicado no título. Se a conversa avançar, abra outro tópico com os capítulos seguintes.</p>
      </details>
    </section>

    <section class="topic-compose panel" aria-labelledby="new-topic-title">
      <div>
        <p class="eyebrow">Nova conversa</p>
        <h2 id="new-topic-title">Criar tópico</h2>
      </div>
      <form id="form-topico" class="forum-form">

        <label for="titulo">Título do tópico</label>
        <input type="text" id="titulo" placeholder="Ex.: Capítulos 1–3 — o começo da aventura" required>

        <label for="mensagem">Mensagem</label>
        <textarea id="mensagem" rows="4" placeholder="Escreva sua dúvida ou impressão sobre esse trecho." required></textarea>

        <button class="button" type="submit">Publicar tópico</button>
      </form>
    </section>

    <section class="topic-list-section" aria-labelledby="topics-title">
      <div class="section-heading">
        <div>
          <p class="eyebrow">Discussões</p>
          <h2 id="topics-title">Tópicos do clube</h2>
        </div>
        <p>Confira os capítulos no título antes de abrir uma conversa.</p>
      </div>
      <div id="lista-topicos" class="topic-list"></div>
    </section>
  </main>

  <footer class="site-footer">
    <div class="footer-inner">
      <a class="logo" href="home.php">Doki <span>Literaturas</span></a>
      <nav class="footer-links" aria-label="Links do rodapé">
        <a href="home.php">Catálogo</a>
        <a href="clubes.html">Clubes</a>
        <a href="reunioes.html">Agenda</a>
      </nav>
      <span>Projeto acadêmico · Clube de leitura compartilhada</span>
    </div>
  </footer>

  <script src="../controller/forumController.js"></script>
  <script src="app.js"></script>
</body>
</html>
