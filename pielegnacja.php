<!DOCTYPE html>
<html lang="pl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Flora — Pielęgnacja Kwiatów</title>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;1,300;1,400&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
:root{--cream:#f7f3ee;--dark:#1a1712;--green:#3d6b4f;--green-light:#5a9470;--green-pale:#e8f0ea;--rose:#c4796a;--rose-pale:#f5ece9;--gold:#b8955a;--text:#2c2820;--text-muted:#7a7068;--border:rgba(61,107,79,0.15);--glass:rgba(247,243,238,0.92)}
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
html{scroll-behavior:smooth}
body{font-family:'DM Sans',sans-serif;background:var(--cream);color:var(--text);min-height:100vh;overflow-x:hidden}
body::after{content:'';position:fixed;inset:0;background-image:url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)' opacity='0.03'/%3E%3C/svg%3E");pointer-events:none;z-index:9999;opacity:.4}
.petal-bg{position:fixed;inset:0;pointer-events:none;z-index:0;overflow:hidden}
.petal{position:absolute;border-radius:50% 0 50% 0;opacity:.07;animation:floatPetal linear infinite}
.petal:nth-child(1){width:60px;height:60px;background:var(--rose);left:5%;animation-duration:18s;animation-delay:-3s}
.petal:nth-child(2){width:40px;height:40px;background:var(--green);left:15%;animation-duration:22s;animation-delay:-8s}
.petal:nth-child(3){width:80px;height:80px;background:var(--gold);left:28%;animation-duration:15s;animation-delay:-1s}
.petal:nth-child(4){width:35px;height:35px;background:var(--rose);left:42%;animation-duration:20s;animation-delay:-12s}
.petal:nth-child(5){width:55px;height:55px;background:var(--green);left:58%;animation-duration:17s;animation-delay:-6s}
.petal:nth-child(6){width:45px;height:45px;background:var(--gold);left:72%;animation-duration:24s;animation-delay:-4s}
.petal:nth-child(7){width:70px;height:70px;background:var(--rose);left:85%;animation-duration:19s;animation-delay:-10s}
.petal:nth-child(8){width:30px;height:30px;background:var(--green);left:93%;animation-duration:21s;animation-delay:-7s}
@keyframes floatPetal{0%{transform:translateY(-120px) rotate(0deg)}100%{transform:translateY(110vh) rotate(720deg)}}

nav{position:sticky;top:0;z-index:100;background:var(--glass);backdrop-filter:blur(16px);border-bottom:1px solid var(--border);padding:0 40px;display:flex;align-items:center;justify-content:space-between;height:68px;animation:slideDown .6s ease both}
@keyframes slideDown{from{transform:translateY(-100%);opacity:0}to{transform:translateY(0);opacity:1}}
.nav-logo{font-family:'Cormorant Garamond',serif;font-size:28px;font-weight:300;letter-spacing:.08em;color:var(--green);display:flex;align-items:center;gap:8px;text-decoration:none}
.nav-logo span{color:var(--gold);font-style:italic}
.nav-links{display:flex;gap:6px;align-items:center}
.nav-btn{background:none;border:none;font-family:'DM Sans',sans-serif;font-size:13px;font-weight:500;letter-spacing:.06em;text-transform:uppercase;color:var(--text-muted);padding:8px 16px;border-radius:6px;cursor:pointer;transition:color .2s,background .2s;text-decoration:none;display:inline-flex;align-items:center;gap:4px}
.nav-btn:hover{color:var(--green);background:var(--green-pale)}
.nav-btn.active{color:var(--green);background:var(--green-pale)}

.page{position:relative;z-index:1;max-width:1100px;margin:0 auto;padding:80px 40px 100px}

.page-header{text-align:center;margin-bottom:70px;animation:fadeUp .8s ease both}
@keyframes fadeUp{from{transform:translateY(30px);opacity:0}to{transform:translateY(0);opacity:1}}
.page-tag{display:inline-block;font-size:11px;font-weight:500;letter-spacing:.18em;text-transform:uppercase;color:var(--rose);border:1px solid var(--rose);border-radius:100px;padding:5px 14px;margin-bottom:20px}
.page-title{font-family:'Cormorant Garamond',serif;font-size:clamp(42px,6vw,72px);font-weight:300;line-height:1.1;color:var(--dark);margin-bottom:16px}
.page-title em{font-style:italic;color:var(--green)}
.page-subtitle{font-size:16px;line-height:1.7;color:var(--text-muted);max-width:540px;margin:0 auto}

/* QUICK TIPS */
.tips-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:20px;margin-bottom:70px}
.tip-card{background:white;border:1px solid var(--border);border-radius:14px;padding:24px 20px;text-align:center;animation:fadeUp .7s ease both}
.tip-card:nth-child(1){animation-delay:.1s}
.tip-card:nth-child(2){animation-delay:.2s}
.tip-card:nth-child(3){animation-delay:.3s}
.tip-card:nth-child(4){animation-delay:.4s}
.tip-icon{width:52px;height:52px;background:var(--green-pale);border-radius:14px;display:flex;align-items:center;justify-content:center;margin:0 auto 14px;font-size:22px;color:var(--green)}
.tip-title{font-family:'Cormorant Garamond',serif;font-size:18px;color:var(--dark);margin-bottom:6px}
.tip-text{font-size:13px;color:var(--text-muted);line-height:1.6}

/* SECTION DIVIDER */
.section-label{font-size:11px;font-weight:500;letter-spacing:.2em;text-transform:uppercase;color:var(--gold);margin-bottom:14px;display:block}
.section-title{font-family:'Cormorant Garamond',serif;font-size:clamp(30px,3.5vw,46px);font-weight:300;line-height:1.15;color:var(--dark);margin-bottom:40px}
.section-title em{font-style:italic;color:var(--green)}
.divider{height:1px;background:linear-gradient(90deg,transparent,var(--border),transparent);margin:60px 0}

/* FLOWER CARDS */
.flowers-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(320px,1fr));gap:28px}
.flower-card{background:white;border:1px solid var(--border);border-radius:18px;overflow:hidden;transition:transform .3s,box-shadow .3s;animation:fadeUp .7s ease both}
.flower-card:hover{transform:translateY(-5px);box-shadow:0 16px 40px rgba(0,0,0,.09)}
.flower-card:nth-child(1){animation-delay:.1s}
.flower-card:nth-child(2){animation-delay:.2s}
.flower-card:nth-child(3){animation-delay:.3s}
.flower-card:nth-child(4){animation-delay:.4s}
.flower-card:nth-child(5){animation-delay:.5s}
.flower-card:nth-child(6){animation-delay:.6s}

.flower-header{padding:28px 28px 20px;display:flex;align-items:flex-start;gap:16px;border-bottom:1px solid var(--border)}
.flower-emoji{width:58px;height:58px;border-radius:14px;display:flex;align-items:center;justify-content:center;font-size:30px;flex-shrink:0}
.flower-name{font-family:'Cormorant Garamond',serif;font-size:24px;font-weight:400;color:var(--dark);margin-bottom:4px}
.flower-latin{font-size:12px;color:var(--text-muted);font-style:italic}
.flower-durability{display:inline-flex;align-items:center;gap:5px;font-size:12px;font-weight:600;padding:3px 10px;border-radius:100px;margin-top:6px}

.flower-body{padding:20px 28px 28px}
.care-list{list-style:none;display:flex;flex-direction:column;gap:12px}
.care-item{display:flex;align-items:flex-start;gap:12px;font-size:14px;line-height:1.55}
.care-item-icon{width:32px;height:32px;border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:14px;flex-shrink:0;margin-top:1px}
.care-item-label{font-weight:600;color:var(--dark);margin-bottom:2px;font-size:13px;letter-spacing:.02em}
.care-item-text{color:var(--text-muted)}

/* SEASONAL */
.season-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:20px}
@media(max-width:700px){.season-grid{grid-template-columns:1fr 1fr}}
.season-card{background:white;border:1px solid var(--border);border-radius:14px;padding:24px 20px}
.season-name{font-family:'Cormorant Garamond',serif;font-size:20px;color:var(--dark);margin-bottom:4px;display:flex;align-items:center;gap:8px}
.season-flowers{font-size:13px;color:var(--text-muted);line-height:1.7;margin-top:8px}

/* MYTH CARDS */
.myth-grid{display:grid;grid-template-columns:1fr 1fr;gap:20px}
@media(max-width:600px){.myth-grid{grid-template-columns:1fr}}
.myth-card{border-radius:14px;padding:24px;display:flex;gap:14px;align-items:flex-start}
.myth-card.false{background:var(--rose-pale);border:1px solid rgba(196,121,106,.2)}
.myth-card.true{background:var(--green-pale);border:1px solid rgba(61,107,79,.2)}
.myth-badge{font-size:10px;font-weight:700;letter-spacing:.1em;text-transform:uppercase;padding:3px 9px;border-radius:100px;white-space:nowrap;margin-top:2px}
.myth-card.false .myth-badge{background:var(--rose);color:white}
.myth-card.true  .myth-badge{background:var(--green);color:white}
.myth-title{font-weight:600;font-size:14px;color:var(--dark);margin-bottom:4px}
.myth-text{font-size:13px;color:var(--text-muted);line-height:1.6}

footer{position:relative;z-index:1;background:var(--dark);color:rgba(255,255,255,.6);text-align:center;padding:40px;font-size:13px}
footer strong{color:rgba(255,255,255,.9)}

@media(max-width:600px){nav{padding:0 20px}.page{padding:60px 20px 80px}.flowers-grid{grid-template-columns:1fr}}
</style>
</head>
<body>

<div class="petal-bg">
  <div class="petal"></div><div class="petal"></div><div class="petal"></div>
  <div class="petal"></div><div class="petal"></div><div class="petal"></div>
  <div class="petal"></div><div class="petal"></div>
</div>

<nav>
  <a href="index.php" class="nav-logo">❀ <span>Flora</span></a>
  <div class="nav-links">
    <a href="index.php" class="nav-btn">Strona główna</a>
    <a href="index.php#produkty" class="nav-btn">Oferta</a>
    <a href="kontakt.php" target="_blank" class="nav-btn">Kontakt</a>
    <a href="pielegnacja.php" class="nav-btn active">Pielęgnacja</a>
  </div>
</nav>

<div class="page">

  <!-- HEADER -->
  <div class="page-header">
    <div class="page-tag">❀Poradnik florystyczny</div>
    <h1 class="page-title">Jak dbać o<br><em>swoje kwiaty?</em></h1>
    <p class="page-subtitle">Kilka prostych zasad sprawi, że Twoje bukiety będą cieszyć oko znacznie dłużej. Zebraliśmy dla Ciebie najważniejsze porady pielęgnacyjne.</p>
  </div>

  <!-- QUICK TIPS -->
  <div class="tips-grid">
    <div class="tip-card">
      <div class="tip-icon"><i class="fas fa-droplet"></i></div>
      <div class="tip-title">Świeża woda</div>
      <p class="tip-text">Zmieniaj wodę w wazonie co 1–2 dni. Brudna woda to główna przyczyna szybkiego więdnięcia.</p>
    </div>
    <div class="tip-card">
      <div class="tip-icon"><i class="fas fa-scissors"></i></div>
      <div class="tip-title">Skośne cięcie</div>
      <p class="tip-text">Przycinaj łodygi pod kątem 45° — zwiększa to powierzchnię chłonną i kwiat pobiera więcej wody.</p>
    </div>
    <div class="tip-card">
      <div class="tip-icon"><i class="fas fa-temperature-low"></i></div>
      <div class="tip-title">Chłodne miejsce</div>
      <p class="tip-text">Trzymaj kwiaty z dala od grzejników, słońca i owoców. Etylen z owoców przyspiesza więdnięcie.</p>
    </div>
    <div class="tip-card">
      <div class="tip-icon"><i class="fas fa-leaf"></i></div>
      <div class="tip-title">Usuń liście</div>
      <p class="tip-text">Oberwij liście poniżej linii wody — gnijące liście zatruwają wodę i skracają życie kwiatów.</p>
    </div>
  </div>

  <div class="divider"></div>

  <!-- KWIATY PO KWIATACH -->
  <span class="section-label">Konkretne gatunki</span>
  <h2 class="section-title">Pielęgnacja poszczególnych <em>kwiatów</em></h2>

  <div class="flowers-grid">

    <!-- RÓŻE -->
    <div class="flower-card">
      <div class="flower-header">
        <div class="flower-emoji" style="background:#fde8e8">
         <img src="uploads/roza.jpg" style="width:100%;height:100%;object-fit:cover;border-radius:14px">
        </div>
        <div>
          <div class="flower-name">Róże</div>
          <div class="flower-latin">Rosa</div>
          <div class="flower-durability" style="background:#fde8e8;color:#c0392b">
            <i class="fas fa-clock" style="font-size:10px"></i> 7–14 dni
          </div>
        </div>
      </div>
      <div class="flower-body">
        <ul class="care-list">
          <li class="care-item">
            <div class="care-item-icon" style="background:#e8f4fd;color:#2980b9"><i class="fas fa-droplet"></i></div>
            <div><div class="care-item-label">Podlewanie</div><div class="care-item-text">Zmieniaj wodę co 2 dni. Dodaj łyżkę cukru i kilka kropel octu do wody — zapobiegają rozwojowi bakterii.</div></div>
          </li>
          <li class="care-item">
            <div class="care-item-icon" style="background:#e8fde8;color:#27ae60"><i class="fas fa-scissors"></i></div>
            <div><div class="care-item-label">Cięcie</div><div class="care-item-text">Przycinaj łodygi co 2–3 dni pod kątem 45°. Usuń dolne liście i ciernie pod wodą.</div></div>
          </li>
          <li class="care-item">
            <div class="care-item-icon" style="background:#fef9e7;color:#f39c12"><i class="fas fa-sun"></i></div>
            <div><div class="care-item-label">Światło i temperatura</div><div class="care-item-text">Półcień, temperatura 15–20°C. Unikaj przeciągów i bezpośredniego słońca.</div></div>
          </li>
          <li class="care-item">
            <div class="care-item-icon" style="background:#fde8f4;color:#8e44ad"><i class="fas fa-star"></i></div>
            <div><div class="care-item-label">Dodatkowa wskazówka</div><div class="care-item-text">Jeśli główka róży zwisa, owiń całą roślinę w gazetę i zanurz po szyję w zimnej wodzie na 2 godziny.</div></div>
          </li>
        </ul>
      </div>
    </div>

    <!-- TULIPANY -->
    <div class="flower-card">
      <div class="flower-header">
        <div class="flower-emoji" style="background:#fde8e8">
          <img src="uploads/tulipan.jpg" style="width:100%;height:100%;object-fit:cover;border-radius:14px">
        </div>
        <div>
          <div class="flower-name">Tulipany</div>
          <div class="flower-latin">Tulipa</div>
          <div class="flower-durability" style="background:#e8fde8;color:#27ae60">
            <i class="fas fa-clock" style="font-size:10px"></i> 5–10 dni
          </div>
        </div>
      </div>
      <div class="flower-body">
        <ul class="care-list">
          <li class="care-item">
            <div class="care-item-icon" style="background:#e8f4fd;color:#2980b9"><i class="fas fa-droplet"></i></div>
            <div><div class="care-item-label">Podlewanie</div><div class="care-item-text">Wlewaj niewiele wody — tylko 5–8 cm głębokości. Tulipany mogą gnić przy zbyt głębokim zanurzeniu.</div></div>
          </li>
          <li class="care-item">
            <div class="care-item-icon" style="background:#e8fde8;color:#27ae60"><i class="fas fa-scissors"></i></div>
            <div><div class="care-item-label">Cięcie</div><div class="care-item-text">Przycinaj nisko, bo łodyga rośnie nawet po ścięciu — nawet o 2–3 cm dziennie!</div></div>
          </li>
          <li class="care-item">
            <div class="care-item-icon" style="background:#fef9e7;color:#f39c12"><i class="fas fa-sun"></i></div>
            <div><div class="care-item-label">Światło i temperatura</div><div class="care-item-text">Lubią chłód (12–15°C). W cieple szybko się otwierają i więdną. Nocą przenoś w chłodniejsze miejsce.</div></div>
          </li>
          <li class="care-item">
            <div class="care-item-icon" style="background:#fde8f4;color:#8e44ad"><i class="fas fa-star"></i></div>
            <div><div class="care-item-label">Dodatkowa wskazówka</div><div class="care-item-text">Nie stawiaj obok narcyzów — wydzielają substancje hamujące wchłanianie wody przez inne kwiaty.</div></div>
          </li>
        </ul>
      </div>
    </div>

    <!-- SŁONECZNIKI -->
    <div class="flower-card">
      <div class="flower-header">
        <div class="flower-emoji" style="background:#fde8e8">
          <img src="uploads/slonecznik.jpg" style="width:100%;height:100%;object-fit:cover;border-radius:14px">
        </div>
        <div>
          <div class="flower-name">Słoneczniki</div>
          <div class="flower-latin">Helianthus annuus</div>
          <div class="flower-durability" style="background:#e8fde8;color:#27ae60">
            <i class="fas fa-clock" style="font-size:10px"></i> 7–12 dni
          </div>
        </div>
      </div>
      <div class="flower-body">
        <ul class="care-list">
          <li class="care-item">
            <div class="care-item-icon" style="background:#e8f4fd;color:#2980b9"><i class="fas fa-droplet"></i></div>
            <div><div class="care-item-label">Podlewanie</div><div class="care-item-text">Dużo wody — słoneczniki piją intensywnie. Sprawdzaj poziom co dzień i uzupełniaj na bieżąco.</div></div>
          </li>
          <li class="care-item">
            <div class="care-item-icon" style="background:#e8fde8;color:#27ae60"><i class="fas fa-scissors"></i></div>
            <div><div class="care-item-label">Cięcie</div><div class="care-item-text">Skracaj łodygi pod kątem co 2–3 dni. Usuń wszystkie liście poniżej wody.</div></div>
          </li>
          <li class="care-item">
            <div class="care-item-icon" style="background:#fef9e7;color:#f39c12"><i class="fas fa-sun"></i></div>
            <div><div class="care-item-label">Światło i temperatura</div><div class="care-item-text">Lubią jasne miejsca ale nie bezpośrednie słońce. Temperatura pokojowa (18–22°C) jest idealna.</div></div>
          </li>
          <li class="care-item">
            <div class="care-item-icon" style="background:#fde8f4;color:#8e44ad"><i class="fas fa-star"></i></div>
            <div><div class="care-item-label">Dodatkowa wskazówka</div><div class="care-item-text">Wytnij liście zaraz po zakupie — są duże i "kradną" wodę potrzebną kwiatu.</div></div>
          </li>
        </ul>
      </div>
    </div>

    <!-- LILIE -->
    <div class="flower-card">
      <div class="flower-header">
        <div class="flower-emoji" style="background:#fde8e8">
         <img src="uploads/lilie.jpg" style="width:100%;height:100%;object-fit:cover;border-radius:14px">
        </div>
        <div>
          <div class="flower-name">Lilie</div>
          <div class="flower-latin">Lilium</div>
          <div class="flower-durability" style="background:#e8fde8;color:#27ae60">
            <i class="fas fa-clock" style="font-size:10px"></i> 10–14 dni
          </div>
        </div>
      </div>
      <div class="flower-body">
        <ul class="care-list">
          <li class="care-item">
            <div class="care-item-icon" style="background:#e8f4fd;color:#2980b9"><i class="fas fa-droplet"></i></div>
            <div><div class="care-item-label">Podlewanie</div><div class="care-item-text">Zmieniaj wodę co 2 dni. Woda powinna być letnia, nie zimna. Dodaj specjalny preparat do kwiatów ciętych.</div></div>
          </li>
          <li class="care-item">
            <div class="care-item-icon" style="background:#fde8e8;color:#c0392b"><i class="fas fa-exclamation-triangle"></i></div>
            <div><div class="care-item-label">Uwaga — pyłek!</div><div class="care-item-text">Usuń pręciki zanim się otworzą — pyłek lilii jest bardzo trudny do usunięcia z tkanin i może być toksyczny dla kotów.</div></div>
          </li>
          <li class="care-item">
            <div class="care-item-icon" style="background:#fef9e7;color:#f39c12"><i class="fas fa-sun"></i></div>
            <div><div class="care-item-label">Światło i temperatura</div><div class="care-item-text">Półcień i chłód (15–18°C). Unikaj miejsc przy grzejnikach i w pełnym słońcu.</div></div>
          </li>
          <li class="care-item">
            <div class="care-item-icon" style="background:#fde8f4;color:#8e44ad"><i class="fas fa-star"></i></div>
            <div><div class="care-item-label">Dodatkowa wskazówka</div><div class="care-item-text">Gdy kolejne pąki się otwierają, odcinaj przekwitnięte kwiaty — przedłuża to życie całej gałązki.</div></div>
          </li>
        </ul>
      </div>
    </div>

    <!-- LAWENDA -->
    <div class="flower-card">
      <div class="flower-header">
        <div class="flower-emoji" style="background:#fde8e8">
         <img src="uploads/lawenda.jpg" style="width:100%;height:100%;object-fit:cover;border-radius:14px">
        </div>
        <div>
          <div class="flower-name">Lawenda</div>
          <div class="flower-latin">Lavandula</div>
          <div class="flower-durability" style="background:#fef9e7;color:#f39c12">
            <i class="fas fa-clock" style="font-size:10px"></i> 5–7 dni (świeża)
          </div>
        </div>
      </div>
      <div class="flower-body">
        <ul class="care-list">
          <li class="care-item">
            <div class="care-item-icon" style="background:#e8f4fd;color:#2980b9"><i class="fas fa-droplet"></i></div>
            <div><div class="care-item-label">Podlewanie</div><div class="care-item-text">Mało wody — lawenda nie lubi mokrych łodyg. Zmieniaj wodę co 2 dni i nie zanurzaj głębiej niż 5 cm.</div></div>
          </li>
          <li class="care-item">
            <div class="care-item-icon" style="background:#e8fde8;color:#27ae60"><i class="fas fa-wind"></i></div>
            <div><div class="care-item-label">Suszenie</div><div class="care-item-text">Lawendę można suszyć — zwiąż pęczki i powieś do góry nogami w suchym, przewiewnym miejscu na 2–3 tygodnie.</div></div>
          </li>
          <li class="care-item">
            <div class="care-item-icon" style="background:#fef9e7;color:#f39c12"><i class="fas fa-sun"></i></div>
            <div><div class="care-item-label">Światło i temperatura</div><div class="care-item-text">Lubi słońce i ciepło. Jako świeży kwiat trzymaj w jasnym miejscu przy temperaturze pokojowej.</div></div>
          </li>
          <li class="care-item">
            <div class="care-item-icon" style="background:#fde8f4;color:#8e44ad"><i class="fas fa-star"></i></div>
            <div><div class="care-item-label">Dodatkowa wskazówka</div><div class="care-item-text">Suszona lawenda zachowuje zapach przez miesiące — idealna do szaf i szuflad jako naturalny odświeżacz.</div></div>
          </li>
        </ul>
      </div>
    </div>

    <!-- GERBERY -->
    <div class="flower-card">
      <div class="flower-header">
        <div class="flower-emoji" style="background:#fde8e8">
          <img src="uploads/gerbery.jpg" style="width:100%;height:100%;object-fit:cover;border-radius:14px">
        </div>
        <div>
          <div class="flower-name">Gerbery</div>
          <div class="flower-latin">Gerbera jamesonii</div>
          <div class="flower-durability" style="background:#e8fde8;color:#27ae60">
            <i class="fas fa-clock" style="font-size:10px"></i> 10–14 dni
          </div>
        </div>
      </div>
      <div class="flower-body">
        <ul class="care-list">
          <li class="care-item">
            <div class="care-item-icon" style="background:#e8f4fd;color:#2980b9"><i class="fas fa-droplet"></i></div>
            <div><div class="care-item-label">Podlewanie</div><div class="care-item-text">Tylko 3–4 cm wody — gerbery są podatne na gnicie łodyg. Zmieniaj wodę codziennie.</div></div>
          </li>
          <li class="care-item">
            <div class="care-item-icon" style="background:#e8fde8;color:#27ae60"><i class="fas fa-scissors"></i></div>
            <div><div class="care-item-label">Cięcie</div><div class="care-item-text">Przycinaj łodygi co 2 dni. Gerbery mają grube łodygi — używaj ostrego noża, nie nożyczek.</div></div>
          </li>
          <li class="care-item">
            <div class="care-item-icon" style="background:#fef9e7;color:#f39c12"><i class="fas fa-sun"></i></div>
            <div><div class="care-item-label">Światło i temperatura</div><div class="care-item-text">Jasne miejsce bez bezpośredniego słońca, temperatura 18–22°C. Nie lubią wilgotności.</div></div>
          </li>
          <li class="care-item">
            <div class="care-item-icon" style="background:#fde8f4;color:#8e44ad"><i class="fas fa-star"></i></div>
            <div><div class="care-item-label">Dodatkowa wskazówka</div><div class="care-item-text">Jeśli główka opada, owiń łodygę w papier florystyczny i postaw w głębokiej wodzie na kilka godzin.</div></div>
          </li>
        </ul>
      </div>
    </div>

  </div><!-- /flowers-grid -->

  <div class="divider"></div>

  <!-- SEZONOWOŚĆ -->
  <span class="section-label">Kalendarz kwiatowy</span>
  <h2 class="section-title">Kwiaty według <em>pory roku</em></h2>

  <div class="season-grid">
    <div class="season-card">
      <div class="season-name"><i class="fas fa-seedling" style="color:var(--green);font-size:18px"></i> Wiosna</div>
      <div class="season-flowers">Tulipany · Narcyzy · Hiacynty · Lilie doliny · Forsycja · Magnolia</div>
    </div>
    <div class="season-card">
      <div class="season-name"><i class="fas fa-sun" style="color:var(--gold);font-size:18px"></i> Lato</div>
      <div class="season-flowers">Róże · Słoneczniki · Gerbery · Lawenda · Dalie · Eustoma · Piwonie</div>
    </div>
    <div class="season-card">
      <div class="season-name"><i class="fas fa-leaf" style="color:#c0392b;font-size:18px"></i> Jesień</div>
      <div class="season-flowers">Chryzantemy · Dalie · Astrymery · Wrzosy · Astry · Hortensje</div>
    </div>
    <div class="season-card">
      <div class="season-name"><i class="fas fa-snowflake" style="color:#85c1e9;font-size:18px"></i> Zima</div>
      <div class="season-flowers">Amarylisy · Gałązki zimowe · Szyszki · Storczyki · Anturium</div>
    </div>
  </div>

  <div class="divider"></div>

  <!-- MITY -->
  <span class="section-label">Wiedza florystyczna</span>
  <h2 class="section-title">Mity i <em>fakty</em></h2>

  <div class="myth-grid">
    <div class="myth-card false">
      <div><span class="myth-badge">Mit</span></div>
      <div>
        <div class="myth-title">Aspiryna przedłuża życie kwiatów</div>
        <div class="myth-text">Popularne przekonanie, ale naukowo niepotwierdzone. Aspiryna lekko zakwasza wodę, co może pomagać, ale efekt jest minimalny. Lepszy wynik daje specjalny preparat florystyczny.</div>
      </div>
    </div>
    <div class="myth-card true">
      <span class="myth-badge">Fakt</span>
      <div>
        <div class="myth-title">Cukier odżywia kwiaty cięte</div>
        <div class="myth-text">Prawda — łyżeczka cukru na litr wody dostarcza kwiatom węglowodanów i naprawdę przedłuża ich świeżość, zwłaszcza u róż i tulipanów.</div>
      </div>
    </div>
    <div class="myth-card false">
      <span class="myth-badge">Mit</span>
      <div>
        <div class="myth-title">Kwiaty należy trzymać przy oknie</div>
        <div class="myth-text">Bezpośrednie słońce przyspiesza więdnięcie. Większość kwiatów ciętych woli jasne, ale nie nasłonecznione miejsce oraz chłodniejszą temperaturę.</div>
      </div>
    </div>
    <div class="myth-card true">
      <span class="myth-badge">Fakt</span>
      <div>
        <div class="myth-title">Owoce szkodzą kwiatom</div>
        <div class="myth-text">Prawda — dojrzałe owoce wydzielają etylen, który przyspiesza dojrzewanie i więdnięcie kwiatów. Nie stawiaj bukietu obok miski z owocami.</div>
      </div>
    </div>
  </div>

</div><!-- /page -->

<footer>
  <strong>❀ Flora Kwiaciarnia</strong> &nbsp;·&nbsp; Białystok, Podlasie &nbsp;·&nbsp; flora@kwiaciarnia.pl<br><br>
  <span style="opacity:.5">© 2026 Flora. Wszelkie prawa zastrzeżone.</span>
</footer>

</body>
</html>
