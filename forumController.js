const FORUM_API = "../controller/ForumController.php?action=";
const formTopico = document.getElementById("form-topico");
const listaTopicos = document.getElementById("lista-topicos");

async function renderizarTopicos() {
  const res = await fetch(FORUM_API + "listar");
  const topicos = await res.json();
  listaTopicos.innerHTML = "";

  if (!topicos.length) {
    listaTopicos.innerHTML = "<p>Nenhum tópico criado ainda.</p>";
    return;
  }

  topicos.forEach((topico) => {
    const div = document.createElement("article");
    div.className = "topico";

    const respostasHtml = (topico.respostas || [])
      .map(
        (r) => `
          <div class="resposta">
            <strong>${r.autor}:</strong> ${r.mensagem}
          </div>
        `
      )
      .join("");

    div.innerHTML = `
      <h3>${topico.titulo}</h3>
      <div class="meta">Por ${topico.autor} • ${topico.data_criacao}</div>
      <p>${topico.mensagem}</p>
      <div class="respostas">
        <h4>Respostas (${(topico.respostas || []).length})</h4>
        ${respostasHtml || "<p>Nenhuma resposta ainda.</p>"}
        <form class="form-resposta" data-id="${topico.id_topico}">
          <input type="text" name="textoResposta" placeholder="Escrever resposta..." required />
          <button type="submit">Responder</button>
        </form>
      </div>
    `;

    listaTopicos.appendChild(div);
  });
}

formTopico.addEventListener("submit", async (e) => {
  e.preventDefault();
  const titulo = document.getElementById("titulo").value.trim();
  const mensagem = document.getElementById("mensagem").value.trim();

  const res = await fetch(FORUM_API + "criar", {
    method: "POST",
    headers: { "Content-Type": "application/json" },
    body: JSON.stringify({ titulo, mensagem })
  });
  const data = await res.json();

  if (!res.ok) {
    alert(data.error || "Erro ao publicar tópico.");
    return;
  }

  formTopico.reset();
  renderizarTopicos();
});

listaTopicos.addEventListener("submit", async (e) => {
  if (!e.target.classList.contains("form-resposta")) return;
  e.preventDefault();

  const id_topico = Number(e.target.dataset.id);
  const mensagem = e.target.textoResposta.value.trim();

  const res = await fetch(FORUM_API + "responder", {
    method: "POST",
    headers: { "Content-Type": "application/json" },
    body: JSON.stringify({ id_topico, mensagem })
  });
  const data = await res.json();

  if (!res.ok) {
    alert(data.error || "Faça login para responder.");
    return;
  }

  renderizarTopicos();
});

renderizarTopicos();
