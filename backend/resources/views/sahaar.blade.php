
<!DOCTYPE html>
<html lang="uz" data-theme="dark">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>🎯 Yo‘nalishlar – NYTRO Academy</title>
  
  <!-- Google Fonts - Loyihaning asosiy shrifti -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

  <style>
    /* ELBEK ACADEMY STRUKTURASIDAGI RANG O'ZGARUVCHILARI */
    :root[data-theme="dark"] {
        --bg-main: #0f172a;
        --text-primary: #f8fafc;
        --text-secondary: #94a3b8;
        --card-bg: rgba(30, 41, 59, 0.6);
        --card-border: rgba(255, 255, 255, 0.05);
        --shadow-color: rgba(0, 0, 0, 0.3);
        --primary: #6b46ff;
        --secondary: #4f46e5;
        --accent: #00f2fe;
        --orb-opacity: 0.12;
    }

    :root[data-theme="light"] {
        --bg-main: #f5f5f7;
        --text-primary: #222222;
        --text-secondary: #555555;
        --card-bg: #ffffff;
        --card-border: rgba(0, 0, 0, 0.06);
        --shadow-color: rgba(0, 0, 0, 0.08);
        --primary: #6b46ff;
        --secondary: #4f46e5;
        --accent: #4f46e5;
        --orb-opacity: 0.05;
    }

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Poppins', system-ui, sans-serif;
      transition: background 0.3s ease, color 0.3s ease, border-color 0.3s ease, box-shadow 0.3s ease;
    }

    body {
      min-height: 100vh;
      background: var(--bg-main);
      color: var(--text-primary);
      display: flex;
      justify-content: center;
      align-items: center;
      padding: 40px 20px;
      position: relative;
      overflow-x: hidden;
    }

    /* Orqa fondagi harakatlanuvchi zarralar */
    body::before {
      content: '';
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: 
          radial-gradient(2px 2px at 20% 30%, rgba(107, 70, 255, 0.2), transparent),
          radial-gradient(2px 2px at 40% 70%, rgba(79, 70, 229, 0.15), transparent),
          radial-gradient(2px 2px at 60% 20%, rgba(107, 70, 255, 0.2), transparent),
          radial-gradient(2px 2px at 80% 80%, rgba(79, 70, 229, 0.15), transparent);
      background-size: 200px 200px;
      animation: stars 20s linear infinite;
      pointer-events: none;
      z-index: 0;
    }

    @keyframes stars {
        0% { transform: translateY(0); }
        100% { transform: translateY(-200px); }
    }

    /* Atmosferik neon doiralar (Floating Orbs) */
    .orb {
        position: fixed;
        border-radius: 50%;
        filter: blur(80px);
        opacity: var(--orb-opacity);
        pointer-events: none;
        z-index: 0;
        animation: float 15s ease-in-out infinite;
    }

    .orb-1 { width: 400px; height: 400px; background: var(--primary); top: -100px; right: -100px; }
    .orb-2 { width: 300px; height: 300px; background: var(--secondary); bottom: -50px; left: -50px; animation-delay: -5s; }

    @keyframes float {
        0%, 100% { transform: translate(0, 0) scale(1); }
        33% { transform: translate(30px, -30px) scale(1.05); }
        66% { transform: translate(-20px, 20px) scale(0.95); }
    }

    .container {
      max-width: 1200px;
      width: 100%;
      min-height: 85vh;
      background: var(--card-bg);
      backdrop-filter: blur(20px);
      -webkit-backdrop-filter: blur(20px);
      border-radius: 32px;
      padding: 40px;
      box-shadow: 0 20px 50px var(--shadow-color);
      border: 1px solid var(--card-border);
      position: relative;
      z-index: 1;
      display: flex;
      flex-direction: column;
      animation: slideUp 0.8s ease-out;
    }

    @keyframes slideUp {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .header {
      display: flex;
      align-items: center;
      flex-wrap: wrap;
      gap: 16px;
      margin-bottom: 6px;
      flex-shrink: 0;
    }

    h1 {
      font-size: 2.5rem;
      font-weight: 800;
      letter-spacing: -0.02em;
      background: linear-gradient(135deg, var(--text-primary) 30%, var(--text-secondary));
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
    }

    .counter {
      background: rgba(107, 70, 255, 0.12);
      color: var(--primary);
      padding: 6px 18px;
      border-radius: 30px;
      font-weight: 700;
      font-size: 0.9rem;
      border: 1px solid rgba(107, 70, 255, 0.15);
    }

    .subhead {
      font-size: 0.95rem;
      color: var(--text-secondary);
      margin-bottom: 24px;
      padding: 10px 18px;
      background: var(--card-border);
      border-radius: 12px;
      border-left: 3px solid var(--primary);
      display: inline-block;
      font-weight: 500;
    }

    .grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
      gap: 16px;
      margin: 16px 0 24px;
      flex: 1 1 auto;
      align-content: start;
    }

    .card {
      background: var(--card-bg);
      border: 1px solid var(--card-border);
      padding: 20px 16px;
      border-radius: 18px;
      box-shadow: 0 4px 15px var(--shadow-color);
      text-align: left;
      font-weight: 600;
      font-size: 1rem;
      color: var(--text-primary);
      transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
      cursor: pointer;
      display: flex;
      align-items: center;
      gap: 12px;
      min-height: 75px;
      position: relative;
      overflow: hidden;
    }

    .card:hover {
      transform: translateY(-4px);
      border-color: var(--primary);
      box-shadow: 0 10px 25px var(--shadow-color);
    }

    .card:active {
      transform: scale(0.97);
    }

    .card span {
      background: var(--card-border);
      border-radius: 12px;
      padding: 8px;
      font-size: 1.4rem;
      line-height: 1;
      display: flex;
      align-items: center;
      justify-content: center;
      transition: 0.25s;
    }

    .card:hover span {
      background: var(--primary);
      color: white;
    }

    .card.active {
      background: linear-gradient(135deg, var(--primary), var(--secondary));
      border-color: transparent;
      color: #ffffff;
      box-shadow: 0 10px 25px rgba(107, 70, 255, 0.25);
    }

    .card.active span {
      background: rgba(255, 255, 255, 0.2);
      color: #ffffff;
    }

    .card .order-number {
      position: absolute;
      top: 6px;
      right: 10px;
      font-size: 0.65rem;
      font-weight: 500;
      color: var(--text-secondary);
      background: var(--card-border);
      padding: 2px 8px;
      border-radius: 20px;
    }

    .card.active .order-number {
      color: rgba(255, 255, 255, 0.6);
      background: rgba(0, 0, 0, 0.15);
    }

    .info-panel {
      background: rgba(255, 255, 255, 0.02);
      border-radius: 20px;
      padding: 24px 30px;
      margin: 8px 0;
      border: 1px solid var(--card-border);
      box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.02);
      flex-shrink: 0;
    }

    .info-panel h2 {
      display: flex;
      align-items: center;
      flex-wrap: wrap;
      gap: 12px;
      font-size: 1.5rem;
      margin-bottom: 16px;
      color: var(--text-primary);
      font-weight: 700;
    }

    .info-panel h2 small {
      font-size: 0.85rem;
      font-weight: 600;
      color: var(--primary);
      background: rgba(107, 70, 255, 0.1);
      padding: 2px 14px;
      border-radius: 30px;
      border: 1px solid rgba(107, 70, 255, 0.15);
    }

    .badge-list {
      display: flex;
      flex-wrap: wrap;
      gap: 10px;
    }

    .badge {
      background: var(--card-bg);
      padding: 8px 18px;
      border-radius: 12px;
      font-size: 0.95rem;
      font-weight: 500;
      color: var(--text-primary);
      border: 1px solid var(--card-border);
      display: inline-flex;
      align-items: center;
      gap: 6px;
      box-shadow: 0 4px 10px var(--shadow-color);
      transition: all 0.2s ease;
      text-decoration: none;
    }

    .badge::before {
      content: "✦";
      font-size: 0.85rem;
      color: var(--primary);
    }

    .badge:hover {
      border-color: var(--primary);
      transform: translateY(-2px);
    }

    .badge.has-link {
      cursor: pointer;
    }

    .badge.has-link::after {
      content: "📄";
      font-size: 0.8rem;
      margin-left: 6px;
      opacity: 0.7;
    }

    .badge-link {
      text-decoration: none;
    }

    .empty-state {
      color: var(--text-secondary);
      font-size: 1rem;
      font-style: italic;
    }

    .footer-bar {
      margin-top: 20px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      flex-wrap: wrap;
      gap: 12px;
      border-top: 1px solid var(--card-border);
      padding-top: 20px;
      flex-shrink: 0;
    }

    .footer-bar span {
      color: var(--text-secondary);
      font-size: 0.95rem;
    }

    .footer-bar span strong {
      color: var(--text-primary);
      font-weight: 600;
    }

    .reset-btn {
      background: var(--card-bg);
      color: var(--text-primary);
      border: 1px solid var(--card-border);
      padding: 10px 24px;
      border-radius: 12px;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.25s ease;
      font-size: 0.9rem;
    }

    .reset-btn:hover {
      border-color: var(--primary);
      background: rgba(107, 70, 255, 0.05);
      transform: translateY(-1px);
    }

    /* Responsive Adaptation */
    @media (max-width: 820px) {
      .container { padding: 24px 20px; border-radius: 24px; }
      .grid { grid-template-columns: repeat(auto-fill, minmax(180px, 1fr)); gap: 12px; }
      h1 { font-size: 2rem; }
      .info-panel h2 { font-size: 1.3rem; }
      .badge { padding: 6px 14px; font-size: 0.85rem; }
    }

    @media (max-width: 480px) {
      body { padding: 16px 10px; }
      .container { padding: 20px 14px; border-radius: 20px; }
      .grid { grid-template-columns: 1fr; gap: 10px; }
      .card { min-height: 65px; }
      h1 { font-size: 1.6rem; }
      .subhead { font-size: 0.85rem; margin-bottom: 16px; }
      .info-panel { padding: 16px; }
      .footer-bar { flex-direction: column; text-align: center; }
      .reset-btn { width: 100%; }
    }
  </style>
</head>
<body>

<!-- Background Glowing Orbs -->
<div class="orb orb-1"></div>
<div class="orb orb-2"></div>

<div class="container">

  <div class="header">
    <h1>🎯 Yo‘nalishlar</h1>
    <span class="counter">9 ta soha</span>
  </div>
  <div class="subhead">
    ✦ Yo‘nalishni bosing — shu sohada o‘qiladigan fanlar ro‘yxati chiqadi
  </div>

  <div class="grid" id="directionGrid"></div>

  <div class="info-panel" id="infoPanel">
    <h2>
      <span>📖</span> 
      <span id="selectedTitle">Axborot texnologiyalari</span>
      <small id="selectedSub">asosiy fanlar</small>
    </h2>
    <div id="subjectList" class="badge-list">
      <a href="mock.html" target="_blank" class="badge-link">
        <span class="badge has-link">Dasturlash asoslari</span>
      </a>
      <span class="badge">Algoritmlar</span>
      <span class="badge">Maʼlumotlar bazalari</span>
      <span class="badge">Veb dasturlash</span>
      <span class="badge">Tarmoq texnologiyalari</span>
    </div>
    <div id="emptyInfo" class="empty-state" style="display: none;">🔍 Hech qanday yo‘nalish tanlanmagan</div>
  </div>

  <div class="footer-bar">
    <span>🧩 <strong>9 ta yo‘nalish</strong> — har birida 5–6 ta fan</span>
    <button class="reset-btn" id="resetBtn">⟳ Boshlang‘ich holat</button>
  </div>
</div>

<script>
  (function() {
    const directions = [
      {
        id: 'at',
        name: 'Axborot texnologiyalari',
        icon: '💻',
        subjects: ['Dasturlash asoslari', 'Algoritmlar va maʼlumotlar', 'Maʼlumotlar bazalari', 'Veb dasturlash', 'Tarmoq texnologiyalari', 'Sunʼiy intellekt']
      },
      {
        id: 'huquq',
        name: 'Huquqshunoslik',
        icon: '⚖️',
        subjects: ['Konstitutsiyaviy huquq', 'Fuqarolik huquqi', 'Jinoyat huquqi', 'Mehnat huquqi', 'Xalqaro huquq', 'Sud huquqshunosligi']
      },
      {
        id: 'iqtisod',
        name: 'Iqtisodiyot va biznes',
        icon: '📈',
        subjects: ['Mikroiqtisodiyot', 'Makroiqtisodiyot', 'Menejment asoslari', 'Marketing', 'Moliya va kredit', 'Biznes statistikasi']
      },
      {
        id: 'sport',
        name: 'Sport',
        icon: '🏅',
        subjects: ['Jismoniy tarbiya nazariyasi', 'Sport psixologiyasi', 'Sport fiziologiyasi', 'Oʻyin texnikasi', 'Murabbiylik asoslari', 'Sport tibbiyoti']
      },
      {
        id: 'tibbiyot',
        name: 'Tibbiyot va sog‘liqni saqlash',
        icon: '🏥',
        subjects: ['Anatomiya', 'Fiziologiya', 'Patologiya', 'Farmakologiya', 'Gigiyena', 'Biotibbiyot etikasi']
      },
      {
        id: 'pedagogika',
        name: 'Pedagogika va gumanitar fanlar',
        icon: '🍎',
        subjects: ['Pedagogik psixologiya', 'Taʼlim metodikasi', 'Sotsiologiya', 'Falsafa', 'Tarix nazariyasi', 'Inklyuziv taʼlim']
      },
      {
        id: 'muhandislik',
        name: 'Muhandislik va ishlab chiqarish',
        icon: '⚙️',
        subjects: ['Muhandislik grafikasi', 'Materialshunoslik', 'Mexanika', 'Elektr texnikasi', 'Ishlab chiqarish texnologiyalari', 'Loyihalashtirish']
      },
      {
        id: 'dizayn',
        name: 'Dizaynerlik',
        icon: '🎨',
        subjects: ['Kompozitsiya asoslari', 'Rangshunoslik', 'Dizayn metodologiyasi', 'Grafik dizayn', '3D modellashtirish', 'UX/UI dizayn']
      },
      {
        id: 'til',
        name: 'Ingliz tili va adabiyot',
        icon: '📚',
        subjects: ['Grammatika', 'Leksikologiya', 'Fonetika', 'Tarjima nazariyasi', 'Ingliz adabiyoti', 'Tilshunoslik']
      }
    ];

    const subjectFiles = {
      'Dasturlash asoslari': 'mock.html',
      'Algoritmlar va maʼlumotlar': 'index.html',
      'Maʼlumotlar bazalari': 'index.html',
      'Veb dasturlash': 'index.html',
      'Tarmoq texnologiyalari': 'index.html',
      'Sunʼiy intellekt': 'index.html',
      'Konstitutsiyaviy huquq': 'index.html',
      'Fuqarolik huquqi': 'index.html',
      'Jinoyat huquqi': 'index.html',
      'Mehnat huquqi': 'index.html',
      'Xalqaro huquq': 'index.html',
      'Sud huquqshunosligi': 'index.html',
      'Mikroiqtisodiyot': 'index.html',
      'Makroiqtisodiyot': 'index.html',
      'Menejment asoslari': 'index.html',
      'Marketing': 'index.html',
      'Moliya va kredit': 'index.html',
      'Biznes statistikasi': 'index.html',
      'Jismoniy tarbiya nazariyasi': 'index.html',
      'Sport psixologiyasi': 'index.html',
      'Sport fiziologiyasi': 'index.html',
      'Oʻyin texnikasi': 'index.html',
      'Murabbiylik asoslari': 'index.html',
      'Sport tibbiyoti': 'index.html',
      'Anatomiya': 'index.html',
      'Fiziologiya': 'index.html',
      'Patologiya': 'index.html',
      'Farmakologiya': 'index.html',
      'Gigiyena': 'index.html',
      'Biotibbiyot etikasi': 'index.html',
      'Pedagogik psixologiya': 'index.html',
      'Taʼlim metodikasi': 'index.html',
      'Sotsiologiya': 'index.html',
      'Falsafa': 'index.html',
      'Tarix nazariyasi': 'index.html',
      'Inklyuziv taʼlim': 'index.html',
      'Muhandislik grafikasi': 'index.html',
      'Materialshunoslik': 'index.html',
      'Mexanika': 'index.html',
      'Elektr texnikasi': 'index.html',
      'Ishlab chiqarish texnologiyalari': 'index.html',
      'Loyihalashtirish': 'index.html',
      'Kompozitsiya asoslari': 'index.html',
      'Rangshunoslik': 'index.html',
      'Dizayn metodologiyasi': 'index.html',
      'Grafik dizayn': 'index.html',
      '3D modellashtirish': 'index.html',
      'UX/UI dizayn': 'index.html',
      'Grammatika': 'index.html',
      'Leksikologiya': 'index.html',
      'Fonetika': 'index.html',
      'Tarjima nazariyasi': 'index.html',
      'Ingliz adabiyoti': 'index.html',
      'Tilshunoslik': 'index.html'
    };

    const grid = document.getElementById('directionGrid');
    const selectedTitle = document.getElementById('selectedTitle');
    const selectedSub = document.getElementById('selectedSub');
    const subjectList = document.getElementById('subjectList');
    const emptyInfo = document.getElementById('emptyInfo');
    const resetBtn = document.getElementById('resetBtn');

    function renderCards() {
      grid.innerHTML = '';
      directions.forEach((dir, index) => {
        const card = document.createElement('div');
        card.className = 'card';
        card.innerHTML = `
          <span>${dir.icon}</span> ${dir.name}
          <span class="order-number">#${index + 1}</span>
        `;
        card.dataset.id = dir.id;
        card.dataset.name = dir.name;
        card.dataset.subjects = JSON.stringify(dir.subjects);
        card.addEventListener('click', onCardClick);
        grid.appendChild(card);
      });
    }

    function onCardClick(e) {
      const card = e.currentTarget;
      const name = card.dataset.name;
      const subjectsRaw = card.dataset.subjects;
      let subjects = [];
      try {
        subjects = JSON.parse(subjectsRaw);
      } catch (_) {
        subjects = ['Fanlar mavjud emas'];
      }

      selectedTitle.textContent = name;
      selectedSub.textContent = `(${subjects.length} ta fan)`;

      subjectList.innerHTML = '';
      subjects.forEach(sub => {
        const file = subjectFiles[sub];
        
        if (file) {
          const a = document.createElement('a');
          a.href = file;
          a.target = '_blank';
          a.className = 'badge-link';
          
          const badge = document.createElement('span');
          badge.className = 'badge has-link';
          badge.textContent = sub;
          
          a.appendChild(badge);
          subjectList.appendChild(a);
        } else {
          const badge = document.createElement('span');
          badge.className = 'badge';
          badge.textContent = sub;
          subjectList.appendChild(badge);
        }
      });

      emptyInfo.style.display = 'none';
      subjectList.style.display = 'flex';

      document.querySelectorAll('.card').forEach(c => c.classList.remove('active'));
      card.classList.add('active');
    }

    function setDefault() {
      const defaultDir = directions.find(d => d.id === 'at') || directions[0];
      selectedTitle.textContent = defaultDir.name;
      selectedSub.textContent = `(${defaultDir.subjects.length} ta fan)`;

      subjectList.innerHTML = '';
      defaultDir.subjects.forEach(sub => {
        const file = subjectFiles[sub];
        
        if (file) {
          const a = document.createElement('a');
          a.href = file;
          a.target = '_blank';
          a.className = 'badge-link';
          
          const badge = document.createElement('span');
          badge.className = 'badge has-link';
          badge.textContent = sub;
          
          a.appendChild(badge);
          subjectList.appendChild(a);
        } else {
          const badge = document.createElement('span');
          badge.className = 'badge';
          badge.textContent = sub;
          subjectList.appendChild(badge);
        }
      });

      emptyInfo.style.display = 'none';
      subjectList.style.display = 'flex';

      document.querySelectorAll('.card').forEach(c => c.classList.remove('active'));
      const defaultCard = document.querySelector('.card[data-id="at"]');
      if (defaultCard) defaultCard.classList.add('active');
    }

    function init() {
      renderCards();
      setDefault();

      resetBtn.addEventListener('click', function(e) {
        e.preventDefault();
        setDefault();
        document.getElementById('infoPanel').scrollIntoView({ behavior: 'smooth', block: 'nearest' });
      });
    }

    init();
  })();
</script>
</body>
</html>