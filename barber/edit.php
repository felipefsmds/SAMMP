<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Painel do Barbeiro – Configurar Página</title>
  <style>
    :root {
      --bg-primary: #1C1C1C;
      --bg-secondary: #2F2F2F;
      --highlight: #CBA135;
      --text-light: #F1F1F1;
      --accent-red: #8B1E1E;
      --muted: #A7A7A7;
      --border: #3A3A3A;
      --shadow: rgba(0,0,0,.35);
    }

    * { box-sizing: border-box; }
    html, body { height: 100%; }
    body {
      margin: 0;
      font-family: system-ui, -apple-system, Segoe UI, Roboto, Ubuntu, Cantarell,
        Noto Sans, Helvetica, Arial, "Apple Color Emoji", "Segoe UI Emoji";
      background: linear-gradient(180deg, var(--bg-primary), #151515);
      color: var(--text-light);
    }

    header {
      position: sticky; top: 0; z-index: 5;
      background: linear-gradient(180deg, #171717, var(--bg-secondary));
      border-bottom: 1px solid var(--border);
      box-shadow: 0 8px 20px var(--shadow);
    }
    .container { max-width: 1200px; margin: 0 auto; padding: 16px; }
    .brand { display:flex; align-items:center; gap:12px; }
    .logo {
      width: 40px; height: 40px; border-radius: 12px;
      background: linear-gradient(135deg, var(--highlight), #8f6a1c);
      box-shadow: inset 0 0 0 2px rgba(0,0,0,.2), 0 6px 14px var(--shadow);
    }
    .brand h1 { font-size: 1.15rem; margin: 0; font-weight: 700; letter-spacing: .4px; }
    .brand small { display:block; color: var(--muted); font-weight: 500; }

    .layout {
      display: grid; gap: 16px; align-items: start;
      grid-template-columns: 1.2fr 1fr;
    }
    @media (max-width: 980px){ .layout{ grid-template-columns: 1fr; } }

    .card {
      background: linear-gradient(180deg, var(--bg-secondary), #262626);
      border: 1px solid var(--border);
      border-radius: 16px;
      padding: 16px;
      box-shadow: 0 12px 30px var(--shadow);
    }
    .card h2 { margin: 0 0 12px; font-size: 1.05rem; letter-spacing: .3px; }
    .card + .card { margin-top: 12px; }

    label { display: block; font-size: .9rem; color: var(--muted); margin: 6px 0; }
    input[type="text"], input[type="url"], input[type="tel"], textarea, input[type="number"] {
      width: 100%; padding: 10px 12px; border-radius: 12px; outline: none;
      background: #222; color: var(--text-light);
      border: 1px solid var(--border);
      box-shadow: inset 0 1px 0 rgba(255,255,255,.02);
    }
    textarea { resize: vertical; min-height: 110px; }

    .btn {
      appearance: none; border: none; cursor: pointer; user-select: none;
      padding: 10px 14px; border-radius: 12px; font-weight: 700;
      transition: transform .08s ease, box-shadow .2s ease, filter .15s;
      letter-spacing: .2px;
    }
    .btn:hover { filter: brightness(1.05); }
    .btn:active { transform: translateY(1px) scale(.99); }

    .btn-primary { background: var(--highlight); color: #121212; }
    .btn-ghost { background: transparent; color: var(--text-light); border: 1px solid var(--border); }
    .btn-danger { background: var(--accent-red); color: #fff; }

    .row { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
    @media (max-width: 640px){ .row{ grid-template-columns: 1fr; } }

    .inline { display:flex; gap:8px; align-items:center; flex-wrap: wrap; }
    .divider { height: 1px; background: var(--border); margin: 14px 0; }

    /* Preview */
    .preview { position: sticky; top: 76px; }
    .preview .hero {
      position: relative; overflow: hidden; border-radius: 16px; height: 260px;
      border: 1px solid var(--border);
      background: #111;
    }
    .carousel-track { display:flex; width: 100%; height:100%; transition: transform .6s ease; }
    .carousel-track img { width: 100%; height: 100%; object-fit: cover; flex: 0 0 100%; }
    .dots { position:absolute; bottom: 10px; left: 0; right:0; display:flex; gap:6px; justify-content:center; }
    .dot { width: 8px; height: 8px; border-radius: 999px; background: rgba(255,255,255,.35); box-shadow: 0 1px 4px var(--shadow); }
    .dot.active { background: var(--highlight); }

    .titlebar { display:flex; align-items:center; justify-content:space-between; margin-top: 12px; }
    .titlebar h3 { margin: 0; font-size: 1rem; }

    .services { display:grid; grid-template-columns: 1fr 1fr; gap: 10px; }
    @media (max-width: 980px){ .services{ grid-template-columns: 1fr; } }
    .service-item { padding:12px; border:1px solid var(--border); border-radius:14px; background:#1e1e1e; }
    .service-item h4 { margin: 0 0 6px; font-size: .98rem; color: var(--highlight); }
    .price { font-weight: 800; }

    .contact-grid { display:grid; grid-template-columns: 1fr 1fr; gap: 10px; }
    @media (max-width: 640px){ .contact-grid { grid-template-columns: 1fr; } }
    .contact-item{ border:1px solid var(--border); border-radius:14px; padding:10px; background:#1e1e1e; }

    .pill { display:inline-block; font-size:.75rem; padding:4px 8px; border-radius:999px; border:1px solid var(--border); color: var(--muted); }
    .muted { color: var(--muted); }

    .list { display:flex; flex-direction:column; gap:10px; }
    .list .rowline { display:grid; grid-template-columns: 1fr auto; gap: 8px; align-items:center; }
  </style>
</head>
<body>
  <header>
    <div class="container">
      <div class="brand">
        <div class="logo" aria-hidden="true"></div>
        <div>
          <h1>Painel do Barbeiro</h1>
          <small>Configure as informações que irão para o seu site</small>
        </div>
      </div>
    </div>
  </header>

  <main class="container" style="padding-top: 18px; padding-bottom: 36px;">
    <div class="layout">
      <!-- LEFT: FORM -->
      <section>
        <div class="card">
          <h2>Identidade</h2>
          <div class="row">
            <div>
              <label for="shopName">Nome da barbearia / profissional</label>
              <input type="text" id="shopName" placeholder="Barbearia do João" />
            </div>
            <div>
              <label for="slogan">Slogan (opcional)</label>
              <input type="text" id="slogan" placeholder="Tradição e estilo" />
            </div>
          </div>
        </div>

        <div class="card">
          <h2>Carrossel de Fotos</h2>
          <p class="muted">Cole URLs de imagens (ou arraste e solte arquivos para um servidor e cole o link). Clique em “Adicionar foto”.</p>
          <div id="carouselList" class="list"></div>
          <div class="inline">
            <input type="url" id="carouselInput" placeholder="https://exemplo.com/foto.jpg" />
            <button class="btn btn-primary" id="addCarousel">Adicionar foto</button>
            <button class="btn btn-ghost" id="clearCarousel">Limpar</button>
          </div>
        </div>

        <div class="card">
          <h2>Serviços</h2>
          <div class="row">
            <div>
              <label for="serviceName">Serviço</label>
              <input type="text" id="serviceName" placeholder="Corte masculino" />
            </div>
            <div>
              <label for="servicePrice">Preço (R$)</label>
              <input type="number" id="servicePrice" placeholder="40" min="0" step="0.01" />
            </div>
          </div>
          <label for="serviceDesc">Descrição (opcional)</label>
          <textarea id="serviceDesc" placeholder="Detalhes, duração, diferenciais..."></textarea>
          <div class="inline">
            <button class="btn btn-primary" id="addService">Adicionar serviço</button>
            <button class="btn btn-ghost" id="clearServices">Limpar serviços</button>
          </div>
          <div class="divider"></div>
          <div id="servicesList" class="list"></div>
        </div>

        <div class="card">
          <h2>Sobre</h2>
          <label for="about">Sobre sua loja ou carreira</label>
          <textarea id="about" placeholder="Conte sua história, missão, prêmios, experiência..."></textarea>
        </div>

        <div class="card">
          <h2>Contatos</h2>
          <div class="row">
            <div>
              <label for="phone">Telefone</label>
              <input type="tel" id="phone" placeholder="(11) 99999-9999" />
            </div>
            <div>
              <label for="whatsapp">WhatsApp</label>
              <input type="tel" id="whatsapp" placeholder="(11) 98888-8888" />
            </div>
          </div>
          <div class="row" style="margin-top: 8px;">
            <div>
              <label for="instagram">Instagram</label>
              <input type="text" id="instagram" placeholder="@sua_barbearia" />
            </div>
            <div>
              <label for="address">Endereço</label>
              <input type="text" id="address" placeholder="Rua Exemplo, 123 - Bairro - Cidade" />
            </div>
          </div>
          <label for="hours" style="margin-top: 8px;">Horários</label>
          <input type="text" id="hours" placeholder="Seg a Sáb, 9h às 19h" />
        </div>

        <div class="inline" style="gap: 10px; margin-top: 10px;">
          <button class="btn btn-primary" id="save">Salvar rascunho</button>
          <button class="btn btn-primary" id="save"><a href=""> Salvar e Enviar</a></button>
          <button class="btn btn-ghost" id="load">Carregar rascunho</button>
          <button class="btn btn-danger" id="reset">Limpar tudo</button>
          <span class="pill">Salva no navegador (localStorage)</span>
        </div>
      </section>

      <!-- RIGHT: PREVIEW -->
      <aside class="preview">
        <div class="card">
          <div class="hero">
            <div class="carousel-track" id="carouselTrack"></div>
            <div class="dots" id="carouselDots"></div>
          </div>
          <div class="titlebar">
            <div>
              <h3 id="previewName">Sua Barbearia</h3>
              <div class="muted" id="previewSlogan">Slogan vai aqui</div>
            </div>
            <span class="pill">Pré-visualização</span>
          </div>
        </div>

        <div class="card">
          <h2>Serviços</h2>
          <div class="services" id="previewServices"></div>
        </div>

        <div class="card">
          <h2>Sobre</h2>
          <p id="previewAbout" class="muted">Conte aqui sobre sua trajetória, estilo e diferenciais.</p>
        </div>

        <div class="card">
          <h2>Contatos</h2>
          <div class="contact-grid" id="previewContacts"></div>
        </div>
      </aside>
    </div>
  </main>

  <script>
    const $ = (sel) => document.querySelector(sel);

    // Elements
    const shopName = $('#shopName');
    const slogan = $('#slogan');
    const carouselInput = $('#carouselInput');
    const addCarouselBtn = $('#addCarousel');
    const clearCarouselBtn = $('#clearCarousel');
    const carouselList = $('#carouselList');
    const servicesList = $('#servicesList');
    const addServiceBtn = $('#addService');
    const clearServicesBtn = $('#clearServices');

    const about = $('#about');
    const phone = $('#phone');
    const whatsapp = $('#whatsapp');
    const instagram = $('#instagram');
    const address = $('#address');
    const hours = $('#hours');

    const previewName = $('#previewName');
    const previewSlogan = $('#previewSlogan');
    const previewAbout = $('#previewAbout');
    const previewServices = $('#previewServices');
    const previewContacts = $('#previewContacts');
    const track = $('#carouselTrack');
    const dots = $('#carouselDots');

    const saveBtn = $('#save');
    const loadBtn = $('#load');
    const resetBtn = $('#reset');

    // State
    let images = [];
    let services = [];

    // Helpers
    function currency(v) {
        if (v == null || v === '') return 'R$ 0,00';
        const n = Number(v);
        return n.toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' });
    }

    function renderCarouselList() {
        carouselList.innerHTML = '';
        images.forEach((url, idx) => {
            const row = document.createElement('div');
            row.className = 'rowline';
            row.innerHTML = `
                <input type="url" value="${url}" data-idx="${idx}" />
                <div class="inline">
                    <button class="btn btn-ghost" data-act="up" data-idx="${idx}">↑</button>
                    <button class="btn btn-ghost" data-act="down" data-idx="${idx}">↓</button>
                    <button class="btn btn-danger" data-act="del" data-idx="${idx}">Remover</button>
                </div>
            `;
            carouselList.appendChild(row);
        });
    }

    function renderCarouselPreview() {
        track.innerHTML = images.map(src => `<img src="${src}" alt="Foto do carrossel"/>`).join('');
        dots.innerHTML = images.map((_, i) => `<div class="dot${i === 0 ? ' active' : ''}"></div>`).join('');
        carouselIndex = 0;
        updateCarousel();
    }

    let carouselIndex = 0;
    let carouselTimer = null;

    function updateCarousel() {
        const total = images.length;
        if (total === 0) {
            track.style.transform = 'translateX(0)';
            dots.innerHTML = '';
            return;
        }
        track.style.transform = `translateX(-${carouselIndex * 100}%)`;
        [...dots.children].forEach((d, i) => d.classList.toggle('active', i === carouselIndex));
    }

    function startCarousel() {
        if (carouselTimer) clearInterval(carouselTimer);
        carouselTimer = setInterval(() => {
            if (images.length === 0) return;
            carouselIndex = (carouselIndex + 1) % images.length;
            updateCarousel();
        }, 3500);
    }

    function renderServicesList() {
        servicesList.innerHTML = '';
        services.forEach((s, idx) => {
            const card = document.createElement('div');
            card.className = 'rowline';
            card.innerHTML = `
                <div class="inline" style="gap:6px; flex-wrap:nowrap;">
                    <input type="text" value="${s.name}" data-field="name" data-idx="${idx}" />
                    <input type="number" value="${s.price}" data-field="price" data-idx="${idx}" style="max-width:140px;" />
                </div>
                <div class="inline">
                    <button class="btn btn-ghost" data-sact="up" data-idx="${idx}">↑</button>
                    <button class="btn btn-ghost" data-sact="down" data-idx="${idx}">↓</button>
                    <button class="btn btn-danger" data-sact="del" data-idx="${idx}">Remover</button>
                </div>
                <div style="grid-column:1/-1;">
                    <textarea data-field="desc" data-idx="${idx}">${s.desc || ''}</textarea>
                </div>
            `;
            servicesList.appendChild(card);
        });
    }

    function renderServicesPreview() {
        previewServices.innerHTML = services.map(s => `
            <div class="service-item">
                <h4>${s.name}</h4>
                <div class="inline" style="justify-content:space-between;">
                    <span class="muted">${s.desc || ''}</span>
                    <span class="price">${currency(s.price)}</span>
                </div>
            </div>
        `).join('');
    }

    function renderContacts() {
        const items = [];
        if (phone.value) items.push(`<div class="contact-item"><strong>Telefone</strong><br><span class="muted">${phone.value}</span></div>`);
        if (whatsapp.value) items.push(`<div class="contact-item"><strong>WhatsApp</strong><br><span class="muted">${whatsapp.value}</span></div>`);
        if (instagram.value) items.push(`<div class="contact-item"><strong>Instagram</strong><br><span class="muted">${instagram.value}</span></div>`);
        if (address.value) items.push(`<div class="contact-item"><strong>Endereço</strong><br><span class="muted">${address.value}</span></div>`);
        if (hours.value) items.push(`<div class="contact-item"><strong>Horários</strong><br><span class="muted">${hours.value}</span></div>`);
        previewContacts.innerHTML = items.join('');
    }

    function renderIdentity() {
        previewName.textContent = shopName.value || 'Sua Barbearia';
        previewSlogan.textContent = slogan.value || 'Slogan vai aqui';
    }

    function renderAbout() {
        previewAbout.textContent = about.value || 'Conte aqui sobre sua trajetória, estilo e diferenciais.';
    }

    function syncAll() {
        renderCarouselList();
        renderCarouselPreview();
        renderServicesList();
        renderServicesPreview();
        renderContacts();
        renderIdentity();
        renderAbout();
        startCarousel();
    }

    // Listeners – Carousel
    addCarouselBtn.addEventListener('click', () => {
        const url = carouselInput.value.trim();
        if (url) {
            images.push(url);
            carouselInput.value = '';
            renderCarouselList();
            renderCarouselPreview();
            startCarousel();
        }
    });
    clearCarouselBtn.addEventListener('click', () => {
        images = [];
        renderCarouselList();
        renderCarouselPreview();
    });

    carouselList.addEventListener('input', (e) => {
        const t = e.target;
        const idx = Number(t.dataset.idx);
        if (t.type === 'url' && !Number.isNaN(idx)) {
            images[idx] = t.value;
            renderCarouselPreview();
        }
    });
    carouselList.addEventListener('click', (e) => {
        const btn = e.target.closest('button');
        if (!btn) return;
        const idx = Number(btn.dataset.idx);
        const act = btn.dataset.act;
        if (act === 'del') {
            images.splice(idx, 1);
        }
        if (act === 'up' && idx > 0) {
            [images[idx - 1], images[idx]] = [images[idx], images[idx - 1]];
        }
        if (act === 'down' && idx < images.length - 1) {
            [images[idx + 1], images[idx]] = [images[idx], images[idx + 1]];
        }
        renderCarouselList();
        renderCarouselPreview();
    });

    // Listeners – Services
    addServiceBtn.addEventListener('click', () => {
        const name = $('#serviceName').value.trim();
        const price = $('#servicePrice').value;
        const desc = $('#serviceDesc').value.trim();
        if (!name) return;
        services.push({
            name,
            price,
            desc
        });
        $('#serviceName').value = '';
        $('#servicePrice').value = '';
        $('#serviceDesc').value = '';
        renderServicesList();
        renderServicesPreview();
    });
    clearServicesBtn.addEventListener('click', () => {
        services = [];
        renderServicesList();
        renderServicesPreview();
    });

    servicesList.addEventListener('input', (e) => {
        const t = e.target;
        const idx = Number(t.dataset.idx);
        const field = t.dataset.field;
        if (field) {
            services[idx][field] = t.value;
            renderServicesPreview();
        }
    });
    servicesList.addEventListener('click', (e) => {
        const btn = e.target.closest('button');
        if (!btn) return;
        const idx = Number(btn.dataset.idx);
        const act = btn.dataset.sact;
        if (act === 'del') {
            services.splice(idx, 1);
        }
        if (act === 'up' && idx > 0) {
            [services[idx - 1], services[idx]] = [services[idx], services[idx - 1]];
        }
        if (act === 'down' && idx < services.length - 1) {
            [services[idx + 1], services[idx]] = [services[idx], services[idx + 1]];
        }
        renderServicesList();
        renderServicesPreview();
    });

    // Identity / About / Contacts live
    [shopName, slogan].forEach(el => el.addEventListener('input', renderIdentity));
    about.addEventListener('input', renderAbout);
    ;
    [phone, whatsapp, instagram, address, hours].forEach(el => el.addEventListener('input', renderContacts));

    // Save/Load to PHP
    saveBtn.addEventListener('click', async () => {
        const data = {
            nome: shopName.value,
            slogan: slogan.value,
            fotos: images,
            servicos: services,
            sobre: about.value,
            contatos: {
                phone: phone.value,
                whatsapp: whatsapp.value,
                instagram: instagram.value,
                address: address.value,
                hours: hours.value
            }
        };

        try {
            const response = await fetch('save.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify(data)
            });
            const result = await response.json();
            if (result.success) {
                saveBtn.textContent = 'Salvo! ✔';
                console.log('Dados salvos com sucesso.');
            } else {
                saveBtn.textContent = 'Erro ao salvar ❌';
                console.error('Erro ao salvar dados:', result.message);
            }
        } catch (error) {
            saveBtn.textContent = 'Erro de conexão ⚠️';
            console.error('Erro na requisição:', error);
        } finally {
            setTimeout(() => {
                saveBtn.textContent = 'Salvar e enviar';
            }, 2000);
        }
    });

    loadBtn.addEventListener('click', async () => {
        try {
            const response = await fetch('load.php');
            const result = await response.json();

            if (result.success && result.data) {
                const d = result.data;
                shopName.value = d.nome || '';
                slogan.value = d.slogan || '';
                images = Array.isArray(d.fotos) ? d.fotos : [];
                services = Array.isArray(d.servicos) ? d.servicos : [];
                about.value = d.sobre || '';
                phone.value = d.contatos?.phone || '';
                whatsapp.value = d.contatos?.whatsapp || '';
                instagram.value = d.contatos?.instagram || '';
                address.value = d.contatos?.address || '';
                hours.value = d.contatos?.hours || '';
                syncAll();
                console.log('Dados carregados com sucesso.');
            } else {
                console.log('Nenhum dado encontrado no servidor.');
                // Você pode limpar os campos se não houver dados
                shopName.value = slogan.value = about.value = phone.value = whatsapp.value = instagram.value = address.value = hours.value = '';
                images = [];
                services = [];
                syncAll();
            }
        } catch (error) {
            console.error('Erro na requisição para carregar dados:', error);
        }
    });

    resetBtn.addEventListener('click', () => {
        if (!confirm('Tem certeza que deseja limpar tudo?')) return;
        shopName.value = slogan.value = about.value = phone.value = whatsapp.value = instagram.value = address.value = hours.value = '';
        images = [];
        services = [];
        syncAll();
    });

    // Init
    syncAll();
    loadBtn.click(); // Carrega os dados do servidor ao abrir a página
</script>
</body>
</html>
