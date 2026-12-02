const APP_URL = document.currentScript ? document.currentScript.src : location.href;
const API = new URL('../api.php?action=', APP_URL).href;
const LOGIN_URL = new URL('login.php', APP_URL).href;
const request = async (action, data, method = 'POST') => {
  const response = await fetch(API + action, { method, credentials: 'same-origin', headers: { 'Content-Type': 'application/json' }, body: method === 'GET' ? undefined : JSON.stringify(data || {}) });
  const result = await response.json();
  if (!response.ok) throw new Error(result.error || 'Não foi possível concluir.');
  return result;
};
const esc = value => String(value || '').replace(/[&<>"']/g, ch => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[ch]));
const message = (form, text, error = false) => { let el = form.querySelector('.form-message'); if (!el) { el = document.createElement('p'); el.className = 'form-message'; form.append(el); } el.textContent = text; el.setAttribute('role','status'); el.style.color = error ? '#a33' : '#426b52'; };

document.querySelectorAll('#formCadastro,#formLogin').forEach(form => form.addEventListener('submit', async event => {
  event.preventDefault(); const fields = new FormData(form);
  if (form.id === 'formCadastro' && fields.get('senha') !== fields.get('confirmar-senha')) { message(form,'As senhas não coincidem.',true); return; }
  try { await request(form.id === 'formCadastro' ? 'register' : 'login', {name:fields.get('nome'),email:fields.get('email'),password:fields.get('senha')}); location.href='clubes.html'; }
  catch (error) { message(form,error.message,true); }
}));

const clubForm = document.querySelector('[data-create-club]');
if (clubForm) clubForm.addEventListener('submit',async event=>{event.preventDefault();const d=new FormData(clubForm);try{const c=await request('club-create',{name:d.get('nome'),theme:d.get('tema'),description:d.get('descricao')});location.href='clube.html?id='+c.id;}catch(e){message(clubForm,e.message,true);}});

const clubList = document.querySelector('[data-club-list]');
if (clubList) request('session',null,'GET').then(({clubs,user})=>{
  if (!clubs.length) { clubList.innerHTML='<div class="notice">Ainda não há clubes. Entre para criar o primeiro.</div>'; return; }
  clubList.innerHTML=''; clubs.forEach(c=>{const card=document.createElement('article');card.className='club-card';card.innerHTML='<div class="club-card-top"><span class="club-mark">D</span><span class="tag">'+esc(c.theme)+'</span></div><h2>'+esc(c.name)+'</h2><p>'+esc(c.description||'Clube de leitura compartilhada.')+'</p><div class="club-card-footer"><span><strong>'+c.members.length+'</strong> participantes</span><a class="button button-small" href="clube.html?id='+encodeURIComponent(c.id)+'">Abrir</a></div>';
    if(user&&user.id===c.owner){const b=document.createElement('button');b.className='button button-outline button-small';b.textContent='Apagar clube';b.onclick=async()=>{if(confirm('Apagar este clube?')){await request('club-delete',{id:c.id});location.reload();}};card.append(b);}
    else if(user){const b=document.createElement('button');b.className='button button-soft button-small';b.textContent=c.members.includes(user.id)?'Você participa':'Participar';b.disabled=c.members.includes(user.id);b.onclick=async()=>{await request('club-join',{id:c.id});location.reload();};card.append(b);} clubList.append(card);
  });
}).catch(e=>clubList.innerHTML='<div class="notice">'+esc(e.message)+'</div>');

const clubPage=document.querySelector('[data-club-page]');
if(clubPage) request('session',null,'GET').then(({clubs,user})=>{
  const selected=new URLSearchParams(location.search).get('id'); const c=clubs.find(x=>x.id===selected)||clubs[0];
  if(!c){clubPage.innerHTML='<div class="notice">Nenhum clube cadastrado. <a href="novo-clube.html">Criar clube</a>.</div>';return;}
  clubPage.querySelector('[data-club-title]').textContent=c.name;clubPage.querySelector('[data-club-theme]').textContent=c.theme;clubPage.querySelector('[data-members]').textContent=c.members.length+' participantes';
  const votes=clubPage.querySelector('[data-suggestions]');votes.innerHTML=c.suggestions.length?'':'<p>Ainda não há sugestões de leitura.</p>';
  c.suggestions.forEach(s=>{const label=document.createElement('label');label.className='vote-option';label.innerHTML='<input type="radio" name="suggestion" value="'+esc(s.id)+'" required><span><strong>'+esc(s.title)+'</strong><small>'+esc(s.author)+'</small></span><span class="vote-count">'+Object.values(c.votes).filter(v=>v===s.id).length+' votos</span>';votes.append(label);});
  clubPage.querySelector('[data-vote]').onsubmit=async e=>{e.preventDefault();try{await request('vote',{id:c.id,suggestion:new FormData(e.currentTarget).get('suggestion')});location.reload();}catch(x){message(e.currentTarget,x.message,true);}};
  clubPage.querySelector('[data-suggest]').onsubmit=async e=>{e.preventDefault();const d=new FormData(e.currentTarget);try{await request('suggest',{id:c.id,title:d.get('title'),author:d.get('author'),synopsis:d.get('synopsis')});location.reload();}catch(x){message(e.currentTarget,x.message,true);}};
  const goals=clubPage.querySelector('[data-goal-list]');goals.innerHTML=c.goals.map((g,i)=>'<article class="week-item"><span class="week-number">'+String(i+1).padStart(2,'0')+'</span><div><h3>'+esc(g.week)+'</h3><p>'+esc(g.chapters)+'</p></div><span class="week-date">'+esc(g.date)+'</span></article>').join('')||'<p>Metas semanais ainda não definidas.</p>';
  if(user&&user.id===c.owner){const del=clubPage.querySelector('[data-delete]');del.hidden=false;del.onclick=async()=>{if(confirm('Apagar este clube?')){await request('club-delete',{id:c.id});location.href='clubes.html';}};clubPage.querySelector('[data-goal-panel]').hidden=false;clubPage.querySelector('[data-goal-form]').onsubmit=async e=>{e.preventDefault();const d=new FormData(e.currentTarget);try{await request('goal',{id:c.id,week:d.get('week'),chapters:d.get('chapters'),date:d.get('date')});location.reload();}catch(x){message(e.currentTarget,x.message,true);}};}
}).catch(()=>{});

const profile=document.querySelector('[data-profile]');if(profile)request('session',null,'GET').then(({user})=>{if(!user){location.href='login.php';return;}profile.elements.nome.value=user.name;profile.elements.email.value=user.email;profile.elements.bio.value=user.bio||'';profile.elements.genero.value=user.genre||'';profile.onsubmit=async e=>{e.preventDefault();const d=new FormData(profile);try{await request('profile',{name:d.get('nome'),bio:d.get('bio'),genre:d.get('genero')});message(profile,'Perfil salvo.');}catch(x){message(profile,x.message,true);}};});
const schedule=document.querySelector('[data-schedule]');if(schedule)request('session',null,'GET').then(({clubs})=>{const id=new URLSearchParams(location.search).get('id'),c=clubs.find(x=>x.id===id)||clubs[0];if(!c){schedule.innerHTML='<p>Crie ou escolha um clube para acompanhar as metas.</p>';return;}schedule.innerHTML=c.goals.map((g,i)=>'<article class="week-item"><span class="week-number">'+String(i+1).padStart(2,'0')+'</span><div><h3>'+esc(g.week)+'</h3><p>'+esc(g.chapters)+'</p></div><span class="week-date">'+esc(g.date)+'</span></article>').join('')||'<p>O clube ainda não publicou metas semanais.</p>';}).catch(()=>{});
const primaryNav = document.querySelector('.primary-nav');
if (primaryNav) request('session', null, 'GET').then(({ user }) => {
  const accountLink = primaryNav.querySelector('.header-cta');
  if (!user || !accountLink) return;
  accountLink.textContent = 'Sair';
  accountLink.href = '#logout';
  accountLink.dataset.logout = '';
  accountLink.setAttribute('aria-label', 'Sair da conta');
}).catch(() => {});

document.addEventListener('click', async event => {
  const logoutLink = event.target.closest('[data-logout]');
  if (!logoutLink) return;
  event.preventDefault();
  try {
    await request('logout');
    location.href = LOGIN_URL;
  } catch (error) {
    alert(error.message);
  }
});
const ratingSection = document.querySelector('.book-rating');
if (ratingSection) {
  const AVALIAR_API = new URL('../controller/AvaliarController.php?action=', APP_URL).href;
  const tituloLivro = document.querySelector('.detail-copy h1')?.textContent.trim() || '';
  const autorLivro = document.querySelector('.book-fact strong')?.textContent.trim() || '';
  const btnEnviar = ratingSection.querySelector('button');
  const textareaResenha = ratingSection.querySelector('textarea');
  const statusEl = ratingSection.querySelector('.rating-status');

  // Destrava o botão que estava desabilitado no HTML
  if (btnEnviar) btnEnviar.disabled = false;
  if (statusEl) statusEl.textContent = '';

  // Cria a área onde as avaliações salvas vão aparecer
  const listaAvaliacoes = document.createElement('div');
  listaAvaliacoes.style.marginTop = '2rem';
  listaAvaliacoes.style.borderTop = '1px solid #ddd';
  listaAvaliacoes.style.paddingTop = '1.5rem';
  ratingSection.append(listaAvaliacoes);

  const carregarResenhas = async () => {
    try {
      const res = await fetch(`${AVALIAR_API}listar&titulo=${encodeURIComponent(tituloLivro)}`);
      const data = await res.json();
      const media = data.media?.media || 'Sem notas';
      const total = data.media?.total || 0;

      let html = `<h3>Avaliações da comunidade (${total}) · Média: ${media} ★</h3>`;
      if (!data.avaliacoes || !data.avaliacoes.length) {
        html += '<p>Nenhuma avaliação publicada para este livro ainda.</p>';
      } else {
        html += data.avaliacoes.map(a => `
          <article style="padding: 1rem 0; border-bottom: 1px solid #eee;">
            <strong>${esc(a.autor_resenha)}</strong> · 
            <span style="color: #c58f2a;">${'★'.repeat(a.nota)}${'☆'.repeat(5 - a.nota)}</span>
            <p style="margin-top: 0.4rem;">${esc(a.resenha)}</p>
          </article>
        `).join('');
      }
      listaAvaliacoes.innerHTML = html;
    } catch (e) {
      console.error('Erro ao carregar avaliações:', e);
    }
  };

  btnEnviar.addEventListener('click', async () => {
    const estrelaMarcada = ratingSection.querySelector('input[type="radio"]:checked');
    const nota = estrelaMarcada ? Number(estrelaMarcada.value) : 0;
    const resenha = textareaResenha.value.trim();

    if (!nota) {
      statusEl.style.color = '#a33';
      statusEl.textContent = 'Selecione de 1 a 5 estrelas antes de enviar.';
      return;
    }
    if (!resenha) {
      statusEl.style.color = '#a33';
      statusEl.textContent = 'Escreva sua resenha antes de enviar.';
      return;
    }

    btnEnviar.disabled = true;
    btnEnviar.textContent = 'Enviando...';

    try {
      const res = await fetch(`${AVALIAR_API}avaliar`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ titulo: tituloLivro, autor: autorLivro, nota, resenha })
      });
      const result = await res.json();

      if (!res.ok) {
        statusEl.style.color = '#a33';
        statusEl.textContent = result.error || 'Erro ao salvar avaliação.';
      } else {
        statusEl.style.color = '#426b52';
        statusEl.textContent = 'Avaliação salva com sucesso!';
        textareaResenha.value = '';
        await carregarResenhas();
      }
    } catch (err) {
      statusEl.style.color = '#a33';
      statusEl.textContent = 'Erro de conexão com o servidor.';
    } finally {
      btnEnviar.disabled = false;
      btnEnviar.textContent = 'Enviar avaliação';
    }
  });

  carregarResenhas();
}