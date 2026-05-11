<!DOCTYPE html>
<html lang="pl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Flora — Kontakt</title>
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
.nav-btn.primary{background:var(--green);color:white;padding:8px 20px}
.nav-btn.primary:hover{background:var(--green-light)}
.page{position:relative;z-index:1;max-width:1000px;margin:0 auto;padding:80px 40px}
.page-header{text-align:center;margin-bottom:70px;animation:fadeUp .8s ease both}
@keyframes fadeUp{from{transform:translateY(30px);opacity:0}to{transform:translateY(0);opacity:1}}
.page-tag{display:inline-block;font-size:11px;font-weight:500;letter-spacing:.18em;text-transform:uppercase;color:var(--rose);border:1px solid var(--rose);border-radius:100px;padding:5px 14px;margin-bottom:20px}
.page-title{font-family:'Cormorant Garamond',serif;font-size:clamp(42px,6vw,72px);font-weight:300;line-height:1.1;color:var(--dark);margin-bottom:16px}
.page-title em{font-style:italic;color:var(--green)}
.page-subtitle{font-size:16px;line-height:1.7;color:var(--text-muted);max-width:500px;margin:0 auto}

.contact-grid{display:grid;grid-template-columns:1fr 1fr;gap:32px;margin-bottom:48px}
@media(max-width:700px){.contact-grid{grid-template-columns:1fr}}

.contact-card{background:white;border:1px solid var(--border);border-radius:18px;padding:36px 32px;display:flex;flex-direction:column;align-items:flex-start;gap:16px;transition:transform .3s,box-shadow .3s;animation:fadeUp .8s ease both}
.contact-card:hover{transform:translateY(-5px);box-shadow:0 16px 40px rgba(0,0,0,.09)}
.contact-card:nth-child(1){animation-delay:.1s}
.contact-card:nth-child(2){animation-delay:.2s}
.contact-card:nth-child(3){animation-delay:.3s}
.contact-card:nth-child(4){animation-delay:.4s}

.contact-card-icon{width:52px;height:52px;background:var(--green-pale);border-radius:14px;display:flex;align-items:center;justify-content:center;font-size:26px;flex-shrink:0}
.contact-card-label{font-size:11px;font-weight:600;letter-spacing:.12em;text-transform:uppercase;color:var(--text-muted);margin-bottom:4px}
.contact-card-value{font-family:'Cormorant Garamond',serif;font-size:22px;font-weight:400;color:var(--dark);line-height:1.3}
.contact-card-value a{color:var(--green);text-decoration:none}
.contact-card-value a:hover{text-decoration:underline}
.contact-card-desc{font-size:13px;color:var(--text-muted);line-height:1.6}

.hours-card{background:var(--green);border-radius:18px;padding:40px;color:white;grid-column:1/-1;display:flex;gap:48px;align-items:center;flex-wrap:wrap;animation:fadeUp .8s ease .5s both}
.hours-title{font-family:'Cormorant Garamond',serif;font-size:28px;font-weight:300;margin-bottom:8px;opacity:.9}
.hours-subtitle{font-size:13px;opacity:.7;margin-bottom:0}
.hours-list{display:flex;gap:32px;flex-wrap:wrap}
.hours-item{text-align:center}
.hours-day{font-size:11px;font-weight:600;letter-spacing:.1em;text-transform:uppercase;opacity:.7;margin-bottom:6px}
.hours-time{font-family:'Cormorant Garamond',serif;font-size:24px;font-weight:400}

.social-section{background:white;border:1px solid var(--border);border-radius:18px;padding:40px;text-align:center;animation:fadeUp .8s ease .6s both}
.social-title{font-family:'Cormorant Garamond',serif;font-size:28px;font-weight:300;color:var(--dark);margin-bottom:8px}
.social-subtitle{font-size:14px;color:var(--text-muted);margin-bottom:28px}
.social-links{display:flex;gap:16px;justify-content:center;flex-wrap:wrap}
.social-btn{display:flex;align-items:center;gap:10px;padding:14px 28px;border-radius:12px;font-size:15px;font-weight:500;text-decoration:none;transition:transform .2s,box-shadow .2s}
.social-btn:hover{transform:translateY(-3px);box-shadow:0 8px 20px rgba(0,0,0,.12)}
.social-btn.fb{background:#1877f2;color:white}
.social-btn.ig{background:linear-gradient(135deg,#f58529,#dd2a7b,#8134af);color:white}
.social-btn.yt{background:#ff0000;color:white}

.map-placeholder{background:white;border:1px solid var(--border);border-radius:18px;overflow:hidden;height:300px;display:flex;align-items:center;justify-content:center;margin-top:32px;animation:fadeUp .8s ease .7s both;position:relative}
.map-inner{text-align:center;color:var(--text-muted)}
.map-inner .map-icon{font-size:48px;margin-bottom:12px;display:block}
.map-inner p{font-size:15px;margin-bottom:16px}
.map-inner a{display:inline-flex;align-items:center;gap:8px;padding:10px 20px;background:var(--green);color:white;border-radius:8px;text-decoration:none;font-size:14px;font-weight:500;transition:background .2s}
.map-inner a:hover{background:var(--green-light)}

footer{position:relative;z-index:1;background:var(--dark);color:rgba(255,255,255,.6);text-align:center;padding:40px;font-size:13px;margin-top:40px}
footer strong{color:rgba(255,255,255,.9)}

@media(max-width:600px){.page{padding:60px 20px}nav{padding:0 20px}.hours-card{flex-direction:column;gap:24px}}

.social-icon-btn {width: 52px;height: 52px;border-radius: 50%; background: var(--dark); color: white; display: flex; align-items: center; justify-content: center;font-size: 18px;text-decoration: none;transition: background .2s, transform .2s;}
.social-icon-btn:hover {background: var(--green);transform: translateY(-3px);}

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
    <a href="kontakt.php" class="nav-btn active">Kontakt</a>
  </div>
</nav>

<div class="page">

  <div class="page-header">
    <div class="page-tag">📍 Znajdź nas</div>
    <h1 class="page-title">Skontaktuj się<br>z <em>Florą</em></h1>
    <p class="page-subtitle">Chętnie odpowiemy na każde pytanie i pomożemy dobrać idealny bukiet na Twoją okazję.</p>
  </div>

  <div class="contact-grid">

    <div class="contact-card">
      <div class="contact-card-icon"><i class="fas fa-envelope"></i></div>
      <div>
        <div class="contact-card-label">E-mail</div>
        <div class="contact-card-value"><a href="mailto:flora@kwiaciarnia.pl">flora@kwiaciarnia.pl</a></div>
        <div class="contact-card-desc">Odpowiadamy w ciągu 24 godzin roboczych.</div>
      </div>
    </div>

    <div class="contact-card">
      <div class="contact-card-icon"><i class="fas fa-phone"></i></div>
      <div>
        <div class="contact-card-label">Telefon</div>
        <div class="contact-card-value"><a href="tel:+48667420134">+48 667 420 134</a></div>
        <div class="contact-card-desc">Dzwoń w godzinach otwarcia — odpiszemy od razu.</div>
      </div>
    </div>

    <div class="contact-card">
      <div class="contact-card-icon"><i class="fas fa-location-dot"></i></div>  
      <div>
        <div class="contact-card-label">Adres</div>
        <div class="contact-card-value">ul. Kwiatowa 12<br>15-001 Białystok</div>
        <div class="contact-card-desc">Podlasie, Polska</div>
      </div>
    </div>

    <div class="contact-card">
      <div class="contact-card-icon"><i class="fas fa-comment-dots"></i></div>
      <div>
        <div class="contact-card-label">Zamówienia specjalne</div>
        <div class="contact-card-value">Bukiety na ślub,<br>dekoracje eventów</div>
        <div class="contact-card-desc">Skontaktuj się z nami z min. 7-dniowym wyprzedzeniem.</div>
      </div>
    </div>

    <div class="hours-card">
      <div>
        <div class="hours-title">Godziny otwarcia</div>
        <div class="hours-subtitle">Zapraszamy do odwiedzenia nas osobiście</div>
      </div>
      <div class="hours-list">
        <div class="hours-item">
          <div class="hours-day">Pon – Pt</div>
          <div class="hours-time">8:00 – 18:00</div>
        </div>
        <div class="hours-item">
          <div class="hours-day">Sobota</div>
          <div class="hours-time">9:00 – 14:00</div>
        </div>
        <div class="hours-item">
          <div class="hours-day">Niedziela</div>
          <div class="hours-time">Zamknięte</div>
        </div>
      </div>
    </div>

  </div>

  <div class="social-section">
    <div class="social-title">Obserwuj nas</div>
    <div class="social-subtitle">Bądź na bieżąco z nowościami, sezonowymi ofertami i inspiracjami florystycznymi.</div>
    <div class="social-links">
        <a href="#" target="_blank" class="social-icon-btn">
        <i class="fab fa-facebook-f"></i>
        </a>
        <a href="#" target="_blank" class="social-icon-btn">
        <i class="fab fa-instagram"></i>
        </a>
        <a href="#" target="_blank" class="social-icon-btn">
        <i class="fab fa-youtube"></i>
        </a>
    </div>
  </div>

  <div class="map-placeholder">
    <div class="map-inner">
      <span class="map-icon">🗺️</span>
      <p>ul. Kwiatowa 12, Białystok</p>
      <a href="https://maps.google.com/?q=ul.+Kwiatowa+12+Białystok" target="_blank">
        📍 Otwórz w Google Maps
      </a>
    </div>
  </div>

</div>

<footer>
  <strong>❀ Flora Kwiaciarnia</strong> &nbsp;·&nbsp; Białystok, Podlasie &nbsp;·&nbsp; flora@kwiaciarnia.pl<br><br>
  <span style="opacity:.5">© 2026 Flora. Wszelkie prawa zastrzeżone.</span>
</footer>

</body>
</html>
