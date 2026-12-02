<?php
require_once __DIR__ . '/../config/conexao.php';

$idLivro = (int)($_GET['id'] ?? 1);
$stmt = $pdo->prepare("SELECT * FROM livros WHERE id_livros = ?");
$stmt->execute([$idLivro]);
$livro = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$livro) {
    header("Location: home.php");
    exit;
}
?>
<!doctype html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($livro['titulo']) ?> | Doki Literaturas</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header class="site-header">
    <div class="header-inner">
      <a class="logo" href="home.php">Doki <span>Literaturas</span></a>
      <nav class="primary-nav">
        <a href="home.php">Catálogo</a>
        <a href="clubes.html">Clubes</a>
        <a href="perfil.html">Meu perfil</a>
        <a class="header-cta" href="cadastro.php">Participar</a>
        <a href="forum.php">Fórum</a>
        <a href="reunioes.html">Agenda</a>
      </nav>
    </div>
  </header>

  <main class="page-container">
    <a class="auth-back" href="home.php" style="display:inline-block; margin-bottom:1rem;">← Voltar ao catálogo</a>

    <!-- Ficha do Livro -->
    <section class="panel" style="display: flex; gap: 2rem; flex-wrap: wrap; align-items: flex-start;">
      <img src="<?= htmlspecialchars($livro['capa_url']) ?>" alt="Capa de <?= htmlspecialchars($livro['titulo']) ?>" style="width: 220px; border-radius: 12px; box-shadow: 0 8px 20px rgba(0,0,0,0.15);">
      <div style="flex: 1; min-width: 260px;">
        <p class="eyebrow">Ficha da obra</p>
        <h1 style="margin-bottom: 0.25rem;"><?= htmlspecialchars($livro['titulo']) ?></h1>
        <p style="font-size: 1.1rem; opacity: 0.8; margin-bottom: 1rem;"><strong>Autor(a):</strong> <?= htmlspecialchars($livro['autor']) ?></p>
        <p style="line-height: 1.6; margin-bottom: 1.5rem;"><?= htmlspecialchars($livro['sinopse']) ?></p>
        <div class="form-actions">
          <a class="button" href="novo-clube.html">Criar clube com este livro</a>
        </div>
      </div>
    </section>

    <!-- Sistema de Avaliações Integrado (RF07 + RN03) -->
    <div class="panel-grid panel-grid-wide" style="margin-top: 2rem;">
      <section class="panel">
        <p class="eyebrow">Sua opinião</p>
        <h2>Avaliar este livro</h2>
        <form id="form-avaliacao" class="stack">
          <div class="form-field">
            <label for="nota">Nota (1 a 5 estrelas)</label>
            <select id="nota" name="nota" required>
              <option value="5">★★★★★ (5 - Excelente)</option>
              <option value="4">★★★★☆ (4 - Muito bom)</option>
              <option value="3">★★★☆☆ (3 - Bom)</option>
              <option value="2">★★☆☆☆ (2 - Regular)</option>
              <option value="1">★☆☆☆☆ (1 - Não gostei)</option>
            </select>
          </div>
          <div class="form-field">
            <label for="resenha">Sua resenha</label>
            <textarea id="resenha" name="resenha" rows="4" placeholder="Conte o que achou da leitura..." required></textarea>
          </div>
          <button class="button" type="submit">Publicar avaliação</button>
        </form>
      </section>

      <section class="panel">
        <p class="eyebrow">Comunidade</p>
        <h2 id="titulo-media">Avaliações dos leitores</h2>
        <div id="lista-avaliacoes" class="stack"></div>
      </section>
    </div>
  </main>

  <footer class="site-footer">
    <div class="footer-inner">
      <a class="logo" href="home.php">Doki <span>Literaturas</span></a>
      <nav class="footer-links">
        <a href="home.php">Catálogo</a>
        <a href="clubes.html">Clubes de leitura</a>
        <a href="privacidade.html">Privacidade</a>
      </nav>
      <span>Projeto acadêmico · Clube de leitura compartilhada</span>
    </div>
  </footer>

  <script src="app.js"></script>
  <script>
    const API_AVALIAR = "../controller/AvaliarController.php?action=";
    const idLivro = <?= $idLivro ?>;
    const formAvaliacao = document.getElementById("form-avaliacao");
    const listaDiv = document.getElementById("lista-avaliacoes");
    const tituloMedia = document.getElementById("titulo-media");

    async function carregarAvaliacoes() {
      const res = await fetch(API_AVALIAR + "listar&id_livro=" + idLivro);
      const data = await res.json();

      const media = data.media.media || "Sem notas";
      const total = data.media.total || 0;
      tituloMedia.textContent = `Avaliações (${total}) · Média: ${media} ★`;

      if (!data.avaliacoes.length) {
        listaDiv.innerHTML = "<p>Nenhuma resenha ainda. Seja o primeiro a avaliar!</p>";
        return;
      }

      listaDiv.innerHTML = data.avaliacoes.map(a => `
        <article style="padding-bottom: 1rem; border-bottom: 1px solid #ddd;">
          <strong>${a.autor_resenha}</strong> · <span style="color: #c58f2a;">${"★".repeat(a.nota)}${"☆".repeat(5 - a.nota)}</span>
          <small style="display:block; opacity: 0.7;">${a.data_avaliacao}</small>
          <p style="margin-top: 0.4rem;">${a.resenha}</p>
        </article>
      `).join("");
    }

    formAvaliacao.addEventListener("submit", async (e) => {
      e.preventDefault();
      const res = await fetch(API_AVALIAR + "avaliar", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({
          id_livro: idLivro,
          nota: document.getElementById("nota").value,
          resenha: document.getElementById("resenha").value
        })
      });
      const result = await res.json();
      if (!res.ok) {
        alert(result.error || "Erro ao avaliar.");
        return;
      }
      document.getElementById("resenha").value = "";
      carregarAvaliacoes();
    });

    carregarAvaliacoes();
  </script>
</body>
</html>
