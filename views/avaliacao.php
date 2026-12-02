<?php
require_once __DIR__ . '/../config/conexao.php';
// Busca todos os livros cadastrados para o usuário escolher qual avaliar
$livros = $pdo->query("SELECT id_livros, titulo, autor FROM livros ORDER BY titulo ASC")->fetchAll(PDO::FETCH_ASSOC);
$idSelecionado = (int)($_GET['id'] ?? ($livros[0]['id_livros'] ?? 1));
?>
<!doctype html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Avaliações de Livros | Doki Literaturas</title>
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
    <section class="panel">
      <p class="eyebrow">Opinião da comunidade</p>
      <h1>Avaliar leitura</h1>

      <form id="form-avaliacao" class="forum-form">
        <label for="id_livro">Escolha o livro</label>
        <select id="id_livro" name="id_livro" required>
          <?php foreach ($livros as $l): ?>
            <option value="<?= $l['id_livros'] ?>" <?= $l['id_livros'] == $idSelecionado ? 'selected' : '' ?>>
              <?= htmlspecialchars($l['titulo'] . ' — ' . $l['autor']) ?>
            </option>
          <?php endforeach; ?>
        </select>

        <label for="nota">Nota (1 a 5 estrelas)</label>
        <select id="nota" name="nota" required>
          <option value="5">★★★★★ (5 - Excelente)</option>
          <option value="4">★★★★☆ (4 - Muito bom)</option>
          <option value="3">★★★☆☆ (3 - Bom)</option>
          <option value="2">★★☆☆☆ (2 - Regular)</option>
          <option value="1">★☆☆☆☆ (1 - Não gostei)</option>
        </select>

        <label for="resenha">Sua resenha</label>
        <textarea id="resenha" name="resenha" rows="4" placeholder="O que você achou da história?" required></textarea>

        <button class="button" type="submit">Publicar avaliação</button>
      </form>
    </section>

    <section class="panel" style="margin-top: 2rem;">
      <h2 id="titulo-media">Avaliações dos leitores</h2>
      <div id="lista-avaliacoes"></div>
    </section>
  </main>

  <script>
    const API_AVALIAR = "../controller/AvaliarController.php?action=";
    const selectLivro = document.getElementById("id_livro");
    const formAvaliacao = document.getElementById("form-avaliacao");
    const listaDiv = document.getElementById("lista-avaliacoes");
    const tituloMedia = document.getElementById("titulo-media");

    async function carregarAvaliacoes() {
      const idLivro = selectLivro.value;
      const res = await fetch(API_AVALIAR + "listar&id_livro=" + idLivro);
      const data = await res.json();

      const media = data.media.media || "Sem notas";
      const total = data.media.total || 0;
      tituloMedia.textContent = `Avaliações (${total}) · Média: ${media} ★`;

      if (!data.avaliacoes.length) {
        listaDiv.innerHTML = "<p>Nenhuma resenha para este livro ainda. Seja o primeiro!</p>";
        return;
      }

      listaDiv.innerHTML = data.avaliacoes.map(a => `
        <article class="topico" style="margin-bottom: 1rem; padding-bottom: 1rem; border-bottom: 1px solid #ddd;">
          <strong>${a.autor_resenha}</strong> · <span>${"★".repeat(a.nota)}${"☆".repeat(5 - a.nota)}</span>
          <small style="display:block; color:#666;">${a.data_avaliacao}</small>
          <p style="margin-top: 0.5rem;">${a.resenha}</p>
        </article>
      `).join("");
    }

    selectLivro.addEventListener("change", carregarAvaliacoes);

    formAvaliacao.addEventListener("submit", async (e) => {
      e.preventDefault();
      const res = await fetch(API_AVALIAR + "avaliar", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({
          id_livro: selectLivro.value,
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
