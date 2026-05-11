<?php
session_start();
$conn = new mysqli("localhost", "root", "", "flora_kwiaciarnia");
$host="localhost";$db_user="root";$db_pass="";$db_name="flora_kwiaciarnia";
$db=mysqli_connect($host,$db_user,$db_pass,$db_name);
if(!$db)die("Błąd połączenia: ".mysqli_connect_error());
mysqli_set_charset($db,"utf8mb4");

define('UPLOAD_DIR','uploads/');
if(!is_dir(UPLOAD_DIR))mkdir(UPLOAD_DIR,0755,true);

//hasło admina
define('ADMIN_PASSWORD', '123qweasd');

function zdjecie_ok($z){
  if(!$z||$z==='')return false;
  if(str_starts_with($z,'http'))return true;
  return file_exists($z);
}

$akcja=$_POST["akcja"]??$_GET["akcja"]??"";
$blad_login="";

//logowanie
if($akcja==="login"){
  if(($_POST["haslo"]??"")=== ADMIN_PASSWORD){
    $_SESSION["flora_admin"]=true;
    header("Location: PA.php");exit();
  }else{
    $blad_login="Nieprawidłowe hasło.";
  }
}

//wylogowanie
if(isset($_GET["wyloguj"])){
  session_destroy();
  header("Location: PA.php");exit();
}

$zalogowany=isset($_SESSION["flora_admin"])&&$_SESSION["flora_admin"]===true;

//only dla zalogowanych
if($zalogowany){

  //+produkt
  if($akcja==="dodaj"){
    $nazwa=trim($_POST["nazwa"]??"");$opis=trim($_POST["opis"]??"");
    $cena=floatval($_POST["cena"]??0);$emoji=trim($_POST["emoji"]??"🌸");
    $badge=trim($_POST["badge"]??"")?:null;$aktywny=isset($_POST["aktywny"])?1:0;
    $zdjecie=null;
    if(isset($_FILES["zdjecie"])&&$_FILES["zdjecie"]["error"]===0){
      $ext=strtolower(pathinfo($_FILES["zdjecie"]["name"],PATHINFO_EXTENSION));
      if(in_array($ext,["jpg","jpeg","png","webp","gif"])){
        $fname=uniqid("prod_").".".$ext;
        move_uploaded_file($_FILES["zdjecie"]["tmp_name"],UPLOAD_DIR.$fname);
        $zdjecie=UPLOAD_DIR.$fname;
      }
    }
    $s=mysqli_prepare($db,"INSERT INTO produkty(nazwa,opis,cena,emoji,zdjecie,badge,aktywny)VALUES(?,?,?,?,?,?,?)");
    mysqli_stmt_bind_param($s,"ssdsssi",$nazwa,$opis,$cena,$emoji,$zdjecie,$badge,$aktywny);
    mysqli_stmt_execute($s);
    header("Location: PA.php?ok=dodano");exit();
  }

  //modyfikuj produkt
  if($akcja==="edytuj"){
    $pid=intval($_POST["pid"]??0);
    $nazwa=trim($_POST["nazwa"]??"");$opis=trim($_POST["opis"]??"");
    $cena=floatval($_POST["cena"]??0);$emoji=trim($_POST["emoji"]??"🌸");
    $badge=trim($_POST["badge"]??"")?:null;$aktywny=isset($_POST["aktywny"])?1:0;
    $s0=mysqli_prepare($db,"SELECT zdjecie FROM produkty WHERE id=?");
    mysqli_stmt_bind_param($s0,"i",$pid);mysqli_stmt_execute($s0);
    $r0=mysqli_stmt_get_result($s0);$stary=mysqli_fetch_assoc($r0);
    $zdjecie=$stary["zdjecie"]??null;
    if(isset($_FILES["zdjecie"])&&$_FILES["zdjecie"]["error"]===0){
      $ext=strtolower(pathinfo($_FILES["zdjecie"]["name"],PATHINFO_EXTENSION));
      if(in_array($ext,["jpg","jpeg","png","webp","gif"])){
        if($zdjecie&&!str_starts_with($zdjecie,'http')&&file_exists($zdjecie))unlink($zdjecie);
        $fname=uniqid("prod_").".".$ext;
        move_uploaded_file($_FILES["zdjecie"]["tmp_name"],UPLOAD_DIR.$fname);
        $zdjecie=UPLOAD_DIR.$fname;
      }
    }
    $s=mysqli_prepare($db,"UPDATE produkty SET nazwa=?,opis=?,cena=?,emoji=?,zdjecie=?,badge=?,aktywny=? WHERE id=?");
    mysqli_stmt_bind_param($s,"sdssssii",$nazwa,$opis,$cena,$emoji,$zdjecie,$badge,$aktywny,$pid);
    mysqli_stmt_execute($s);
    header("Location: PA.php?ok=edytowano");exit();
  }

  //-produkt
  if($akcja==="usun"){
    $pid=intval($_POST["pid"]??0);
    $s0=mysqli_prepare($db,"SELECT zdjecie FROM produkty WHERE id=?");
    mysqli_stmt_bind_param($s0,"i",$pid);mysqli_stmt_execute($s0);
    $r0=mysqli_stmt_get_result($s0);$prod=mysqli_fetch_assoc($r0);
    if($prod&&$prod["zdjecie"]&&!str_starts_with($prod["zdjecie"],'http')&&file_exists($prod["zdjecie"]))
      unlink($prod["zdjecie"]);
    $s=mysqli_prepare($db,"DELETE FROM produkty WHERE id=?");
    mysqli_stmt_bind_param($s,"i",$pid);mysqli_stmt_execute($s);
    header("Location: PA.php?ok=usunieto");exit();
  }

  // zmień status zamówienia
  if($akcja==="zmien_status"){
    $zid=intval($_POST["zid"]??0);
    $status=trim($_POST["status"]??"");
    $dozwolone=["w realizacji","w dostawie","zrealizowane","anulowane"];
    if($zid&&in_array($status,$dozwolone)){
      $s=mysqli_prepare($db,"UPDATE zamowienia SET status=? WHERE id=?");
      mysqli_stmt_bind_param($s,"si",$status,$zid);mysqli_stmt_execute($s);
    }
    header("Location: PA.php?ok=status&tab=zamowienia");exit();
  }

  //pobierz wszystkie produkty
  $produkty=[];
  $res=mysqli_query($db,"SELECT * FROM produkty ORDER BY id ASC");
  while($row=mysqli_fetch_assoc($res))$produkty[]=$row;

  // pobierz wszystkie zamówienia
  $zamowienia=[];
  $res_z=mysqli_query($db,"SELECT z.*, u.imie as u_imie, u.nazwisko as u_nazwisko FROM zamowienia z LEFT JOIN uzytkownicy u ON u.id=z.user_id ORDER BY z.data_zlozenia DESC");
  while($row=mysqli_fetch_assoc($res_z))$zamowienia[]=$row;

  //produkt do edycji
  $edytuj=null;
  $eid=intval($_GET["edytuj"]??0);
  if($eid){
    $se=mysqli_prepare($db,"SELECT * FROM produkty WHERE id=?");
    mysqli_stmt_bind_param($se,"i",$eid);mysqli_stmt_execute($se);
    $edytuj=mysqli_fetch_assoc(mysqli_stmt_get_result($se));
  }
}

$ok="";
if(isset($_GET["ok"])){
  if($_GET["ok"]==="dodano")   $ok="✓ Produkt został dodany.";
  if($_GET["ok"]==="edytowano")$ok="✓ Produkt został zaktualizowany.";
  if($_GET["ok"]==="usunieto") $ok="✓ Produkt został usunięty.";
  if($_GET["ok"]==="status")   $ok="✓ Status zamówienia został zaktualizowany.";
}
$aktywna_zakladka=$_GET["tab"]??"produkty";

$result = $conn->query("SELECT COUNT(*) as liczba FROM produkty");
$row = $result->fetch_assoc();

$liczba = $row['liczba'];

if ($liczba == 1) {
    $tekst = "produkt w bazie";
} elseif ($liczba >= 2 && $liczba <= 4) {
    $tekst = "produkty w bazie";
} else {
    $tekst = "produktów w bazie";
}

?>
<!DOCTYPE html>
<html lang="pl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Flora — Panel Admina</title>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;1,300;1,400&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
<style>
:root{--cream:#f7f3ee;--dark:#1a1712;--green:#3d6b4f;--green-light:#5a9470;--green-pale:#e8f0ea;--rose:#c4796a;--rose-pale:#f5ece9;--gold:#b8955a;--text:#2c2820;--text-muted:#7a7068;--border:rgba(61,107,79,0.15);--glass:rgba(247,243,238,0.92)}
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
html{scroll-behavior:smooth}
body{font-family:'DM Sans',sans-serif;background:var(--cream);color:var(--text);min-height:100vh}

/* ── LOGIN PAGE ── */
.login-wrap{min-height:100vh;display:flex;align-items:center;justify-content:center;padding:24px;background:var(--dark)}
.login-card{background:var(--cream);border-radius:20px;padding:48px 40px;width:100%;max-width:420px;box-shadow:0 40px 80px rgba(0,0,0,.4)}
.login-logo{font-family:'Cormorant Garamond',serif;font-size:32px;font-weight:300;color:var(--green);text-align:center;margin-bottom:8px}
.login-logo span{color:var(--gold);font-style:italic}
.login-subtitle{text-align:center;font-size:13px;color:var(--text-muted);margin-bottom:36px;letter-spacing:.04em}
.login-title{font-family:'Cormorant Garamond',serif;font-size:26px;font-weight:300;color:var(--dark);margin-bottom:24px}
.form-group{margin-bottom:18px}
.form-label{display:block;font-size:12px;font-weight:500;letter-spacing:.08em;text-transform:uppercase;color:var(--text-muted);margin-bottom:7px}
.form-input,.form-select,.form-textarea{width:100%;background:white;border:1.5px solid var(--border);border-radius:10px;padding:12px 16px;font-family:'DM Sans',sans-serif;font-size:15px;color:var(--text);outline:none;transition:border-color .2s,box-shadow .2s}
.form-input:focus,.form-select:focus,.form-textarea:focus{border-color:var(--green);box-shadow:0 0 0 3px rgba(61,107,79,.12)}
.form-textarea{resize:vertical;min-height:80px}
.form-row{display:grid;grid-template-columns:1fr 1fr;gap:14px}
.form-btn{width:100%;padding:14px;background:var(--green);color:white;border:none;border-radius:10px;font-family:'DM Sans',sans-serif;font-size:15px;font-weight:500;cursor:pointer;transition:background .2s,transform .2s;margin-top:4px}
.form-btn:hover{background:var(--green-light);transform:translateY(-1px)}
.form-btn.gold{background:var(--gold)}
.form-btn.gold:hover{background:#a07840}
.form-btn.danger{background:var(--rose)}
.form-btn.danger:hover{background:#b86a5a}
.form-error{background:#fdf0ee;border:1px solid var(--rose);color:var(--rose);border-radius:10px;padding:12px 16px;font-size:14px;margin-bottom:18px}
.check-row{display:flex;align-items:center;gap:10px;font-size:14px;color:var(--text-muted)}
.check-row input[type=checkbox]{width:18px;height:18px;accent-color:var(--green)}

/* ── ADMIN PANEL ── */
nav{position:sticky;top:0;z-index:100;background:var(--dark);padding:0 40px;display:flex;align-items:center;justify-content:space-between;height:64px}
.nav-logo{font-family:'Cormorant Garamond',serif;font-size:24px;font-weight:300;color:var(--green);text-decoration:none;display:flex;align-items:center;gap:8px}
.nav-logo span{color:var(--gold);font-style:italic}
.nav-right{display:flex;align-items:center;gap:12px}
.nav-tag{font-size:11px;font-weight:600;letter-spacing:.1em;text-transform:uppercase;color:rgba(255,255,255,.4);padding:4px 10px;border:1px solid rgba(255,255,255,.15);border-radius:100px}
.nav-link{font-size:13px;font-weight:500;color:rgba(255,255,255,.6);text-decoration:none;padding:7px 14px;border-radius:6px;transition:background .2s,color .2s;display:inline-flex;align-items:center;gap:6px}
.nav-link:hover{background:rgba(255,255,255,.1);color:white}
.nav-link.danger{color:#e07070}
.nav-link.danger:hover{background:rgba(192,80,80,.2)}

.panel{max-width:1200px;margin:0 auto;padding:48px 40px 80px}
.panel-header{display:flex;align-items:center;justify-content:space-between;margin-bottom:36px;flex-wrap:wrap;gap:16px}
.panel-title{font-family:'Cormorant Garamond',serif;font-size:42px;font-weight:300;color:var(--dark)}
.panel-title em{font-style:italic;color:var(--green)}

.ok-banner{background:var(--green-pale);border:1px solid var(--green);color:var(--green);border-radius:10px;padding:12px 18px;font-size:14px;font-weight:500;margin-bottom:28px;display:flex;align-items:center;gap:8px}

.grid{display:grid;grid-template-columns:400px 1fr;gap:40px;align-items:start}
@media(max-width:900px){.grid{grid-template-columns:1fr}}

.card{background:white;border:1px solid var(--border);border-radius:16px;padding:32px;box-shadow:0 2px 12px rgba(0,0,0,.04)}
.card-title{font-family:'Cormorant Garamond',serif;font-size:22px;font-weight:400;color:var(--dark);margin-bottom:20px;padding-bottom:12px;border-bottom:1px solid var(--border);display:flex;align-items:center;gap:8px}

/* TABLE */
.table-wrap{overflow-x:auto}
table{width:100%;border-collapse:collapse}
th{font-size:11px;font-weight:600;letter-spacing:.08em;text-transform:uppercase;color:var(--text-muted);padding:10px 12px;text-align:left;border-bottom:2px solid var(--border);white-space:nowrap}
td{padding:12px;border-bottom:1px solid var(--border);vertical-align:middle;font-size:14px}
tr:last-child td{border-bottom:none}
tr:hover td{background:#faf9f7}
.prod-thumb{width:52px;height:52px;object-fit:cover;border-radius:8px;border:1px solid var(--border)}
.prod-emoji{width:52px;height:52px;background:var(--green-pale);border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:26px}
.badge-pill{font-size:10px;font-weight:600;letter-spacing:.08em;text-transform:uppercase;padding:2px 8px;border-radius:100px;background:var(--rose-pale);color:var(--rose);white-space:nowrap}
.status-pill{font-size:10px;font-weight:600;padding:3px 9px;border-radius:100px;white-space:nowrap}
.status-on{background:var(--green-pale);color:var(--green)}
.status-off{background:#f0f0f0;color:#999}
.inactive td{opacity:.45}
.btn-sm{padding:6px 12px;font-size:12px;font-weight:500;border:none;border-radius:6px;cursor:pointer;transition:background .2s,transform .2s;text-decoration:none;display:inline-flex;align-items:center;gap:4px;white-space:nowrap}
.btn-sm:hover{transform:translateY(-1px)}
.btn-edit{background:var(--green-pale);color:var(--green)}
.btn-edit:hover{background:var(--green);color:white}
.btn-del{background:var(--rose-pale);color:var(--rose)}
.btn-del:hover{background:var(--rose);color:white}
.btn-actions{display:flex;gap:6px}

.img-preview{width:100%;max-height:130px;object-fit:cover;border-radius:10px;margin-top:8px;border:1px solid var(--border);display:none}
.cancel-link{display:block;text-align:center;margin-top:12px;font-size:13px;color:var(--text-muted);cursor:pointer;text-decoration:underline}
.cancel-link:hover{color:var(--rose)}

@media(max-width:600px){.panel{padding:32px 20px}nav{padding:0 20px}.form-row{grid-template-columns:1fr}}

/* TABS */
.panel-tabs{display:flex;gap:0;margin-bottom:32px;border-radius:12px;overflow:hidden;border:1px solid var(--border);width:fit-content}
.panel-tab{padding:11px 28px;font-size:13px;font-weight:600;letter-spacing:.05em;text-transform:uppercase;color:var(--text-muted);background:white;border-right:1px solid var(--border);cursor:pointer;text-decoration:none;transition:background .2s,color .2s;display:inline-block}
.panel-tab:last-child{border-right:none}
.panel-tab.active{background:var(--green);color:white}
.panel-tab:hover:not(.active){background:var(--green-pale);color:var(--green)}
/* ORDER TABLE */
.orders-table-wrap{overflow-x:auto}
.orders-table{width:100%;border-collapse:collapse}
.orders-table th{font-size:11px;font-weight:600;letter-spacing:.08em;text-transform:uppercase;color:var(--text-muted);padding:10px 12px;text-align:left;border-bottom:2px solid var(--border);white-space:nowrap}
.orders-table td{padding:11px 12px;border-bottom:1px solid var(--border);vertical-align:middle;font-size:14px}
.orders-table tr:last-child td{border-bottom:none}
.orders-table tr:hover td{background:#faf9f7}
.status-select{font-size:12px;font-weight:600;border:none;border-radius:100px;padding:4px 10px;cursor:pointer;outline:none;font-family:'DM Sans',sans-serif}
.status-w{background:#fff3cd;color:#856404}
.status-d{background:#cfe2ff;color:#084298}
.status-z{background:var(--green-pale);color:var(--green)}
.status-a{background:var(--rose-pale);color:var(--rose)}
</style>
</head>
<body>

<?php if(!$zalogowany): ?>
<!-- ══════════════════════════════
     STRONA LOGOWANIA
══════════════════════════════ -->
<div class="login-wrap">
  <div class="login-card">
    <div class="login-logo">❀ <span>Flora</span></div>
    <div class="login-subtitle">Panel Administracyjny</div>
    <div class="login-title">Zaloguj się</div>
    <?php if($blad_login): ?>
      <div class="form-error">⚠ <?=htmlspecialchars($blad_login)?></div>
    <?php endif; ?>
    <form method="POST" action="PA.php">
      <input type="hidden" name="akcja" value="login">
      <div class="form-group">
        <label class="form-label">Hasło dostępu</label>
        <input class="form-input" type="password" name="haslo" placeholder="••••••••" autofocus required>
      </div>
      <button class="form-btn" type="submit">Wejdź do panelu →</button>
    </form>
  </div>
</div>

<?php else: ?>
<!-- ══════════════════════════════
     PANEL ADMINA
══════════════════════════════ -->
<nav>
  <a href="PA.php" class="nav-logo">❀ <span>Flora</span></a>
  <div class="nav-right">
    <span class="nav-tag">⚙ Admin</span>
    <a href="index.php" target="_blank" class="nav-link">Podgląd strony</a>
    <a href="PA.php?wyloguj=1" class="nav-link danger">✕ Wyloguj</a>
  </div>
</nav>

<div class="panel">
  <div class="panel-header">
    <div class="panel-title">Panel <em>Admina</em></div>
    <span style="font-size:14px;color:var(--text-muted)"><?= $liczba . ' ' . $tekst ?></span>
  </div>

  <?php if($ok): ?>
    <div class="ok-banner"><?=htmlspecialchars($ok)?></div>
  <?php endif; ?>

  <!-- TABS -->
  <div class="panel-tabs">
    <a href="PA.php?tab=produkty" class="panel-tab <?=$aktywna_zakladka==='produkty'?'active':''?>">Produkty</a>
    <a href="PA.php?tab=zamowienia" class="panel-tab <?=$aktywna_zakladka==='zamowienia'?'active':''?>">Zamówienia (<?=count($zamowienia)?>)</a>
  </div>

  <?php if($aktywna_zakladka==='produkty'): ?>
  <div class="grid">

    <!-- FORMULARZ -->
    <div class="card">
      <div class="card-title">
        <?=$edytuj ? ' Edytujesz produkt' : '+ Nowy produkt'?>
      </div>
      <form method="POST" action="PA.php" enctype="multipart/form-data">
        <input type="hidden" name="akcja" value="<?=$edytuj?'edytuj':'dodaj'?>">
        <?php if($edytuj): ?>
          <input type="hidden" name="pid" value="<?=$edytuj['id']?>">
        <?php endif; ?>

        <div class="form-group">
          <label class="form-label">Nazwa *</label>
          <input class="form-input" type="text" name="nazwa" required
                 value="<?=htmlspecialchars($edytuj['nazwa']??'')?>">
        </div>
        <div class="form-group">
          <label class="form-label">Opis</label>
          <textarea class="form-textarea" name="opis"><?=htmlspecialchars($edytuj['opis']??'')?></textarea>
        </div>
        <div class="form-row">
          <div class="form-group">
            <label class="form-label">Cena (zł) *</label>
            <input class="form-input" type="number" step="0.01" min="0" name="cena" required
                   value="<?=htmlspecialchars($edytuj['cena']??'')?>">
          </div>
          <div class="form-group">
            <label class="form-label">Emoji</label>
            <input class="form-input" type="text" name="emoji" maxlength="4"
                   value="<?=htmlspecialchars($edytuj['emoji']??'🌸')?>">
          </div>
        </div>
        <div class="form-group">
          <label class="form-label">Badge <span style="font-weight:400;text-transform:none;letter-spacing:0">(np. Nowość, Premium)</span></label>
          <input class="form-input" type="text" name="badge"
                 value="<?=htmlspecialchars($edytuj['badge']??'')?>">
        </div>
        <div class="form-group">
          <label class="form-label">Zdjęcie <?=$edytuj?'<span style="font-weight:400;text-transform:none;letter-spacing:0">(zostaw puste by zachować)</span>':''?></label>
          <input class="form-input" type="file" name="zdjecie" accept="image/*"
                 onchange="previewImg(this)">
          <?php if($edytuj&&zdjecie_ok($edytuj['zdjecie'])): ?>
            <img src="<?=htmlspecialchars($edytuj['zdjecie'])?>"
                 style="width:100%;max-height:130px;object-fit:cover;border-radius:10px;margin-top:8px;border:1px solid var(--border)">
          <?php endif; ?>
          <img id="imgPreview" class="img-preview">
        </div>
        <div class="form-group">
          <label class="check-row">
            <input type="checkbox" name="aktywny"
                   <?=(!$edytuj||$edytuj['aktywny'])?'checked':''?>>
            Widoczny na stronie głównej
          </label>
        </div>

        <button class="form-btn <?=$edytuj?'gold':''?>" type="submit">
          <?=$edytuj?'Zapisz zmiany':'+ Dodaj produkt'?>
        </button>
        <?php if($edytuj): ?>
          <a class="cancel-link" href="PA.php">Anuluj edycję</a>
        <?php endif; ?>
      </form>
    </div>

    <!-- LISTA PRODUKTÓW -->
    <div class="card">
      <div class="card-title">
         Wszystkie produkty
      </div>
      <?php if(empty($produkty)): ?>
        <p style="color:var(--text-muted);font-size:14px;padding:20px 0">Brak produktów. Dodaj pierwszy!</p>
      <?php else: ?>
      <div class="table-wrap">
        <table>
          <thead>
            <tr>
              <th></th>
              <th>Nazwa</th>
              <th>Cena</th>
              <th>Status</th>
              <th>Akcje</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach($produkty as $p): ?>
            <tr class="<?=!$p['aktywny']?'inactive':''?>">
              <td>
                <?php if(zdjecie_ok($p['zdjecie'])): ?>
                  <img class="prod-thumb" src="<?=htmlspecialchars($p['zdjecie'])?>" alt="">
                <?php else: ?>
                  <div class="prod-emoji"><?=htmlspecialchars($p['emoji']??'🌸')?></div>
                <?php endif; ?>
              </td>
              <td>
                <div style="font-weight:500;margin-bottom:3px"><?=htmlspecialchars($p['nazwa'])?></div>
                <?php if($p['badge']): ?>
                  <span class="badge-pill"><?=htmlspecialchars($p['badge'])?></span>
                <?php endif; ?>
              </td>
              <td style="font-family:'Cormorant Garamond',serif;font-size:18px;font-weight:600;color:var(--green);white-space:nowrap">
                <?=number_format($p['cena'],2,',',' ')?> zł
              </td>
              <td>
                <span class="status-pill <?=$p['aktywny']?'status-on':'status-off'?>">
                  <?=$p['aktywny']?'✓ Aktywny':'✗ Ukryty'?>
                </span>
              </td>
              <td>
                <div class="btn-actions">
                  <a href="PA.php?edytuj=<?=$p['id']?>" class="btn-sm btn-edit">✏ Edytuj</a>
                  <form method="POST" action="PA.php" style="display:inline"
                        onsubmit="return confirm('Usunąć <?=htmlspecialchars(addslashes($p['nazwa']))?> ?')">
                    <input type="hidden" name="akcja" value="usun">
                    <input type="hidden" name="pid" value="<?=$p['id']?>">
                    <button type="submit" class="btn-sm btn-del">🗑 Usuń</button>
                  </form>
                </div>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
      <?php endif; ?>
    </div>

  </div><!-- /grid -->
  <?php endif; ?>

  <?php if($aktywna_zakladka==='zamowienia'): ?>
  <div class="card" style="max-width:100%">
    <div class="card-title">Wszystkie zamówienia</div>
    <?php if(empty($zamowienia)): ?>
      <p style="color:var(--text-muted);font-size:14px;padding:20px 0">Brak zamówień.</p>
    <?php else: ?>
    <div class="orders-table-wrap">
      <table class="orders-table">
        <thead>
          <tr>
            <th>Nr</th>
            <th>Klient</th>
            <th>Produkty</th>
            <th>Suma</th>
            <th>Dostawa</th>
            <th>Złożone</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach($zamowienia as $z):
            $sc=match($z['status']){
              'w realizacji'=>'status-w',
              'w dostawie'  =>'status-d',
              'zrealizowane'=>'status-z',
              'anulowane'   =>'status-a',
              default       =>'status-w'
            };
          ?>
          <tr>
            <td><strong><?=htmlspecialchars($z['nr'])?></strong><br>
              <span style="font-size:11px;color:var(--text-muted)">
                <?=htmlspecialchars($z['u_imie']?$z['u_imie'].' '.$z['u_nazwisko']:'Gość')?>
              </span>
            </td>
            <td>
              <div><?=htmlspecialchars($z['imie'].' '.$z['nazwisko'])?></div>
              <div style="font-size:12px;color:var(--text-muted)"><?=htmlspecialchars($z['email'])?></div>
              <div style="font-size:12px;color:var(--text-muted)"><?=htmlspecialchars($z['adres'])?></div>
            </td>
            <td style="max-width:220px;font-size:13px"><?=htmlspecialchars($z['produkty'])?></td>
            <td style="font-family:'Cormorant Garamond',serif;font-size:18px;font-weight:600;color:var(--green);white-space:nowrap">
              <?=number_format($z['suma'],2,',',' ')?> zł
            </td>
            <td style="white-space:nowrap">
              <?=htmlspecialchars($z['data_dostawy'])?><br>
              <span style="font-size:12px;color:var(--text-muted)"><?=htmlspecialchars($z['godzina']??'')?></span>
            </td>
            <td style="white-space:nowrap;font-size:13px">
              <?=date('d.m.Y',strtotime($z['data_zlozenia']))?>
            </td>
            <td>
              <form method="POST" action="PA.php">
                <input type="hidden" name="akcja" value="zmien_status">
                <input type="hidden" name="zid" value="<?=$z['id']?>">
                <select name="status" class="status-select <?=$sc?>" onchange="this.form.submit()"
                  style="<?=match($z['status']){
                    'w realizacji'=>'background:#fff3cd;color:#856404',
                    'w dostawie'  =>'background:#cfe2ff;color:#084298',
                    'zrealizowane'=>'background:var(--green-pale);color:var(--green)',
                    'anulowane'   =>'background:var(--rose-pale);color:var(--rose)',
                    default       =>'background:#fff3cd;color:#856404'
                  }?>">
                  <option value="w realizacji"  <?=$z['status']==='w realizacji' ?'selected':''?>>⏳ W realizacji</option>
                  <option value="w dostawie"    <?=$z['status']==='w dostawie'   ?'selected':''?>>🚚 W dostawie</option>
                  <option value="zrealizowane"  <?=$z['status']==='zrealizowane' ?'selected':''?>>✓ Zrealizowane</option>
                  <option value="anulowane"     <?=$z['status']==='anulowane'    ?'selected':''?>>✕ Anulowane</option>
                </select>
              </form>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <?php endif; ?>
  </div>
  <?php endif; ?>

</div>

<?php endif; ?>

<script>
function previewImg(input){
  const preview=document.getElementById('imgPreview');
  if(input.files&&input.files[0]){
    const reader=new FileReader();
    reader.onload=e=>{preview.src=e.target.result;preview.style.display='block';};
    reader.readAsDataURL(input.files[0]);
  }
}
</script>
</body>
</html>
