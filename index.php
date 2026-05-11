<?php
session_start();
$host="localhost";$db_user="root";$db_pass="";$db_name="flora_kwiaciarnia";
$db=mysqli_connect($host,$db_user,$db_pass,$db_name);
if(!$db)die("Błąd połączenia: ".mysqli_connect_error());
mysqli_set_charset($db,"utf8mb4");

function zdjecie_ok($z){
  if(!$z||$z==='')return false;
  if(str_starts_with($z,'http'))return true;
  return file_exists($z);
}

$akcja=$_POST["akcja"]??"";
$blad_log="";$blad_reg="";

// ── REJESTRACJA ──
if($akcja==="rejestracja"){
  $imie=trim($_POST["imie"]??"");$nazwisko=trim($_POST["nazwisko"]??"");
  $email=trim($_POST["email"]??"");$haslo=$_POST["haslo"]??"";$haslo2=$_POST["haslo2"]??"";
  if(!$imie||!$nazwisko||!$email||!$haslo){$blad_reg="Uzupełnij wszystkie pola.";}
  elseif(!filter_var($email,FILTER_VALIDATE_EMAIL)){$blad_reg="Podaj poprawny e-mail.";}
  elseif(strlen($haslo)<6){$blad_reg="Hasło musi mieć min. 6 znaków.";}
  elseif($haslo!==$haslo2){$blad_reg="Hasła nie są zgodne.";}
  else{
    $s=mysqli_prepare($db,"SELECT id FROM uzytkownicy WHERE email=?");
    mysqli_stmt_bind_param($s,"s",$email);mysqli_stmt_execute($s);mysqli_stmt_store_result($s);
    if(mysqli_stmt_num_rows($s)>0){$blad_reg="Ten e-mail już istnieje.";}
    else{
      $hash=password_hash($haslo,PASSWORD_DEFAULT);
      $s2=mysqli_prepare($db,"INSERT INTO uzytkownicy(imie,nazwisko,email,haslo)VALUES(?,?,?,?)");
      mysqli_stmt_bind_param($s2,"ssss",$imie,$nazwisko,$email,$hash);
      if(mysqli_stmt_execute($s2)){
        $_SESSION["uid"]=$s2->insert_id;$_SESSION["uimie"]=$imie;
        $_SESSION["unazwisko"]=$nazwisko;$_SESSION["uemail"]=$email;
        header("Location: index.php?sukces=rejestracja");exit();
      }else{$blad_reg="Błąd zapisu.";}
    }
  }
}

// ── LOGOWANIE ──
if($akcja==="logowanie"){
  $email=trim($_POST["email"]??"");$haslo=$_POST["haslo"]??"";
  if(!$email||!$haslo){$blad_log="Uzupełnij wszystkie pola.";}
  else{
    $s=mysqli_prepare($db,"SELECT id,imie,nazwisko,haslo FROM uzytkownicy WHERE email=?");
    mysqli_stmt_bind_param($s,"s",$email);mysqli_stmt_execute($s);
    $u=mysqli_fetch_assoc(mysqli_stmt_get_result($s));
    if($u&&password_verify($haslo,$u["haslo"])){
      $_SESSION["uid"]=$u["id"];$_SESSION["uimie"]=$u["imie"];
      $_SESSION["unazwisko"]=$u["nazwisko"];$_SESSION["uemail"]=$email;
      header("Location: index.php?sukces=logowanie");exit();
    }else{$blad_log="Nieprawidłowy e-mail lub hasło.";}
  }
}

// ── WYLOGOWANIE ──
if(isset($_GET["wyloguj"])){session_destroy();header("Location: index.php");exit();}

// ── ULUBIONE (AJAX) ──
if($akcja==="ulubione_toggle"){
  header("Content-Type: application/json");
  $uid=$_SESSION["uid"]??null;
  if(!$uid){echo json_encode(["ok"=>false]);exit();}
  $pid=intval($_POST["pid"]??0);
  $s=mysqli_prepare($db,"SELECT id FROM ulubione WHERE user_id=? AND produkt_id=?");
  mysqli_stmt_bind_param($s,"ii",$uid,$pid);mysqli_stmt_execute($s);mysqli_stmt_store_result($s);
  if(mysqli_stmt_num_rows($s)>0){
    $d=mysqli_prepare($db,"DELETE FROM ulubione WHERE user_id=? AND produkt_id=?");
    mysqli_stmt_bind_param($d,"ii",$uid,$pid);mysqli_stmt_execute($d);
    echo json_encode(["ok"=>true,"stan"=>"usunieto"]);
  }else{
    $i=mysqli_prepare($db,"INSERT INTO ulubione(user_id,produkt_id)VALUES(?,?)");
    mysqli_stmt_bind_param($i,"ii",$uid,$pid);mysqli_stmt_execute($i);
    echo json_encode(["ok"=>true,"stan"=>"dodano"]);
  }
  exit();
}

// ── ZAMÓWIENIE (AJAX) ──
if($akcja==="zamowienie"){
  header("Content-Type: application/json");
  $uid=$_SESSION["uid"]??null;
  if(!$uid){echo json_encode(["ok"=>false,"blad"=>"Musisz być zalogowany"]);exit();}
  $imie=trim($_POST["imie"]??"");$nazwisko=trim($_POST["nazwisko"]??"");
  $email=trim($_POST["email"]??"");$adres=trim($_POST["adres"]??"");
  $data_dost=$_POST["data"]??"";$godzina=$_POST["godzina"]??"";
  $dedykacja=trim($_POST["dedykacja"]??"");$suma=floatval($_POST["suma"]??0);
  $prod_json=$_POST["produkty"]??"[]";
  if(!$imie||!$email||!$adres||!$data_dost){
    echo json_encode(["ok"=>false,"blad"=>"Uzupełnij wszystkie wymagane pola"]);exit();
  }
  $prod_arr=json_decode($prod_json,true)?:[];
  $prod_txt=implode(", ",array_map(function($p){return $p["nazwa"]." x".$p["qty"];},$prod_arr));
  $nr="FL-".rand(10000,99999);
  $stmt=mysqli_prepare($db,
    "INSERT INTO zamowienia(nr,user_id,imie,nazwisko,email,adres,data_dostawy,godzina,dedykacja,produkty,suma,status,data_zlozenia)
     VALUES(?,?,?,?,?,?,?,?,?,?,?,'w realizacji',NOW())"
  );
  mysqli_stmt_bind_param($stmt,"sissssssssd",
    $nr,$uid,$imie,$nazwisko,$email,$adres,$data_dost,$godzina,$dedykacja,$prod_txt,$suma
  );
  if(mysqli_stmt_execute($stmt)){echo json_encode(["ok"=>true,"nr"=>$nr]);}
  else{echo json_encode(["ok"=>false,"blad"=>mysqli_error($db)]);}
  exit();
}

// ── Stan zalogowania ──
$zalogowany=isset($_SESSION["uid"]);
$uid=$_SESSION["uid"]??null;
$uimie=$_SESSION["uimie"]??"";
$unazwisko=$_SESSION["unazwisko"]??"";
$uemail=$_SESSION["uemail"]??"";

// Pobierz produkty
$produkty=[];
$res=mysqli_query($db,"SELECT * FROM produkty WHERE aktywny=1 ORDER BY id ASC");
while($row=mysqli_fetch_assoc($res))$produkty[]=$row;

// Ulubione zalogowanego
$ulubione_ids=[];
if($zalogowany){
  $s=mysqli_prepare($db,"SELECT produkt_id FROM ulubione WHERE user_id=?");
  mysqli_stmt_bind_param($s,"i",$uid);mysqli_stmt_execute($s);
  $r=mysqli_stmt_get_result($s);
  while($row=mysqli_fetch_assoc($r))$ulubione_ids[]=(int)$row["produkt_id"];
}

// Zamówienia zalogowanego
$zamowienia=[];
if($zalogowany){
  $s=mysqli_prepare($db,"SELECT * FROM zamowienia WHERE user_id=? ORDER BY data_zlozenia DESC");
  mysqli_stmt_bind_param($s,"i",$uid);mysqli_stmt_execute($s);
  $r=mysqli_stmt_get_result($s);
  while($row=mysqli_fetch_assoc($r))$zamowienia[]=$row;
}

// Produkty ulubione (pełne dane)
$ulubione_produkty=[];
if($zalogowany&&count($ulubione_ids)>0){
  $in=implode(",",array_fill(0,count($ulubione_ids),"?"));
  $s=mysqli_prepare($db,"SELECT * FROM produkty WHERE id IN($in) AND aktywny=1");
  $types=str_repeat("i",count($ulubione_ids));
  mysqli_stmt_bind_param($s,$types,...$ulubione_ids);
  mysqli_stmt_execute($s);
  $r=mysqli_stmt_get_result($s);
  while($row=mysqli_fetch_assoc($r))$ulubione_produkty[]=$row;
}

$komunikat="";
if(isset($_GET["sukces"])){
  if($_GET["sukces"]==="rejestracja")$komunikat="Konto utworzone! Witaj, $uimie 🌸";
  if($_GET["sukces"]==="logowanie")$komunikat="Zalogowano pomyślnie! Witaj, $uimie 🌸";
}
$otworz_modal="";
if($blad_reg)$otworz_modal="rejestracja";
if($blad_log)$otworz_modal="logowanie";
?>
<!DOCTYPE html>
<html lang="pl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Flora — Kwiaciarnia</title>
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
.nav-btn.primary{background:var(--green);color:white;padding:8px 20px}
.nav-btn.primary:hover{background:var(--green-light)}
.nav-btn.danger{color:var(--rose)}
.nav-btn.danger:hover{background:var(--rose-pale)}
.cart-badge{background:var(--rose);color:white;font-size:10px;font-weight:700;border-radius:50%;width:18px;height:18px;display:flex;align-items:center;justify-content:center}
.hero{position:relative;z-index:1;min-height:88vh;display:flex;align-items:center;justify-content:center;text-align:center;padding:80px 24px;overflow:hidden}
.hero-content{max-width:720px;animation:fadeUp .9s ease .2s both}
@keyframes fadeUp{from{transform:translateY(40px);opacity:0}to{transform:translateY(0);opacity:1}}
.hero-tag{display:inline-block;font-size:11px;font-weight:500;letter-spacing:.18em;text-transform:uppercase;color:var(--rose);border:1px solid var(--rose);border-radius:100px;padding:5px 14px;margin-bottom:28px}
.hero h1{font-family:'Cormorant Garamond',serif;font-size:clamp(52px,8vw,96px);font-weight:300;line-height:1.05;color:var(--dark);margin-bottom:24px}
.hero h1 em{font-style:italic;color:var(--green)}
.hero p{font-size:17px;line-height:1.75;color:var(--text-muted);max-width:520px;margin:0 auto 40px}
.hero-cta{display:flex;gap:12px;justify-content:center;flex-wrap:wrap}
.btn{font-family:'DM Sans',sans-serif;font-size:14px;font-weight:500;letter-spacing:.04em;padding:14px 32px;border-radius:8px;border:none;cursor:pointer;transition:transform .2s,box-shadow .2s,background .2s;text-decoration:none;display:inline-flex;align-items:center;gap:8px}
.btn:hover{transform:translateY(-2px);box-shadow:0 8px 24px rgba(0,0,0,.12)}
.btn-primary{background:var(--green);color:white}
.btn-primary:hover{background:var(--green-light)}
.btn-outline{background:transparent;color:var(--green);border:1.5px solid var(--green)}
.btn-outline:hover{background:var(--green-pale)}
.scroll-hint{position:absolute;bottom:30px;left:50%;transform:translateX(-50%);display:flex;flex-direction:column;align-items:center;gap:6px;color:var(--text-muted);font-size:11px;letter-spacing:.1em;text-transform:uppercase;animation:bounceY 2s ease infinite}
@keyframes bounceY{0%,100%{transform:translateX(-50%) translateY(0)}50%{transform:translateX(-50%) translateY(8px)}}
section{position:relative;z-index:1;padding:100px 40px;max-width:1200px;margin:0 auto}
.section-label{font-size:11px;font-weight:500;letter-spacing:.2em;text-transform:uppercase;color:var(--gold);margin-bottom:14px;display:block}
.section-title{font-family:'Cormorant Garamond',serif;font-size:clamp(36px,4vw,56px);font-weight:300;line-height:1.15;color:var(--dark);margin-bottom:20px}
.section-title em{font-style:italic;color:var(--green)}
.section-subtitle{font-size:16px;line-height:1.7;color:var(--text-muted);max-width:540px;margin-bottom:60px}
.divider{height:1px;background:linear-gradient(90deg,transparent,var(--border),transparent);max-width:1120px;margin:0 auto}
.info-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:24px}
.info-card{background:white;border:1px solid var(--border);border-radius:14px;padding:32px 28px;text-align:center;transition:transform .3s,box-shadow .3s}
.info-card:hover{transform:translateY(-4px);box-shadow:0 12px 32px rgba(0,0,0,.08)}
.info-icon{font-size:40px;margin-bottom:16px;display:block}
.info-icon i{font-size:36px;color:var(--green)}
.info-title{font-family:'Cormorant Garamond',serif;font-size:20px;color:var(--dark);margin-bottom:8px}
.info-text{font-size:14px;color:var(--text-muted);line-height:1.65}
.product-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(260px,1fr));gap:28px}
.product-card{background:white;border-radius:14px;overflow:hidden;border:1px solid var(--border);transition:transform .3s,box-shadow .3s;position:relative}
.product-card:hover{transform:translateY(-6px);box-shadow:0 20px 50px rgba(0,0,0,.1)}
.product-img{width:100%;aspect-ratio:4/3;display:flex;align-items:center;justify-content:center;font-size:64px;transition:transform .4s;position:relative;overflow:hidden;background:var(--green-pale)}
.product-img img{width:100%;height:100%;object-fit:cover;position:absolute;inset:0}
.product-img::after{content:'';position:absolute;inset:0;background:linear-gradient(135deg,rgba(255,255,255,.15),transparent);pointer-events:none}
.product-card:hover .product-img{transform:scale(1.04)}
.fav-btn{position:absolute;top:12px;right:12px;z-index:2;background:white;border:none;border-radius:50%;width:34px;height:34px;display:flex;align-items:center;justify-content:center;cursor:pointer;box-shadow:0 2px 8px rgba(0,0,0,.15);transition:transform .2s,background .2s;font-size:16px;color:var(--text-muted)}
.fav-btn:hover{transform:scale(1.15)}
.fav-btn.active{color:var(--rose);background:var(--rose-pale)}
.product-body{padding:20px}
.product-name{font-family:'Cormorant Garamond',serif;font-size:20px;color:var(--dark);margin-bottom:6px}
.product-desc{font-size:13px;color:var(--text-muted);line-height:1.6;margin-bottom:16px}
.product-footer{display:flex;align-items:center;justify-content:space-between;gap:8px}
.product-price{font-family:'Cormorant Garamond',serif;font-size:22px;font-weight:600;color:var(--green)}
.product-badge{font-size:10px;font-weight:500;letter-spacing:.1em;text-transform:uppercase;background:var(--rose-pale);color:var(--rose);padding:3px 9px;border-radius:100px}
.product-qty-row{display:flex;align-items:center;justify-content:space-between;gap:8px;margin-top:14px;padding-top:14px;border-top:1px solid var(--border)}
.qty-selector{display:flex;align-items:center;gap:6px;background:var(--green-pale);border-radius:100px;padding:4px 6px}
.qty-selector button{background:none;border:none;width:26px;height:26px;border-radius:50%;font-size:16px;cursor:pointer;display:flex;align-items:center;justify-content:center;color:var(--green);transition:background .2s;font-weight:600}
.qty-selector button:hover{background:var(--green);color:white}
.qty-selector input{width:32px;text-align:center;border:none;background:none;font-family:'DM Sans',sans-serif;font-size:15px;font-weight:600;color:var(--dark);outline:none;-moz-appearance:textfield}
.qty-selector input::-webkit-outer-spin-button,.qty-selector input::-webkit-inner-spin-button{-webkit-appearance:none}
.add-to-cart-btn{background:var(--green);color:white;border:none;border-radius:8px;padding:9px 18px;font-family:'DM Sans',sans-serif;font-size:13px;font-weight:500;cursor:pointer;transition:background .2s,transform .2s;display:flex;align-items:center;gap:6px;white-space:nowrap}
.add-to-cart-btn:hover{background:var(--green-light);transform:translateY(-1px)}
.login-prompt-card{background:var(--green-pale);border:1px solid var(--green);border-radius:10px;padding:14px 18px;font-size:14px;color:var(--green);display:flex;align-items:center;gap:10px;margin-top:14px}
.login-prompt-card a{color:var(--green);font-weight:600;cursor:pointer;text-decoration:underline}
footer{position:relative;z-index:1;background:var(--dark);color:rgba(255,255,255,.6);text-align:center;padding:40px;font-size:13px}
footer strong{color:rgba(255,255,255,.9)}
.modal-overlay{position:fixed;inset:0;background:rgba(26,23,18,.6);backdrop-filter:blur(6px);z-index:1000;display:flex;align-items:center;justify-content:center;padding:24px;opacity:0;pointer-events:none;transition:opacity .3s}
.modal-overlay.open{opacity:1;pointer-events:auto}
.modal{background:var(--cream);border-radius:20px;width:100%;max-width:480px;max-height:90vh;overflow-y:auto;padding:40px;position:relative;transform:translateY(30px) scale(.97);transition:transform .35s cubic-bezier(.34,1.56,.64,1);border:1px solid var(--border);box-shadow:0 40px 80px rgba(0,0,0,.25)}
.modal-overlay.open .modal{transform:translateY(0) scale(1)}
.modal-wide{max-width:680px}
.modal-close{position:absolute;top:20px;right:20px;background:var(--green-pale);border:none;border-radius:50%;width:36px;height:36px;font-size:18px;cursor:pointer;display:flex;align-items:center;justify-content:center;color:var(--green);transition:background .2s,transform .2s}
.modal-close:hover{background:var(--green);color:white;transform:rotate(90deg)}
.modal-title{font-family:'Cormorant Garamond',serif;font-size:32px;font-weight:300;color:var(--dark);margin-bottom:6px}
.modal-subtitle{font-size:14px;color:var(--text-muted);margin-bottom:28px}
.form-group{margin-bottom:18px}
.form-label{display:block;font-size:12px;font-weight:500;letter-spacing:.08em;text-transform:uppercase;color:var(--text-muted);margin-bottom:7px}
.form-input,.form-select,.form-textarea{width:100%;background:white;border:1.5px solid var(--border);border-radius:10px;padding:12px 16px;font-family:'DM Sans',sans-serif;font-size:15px;color:var(--text);outline:none;transition:border-color .2s,box-shadow .2s}
.form-input:focus,.form-select:focus,.form-textarea:focus{border-color:var(--green);box-shadow:0 0 0 3px rgba(61,107,79,.12)}
.form-textarea{resize:vertical;min-height:90px}
.form-row{display:grid;grid-template-columns:1fr 1fr;gap:16px}
.form-btn{width:100%;padding:14px;background:var(--green);color:white;border:none;border-radius:10px;font-family:'DM Sans',sans-serif;font-size:15px;font-weight:500;cursor:pointer;transition:background .2s,transform .2s;margin-top:6px}
.form-btn:hover{background:var(--green-light);transform:translateY(-1px)}
.form-error{background:#fdf0ee;border:1px solid var(--rose);color:var(--rose);border-radius:10px;padding:12px 16px;font-size:14px;margin-bottom:18px}
.form-switch{text-align:center;font-size:13px;color:var(--text-muted);margin-top:18px}
.form-switch a{color:var(--green);font-weight:500;cursor:pointer;text-decoration:underline}
.form-divider{text-align:center;font-size:12px;color:var(--text-muted);letter-spacing:.06em;margin:16px 0;position:relative}
.form-divider::before,.form-divider::after{content:'';position:absolute;top:50%;width:calc(50% - 28px);height:1px;background:var(--border)}
.form-divider::before{left:0}.form-divider::after{right:0}
.step-indicator{display:flex;margin-bottom:28px;border-radius:10px;overflow:hidden;border:1px solid var(--border)}
.step{flex:1;padding:10px;text-align:center;font-size:12px;font-weight:500;letter-spacing:.05em;text-transform:uppercase;color:var(--text-muted);background:white;border-right:1px solid var(--border)}
.step:last-child{border-right:none}
.step.active{background:var(--green);color:white}
.step.done{background:var(--green-pale);color:var(--green)}
.toast{position:fixed;bottom:30px;right:30px;background:var(--dark);color:white;padding:14px 22px;border-radius:12px;font-size:14px;font-weight:500;z-index:9998;transform:translateY(80px);opacity:0;transition:transform .4s cubic-bezier(.34,1.56,.64,1),opacity .3s;max-width:320px;display:flex;align-items:center;gap:10px;box-shadow:0 8px 24px rgba(0,0,0,.3)}
.toast.show{transform:translateY(0);opacity:1}
.toast.success{border-left:4px solid var(--green-light)}
.toast.error{border-left:4px solid var(--rose)}
.cart-item{display:flex;align-items:center;gap:16px;padding:16px 0;border-bottom:1px solid var(--border)}
.cart-item-icon{width:52px;height:52px;flex-shrink:0;border-radius:10px;overflow:hidden;background:var(--green-pale);display:flex;align-items:center;justify-content:center;font-size:28px}
.cart-item-icon img{width:100%;height:100%;object-fit:cover}
.cart-item-info{flex:1}
.cart-item-name{font-weight:500;color:var(--dark);margin-bottom:2px}
.cart-item-price{font-size:13px;color:var(--text-muted)}
.cart-qty{display:flex;align-items:center;gap:8px}
.qty-btn{background:var(--green-pale);border:none;width:28px;height:28px;border-radius:50%;font-size:16px;cursor:pointer;display:flex;align-items:center;justify-content:center;color:var(--green);transition:background .2s}
.qty-btn:hover{background:var(--green);color:white}
.qty-num{font-size:15px;font-weight:500;min-width:20px;text-align:center}
.cart-total{padding:20px 0 0;display:flex;justify-content:space-between;align-items:center}
.cart-total-label{font-size:14px;color:var(--text-muted);text-transform:uppercase;letter-spacing:.06em}
.cart-total-price{font-family:'Cormorant Garamond',serif;font-size:30px;font-weight:600;color:var(--green)}
.cart-empty{text-align:center;padding:40px 0;color:var(--text-muted);font-size:15px}
.cart-empty-icon{font-size:60px;display:block;margin-bottom:16px;opacity:.4}
.required-star{color:var(--rose)}
/* Account panel tabs */
.acc-tabs{display:flex;gap:0;margin-bottom:28px;border-radius:10px;overflow:hidden;border:1px solid var(--border)}
.acc-tab{flex:1;padding:11px;text-align:center;font-size:13px;font-weight:500;letter-spacing:.04em;background:white;border-right:1px solid var(--border);cursor:pointer;transition:background .2s,color .2s;color:var(--text-muted)}
.acc-tab:last-child{border-right:none}
.acc-tab.active{background:var(--green);color:white}
.acc-tab-content{display:none}
.acc-tab-content.active{display:block}
.order-item{background:white;border:1px solid var(--border);border-radius:12px;padding:16px 20px;margin-bottom:12px}
.order-item-top{display:flex;align-items:center;justify-content:space-between;margin-bottom:6px}
.order-nr{font-weight:600;font-size:14px;color:var(--dark)}
.order-status{font-size:11px;font-weight:600;letter-spacing:.06em;text-transform:uppercase;padding:3px 10px;border-radius:100px}
.status-w{background:#fff3cd;color:#856404}
.status-z{background:var(--green-pale);color:var(--green)}
.order-meta{font-size:13px;color:var(--text-muted)}
.order-products{font-size:14px;color:var(--text);margin-top:4px}
.fav-grid{display:grid;grid-template-columns:1fr 1fr;gap:16px}
.fav-card{background:white;border:1px solid var(--border);border-radius:12px;overflow:hidden;transition:transform .2s,box-shadow .2s}
.fav-card:hover{transform:translateY(-3px);box-shadow:0 8px 24px rgba(0,0,0,.08)}
.fav-img{width:100%;aspect-ratio:3/2;object-fit:cover;background:var(--green-pale);display:flex;align-items:center;justify-content:center;font-size:36px}
.fav-img img{width:100%;height:100%;object-fit:cover}
.fav-body{padding:12px 14px}
.fav-name{font-family:'Cormorant Garamond',serif;font-size:17px;color:var(--dark);margin-bottom:2px}
.fav-price{font-size:13px;color:var(--green);font-weight:600}
.empty-state{text-align:center;padding:30px 0;color:var(--text-muted);font-size:14px}
.empty-state i{font-size:40px;opacity:.3;display:block;margin-bottom:10px}
.acc-info{display:flex;align-items:center;gap:16px;margin-bottom:24px;padding-bottom:20px;border-bottom:1px solid var(--border)}
.acc-avatar{width:54px;height:54px;background:var(--green);border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:20px;color:white;font-weight:600;flex-shrink:0}
.acc-name{font-family:'Cormorant Garamond',serif;font-size:24px;font-weight:300;color:var(--dark)}
.acc-email{font-size:13px;color:var(--text-muted)}
@media(max-width:600px){nav{padding:0 20px}section{padding:70px 20px}.modal{padding:28px 20px}.form-row{grid-template-columns:1fr}.hero h1{font-size:48px}.fav-grid{grid-template-columns:1fr}}
</style>
</head>
<body>
<div class="petal-bg">
  <div class="petal"></div><div class="petal"></div><div class="petal"></div>
  <div class="petal"></div><div class="petal"></div><div class="petal"></div>
  <div class="petal"></div><div class="petal"></div>
</div>
<div class="toast" id="toast"><span id="toast-icon">✓</span><span id="toast-msg"></span></div>

<nav>
  <a href="index.php" class="nav-logo">❀ <span>Flora</span></a>
  <div class="nav-links">
    <a href="pielegnacja.php" target="_blank" class="nav-btn">Pielęgnacja</a>
  <button class="nav-btn" onclick="document.getElementById('produkty').scrollIntoView({behavior:'smooth'})">Oferta</button>
    <a href="kontakt.php" target="_blank" class="nav-btn">Kontakt</a>
    <?php if($zalogowany): ?>
      <button class="nav-btn" onclick="openModal('cart')" style="display:flex;align-items:center;gap:4px">
        <i class="fas fa-basket-shopping"></i> Koszyk <span class="cart-badge" id="cartBadge" style="display:none">0</span>
      </button>
      <button class="nav-btn" onclick="openModal('account')">
        <i class="fas fa-user"></i> <?=htmlspecialchars($uimie)?>
      </button>
      <a href="index.php?wyloguj=1" class="nav-btn danger">Wyloguj</a>
    <?php else: ?>
      <button class="nav-btn" onclick="openModal('logowanie')">
        <i class="fas fa-basket-shopping"></i> Koszyk
      </button>
      <button class="nav-btn" onclick="openModal('logowanie')">Zaloguj się</button>
      <button class="nav-btn primary" onclick="openModal('rejestracja')">Stwórz konto</button>
    <?php endif; ?>
  </div>
</nav>

<div class="hero">
  <div class="hero-content">
    <div class="hero-tag">❀ Kwiaciarnia na Podlasiu</div>
    <h1>Piękno zamknięte<br>w <em>każdym bukiecie</em></h1>
    <p>Flora to kwiaciarnia, która tworzy wyjątkowe kompozycje kwiatowe na każdą okazję — od bukietów ślubnych po proste, codzienne gesty miłości.</p>
    <div class="hero-cta">
      <button class="btn btn-primary" onclick="document.getElementById('produkty').scrollIntoView({behavior:'smooth'})">Zobacz ofertę</button>
      <?php if($zalogowany): ?>
        <button class="btn btn-outline" onclick="openModal('cart')">Zamów teraz</button>
      <?php else: ?>
        <button class="btn btn-outline" onclick="openModal('logowanie')">Zamów teraz</button>
      <?php endif; ?>
    </div>
  </div>
  <div class="scroll-hint">
    <svg width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M8 3v10M4 9l4 4 4-4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
    przewiń
  </div>
</div>

<div class="divider"></div>

<section>
  <span class="section-label">Dlaczego Flora?</span>
  <h2 class="section-title">Kwiaciarnia z <em>pasją</em></h2>
  <div class="info-grid">
    <div class="info-card"><span class="info-icon"><i class="fas fa-seedling"></i></span><div class="info-title">Świeże kwiaty</div><p class="info-text">Codzienne dostawy prosto od lokalnych hodowców. Zawsze świeże, zawsze piękne.</p></div>
    <div class="info-card"><span class="info-icon"><i class="fas fa-scissors"></i></span><div class="info-title">Indywidualne kompozycje</div><p class="info-text">Każdy bukiet tworzony ręcznie z dbałością o każdy szczegół.</p></div>
    <div class="info-card"><span class="info-icon"><i class="fas fa-truck"></i></span><div class="info-title">Dostawa pod drzwi</div><p class="info-text">Dowozimy kwiaty na terenie całego Podlasia. Zamów online, odbierz w domu.</p></div>
    <div class="info-card"><span class="info-icon"><i class="fas fa-envelope-open-text"></i></span><div class="info-title">Dedykacja gratis</div><p class="info-text">Do każdego zamówienia dołączamy elegancką karteczkę z Twoją wiadomością.</p></div>
  </div>
</section>

<div class="divider"></div>

<section id="produkty">
  <span class="section-label">Nasza oferta</span>
  <h2 class="section-title">Wybierz swój <em>bukiet</em></h2>
  <p class="section-subtitle">Każda kompozycja tworzona jest z najpiękniejszych, sezonowych kwiatów.</p>
  <?php if(empty($produkty)): ?>
    <p style="color:var(--text-muted);font-size:16px">Wkrótce pojawią się nowe produkty 🌸</p>
  <?php else: ?>
  <div class="product-grid">
    <?php foreach($produkty as $p): ?>
    <?php $jest_ulubiony=in_array((int)$p['id'],$ulubione_ids); ?>
    <div class="product-card">
      <?php if($zalogowany): ?>
      <button class="fav-btn <?=$jest_ulubiony?'active':''?>"
        data-pid="<?=$p['id']?>"
        onclick="toggleFav(this)"
        title="<?=$jest_ulubiony?'Usuń z ulubionych':'Dodaj do ulubionych'?>">
        <i class="fa<?=$jest_ulubiony?'s':'r'?> fa-heart"></i>
      </button>
      <?php endif; ?>
      <div class="product-img">
        <?php if(zdjecie_ok($p['zdjecie'])): ?>
          <img src="<?=htmlspecialchars($p['zdjecie'])?>" alt="<?=htmlspecialchars($p['nazwa'])?>">
        <?php else: ?>
          <?=htmlspecialchars($p['emoji']??'🌸')?>
        <?php endif; ?>
      </div>
      <div class="product-body">
        <div class="product-name"><?=htmlspecialchars($p['nazwa'])?></div>
        <div class="product-desc"><?=htmlspecialchars($p['opis']??'')?></div>
        <div class="product-footer">
          <span class="product-price"><?=number_format($p['cena'],2,',',' ')?> zł</span>
          <?php if($p['badge']): ?><span class="product-badge"><?=htmlspecialchars($p['badge'])?></span><?php endif; ?>
        </div>
        <?php if($zalogowany): ?>
        <div class="product-qty-row"
          data-id="<?=$p['id']?>"
          data-nazwa="<?=htmlspecialchars($p['nazwa'],ENT_QUOTES)?>"
          data-cena="<?=$p['cena']?>"
          data-emoji="<?=htmlspecialchars($p['emoji']??'🌸',ENT_QUOTES)?>"
          data-zdjecie="<?=htmlspecialchars($p['zdjecie']??'',ENT_QUOTES)?>">
          <div class="qty-selector">
            <button type="button" onclick="qtyChange(this,-1)">−</button>
            <input type="number" value="1" min="1" max="99" class="qty-input">
            <button type="button" onclick="qtyChange(this,1)">+</button>
          </div>
          <button class="add-to-cart-btn" onclick="addToCart(this.closest('.product-qty-row'))">
            <i class="fas fa-basket-shopping"></i> Dodaj
          </button>
        </div>
        <?php else: ?>
        <div class="login-prompt-card">
          <i class="fas fa-lock" style="flex-shrink:0"></i>
          <span><a onclick="openModal('logowanie')">Zaloguj się</a>, aby dodać do koszyka</span>
        </div>
        <?php endif; ?>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>
</section>

<div class="divider"></div>

<footer>
  <strong>❀ Flora Kwiaciarnia</strong> &nbsp;·&nbsp; Białystok, Podlasie &nbsp;·&nbsp; flora@kwiaciarnia.pl<br><br>
  <span style="opacity:.5">© 2026 Flora. Wszelkie prawa zastrzeżone.</span>
</footer>

<!-- MODAL: LOGOWANIE -->
<div class="modal-overlay" id="logowanieModal">
  <div class="modal">
    <button class="modal-close" onclick="closeModal('logowanie')">✕</button>
    <div class="modal-title">Witaj z powrotem</div>
    <div class="modal-subtitle">Zaloguj się, aby zamawiać i zapisywać ulubione.</div>
    <?php if($blad_log): ?><div class="form-error">⚠ <?=htmlspecialchars($blad_log)?></div><?php endif; ?>
    <form method="POST" action="index.php">
      <input type="hidden" name="akcja" value="logowanie">
      <div class="form-group">
        <label class="form-label">E-mail</label>
        <input class="form-input" type="email" name="email" placeholder="twoj@email.pl" value="<?=htmlspecialchars($_POST['email']??'')?>" required>
      </div>
      <div class="form-group">
        <label class="form-label">Hasło</label>
        <input class="form-input" type="password" name="haslo" placeholder="••••••••" required>
      </div>
      <button class="form-btn" type="submit">Zaloguj się →</button>
    </form>
    <div class="form-divider">lub</div>
    <div class="form-switch">Nie masz konta? <a onclick="switchModal('logowanie','rejestracja')">Zarejestruj się</a></div>
  </div>
</div>

<!-- MODAL: REJESTRACJA -->
<div class="modal-overlay" id="rejestracjaModal">
  <div class="modal">
    <button class="modal-close" onclick="closeModal('rejestracja')">✕</button>
    <div class="modal-title">Stwórz konto</div>
    <div class="modal-subtitle">Dołącz do Flory i zamawiaj wygodnie.</div>
    <?php if($blad_reg): ?><div class="form-error">⚠ <?=htmlspecialchars($blad_reg)?></div><?php endif; ?>
    <form method="POST" action="index.php">
      <input type="hidden" name="akcja" value="rejestracja">
      <div class="form-row">
        <div class="form-group">
          <label class="form-label">Imię</label>
          <input class="form-input" type="text" name="imie" placeholder="Anna" value="<?=htmlspecialchars($_POST['imie']??'')?>" required>
        </div>
        <div class="form-group">
          <label class="form-label">Nazwisko</label>
          <input class="form-input" type="text" name="nazwisko" placeholder="Kowalska" value="<?=htmlspecialchars($_POST['nazwisko']??'')?>" required>
        </div>
      </div>
      <div class="form-group">
        <label class="form-label">E-mail</label>
        <input class="form-input" type="email" name="email" placeholder="twoj@email.pl" value="<?=htmlspecialchars($_POST['email']??'')?>" required>
      </div>
      <div class="form-group">
        <label class="form-label">Hasło</label>
        <input class="form-input" type="password" name="haslo" placeholder="Min. 6 znaków" required>
      </div>
      <div class="form-group">
        <label class="form-label">Powtórz hasło</label>
        <input class="form-input" type="password" name="haslo2" placeholder="••••••••" required>
      </div>
      <button class="form-btn" type="submit">Stwórz konto →</button>
    </form>
    <div class="form-switch">Masz konto? <a onclick="switchModal('rejestracja','logowanie')">Zaloguj się</a></div>
  </div>
</div>

<!-- MODAL: KOSZYK -->
<div class="modal-overlay" id="cartModal">
  <div class="modal modal-wide">
    <button class="modal-close" onclick="closeModal('cart')">✕</button>
    <div class="modal-title"><i class="fas fa-basket-shopping"></i> Koszyk</div>
    <div id="cartItems"></div>
    <div id="cartFooter"></div>
  </div>
</div>

<!-- MODAL: ZAMÓWIENIE -->
<div class="modal-overlay" id="orderModal">
  <div class="modal modal-wide">
    <button class="modal-close" onclick="closeModal('order')">✕</button>
    <div class="modal-title">📦 Składam zamówienie</div>
    <div class="modal-subtitle">Uzupełnij dane dostawy.</div>
    <div class="step-indicator">
      <div class="step done">1. Koszyk</div>
      <div class="step active">2. Dane dostawy</div>
      <div class="step">3. Gotowe!</div>
    </div>
    <div id="orderFormContent"></div>
  </div>
</div>

<!-- MODAL: KONTO (tylko zalogowani) -->
<?php if($zalogowany): ?>
<div class="modal-overlay" id="accountModal">
  <div class="modal modal-wide">
    <button class="modal-close" onclick="closeModal('account')">✕</button>
    <div class="acc-info">
      <div class="acc-avatar"><?=strtoupper(mb_substr($uimie,0,1))?></div>
      <div>
        <div class="acc-name"><?=htmlspecialchars("$uimie $unazwisko")?></div>
        <div class="acc-email"><?=htmlspecialchars($uemail)?></div>
      </div>
    </div>
    <div class="acc-tabs">
      <div class="acc-tab active" onclick="switchTab('zamowienia')">📦 Zamówienia</div>
      <div class="acc-tab" onclick="switchTab('ulubione')">❤ Ulubione</div>
    </div>

    <!-- Zamówienia -->
    <div class="acc-tab-content active" id="tab-zamowienia">
      <?php if(empty($zamowienia)): ?>
        <div class="empty-state"><i class="fas fa-box-open"></i>Brak zamówień</div>
      <?php else: ?>
        <?php foreach($zamowienia as $z): ?>
        <div class="order-item">
          <div class="order-item-top">
            <span class="order-nr"><?=htmlspecialchars($z['nr'])?></span>
            <span class="order-status <?=$z['status']==='zrealizowane'?'status-z':'status-w'?>">
              <?=$z['status']==='zrealizowane'?'✓ Zrealizowane':'⏳ '?>
              <?=htmlspecialchars($z['status'])?>
            </span>
          </div>
          <div class="order-products"><?=htmlspecialchars($z['produkty'])?></div>
          <div class="order-meta">
            Dostawa: <?=htmlspecialchars($z['data_dostawy'])?> ·
            Złożone: <?=date('d.m.Y',strtotime($z['data_zlozenia']))?> ·
            <strong style="color:var(--green)"><?=number_format($z['suma'],2,',',' ')?> zł</strong>
          </div>
        </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>

    <!-- Ulubione -->
    <div class="acc-tab-content" id="tab-ulubione">
      <?php if(empty($ulubione_produkty)): ?>
        <div class="empty-state"><i class="far fa-heart"></i>Brak ulubionych produktów</div>
      <?php else: ?>
        <div class="fav-grid">
          <?php foreach($ulubione_produkty as $p): ?>
          <div class="fav-card">
            <div class="fav-img">
              <?php if(zdjecie_ok($p['zdjecie'])): ?>
                <img src="<?=htmlspecialchars($p['zdjecie'])?>" alt="<?=htmlspecialchars($p['nazwa'])?>">
              <?php else: ?>
                <?=htmlspecialchars($p['emoji']??'🌸')?>
              <?php endif; ?>
            </div>
            <div class="fav-body">
              <div class="fav-name"><?=htmlspecialchars($p['nazwa'])?></div>
              <div class="fav-price"><?=number_format($p['cena'],2,',',' ')?> zł</div>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>

    <a href="index.php?wyloguj=1" style="display:block;width:100%;padding:13px;text-align:center;color:var(--rose);border:1.5px solid var(--rose);border-radius:10px;font-size:14px;font-weight:500;text-decoration:none;margin-top:24px;transition:background .2s" onmouseover="this.style.background='var(--rose-pale)'" onmouseout="this.style.background='transparent'">
      Wyloguj się
    </a>
  </div>
</div>
<?php endif; ?>

<script>
const ZALOGOWANY=<?=$zalogowany?'true':'false'?>;
const USER_IMIE=<?=json_encode($uimie)?>;
const USER_NAZWISKO=<?=json_encode($unazwisko)?>;
const USER_EMAIL=<?=json_encode($uemail)?>;

let cart=JSON.parse(localStorage.getItem('floraCart')||'[]');
const saveCart=()=>localStorage.setItem('floraCart',JSON.stringify(cart));

function toast(msg,type='success'){
  const t=document.getElementById('toast');
  t.className='toast '+type;
  document.getElementById('toast-icon').textContent=type==='success'?'✓':'✕';
  document.getElementById('toast-msg').textContent=msg;
  t.classList.add('show');setTimeout(()=>t.classList.remove('show'),3200);
}
function openModal(name){
  if(name==='cart')renderCart();
  if(name==='order')renderOrderForm();
  const el=document.getElementById(name+'Modal');
  if(el)el.classList.add('open');
}
function closeModal(name){const el=document.getElementById(name+'Modal');if(el)el.classList.remove('open');}
function switchModal(from,to){closeModal(from);setTimeout(()=>openModal(to),200);}
document.querySelectorAll('.modal-overlay').forEach(o=>{
  o.addEventListener('click',e=>{if(e.target===o)o.classList.remove('open');});
});

// Account tabs
function switchTab(name){
  document.querySelectorAll('.acc-tab').forEach((t,i)=>{
    t.classList.toggle('active',['zamowienia','ulubione'][i]===name);
  });
  document.querySelectorAll('.acc-tab-content').forEach(c=>c.classList.remove('active'));
  document.getElementById('tab-'+name)?.classList.add('active');
}

// Favourites
async function toggleFav(btn){
  if(!ZALOGOWANY){openModal('logowanie');return;}
  const pid=parseInt(btn.dataset.pid);
  const body=new FormData();
  body.append('akcja','ulubione_toggle');body.append('pid',pid);
  const res=await(await fetch(window.location.pathname,{method:'POST',body})).json();
  if(res.ok){
    const active=res.stan==='dodano';
    btn.classList.toggle('active',active);
    btn.innerHTML=`<i class="fa${active?'s':'r'} fa-heart"></i>`;
    btn.title=active?'Usuń z ulubionych':'Dodaj do ulubionych';
    toast(active?'Dodano do ulubionych ❤':'Usunięto z ulubionych');
  }
}

// Cart
function qtyChange(btn,delta){
  const input=btn.parentElement.querySelector('.qty-input');
  let val=parseInt(input.value)||1;
  val=Math.max(1,Math.min(99,val+delta));
  input.value=val;
}
function addToCart(row){
  if(!ZALOGOWANY){openModal('logowanie');return;}
  const id=parseInt(row.dataset.id);
  const nazwa=row.dataset.nazwa;
  const cena=parseFloat(row.dataset.cena);
  const emoji=row.dataset.emoji;
  const zdjecie=row.dataset.zdjecie||'';
  const qtyInput=row.querySelector('.qty-input');
  const qty=Math.max(1,parseInt(qtyInput?.value)||1);
  const item=cart.find(c=>c.id===id);
  if(item)item.qty+=qty;else cart.push({id,nazwa,cena,emoji,zdjecie,qty});
  if(qtyInput)qtyInput.value=1;
  saveCart();updateCartBadge();
  toast(qty>1?qty+'× '+nazwa+' dodano do koszyka 🌸':nazwa+' dodano do koszyka 🌸');
}
function removeFromCart(id){cart=cart.filter(c=>c.id!==id);saveCart();updateCartBadge();renderCart();}
function changeQty(id,delta){
  const item=cart.find(c=>c.id===id);if(!item)return;
  item.qty+=delta;
  if(item.qty<=0){removeFromCart(id);return;}
  saveCart();updateCartBadge();renderCart();
}
const cartTotal=()=>cart.reduce((a,c)=>a+c.cena*c.qty,0);
function updateCartBadge(){
  const badge=document.getElementById('cartBadge');if(!badge)return;
  const n=cart.reduce((a,c)=>a+c.qty,0);
  badge.textContent=n;badge.style.display=n>0?'flex':'none';
}
function cartThumb(c){
  return c.zdjecie?`<img src="${c.zdjecie}" alt="">` :`<span>${c.emoji}</span>`;
}
function renderCart(){
  const el=document.getElementById('cartItems');const ft=document.getElementById('cartFooter');
  if(!el)return;
  if(cart.length===0){
    el.innerHTML='<div class="cart-empty"><span class="cart-empty-icon">🛒</span>Twój koszyk jest pusty</div>';
    ft.innerHTML='';return;
  }
  el.innerHTML=cart.map(c=>`
    <div class="cart-item">
      <div class="cart-item-icon">${cartThumb(c)}</div>
      <div class="cart-item-info">
        <div class="cart-item-name">${c.nazwa}</div>
        <div class="cart-item-price">${c.cena.toFixed(2).replace('.',',')} zł / szt.</div>
      </div>
      <div class="cart-qty">
        <button class="qty-btn" onclick="changeQty(${c.id},-1)">−</button>
        <span class="qty-num">${c.qty}</span>
        <button class="qty-btn" onclick="changeQty(${c.id},1)">+</button>
      </div>
      <button class="qty-btn" style="background:var(--rose-pale);color:var(--rose)" onclick="removeFromCart(${c.id})">✕</button>
    </div>
  `).join('');
  ft.innerHTML=`
    <div class="cart-total">
      <span class="cart-total-label">Razem</span>
      <span class="cart-total-price">${cartTotal().toFixed(2).replace('.',',')} zł</span>
    </div>
    <button class="form-btn" style="margin-top:20px" onclick="closeModal('cart');openModal('order')">
      Przejdź do zamówienia →
    </button>`;
}
function renderOrderForm(){
  const el=document.getElementById('orderFormContent');if(!el)return;
  const today=new Date().toISOString().split('T')[0];
  el.innerHTML=`
    <div class="form-row">
      <div class="form-group"><label class="form-label">Imię <span class="required-star">*</span></label>
        <input class="form-input" id="ordImie" placeholder="Anna" value="${USER_IMIE}"></div>
      <div class="form-group"><label class="form-label">Nazwisko</label>
        <input class="form-input" id="ordNazwisko" placeholder="Kowalska" value="${USER_NAZWISKO}"></div>
    </div>
    <div class="form-row">
      <div class="form-group"><label class="form-label">E-mail <span class="required-star">*</span></label>
        <input class="form-input" id="ordEmail" type="email" placeholder="twoj@email.pl" value="${USER_EMAIL}"></div>
      <div class="form-group"><label class="form-label">Telefon</label>
        <input class="form-input" id="ordTelefon" type="tel" placeholder="+48 600 000 000"></div>
    </div>
    <div class="form-group"><label class="form-label">Adres dostawy <span class="required-star">*</span></label>
      <input class="form-input" id="ordAdres" placeholder="ul. Przykładowa 1, Białystok"></div>
    <div class="form-row">
      <div class="form-group"><label class="form-label">Data dostawy <span class="required-star">*</span></label>
        <input class="form-input" id="ordData" type="date" min="${today}"></div>
      <div class="form-group"><label class="form-label">Godzina</label>
        <select class="form-select" id="ordGodzina">
          <option>8:00-10:00</option><option>10:00-12:00</option>
          <option>12:00-14:00</option><option>14:00-16:00</option><option>16:00-18:00</option>
        </select></div>
    </div>
    <div class="form-group"><label class="form-label">Dedykacja (opcjonalnie)</label>
      <textarea class="form-textarea" id="ordDedykacja" placeholder="Napisz coś pięknego..."></textarea></div>
    <div style="background:white;border:1px solid var(--border);border-radius:12px;padding:16px;margin-bottom:20px">
      <div style="font-size:12px;font-weight:600;letter-spacing:.08em;text-transform:uppercase;color:var(--text-muted);margin-bottom:10px">Podsumowanie</div>
      ${cart.map(c=>`<div style="display:flex;justify-content:space-between;font-size:14px;padding:4px 0">
        <span>${c.emoji} ${c.nazwa} ×${c.qty}</span>
        <span style="font-weight:500">${(c.cena*c.qty).toFixed(2).replace('.',',')} zł</span>
      </div>`).join('')}
      <div style="border-top:1px solid var(--border);margin-top:10px;padding-top:10px;display:flex;justify-content:space-between;font-weight:600;font-size:16px">
        <span>Razem</span><span style="color:var(--green)">${cartTotal().toFixed(2).replace('.',',')} zł</span>
      </div>
    </div>
    <button class="form-btn" onclick="zlozZamowienie()">✓ Złóż zamówienie</button>
    <p style="text-align:center;font-size:12px;color:var(--text-muted);margin-top:12px">
      Po złożeniu zamówienia skontaktujemy się z Tobą telefonicznie lub mailowo.
    </p>`;
}
async function zlozZamowienie(){
  const imie=document.getElementById('ordImie')?.value.trim();
  const email=document.getElementById('ordEmail')?.value.trim();
  const adres=document.getElementById('ordAdres')?.value.trim();
  const data=document.getElementById('ordData')?.value;
  if(!imie||!email||!adres||!data){toast('Uzupełnij pola oznaczone *','error');return;}
  if(cart.length===0){toast('Koszyk jest pusty','error');return;}
  const body=new FormData();
  body.append('akcja','zamowienie');
  body.append('imie',imie);
  body.append('nazwisko',document.getElementById('ordNazwisko')?.value.trim());
  body.append('email',email);
  body.append('telefon',document.getElementById('ordTelefon')?.value.trim());
  body.append('adres',adres);body.append('data',data);
  body.append('godzina',document.getElementById('ordGodzina')?.value);
  body.append('dedykacja',document.getElementById('ordDedykacja')?.value);
  body.append('produkty',JSON.stringify(cart));body.append('suma',cartTotal());
  const res=await(await fetch(window.location.pathname,{method:'POST',body})).json();
  if(res.ok){
    cart=[];saveCart();updateCartBadge();closeModal('order');
    const godz=document.getElementById('ordGodzina')?.value;
    const m=document.createElement('div');
    m.innerHTML=`<div class="modal-overlay open" id="confirmModal" onclick="this.remove()">
      <div class="modal" style="text-align:center" onclick="event.stopPropagation()">
        <button class="modal-close" onclick="document.getElementById('confirmModal').remove()">✕</button>
        <div style="font-size:64px;margin-bottom:16px">❀</div>
        <div class="modal-title">Zamówienie złożone!</div>
        <p style="color:var(--text-muted);margin:12px 0 16px;line-height:1.7">
          Dziękujemy, <strong>${imie}</strong>!<br>Numer: <strong>${res.nr}</strong>
        </p>
        <div style="background:var(--green-pale);border-radius:12px;padding:16px;margin-bottom:16px;font-size:14px;color:var(--green)">
          Dostawa: <strong>${data}</strong> w godz. ${godz}
        </div>
        <p style="font-size:13px;color:var(--text-muted);margin-bottom:24px">
          Potwierdzenie wyślemy na <strong>${email}</strong>.
        </p>
        <button class="form-btn" onclick="document.getElementById('confirmModal').remove()">Super, dziękuję!</button>
      </div></div>`;
    document.body.appendChild(m.firstElementChild);
  }else{toast(res.blad||'Błąd przy składaniu zamówienia','error');}
}

updateCartBadge();
<?php if($komunikat): ?>setTimeout(()=>toast(<?=json_encode($komunikat)?>),600);<?php endif;?>
<?php if($otworz_modal): ?>document.addEventListener('DOMContentLoaded',()=>openModal(<?=json_encode($otworz_modal)?>));<?php endif;?>
</script>
</body>
</html>
