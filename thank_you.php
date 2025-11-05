<?php
// thank-you.php
// === Конфігурація - замініть заглушки на ваші значення ===
$BOT_TOKEN = 'YOUR_BOT_TOKEN_HERE';
$CHAT_ID  = 'YOUR_CHAT_ID_HERE';

// === Функція безпечного читання POST ===
function post($key){
  return isset($_POST[$key]) ? trim($_POST[$key]) : '';
}

$product = htmlspecialchars(post('product'));
$name = htmlspecialchars(post('name'));
$phone = htmlspecialchars(post('phone'));
$qty = htmlspecialchars(post('qty'));\$size = htmlspecialchars(post('size'));

// Build message
$parts = [];
$parts[] = "🛍️ Нове замовлення з сайту";
if($name) $parts[] = "👤 Ім'я: {$name}";
if($phone) $parts[] = "📞 Телефон: {$phone}";
if($product) $parts[] = "📦 Товар: {$product}";
if($size) $parts[] = "📏 Висота: {$size}";
if($qty) $parts[] = "🔢 Кількість: {$qty}";

$message = implode("\n", $parts);

// Send to Telegram via cURL
$send_result = false;
if($BOT_TOKEN !== 'YOUR_BOT_TOKEN_HERE' && $CHAT_ID !== 'YOUR_CHAT_ID_HERE'){
  $url = "https://api.telegram.org/bot{$BOT_TOKEN}/sendMessage";
  $payload = [
    'chat_id' => $CHAT_ID,
    'text' => $message,
    'parse_mode' => 'HTML'
  ];

  $ch = curl_init();
  curl_setopt($ch, CURLOPT_URL, $url);
  curl_setopt($ch, CURLOPT_POST, true);
  curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
  curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
  curl_setopt($ch, CURLOPT_TIMEOUT, 5);
  $resp = curl_exec($ch);
  $err = curl_error($ch);
  curl_close($ch);
  $send_result = $resp !== false && $err === '';
}

?>
<!doctype html>
<html lang="uk">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Новорічний каталог — Ялинки, Декор, Гірлянди</title>
  <meta name="description" content="Односторінковий адаптивний каталог новорічних товарів: ялинки, декор, гірлянди. Модальні картки товарів, форма покупки, слайдер фото та відео." />
  <style>
    :root{
      --bg:#FFF8E7; /* кремово-золотистий */
      --card:#fff;
      --accent-green:#2e7d32;
      --accent-red:#8B0000; /* бордово-червоний */
      --muted:#6b6b6b;
      --maxwidth:1100px;
      --gap:18px;
      --radius:14px;
    }
    *{box-sizing:border-box}
    html,body{height:100%}
    body{margin:0;background:var(--bg);color:#212121;font-family:Inter,system-ui,Segoe UI,Roboto,Arial;line-height:1.4}
    a{color:inherit;text-decoration:none}
    img{max-width:100%;display:block}
    .container{max-width:var(--maxwidth);margin:0 auto;padding:24px}

    /* Header */
    header{position:fixed;inset:0 0 auto 0;top:0;left:0;right:0;height:70px;display:flex;align-items:center;gap:12px;padding:10px 20px;z-index:120;transition:background 0.35s,box-shadow 0.35s;color:inherit;background:transparent}
    header.scrolled{background:var(--accent-red);color:#fff;box-shadow:0 6px 24px rgba(0,0,0,0.12)}
    .brand{display:flex;align-items:center;gap:12px;font-weight:700}
    .logo{width:48px;height:48px;border-radius:10px;background:linear-gradient(135deg,#c62828,#2e7d32);display:flex;align-items:center;justify-content:center;color:#fff}

    /* burger */
    .burger{width:46px;height:46px;border-radius:10px;background:rgba(255,255,255,0.9);display:flex;align-items:center;justify-content:center;cursor:pointer}
    .lines{width:22px;height:14px;position:relative}
    .lines:before,.lines:after,.lines div{content:"";position:absolute;left:0;right:0;height:2px;background:#333;border-radius:2px}
    .lines:before{top:0}
    .lines div{top:6px}
    .lines:after{bottom:0}

    .nav-panel{position:fixed;left:16px;top:78px;background:var(--card);border-radius:12px;padding:8px;display:none;flex-direction:column;gap:6px;z-index:130;box-shadow:0 8px 30px rgba(0,0,0,0.08)}
    .nav-panel a{padding:8px 12px;border-radius:8px;font-weight:700;color:#222}

    /* Hero */
    main{padding-top:100px}
    .hero{min-height:48vh;display:flex;align-items:center;padding:40px 20px}
    .hero .content{max-width:640px}
    h1{margin:0 0 8px;color:var(--accent-green);font-size:34px}
    p.lead{margin:0 0 18px;color:var(--muted)}
    .cta{display:flex;gap:12px}
    .btn{padding:10px 14px;border-radius:10px;border:none;font-weight:700;cursor:pointer}
    .btn.primary{background:linear-gradient(90deg,var(--accent-green),#2e8b57);color:#fff}
    .btn.ghost{background:linear-gradient(90deg,#c62828,#8B0000);color:#fff}

    /* quick links */
    .quick-links{display:flex;gap:12px;flex-wrap:wrap;margin:16px 0}
    .quick-links a{background:var(--card);padding:10px 14px;border-radius:10px;box-shadow:0 4px 14px rgba(0,0,0,0.06);font-weight:700}

    /* Sections */
    section{padding:30px 0}
    section h2{text-align:left;margin:0 0 12px;color:var(--accent-red)}
    .grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:var(--gap)}
    .card{background:var(--card);padding:12px;border-radius:12px;box-shadow:0 6px 18px rgba(0,0,0,0.06);display:flex;flex-direction:column;gap:10px}
    .thumb{height:180px;border-radius:8px;overflow:hidden;background:#f2f2f2}
    .card h3{margin:6px 0 0;color:var(--accent-green);font-size:16px}
    .price{font-weight:800;color:var(--accent-red)}
    .actions{display:flex;gap:8px;margin-top:auto}
    .small{padding:8px 10px;border-radius:10px;font-weight:700;cursor:pointer;border:none}
    .small.buy{background:linear-gradient(90deg,var(--accent-green),#2e8b57);color:#fff}
    .small.details{background:linear-gradient(90deg,#c62828,#8B0000);color:#fff}

    /* Modal overlay & content */
    .overlay{position:fixed;inset:0;display:none;align-items:center;justify-content:center;background:rgba(0,0,0,0.45);z-index:200}
    .overlay.active{display:flex}
    .modal-wrap{background:var(--card);border-radius:14px;max-width:900px;width:100%;max-height:90vh;overflow:auto;padding:18px;box-shadow:0 12px 40px rgba(0,0,0,0.2);position:relative}
    .modal-close{position:absolute;left:12px;top:12px;background:#f3f3f3;border-radius:8px;padding:6px;cursor:pointer}

    .modal-grid{display:grid;grid-template-columns:1fr 360px;gap:18px}
    .slider .main{height:320px;display:flex;align-items:center;justify-content:center;background:#faf7f0;border-radius:10px}
    .thumbs{display:flex;gap:8px;margin-top:10px;flex-wrap:wrap}
    .thumbs img{width:64px;height:64px;object-fit:cover;border-radius:6px;cursor:pointer}

    .buy-form label{display:block;font-size:14px;margin-bottom:8px;color:#333}
    .buy-form input,.buy-form select{width:100%;padding:10px;border-radius:8px;border:1px solid #e7e0d4;background:#fff}
    .buy-form .row{display:flex;gap:8px}

    footer{padding:30px 0;color:var(--muted);text-align:center}

    /* responsive */
    @media (max-width:980px){.modal-grid{grid-template-columns:1fr}.hero{padding:20px}.slider .main{height:260px}}
    @media (max-width:560px){h1{font-size:24px}.grid{grid-template-columns:repeat(1,1fr)}header{padding:8px 12px;height:64px}}
  </style>
</head>
<body>
  <header id="siteHeader">
    <div style="display:flex;align-items:center;gap:12px">
      <div class="burger" id="burger" aria-label="Меню"><div class="lines"><div></div></div></div>
      <div class="brand"><div class="logo">🎄</div><div style="font-weight:700">Різдвяна крамниця</div></div>
    </div>
    <nav class="nav-panel" id="navPanel">
      <a href="#trees">ЯЛИНКИ</a>
      <a href="#decor">ДЕКОР</a>
      <a href="#lights">ГІРЛЯНДИ</a>
    </nav>
  </header>

  <main class="container">
    <section class="hero">
      <div class="content">
        <h1>Новорічні ялинки, декор і гірлянди</h1>
        <p class="lead">Теплий святковий каталог — шукайте подарунки та прикраси. Клікніть «Детальніше» щоб побачити фото/відео й опис.</p>
        <div class="cta"><button class="btn primary" data-anchor="trees">ЯЛИНКИ</button><button class="btn ghost" data-anchor="decor">ДЕКОР</button></div>
      </div>
    </section>

    <div class="quick-links"><a href="#trees">ЯЛИНКИ</a><a href="#decor">ДЕКОР</a><a href="#lights">ГІРЛЯНДИ</a></div>

    <section id="trees">
      <h2>ЯЛИНКИ</h2>
      <div class="grid" id="grid-trees"></div>
    </section>

    <section id="decor">
      <h2>ДЕКОР</h2>
      <div class="grid" id="grid-decor"></div>
    </section>

    <section id="lights">
      <h2>ГІРЛЯНДИ</h2>
      <div class="grid" id="grid-lights"></div>
    </section>

    <footer>
      © <span id="year"></span> Різдвяна крамниця — Контакт: +380 99 000 00 00
    </footer>
  </main>

  <!-- Modal overlay -->
  <div class="overlay" id="overlay" aria-hidden="true">
    <div class="modal-wrap" role="dialog" aria-modal="true" id="modalWrap">
      <button class="modal-close" id="modalClose" aria-label="Закрити">←</button>
      <div id="modalInner"></div>
    </div>
  </div>

  <script>
    // --- sample test data (3 items per category) ---
    const trees = [
      {id:'t1',title:'Ялинка Товар 1',price:1200,images:['https://placehold.co/800x600/ddd8c8/8b0000.png?text=Tree+1'] ,short:'Тестова ялинка 1',long:'Детальний опис тестової ялинки 1.'},
      {id:'t2',title:'Ялинка Товар 2',price:1500,images:['https://placehold.co/800x600/ddd8c8/8b0000.png?text=Tree+2'],short:'Тестова ялинка 2',long:'Детальний опис тестової ялинки 2.'},
      {id:'t3',title:'Ялинка Товар 3',price:1800,images:['https://placehold.co/800x600/ddd8c8/8b0000.png?text=Tree+3'],short:'Тестова ялинка 3',long:'Детальний опис тестової ялинки 3.'}
    ];
    const decor = [
      {id:'d1',title:'Декор Товар 1',price:250,images:['https://placehold.co/800x600/f7e9d0/2e7d32.png?text=Decor+1'],short:'Короткий опис декору 1',long:'Детальний опис декору 1.'},
      {id:'d2',title:'Декор Товар 2',price:320,images:['https://placehold.co/800x600/f7e9d0/2e7d32.png?text=Decor+2'],short:'Короткий опис декору 2',long:'Детальний опис декору 2.'},
      {id:'d3',title:'Декор Товар 3',price:180,images:['https://placehold.co/800x600/f7e9d0/2e7d32.png?text=Decor+3'],short:'Короткий опис декору 3',long:'Детальний опис декору 3.'}
    ];
    const lights = [
      {id:'l1',title:'Гірлянда Товар 1',price:300,images:['https://placehold.co/800x600/fff0d9/c62828.png?text=Lights+1'],short:'Короткий опис гірлянди 1',long:'Детальний опис гірлянди 1.'},
      {id:'l2',title:'Гірлянда Товар 2',price:420,images:['https://placehold.co/800x600/fff0d9/c62828.png?text=Lights+2'],short:'Короткий опис гірлянди 2',long:'Детальний опис гірлянди 2.'},
      {id:'l3',title:'Гірлянда Товар 3',price:520,images:['https://placehold.co/800x600/fff0d9/c62828.png?text=Lights+3'],short:'Короткий опис гірлянди 3',long:'Детальний опис гірлянди 3.'}
    ];

    // render function
    function renderList(list, containerId, isTree=false){
      const container = document.getElementById(containerId);
      container.innerHTML='';
      list.forEach(p=>{
        const el = document.createElement('article'); el.className='card';
        el.innerHTML = `
          <div class="thumb"><img src="${p.images[0]}" alt="${p.title}"></div>
          <h3>${p.title}</h3>
          <div style="color:var(--muted);font-size:13px">${p.short}</div>
          <div style="display:flex;justify-content:space-between;align-items:center;gap:8px;margin-top:8px"><div class="price">${p.price} ₴</div></div>
          <div class="actions">
            <button class="small buy" data-id="${p.id}">КУПИТИ</button>
            <button class="small details" data-id="${p.id}">Детальніше</button>
          </div>
        `;
        // attach product object reference
        el.dataset.pid = p.id;
        container.appendChild(el);
      });
    }

    renderList(trees,'grid-trees',true);
    renderList(decor,'grid-decor');
    renderList(lights,'grid-lights');

    // helper to find product by id
    function findProductById(id){
      return trees.concat(decor,lights).find(x=>x.id===id);
    }

    // modal behavior
    const overlay = document.getElementById('overlay');
    const modalInner = document.getElementById('modalInner');
    const modalClose = document.getElementById('modalClose');

    function openModal(){ overlay.classList.add('active'); document.body.style.overflow='hidden'; overlay.setAttribute('aria-hidden','false'); }
    function closeModal(){ overlay.classList.remove('active'); document.body.style.overflow=''; modalInner.innerHTML=''; overlay.setAttribute('aria-hidden','true'); }

    modalClose.addEventListener('click', closeModal);
    overlay.addEventListener('click', (e)=>{ if(e.target===overlay) closeModal(); });
    window.addEventListener('keydown',(e)=>{ if(e.key==='Escape') closeModal(); });

    document.addEventListener('click', (e)=>{
      const buyBtn = e.target.closest('.buy');
      const detBtn = e.target.closest('.details');
      if(buyBtn){
        const id = buyBtn.getAttribute('data-id'); const product = findProductById(id); showBuyModal(product);
      }
      if(detBtn){
        const id = detBtn.getAttribute('data-id'); const product = findProductById(id); showDetailsModal(product);
      }
    });

    // Buy modal: different form for trees (with size select)
    function showBuyModal(product){
      const isTree = product.id.startsWith('t');
      const extra = isTree ? `
            <label>Висота ялинки
              <select name="size" required>
                <option value="1.1м">1.1м</option>
                <option value="1.5м">1.5м</option>
                <option value="1.8м">1.8м</option>
                <option value="2.2м">2.2м</option>
                <option value="2.5м">2.5м</option>
              </select>
            </label>` : `
            <label>Кількість
              <input type="number" name="qty" value="1" min="1" required />
            </label>`;

      modalInner.innerHTML = `
        <div style="display:flex;flex-direction:column;gap:12px">
          <h3 style="margin:0">Купівля — ${product.title}</h3>
          <div style="display:flex;gap:12px;align-items:center">
            <div style="width:96px;height:96px;border-radius:8px;overflow:hidden"><img src="${product.images[0]}" alt="${product.title}"/></div>
            <div>
              <div style="color:var(--muted);font-size:13px">Ціна</div>
              <div style="font-weight:800;font-size:18px;color:var(--accent-red)">${product.price} ₴</div>
            </div>
          </div>
          <form class="buy-form" action="thank-you.php" method="POST">
            <input type="hidden" name="product" value="${product.title}">
            <label>Ім'я
              <input type="text" name="name" required placeholder="Ваше ім'я" />
            </label>
            <label>Телефон
              <input type="tel" name="phone" required placeholder="+380..." />
            </label>
            ${extra}
            <div style="display:flex;gap:8px;margin-top:8px">
              <button class="btn ghost" type="submit">Підтвердити замовлення</button>
              <button type="button" class="btn primary" id="cancelBuy">Скасувати</button>
            </div>
          </form>
        </div>
      `;

      openModal();
      document.getElementById('cancelBuy').addEventListener('click', closeModal);
    }

    // Details modal with gallery + YouTube iframe
    function showDetailsModal(product){
      modalInner.innerHTML = `
        <div class="modal-grid">
          <div>
            <div class="slider">
              <div class="main"><img src="${product.images[0]}" alt="${product.title}" style="max-width:100%;height:auto;"/></div>
              <div class="thumbs">${product.images.map(src=>`<img src="${src}" alt="thumb" />`).join('')}</div>
            </div>
            <div style="margin-top:12px">
              <div style="background:#000;color:#fff;padding:8px;border-radius:8px;text-align:center">Відео-огляд (YouTube-заглушка)</div>
              <div style="margin-top:8px;position:relative;padding-bottom:56.25%;height:0;overflow:hidden;border-radius:8px;background:#000">
                <iframe src="https://www.youtube.com/embed/dQw4w9WgXcQ" title="YouTube video" style="position:absolute;left:0;top:0;width:100%;height:100%;border:0" allowfullscreen></iframe>
              </div>
            </div>
          </div>
          <aside>
            <h3 style="margin-top:0">${product.title}</h3>
            <div style="color:var(--muted);margin-bottom:8px">${product.short}</div>
            <div style="font-weight:800;font-size:20px;margin-bottom:12px;color:var(--accent-red)">${product.price} ₴</div>
            <p style="color:var(--muted)">${product.long}</p>
            <div style="margin-top:12px;display:flex;gap:8px">
              <button class="btn primary" id="detailBuy">КУПИТИ</button>
              <button class="btn ghost" id="detailClose">Закрити</button>
            </div>
          </aside>
        </div>
      `;

      openModal();
      document.getElementById('detailClose').addEventListener('click', closeModal);
      document.getElementById('detailBuy').addEventListener('click', ()=>{ showBuyModal(product); });

      // thumbnail click to change main image
      const thumbs = modalInner.querySelectorAll('.thumbs img');
      const main = modalInner.querySelector('.main');
      thumbs.forEach(t=>t.addEventListener('click', ()=>{ main.innerHTML = ''; const img = document.createElement('img'); img.src = t.src; main.appendChild(img); }));
    }

    // navigation anchors + burger
    document.querySelectorAll('[data-anchor]').forEach(btn=>btn.addEventListener('click', ()=>{ const target = btn.getAttribute('data-anchor'); document.getElementById(target).scrollIntoView({behavior:'smooth',block:'start'}); }));
    const burger = document.getElementById('burger'); const navPanel = document.getElementById('navPanel');
    burger.addEventListener('click', (e)=>{ e.stopPropagation(); navPanel.style.display = navPanel.style.display==='flex'?'none':'flex'; });
    document.addEventListener('click',(e)=>{ if(!navPanel.contains(e.target) && !burger.contains(e.target)) navPanel.style.display='none'; });
    navPanel.querySelectorAll('a').forEach(a=>a.addEventListener('click',(e)=>{ e.preventDefault(); navPanel.style.display='none'; const href = a.getAttribute('href').replace('#',''); document.getElementById(href).scrollIntoView({behavior:'smooth',block:'start'}); }));

    // header scrolled state
    const header = document.getElementById('siteHeader');
    window.addEventListener('scroll', ()=>{ header.classList.toggle('scrolled', window.scrollY > 40); });

    // set year
    document.getElementById('year').textContent = new Date().getFullYear();

  </script>
</body>
</html>
