
<!DOCTYPE html>
<html lang="uz" data-theme="dark">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>ELBEK ACADEMY</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

<style>
/* REJIMLAR UCHUN CSS O'ZGARUVCHILARI */
:root[data-theme="dark"] {
    --bg-main: #0f172a;
    --bg-header: rgba(15, 23, 42, 0.8);
    --text-primary: #f8fafc;
    --text-secondary: #94a3b8;
    --card-bg: rgba(30, 41, 59, 0.7);
    --card-border: rgba(255, 255, 255, 0.05);
    --country-bg: rgba(30, 41, 59, 0.5);
    --footer-bg: #020617;
    --gradient-hero: radial-gradient(circle at 10% 20%, rgba(91, 67, 255, 0.1) 0%, transparent 40%);
    --shadow-color: rgba(0, 0, 0, 0.3);
}

:root[data-theme="light"] {
    --bg-main: #f8fafc;
    --bg-header: rgba(255, 255, 255, 0.8);
    --text-primary: #1e293b;
    --text-secondary: #64748b;
    --card-bg: rgba(255, 255, 255, 0.9);
    --card-border: rgba(0, 0, 0, 0.05);
    --country-bg: rgba(255, 255, 255, 0.8);
    --footer-bg: #0f172a;
    --gradient-hero: radial-gradient(circle at 10% 20%, rgba(91, 67, 255, 0.05) 0%, transparent 40%);
    --shadow-color: rgba(0, 0, 0, 0.05);
}

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Poppins',sans-serif;
transition: background 0.3s ease, color 0.3s ease, border-color 0.3s ease;
}

body{
background: var(--bg-main);
color: var(--text-primary);
overflow-x:hidden;
}

/* HEADER */
header{
padding:20px 8%;
display:flex;
justify-content:space-between;
align-items:center;
background: var(--bg-header);
backdrop-filter: blur(12px);
border-bottom: 1px solid var(--card-border);
box-shadow: 0 5px 20px var(--shadow-color);
position:sticky;
top:0;
z-index:1000;
}

.logo{
display:flex;
align-items:center;
gap:15px;
}

.logo-box{
width:40px;
height:40px;
border-radius:10px;
background:linear-gradient(135deg,#6b46ff,#4f46e5);
display:flex;
justify-content:center;
align-items:center;
color:white;
font-size:20px;
font-weight:700;
box-shadow:0 10px 25px rgba(79,70,229,.4);
animation: pulse 2s infinite;
}

@keyframes pulse {
    0% { transform: scale(1); }
    50% { transform: scale(1.05); box-shadow: 0 10px 30px rgba(107,70,255,.6); }
    100% { transform: scale(1); }
}

.logo h2{
font-size:28px;
background:linear-gradient(135deg,#6b46ff,#00f2fe);
-webkit-background-clip:text;
background-clip: text;
-webkit-background-clip: text;
-webkit-text-fill-color:transparent;
}

nav{
display: flex;
align-items: center;
}

nav a{
text-decoration:none;
margin-left:25px;
font-weight:500;
color: var(--text-secondary);
position: relative;
padding: 5px 0;
}

nav a::after {
content: '';
position: absolute;
bottom: 0;
left: 0;
width: 0;
height: 2px;
background: linear-gradient(90deg, #6b46ff, #00f2fe);
transition: .3s;
}

nav a:hover{
color:#00f2fe;
}

nav a:hover::after {
width: 100%;
}

/* THEME TOGGLE BUTTON */
.theme-switch {
background: none;
border: 2px solid var(--card-border);
color: var(--text-primary);
padding: 8px 12px;
border-radius: 20px;
cursor: pointer;
margin-left: 25px;
font-size: 16px;
display: flex;
align-items: center;
justify-content: center;
transition: all 0.3s ease;
}

.theme-switch:hover {
background: linear-gradient(135deg,#6b46ff,#00f2fe);
color: white;
border-color: transparent;
transform: scale(1.05);
}

/* HERO */
.hero{
padding:120px 8%;
display:flex;
align-items:center;
justify-content:space-between;
gap:60px;
flex-wrap:wrap;
background: var(--gradient-hero);
}

.hero-text{
flex:1;
min-width:300px;
}

.hero-text h1{
font-size:56px;
line-height:1.2;
margin-bottom:20px;
font-weight:800;
}

.hero-text span{
background:linear-gradient(135deg,#6b46ff,#00f2fe);
background-clip: text;
-webkit-background-clip: text;
-webkit-text-fill-color:transparent;
}

.hero-text p{
font-size:18px;
line-height:1.8;
color: var(--text-secondary);
margin-bottom:35px;
}

.btn-wrapper {
text-decoration: none;
display: inline-block;
}

.btn{
padding:16px 40px;
border:none;
border-radius:12px;
background:linear-gradient(135deg,#6b46ff,#4f46e5);
color:white;
font-size:17px;
font-weight: 600;
cursor:pointer;
box-shadow: 0 8px 25px rgba(79,70,229,.35);
transition:all .4s ease;
display: flex;
align-items: center;
gap: 10px;
}

.btn:hover{
transform:translateY(-5px) scale(1.03);
box-shadow: 0 15px 30px rgba(107,70,255,.5);
background:linear-gradient(135deg,#4f46e5,#6b46ff);
}

.big_img{
flex:1;
display:flex;
justify-content:center;
position: relative;
}

.big_img::before {
content: '';
position: absolute;
width: 80%;
height: 80%;
background: linear-gradient(135deg,#6b46ff,#00f2fe);
border-radius: 30% 70% 70% 30% / 30% 30% 70% 70%;
filter: blur(60px);
opacity: 0.15;
z-index: -1;
animation: morph 8s infinite ease-in-out;
}

@keyframes morph {
0% { border-radius: 30% 70% 70% 30% / 30% 30% 70% 70%; }
50% { border-radius: 70% 30% 30% 70% / 70% 70% 30% 30%; }
100% { border-radius: 30% 70% 70% 30% / 30% 30% 70% 70%; }
}

.big_img img{ 
width: 100%;
max-width: 540px;
height: auto;
object-fit: contain;
filter: drop-shadow(0 20px 30px rgba(0,0,0,0.15));
transition: transform 0.5s ease;
}

.big_img:hover img {
transform: translateY(-10px) rotate(1deg);
}

/* SERVICES */
.section{
padding:100px 8%;
}

.title{
text-align:center;
font-size:42px;
margin-bottom:60px;
font-weight:800;
position: relative;
}

.title::after {
content: '';
display: block;
width: 60px;
height: 4px;
background: linear-gradient(90deg, #6b46ff, #00f2fe);
margin: 15px auto 0;
border-radius: 2px;
}

.cards{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(300px,1fr));
gap:30px;
}

/* GLASSMORPHISM KARTALAR */
.card{
background: var(--card-bg);
padding:40px 30px;
border-radius:24px;
border: 1px solid var(--card-border);
box-shadow:0 15px 35px var(--shadow-color);
transition:all .4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
position: relative;
overflow: hidden;
display: flex;
flex-direction: column;
}

/* ⚠️ XATO SHU YERDA EDI: pointer-events: none qo'shildi */
.card::before {
content: '';
position: absolute;
top: 0;
left: 0;
width: 100%;
height: 100%;
background: linear-gradient(135deg, rgba(107,70,255,0.08), transparent);
opacity: 0;
transition: .3s;
pointer-events: none; /* Bu qatlam tugmani to'sib qolmasligi uchun */
}

.card:hover{
transform:translateY(-12px);
border-color: rgba(107, 70, 255, 0.4);
box-shadow: 0 20px 40px rgba(107,70,255,0.15);
}

.card:hover::before {
opacity: 1;
}

/* KARTA ICHIDAGI ELEMENTLARNI YUQORIGA OLIB CHIQISH UCHUN */
.card h3, .card p, .card a {
position: relative;
z-index: 10;
}

.card h3{
margin-bottom:15px;
color:#6b46ff;
font-size: 22px;
font-weight: 700;
transition: .3s;
}

:root[data-theme="dark"] .card h3 {
color: #00f2fe;
}

.card p {
color: var(--text-secondary);
font-size: 15px;
line-height: 1.6;
margin-bottom: 20px;
flex: 1;
}

/* COUNTRIES */
.countries{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(200px,1fr));
gap:25px;
}

.country{
background: var(--country-bg);
border: 1px solid var(--card-border);
padding:25px;
border-radius:18px;
text-align:center;
font-size:20px;
font-weight:600;
box-shadow: 0 10px 25px var(--shadow-color);
transition: all .3s ease;
cursor: pointer;
}

.country:hover{
background: linear-gradient(135deg, rgba(107,70,255,0.15), rgba(0,242,254,0.1));
border-color: rgba(0,242,254,0.3);
transform: scale(1.05);
box-shadow: 0 15px 30px rgba(0,242,254,0.15);
}

/* GOAL */
.goal{
background: linear-gradient(135deg, #1e1b4b, #4f46e5);
position: relative;
overflow: hidden;
color:white;
text-align:center;
padding:100px 8%;
border-radius: 40px;
margin: 0 8% 80px;
box-shadow: 0 20px 50px rgba(79,70,229,0.3);
}

.goal h2{
font-size:42px;
margin-bottom:25px;
font-weight: 800;
}

.goal p{
font-size:19px;
max-width:800px;
margin:auto;
line-height:1.9;
color: #e0e7ff;
}

/* FOOTER */
footer{
background: var(--footer-bg);
color: #64748b;
padding:40px 20px;
text-align:center;
border-top: 1px solid var(--card-border);
font-size: 15px;
}

@media(max-width:768px){
.hero{
padding: 60px 5%;
text-align: center;
justify-content: center;
}
.hero-text h1{
font-size:38px;
}
.big_img img {
max-width: 100%;
}
.btn {
margin: 0 auto;
}
.goal {
margin: 0 5% 60px;
padding: 60px 20px;
}
.goal h2 {
font-size: 32px;
}
nav {
flex-wrap: wrap;
gap: 10px;
}
.theme-switch {
margin-left: 10px;
}
}
</style>
</head>
<body>

<header>
<div class="logo">
<div class="logo-box"><a href="index.html" style="text-decoration: none; color: #e0e7ff;">N</a></div>
<h2>NITRO Academy</h2>
</div>

<nav>
<a href="Elbek_academy.html">Bepul Kurslar</a>
<a href="pullik-kurslaar.html">Pullik Kurslar</a>
<a href="About.html">About us</a>
<a href="/login">login</a>
<a href="/register">register</a>
<a href="#contact">Aloqa</a>
<button class="theme-switch" id="theme-toggle" aria-label="Rejimni o'zgartirish">🌙</button>
</nav>
</header>

<section class="hero">
<div class="hero-text" data-aos="fade-right" data-aos-duration="1000">
<h1>
Kelajagingizni <br>
<span id="typed-text"></span>
</h1>

<p>
NITRO ACADEMY butun dunyo bo'ylab 20dan ortiq tillarni amaliy mashq va mock imtihonlari bilan o'rganing
</p>

<a href="Elbek_academy.html" class="btn-wrapper"> 
<button class="btn">Kurslarga yozilish 🚀</button>
</a><br><br>
<a href="/sahaar" class="btn-wrapper"> 
<button class="btn">Yo'nalishlar (mock)</button>
</a>
</div>

<div class="big_img" data-aos="fade-left" data-aos-duration="1000">
<img src="public/rasm/img/file_000000003004720884addd13fc99e248-Photoroom.png" alt="Elbek Academy Hero">
</div>
</section>

<section class="section">
<h2 class="title" data-aos="fade-up">Biz nimalarni o‘rgatamiz?</h2>

<div class="cards">
    <div class="card" data-aos="zoom-in" data-aos-delay="100">
        <h3>20dan ortiq tillar</h3>
        <p>Ingliz tili, Rus tili, Koreya tili, Yapon tili va boshqalar.</p>
    </div>

    <div class="card" data-aos="zoom-in" data-aos-delay="200">
        <h3>Mock imtihonlar</h3>
        <p>Nazorat imtihonlari va mock imtihonlar orqali bilimlarni sinab ko'rish.</p>
    </div>

    <div class="card" data-aos="zoom-in" data-aos-delay="300">
        <h3>Multilingual (Kasbiy Tillar)</h3>
        <p>Ma'lum bir kasb doirasida mo'ljallangan tillar. Masalan, Muhandislar uchun rus tili.</p>
        
        <a href="russian.html" class="btn" style="text-decoration: none; width: 100%; justify-content: center; text-align: center; margin-top: auto;">
            Rus tili (Muhandislik) 🛠️
        </a>
    </div>
</div>
</section>

<section class="section">
<h2 class="title" data-aos="fade-up">Qaysi davlatlardan foydalanish mumkin?</h2>

<div class="countries">
<div class="country" data-aos="fade-up" data-aos-delay="50">🇺🇿 O‘zbek tili</div>
<div class="country" data-aos="fade-up" data-aos-delay="100">🇰🇷 Koreys tili</div>
<div class="country" data-aos="fade-up" data-aos-delay="150">🇺🇸 Ingliz tili</div>
<div class="country" data-aos="fade-up" data-aos-delay="200">🇯🇵 Yapon tili</div>
<div class="country" data-aos="fade-up" data-aos-delay="250">🇩🇪 Nemis tili</div>
<div class="country" data-aos="fade-up" data-aos-delay="300">🌍 Boshqa tillar</div>
</div>
</section>

<section class="goal" data-aos="flip-up" data-aos-duration="1000">
<h2>Bizning Maqsadimiz</h2>
<p>
Studentlar va o'quvchilarning bilimlarini oshirish, ularni xalqaro miqyosda raqobatbardosh qilish va kelajakdagi muvaffaqiyatli karyeraga tayyorlashdir.    
</p>
</section>

<footer>
© 2026 NITRO ACADEMY | Linguistick Education Platform
</footer>

<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script src="https://cdn.jsdelivr.net/npm/typed.js@2.0.12"></script>

<script>
// AOS Kutubxonasini ishga tushirish
AOS.init({
    once: false,
    mirror: true
});

// Typed.js yozilish effekti sozlamalari
var typed = new Typed('#typed-text', {
    strings: ['NITRO ACADEMY', '20+ tillar', 'Mock imtihonlar'],
    typeSpeed: 70,
    backSpeed: 40,
    loop: true
});

// DAY / NIGHT REJIM LOGIKASI
const themeToggle = document.getElementById('theme-toggle');
const rootElement = document.documentElement;

// Avval saqlangan rejimni tekshirish (agar bo'lsa)
const savedTheme = localStorage.getItem('theme') || 'dark';
rootElement.setAttribute('data-theme', savedTheme);
themeToggle.textContent = savedTheme === 'dark' ? '🌙' : '☀️';

themeToggle.addEventListener('click', () => {
    const currentTheme = rootElement.getAttribute('data-theme');
    let newTheme = 'dark';
    
    if (currentTheme === 'dark') {
        newTheme = 'light';
        themeToggle.textContent = '☀️';
    } else {
        newTheme = 'dark';
        themeToggle.textContent = '🌙';
    }
    
    rootElement.setAttribute('data-theme', newTheme);
    localStorage.setItem('theme', newTheme); // Tanlovni eslab qolish
});

function showMessage(){
    alert("NITRO ACADEMY ga xush kelibsiz!");
}
</script>

</body>
</html>