<?php
session_start();
@header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
@header('Pragma: no-cache');
@header('Expires: 0');
require_once __DIR__ . '/config/database.php';
$serverSessionUser = null;
if (!empty($_SESSION['user_email'])) {
    try {
        $db = getDB();
        $uStmt = $db->prepare("SELECT id, name, email, phone, balance, vip, status FROM users WHERE LOWER(email) = ? LIMIT 1");
        $uStmt->execute([strtolower(trim($_SESSION['user_email']))]);
        $serverSessionUser = $uStmt->fetch(PDO::FETCH_ASSOC);
    } catch(Exception $e) {}
}
?><!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover"><title>Stake Prime</title>
<link rel="manifest" href="manifest.json">
<meta name="theme-color" content="#2e47ff">
<meta name="mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
<meta name="apple-mobile-web-app-title" content="Stake Prime">
<link rel="icon" type="image/svg+xml" href="assets/img/prime_stake_icon.svg">
<link rel="icon" type="image/png" sizes="192x192" href="assets/img/icon-192.png">
<link rel="icon" type="image/png" sizes="64x64" href="assets/img/favicon.png">
<link rel="apple-touch-icon" href="assets/img/apple-touch-icon.png">
<style>:root{color-scheme:light;box-sizing:border-box;padding-top:env(safe-area-inset-top,0px);padding-bottom:env(safe-area-inset-bottom,0px)}html{scroll-padding-top:env(safe-area-inset-top,0px)}body{margin:0;padding:0;font:12px -apple-system,BlinkMacSystemFont,sans-serif;background:#eef1fa;color:#0d1128}img{max-width:100%}[hidden]:not([hidden=until-found i]){display:none!important}</style>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Sora:wght@600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap">
<link rel="stylesheet" href="styles.css?v=5.1">
<script>
(function(){
  try {
    ['bs_cache_js', 'bs_cache_css', 'bs_cache_ver', 'bs_ptr'].forEach(function(k){ localStorage.removeItem(k); });
  } catch(e) {}
  if ('serviceWorker' in navigator) {
    navigator.serviceWorker.getRegistrations().then(function(regs){
      for(var i=0; i<regs.length; i++) regs[i].update();
    }).catch(function(){});
  }
  if ('caches' in window) {
    caches.keys().then(function(keys){
      keys.forEach(function(k){ if (k !== 'rovixo-bet-v3') caches.delete(k); });
    }).catch(function(){});
  }
  document.documentElement.classList.add('no-intro');
  window.__bs = { visit: 1, cached: false, showIntro: false, intro: 0, skel: 0, V: '2.2' };
})();
</script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/js/all.min.js" defer crossorigin="anonymous"></script>
<style>
/* Intro: bright green full-screen splash with a spinner. Plays only on a full page reload, then fades out over the home page. */
body.intro{overflow:hidden}
.no-intro .intro-ov{display:none!important}
.intro-ov{position:fixed;inset:0;z-index:1000;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:18px;padding:24px;background:radial-gradient(circle at 50% 28%,#3e58ff 0%,#2e47ff 45%,#281ce8 100%);color:#fff;transition:opacity .7s ease,transform .7s ease,visibility 0s .7s}
.intro-ov.out{opacity:0;transform:scale(1.05);visibility:hidden}
.intro-ov .field{position:absolute;inset:0;overflow:hidden;pointer-events:none}
.intro-ov .field span{position:absolute;color:rgba(255,230,0,.22);line-height:1;animation:drift var(--d,9s) ease-in-out infinite;animation-delay:var(--l,0s)}
.intro-ov .mark{position:relative;width:88px;height:88px;border-radius:26px;background:#ffe600;display:grid;place-items:center;font-size:42px;color:#0d1128;box-shadow:0 14px 40px rgba(13,17,40,.35);animation:pop .7s cubic-bezier(.2,1.2,.3,1) both}
.intro-ov .brand{font:800 24px/1 var(--display);letter-spacing:.07em;display:flex;position:relative}
.intro-ov .brand span{display:inline-block;opacity:0;transform:translateY(12px);animation:letter .5s cubic-bezier(.2,.9,.3,1) forwards;animation-delay:calc(.4s + var(--i)*45ms)}
.intro-ov .tag{margin:-6px 0 0;font-size:12.5px;color:rgba(255,255,255,.9);position:relative;opacity:0;animation:pagein .6s ease 1s forwards}
.spin{position:relative;width:46px;height:46px;margin-top:10px;border-radius:50%;border:4px solid rgba(255,255,255,.3);border-top-color:#fff;animation:spin .85s linear infinite}
.intro-ov .msg{position:relative;font-size:12px;font-weight:600;color:rgba(255,255,255,.92);min-height:18px}
.intro-ov .skip{position:absolute;bottom:calc(24px + env(safe-area-inset-bottom,0px));font-size:12px;color:#fff;text-decoration:underline;padding:8px;opacity:.85}
@keyframes spin{to{transform:rotate(360deg)}}
@keyframes letter{to{opacity:1;transform:none}}
@keyframes drift{0%,100%{transform:translateY(0) rotate(0)}50%{transform:translateY(-22px) rotate(14deg)}}
</style>
<style>
/* Bet slip details popup (opens when a bet or leg in My Bets is clicked).
   Uses the site's own theme variables so it follows the rest of the site; brand green matches the intro splash and buttons. */
.bet,.bet .leg{cursor:pointer}
#slipModal{position:fixed;inset:0;z-index:300;display:none;align-items:center;justify-content:center;padding:16px;background:rgba(5,14,9,.66);-webkit-backdrop-filter:blur(3px);backdrop-filter:blur(3px)}
#slipModal.on{display:flex}
#slipModalBox.slip-box{width:100%;max-width:440px;max-height:calc(100dvh - 32px);display:flex;flex-direction:column;overflow:hidden;color:var(--ink,inherit);border-radius:18px;box-shadow:0 24px 60px rgba(0,0,0,.45)}
#slipModalBox .md-h{flex:none;display:flex;align-items:center;gap:8px}
#slipModalBox .md-h .lg{flex:1;min-width:0;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
#slipModalBox .slip-scroll{flex:1 1 auto;min-height:0;overflow:auto;-webkit-overflow-scrolling:touch;padding:14px;display:flex;flex-direction:column;gap:10px}
.slip-detail-hero{flex:none;text-align:center;padding:20px 14px;color:#fff;background:linear-gradient(135deg,#281ce8,#2e47ff)}
.slip-detail-hero h3{margin:8px 0 2px;font:800 16px/1.2 var(--display,inherit);letter-spacing:.06em}
.slip-detail-hero p{margin:0 0 8px;font-size:12px;opacity:.85}
.slip-detail-hero .hero-cup{width:54px;height:54px;border-radius:50%;display:grid;place-items:center;margin:0 auto;font-size:24px;background:rgba(255,255,255,.14);border:1px solid rgba(255,255,255,.3);color:#ffe600}
.slip-detail-hero .payout-num{font:800 28px/1.1 var(--display,inherit);color:#ffe600}
.slip-detail-hero.won{background:radial-gradient(circle at 50% 20%,#4258ff 0%,#2e47ff 45%,#281ce8 100%);box-shadow:inset 0 -1px 0 rgba(255,255,255,.2)}
.slip-detail-hero.won .payout-num{color:#ffe600;text-shadow:0 2px 10px rgba(13,17,40,.35)}
.slip-detail-hero.won .hero-cup{background:#ffe600;color:#0d1128;border-color:#ffe600;box-shadow:0 8px 22px rgba(13,17,40,.3)}
.st-badge{display:inline-flex;align-items:center;gap:4px;padding:3px 9px;border-radius:999px;font-size:11px;font-weight:800;white-space:nowrap}
.st-badge.win{background:rgba(10,182,70,.18);color:#0ab646}
.st-badge.lose{background:rgba(235,87,87,.18);color:#eb5757}
.st-badge.pending{background:rgba(242,153,74,.18);color:#f2994a}
.slip-leg-card{border:1px solid var(--line,rgba(127,127,127,.25));border-radius:12px;padding:10px 12px;background:var(--odd,rgba(127,127,127,.08))}
.slip-leg-card.leg-win{border-color:rgba(10,182,70,.55);background:rgba(10,182,70,.09)}
.slip-leg-card.leg-lose{border-color:rgba(235,87,87,.5);background:rgba(235,87,87,.08)}
.slip-leg-header{display:flex;justify-content:space-between;align-items:center;gap:8px;font-size:11px;color:var(--muted,inherit);font-weight:700}
.slip-leg-pick{display:flex;justify-content:space-between;gap:8px;margin-top:6px;font-weight:800;font-size:13.5px;color:var(--ink,inherit)}
.slip-leg-match{margin-top:4px;font-size:11.5px;color:var(--muted,inherit)}
.slip-meta-grid{display:grid;grid-template-columns:1fr 1fr;gap:8px}
.slip-meta-item{background:var(--odd,rgba(127,127,127,.08));border:1px solid var(--line,rgba(127,127,127,.2));border-radius:10px;padding:9px 11px;display:flex;flex-direction:column;gap:2px}
.slip-meta-item span{font-size:10.5px;color:var(--muted,inherit);font-weight:700;text-transform:uppercase;letter-spacing:.04em}
.slip-meta-item b{font-size:14px;color:var(--ink,inherit)}
.btn-show-off{position:relative;overflow:hidden;width:100%;min-height:0;border:0;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:10px;padding:11px 16px;border-radius:999px;font-family:inherit;font-weight:800;font-size:12.5px;line-height:1;letter-spacing:.1em;text-transform:uppercase;color:#2a1c00;background:linear-gradient(135deg,#ffe27a,#ffc928 55%,#f2a900);box-shadow:0 8px 22px rgba(245,170,0,.38),inset 0 1px 0 rgba(255,255,255,.55)}
.btn-show-off::after{content:'';position:absolute;top:0;bottom:0;left:-60%;width:40%;background:linear-gradient(100deg,transparent,rgba(255,255,255,.65),transparent);transform:skewX(-18deg);animation:btnshine 2.8s ease-in-out infinite}
@keyframes btnshine{0%,55%{left:-60%}100%{left:140%}}
.btn-show-off .tr-cup{display:grid;place-items:center;width:26px;height:26px;border-radius:50%;font-size:13px;color:#fde047;background:#0a5a2b;filter:none;animation:cupwiggle 1.8s ease-in-out infinite}
@keyframes cupwiggle{0%,100%{transform:rotate(0)}25%{transform:rotate(-12deg)}75%{transform:rotate(12deg)}}
/* Show Off Win: victory screen (rays, confetti, shine sweep, big cup) */
#showOffModal{position:fixed;inset:0;z-index:400;display:none;align-items:center;justify-content:center;padding:calc(10px + env(safe-area-inset-top,0px)) 16px calc(12px + env(safe-area-inset-bottom,0px));overflow:hidden;background:radial-gradient(ellipse at 50% 38%,rgba(16,48,28,.97) 0%,rgba(7,21,16,.98) 55%,rgba(3,8,6,.99) 100%);-webkit-backdrop-filter:blur(10px);backdrop-filter:blur(10px)}
#showOffModal.on{display:flex}
.so-box{width:100%;max-width:360px;display:flex;flex-direction:column;align-items:center;text-align:center;color:#fff}
.so-box>*{position:relative;z-index:1}
.so-confetti{position:fixed!important;inset:0;z-index:0!important;overflow:hidden;pointer-events:none}
.so-confetti i{position:absolute;top:-24px;border-radius:1px;background:var(--c);opacity:0;animation:soconf var(--t) linear var(--d) infinite}
@keyframes soconf{0%{opacity:0;transform:translateY(0) rotate(var(--r))}8%{opacity:1}100%{opacity:.85;transform:translateY(112vh) translateX(34px) rotate(calc(var(--r) + 540deg))}}
.so-stage{width:100%;flex:none;display:flex;justify-content:center;align-items:flex-end}
.so-rays{position:absolute;left:50%;top:46%;width:min(150vw,780px);aspect-ratio:1;border-radius:50%;background:repeating-conic-gradient(from 0deg,rgba(255,214,90,.24) 0 6deg,transparent 6deg 20deg);-webkit-mask:radial-gradient(circle,#000 6%,transparent 62%);mask:radial-gradient(circle,#000 6%,transparent 62%);animation:sospin 34s linear infinite}
@keyframes sospin{from{transform:translate(-50%,-50%) rotate(0)}to{transform:translate(-50%,-50%) rotate(360deg)}}
.so-glow{position:absolute;left:50%;top:50%;width:125%;aspect-ratio:1;border-radius:50%;background:radial-gradient(circle,rgba(255,200,50,.4),rgba(255,180,20,.13) 40%,transparent 68%);animation:soglow 2.8s ease-in-out infinite}
@keyframes soglow{0%,100%{opacity:.75;transform:translate(-50%,-50%) scale(1)}50%{opacity:1;transform:translate(-50%,-50%) scale(1.08)}}
.so-tw{position:relative;display:block;line-height:0;animation:sotrop .9s cubic-bezier(.2,1.3,.3,1) both,sofloat 3.4s ease-in-out .9s infinite}
@keyframes sotrop{0%{opacity:0;transform:scale(.25) translateY(70px) rotate(-8deg)}100%{opacity:1;transform:none}}
@keyframes sofloat{0%,100%{transform:translateY(0)}50%{transform:translateY(-8px)}}
.so-trophy{display:block;height:clamp(180px,calc(100dvh - 300px),440px);width:auto;max-width:90vw;object-fit:contain;filter:drop-shadow(0 18px 26px rgba(0,0,0,.6)) drop-shadow(0 0 26px rgba(255,196,40,.35))}
.so-shine{position:absolute;inset:0;-webkit-mask:url(golden-trophy.png) center/contain no-repeat;mask:url(golden-trophy.png) center/contain no-repeat;background:linear-gradient(110deg,transparent 38%,rgba(255,255,255,.9) 50%,transparent 62%) 150% 0/250% 100% no-repeat;animation:soshine 3.2s ease-in-out 1.2s infinite}
@keyframes soshine{0%{background-position:150% 0}55%,100%{background-position:-60% 0}}
.so-floor{position:absolute;bottom:-6px;left:50%;width:62%;height:16px;transform:translateX(-50%);background:radial-gradient(ellipse,rgba(255,200,60,.6),transparent 70%);filter:blur(4px)}
.so-spark{position:absolute;width:11px;height:11px;background:#fff6bf;clip-path:polygon(50% 0,62% 38%,100% 50%,62% 62%,50% 100%,38% 62%,0 50%,38% 38%);animation:sotw 1.9s ease-in-out infinite}
.so-spark.s1{left:12%;top:20%}.so-spark.s2{right:10%;top:34%;width:15px;height:15px;animation-delay:.6s}.so-spark.s3{left:20%;bottom:24%;width:8px;height:8px;animation-delay:1.1s}.so-spark.s4{right:22%;bottom:30%;width:9px;height:9px;animation-delay:1.5s}
@keyframes sotw{0%,100%{opacity:0;transform:scale(.3)}50%{opacity:1;transform:scale(1.15)}}
.so-ribbon{display:inline-flex;align-items:center;gap:6px;margin-top:-14px;padding:6px 24px;font-family:inherit;font-weight:800;font-size:10.5px;line-height:1;letter-spacing:.16em;color:#2a1c00;background:linear-gradient(180deg,#ffe27a,#f2a900);clip-path:polygon(0 0,100% 0,calc(100% - 9px) 50%,100% 100%,0 100%,9px 50%);animation:sorise .5s ease .35s both}
.so-box h3{margin:9px 0 0;font:800 14px/1.1 var(--display,inherit);letter-spacing:.14em;animation:sorise .5s ease .45s both}
.so-amt{margin-top:2px;font:800 32px/1.15 var(--display,inherit);background:linear-gradient(180deg,#f0fff5,#5bf08c 55%,#0ab646);-webkit-background-clip:text;background-clip:text;color:transparent;-webkit-text-fill-color:transparent;filter:drop-shadow(0 0 14px rgba(47,224,122,.35));animation:sorise .5s ease .55s both}
@keyframes sorise{0%{opacity:0;transform:translateY(12px)}100%{opacity:1;transform:none}}
.so-line{margin:4px 0 0;display:flex;flex-wrap:wrap;justify-content:center;align-items:baseline;gap:6px;font-size:10.5px;animation:sorise .5s ease .62s both}
.so-line.first{margin-top:10px}
.so-line span{color:#8fa79a;font-weight:700;letter-spacing:.06em;font-size:9.5px}
.so-line b{font-weight:800;color:#fff}
.so-line b.gold{color:#ffd23f}
.so-foot{margin-top:8px;font-size:9px;font-weight:800;letter-spacing:.12em;color:rgba(255,210,63,.85);animation:sorise .5s ease .68s both}
.so-foot i{margin-right:5px}
.so-acts{display:flex;gap:8px;width:100%;max-width:300px;margin-top:12px;animation:sorise .5s ease .75s both}
.so-acts button{border:0;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:7px;padding:11px 14px;border-radius:999px;font-family:inherit;font-weight:800;font-size:12px;line-height:1}
.so-share{flex:1;color:#1f1500;background:linear-gradient(135deg,#ffe27a,#ffc928 55%,#f2a900);box-shadow:0 8px 22px rgba(255,190,20,.35)}
.so-close{flex:0 0 auto;color:#fff;background:rgba(255,255,255,.08);border:1px solid rgba(255,255,255,.2)!important}
.so-share:active,.so-close:active{transform:scale(.97)}
@media (max-height:520px){#showOffModal{overflow:hidden auto;align-items:flex-start}.so-box{margin:auto}.so-rays{display:none}}
@media (prefers-reduced-motion:reduce){.so-rays,.so-glow,.so-tw,.so-shine,.so-spark{animation:none}.so-confetti{display:none}}
/* Pull to refresh */
html,body{overscroll-behavior-y:none;overscroll-behavior:none}
#ptr{position:fixed;top:calc(env(safe-area-inset-top,0px) + 56px);left:50%;z-index:250;width:40px;height:40px;border-radius:50%;display:grid;place-items:center;background:#fff;box-shadow:0 6px 18px rgba(0,0,0,.3);transform:translate(-50%,-44px);opacity:0;pointer-events:none}
#ptr.rel{transition:transform .25s ease,opacity .25s ease}
.ptr-spin{display:block;width:20px;height:20px;border-radius:50%;border:3px solid rgba(10,182,70,.25);border-top-color:#0ab646}
#ptr.spin .ptr-spin{animation:spin .8s linear infinite}
/* Mobile: cover the whole screen */
@media (max-width:720px){
  #slipModal{padding:0;align-items:stretch;background:transparent;-webkit-backdrop-filter:none;backdrop-filter:none}
  #slipModalBox.slip-box{max-width:none;width:100%;height:100vh;height:100dvh;max-height:none;border-radius:0;box-shadow:none}
  #slipModalBox .md-h{padding-top:calc(12px + env(safe-area-inset-top,0px))}
  #slipModalBox .slip-scroll{padding-bottom:calc(18px + env(safe-area-inset-bottom,0px))}
}
</style>
<script>(function(){function a(){var c=document.body.classList;c.add('has-bnav','loading');if(window.__bs.showIntro)c.add('intro')}if(document.body)a();else document.addEventListener('DOMContentLoaded',a)})();</script>
<header class="hdr" id="hdr"></header>

<div class="wrap shell">
  <nav class="side" id="side" aria-label="Sports and links">
    <div class="only-mobile" id="acct"></div>
    <div class="panel skel">
      <h4>Top Sports</h4>
      <div id="sideSports"></div>
      <h4>Quick Links</h4>
      <a class="lnk" href="#live"><i class="fa-solid fa-fire-flame-curved"></i>Live Now</a>
      <button class="lnk" data-scroll="mkts"><i class="fa-solid fa-chart-line"></i>Popular Markets</button>
      <button class="lnk" data-scroll="board"><i class="fa-solid fa-crown"></i>Leaderboard</button>
      <a class="lnk" href="#my-bets"><i class="fa-solid fa-ticket"></i>My Bets</a>
      <h4>More Sports</h4>
      <div id="sideMore"></div>
    </div>
    <div class="secure"><i class="fa-solid fa-user-shield"></i><span><b>Safe &amp; Secure</b>Your data is protected with the latest security.</span></div>
  </nav>

  <main class="main" id="main">
    <section class="hero skel" id="hero" data-views="home" aria-roledescription="carousel" aria-label="Promotions">
      <div class="beam"></div>
      <div class="hero-grid-bg" aria-hidden="true"></div>

      <div class="slide on">
        <div class="slide-copy">
          <h2>100% up to <em>GHS 2,500</em></h2>
          <p>Register on Stake Prime and get your first deposit matched in free bets instantly.</p>
          <div class="slide-actions">
            <button class="cta" data-bonus>Claim Bonus <i class="fa-solid fa-arrow-right"></i></button>
            <span class="hero-meta"><i class="fa-solid fa-bolt"></i> Instant Credit</span>
          </div>
        </div>
        <div class="slide-visual" aria-hidden="true">
          <div class="hv-card">
            <span class="hv-lbl">FIRST DEPOSIT</span>
            <strong class="hv-val">100%</strong>
            <span class="hv-sub">Up to GHS 2,500</span>
          </div>
        </div>
      </div>

      <div class="slide">
        <div class="slide-copy">
          <h2>Up to <em>150%</em> extra on multipliers</h2>
          <p>Combine 5 or more selections on one ticket and supercharge your potential payout.</p>
          <div class="slide-actions">
            <a class="cta" href="#live">Build Multiplier <i class="fa-solid fa-arrow-right"></i></a>
            <span class="hero-meta"><i class="fa-solid fa-layer-group"></i> 5+ Legs</span>
          </div>
        </div>
        <div class="slide-visual" aria-hidden="true">
          <div class="hv-card">
            <span class="hv-lbl">COMBO BOOST</span>
            <strong class="hv-val">+150%</strong>
            <span class="hv-sub">Extra Winnings</span>
          </div>
        </div>
      </div>

      <div class="slide">
        <div class="slide-copy">
          <h2>Bigger odds. <em>Bigger wins.</em></h2>
          <p>Track live match momentum and lock in dynamic odds while the action unfolds.</p>
          <div class="slide-actions">
            <a class="cta" href="#live">Go Live <i class="fa-solid fa-arrow-right"></i></a>
            <span class="hero-meta"><i class="fa-solid fa-satellite-dish"></i> Live Cashout</span>
          </div>
        </div>
        <div class="slide-visual" aria-hidden="true">
          <div class="hv-card">
            <span class="hv-lbl">LIVE MARKETS</span>
            <strong class="hv-val">24/7</strong>
            <span class="hv-sub">Real-Time Odds</span>
          </div>
        </div>
      </div>

      <div class="hero-nav">
        <div class="dots" id="dots"></div>
        <div class="hero-arrows">
          <button type="button" id="heroPrev" aria-label="Previous promotion"><i class="fa-solid fa-chevron-left"></i></button>
          <button type="button" id="heroNext" aria-label="Next promotion"><i class="fa-solid fa-chevron-right"></i></button>
        </div>
      </div>
    </section>

    <section class="pop-bets-wrap rise" id="popularBetsWrap" data-views="home live" aria-label="Popular bets">
      <div class="pop-bets-head">
        <h2><i class="fa-solid fa-crown" style="color:#ffe600"></i> Popular bets</h2>
        <span class="pop-badge">Hot Odds</span>
      </div>
      <div class="pop-bets-track" id="popularBetsTrack"></div>
      <div class="pop-progress"><div class="pop-progress-fill" id="popProgressFill"></div></div>
    </section>

    <div class="tabs" id="tabs" data-views="home live" role="tablist" aria-label="Sports"></div>

    <section class="panel" id="live" data-views="home live">
      <div class="ph">
        <h2><i class="fa-solid fa-fire-flame-curved"></i>Live Now</h2><span class="pill">Live</span><span class="cnt" id="liveCnt"></span>
        <a class="more" href="#live" data-views="home">See All <i class="fa-solid fa-arrow-right"></i></a>
      </div>
      <div class="tools">
        <div class="search2 only-mobile"><i class="fa-solid fa-magnifying-glass"></i><input id="q2" type="search" placeholder="Search" aria-label="Search matches"></div>
        <div style="flex:1" class="only-wide-desk"></div>
        <button class="sortbtn" id="sortBtn" aria-haspopup="true" aria-expanded="false" aria-controls="smenu"><i class="fa-solid fa-sliders"></i><span class="lb2" id="sortLbl">Featured</span><i class="fa-solid fa-chevron-down ch"></i></button>
        <div class="smenu" id="smenu" role="menu" aria-label="Sort matches"></div>
      </div>
      <div class="list" id="matches"></div>
    </section>

    <section class="panel" id="upcomingPanel" data-views="home live">
      <div class="ph">
        <h2><i class="fa-solid fa-calendar-check"></i>Upcoming Matches</h2><span class="cnt" id="upcomingCnt"></span>
      </div>
      <div class="list" id="upcomingMatches"></div>
      <div id="upcomingLoadMoreWrap" class="load-more-wrap" style="display:none;">
        <button type="button" class="load-more-btn" id="btnUpcomingLoadMore">
          <i class="fa-solid fa-angles-down"></i>
          <span>Load More Upcoming Matches</span>
          <span class="load-more-badge" id="upcomingRemainingBadge">0</span>
        </button>
      </div>
    </section>

    <section class="panel" id="finishedPanel" data-views="home live" style="display:none !important;" hidden>
      <div class="ph">
        <h2><i class="fa-solid fa-flag-checkered"></i>Results / Finished</h2><span class="pill pill-finished">FT</span><span class="cnt" id="finishedCnt"></span>
      </div>
      <div class="list" id="finishedMatches"></div>
    </section>

    <section class="panel skel" id="mkts" data-views="home live">
      <div class="ph"><h2 class="sm"><i class="fa-solid fa-chart-line"></i>Popular Markets</h2></div>
      <div class="mk" id="mk"></div>
      <p class="note" id="mkNote"></p>
    </section>

    <section data-views="home live" id="board">
      <div class="board skel">
        <i class="fa-solid fa-medal tr"></i>
        <div><h3>Monthly Leaderboard</h3><p>Top 100 players win big!</p></div>
        <button class="go" id="lbBtn">View Rankings <i class="fa-solid fa-arrow-right"></i></button>
        <i class="fa-solid fa-crown crown"></i>
      </div>
      <div class="lb" id="lb">
        <ol>
          <li><span class="r">1</span><b>Kwame M.</b><span class="p num">GHS 48,200</span></li>
          <li><span class="r">2</span><b>Efua A.</b><span class="p num">GHS 41,750</span></li>
          <li><span class="r">3</span><b>Yaw B.</b><span class="p num">GHS 37,900</span></li>
          <li><span class="r">4</span><b>Naana O.</b><span class="p num">GHS 33,120</span></li>
          <li><span class="r">5</span><b>Desmond</b><span class="p num">GHS 29,480</span></li>
        </ol>
      </div>
    </section>

    <section class="panel" data-views="my-bets" id="betsView">
      <div class="ph"><h2><i class="fa-solid fa-ticket"></i>My Bets</h2><span class="cnt" id="betCnt"></span></div>
      <div class="list" id="betList"></div>
    </section>

    <section class="panel" data-views="casino">
      <div class="ph"><h2><i class="fa-solid fa-gamepad"></i>Casino &amp; Virtuals</h2></div>
      <div class="games">
        <div class="game rise" style="--i:0"><i class="fa-solid fa-dice"></i><b>Roulette</b><span>Coming soon</span></div>
        <div class="game rise" style="--i:1"><i class="fa-solid fa-diamond"></i><b>Slots</b><span>Coming soon</span></div>
        <div class="game rise" style="--i:2"><i class="fa-solid fa-clover"></i><b>Blackjack</b><span>Coming soon</span></div>
        <div class="game rise" style="--i:3"><i class="fa-solid fa-horse"></i><b>Virtual Racing</b><span>Coming soon</span></div>
        <div class="game rise" style="--i:4"><i class="fa-solid fa-futbol"></i><b>Virtual Football</b><span>Coming soon</span></div>
        <div class="game rise" style="--i:5"><i class="fa-solid fa-rocket"></i><b>Crash</b><span>Coming soon</span></div>
      </div>
    </section>

    <section class="feat skel" data-views="home" aria-label="Why Stake Prime">
      <div><span class="ic"><i class="fa-solid fa-gauge-high"></i></span><p style="margin:0"><b>Fast</b><span class="s">Withdrawals</span></p></div>
      <div><span class="ic"><i class="fa-solid fa-satellite-dish"></i></span><p style="margin:0"><b>Live</b><span class="s">Betting</span></p></div>
      <div><span class="ic"><i class="fa-solid fa-gem"></i></span><p style="margin:0"><b>Best</b><span class="s">Odds</span></p></div>
      <div><span class="ic"><i class="fa-solid fa-headphones-simple"></i></span><p style="margin:0"><b>24/7</b><span class="s">Support</span></p></div>
    </section>

    <footer class="foot">
      <span><b>18+</b>Gamble responsibly. Never bet more than you can afford to lose.</span>
      <span>Demo site: balances and bets are simulated and no real money is used.</span>
    </footer>
  </main>

  <aside class="right">
    <section class="slip-panel" id="slip" aria-label="Bet slip" aria-hidden="true">
      <span class="grab"></span>
      <div class="slip-h">
        <h2><i class="fa-solid fa-ticket"></i>Bet Slip</h2><span class="count num" id="slipCount">0</span>
        <button class="close" id="slipClose" aria-label="Collapse bet slip"><i class="fa-solid fa-chevron-down"></i></button>
      </div>
      <div class="seg" id="seg">
        <button data-mode="single" class="on">Single</button><button data-mode="combo">Multiplier</button><button data-mode="system">System</button>
      </div>
      <div class="legs" id="legs"></div>
      <div class="bk" id="bk">
        <button type="button" class="bk-t" id="bkToggle" aria-expanded="false" aria-controls="bkBox"><i class="fa-solid fa-hashtag"></i>Add booking code<i class="fa-solid fa-chevron-down bk-c"></i></button>
        <div class="bk-box" id="bkBox" hidden>
          <div class="bk-row"><input id="bkIn" type="text" maxlength="64" autocomplete="off" autocapitalize="characters" spellcheck="false" placeholder="Enter 6-char code or link" aria-label="Booking code"><button type="button" id="bkLoad">Load</button></div>
          <p class="bk-m" id="bkMsg" role="status"></p>
        </div>
      </div>
      <div id="slipBody"></div>
      <div class="bkgen" id="bkGen" hidden>
        <button type="button" class="bk-share" id="bkShare"><i class="fa-solid fa-share-nodes"></i>Get booking code</button>
        <div class="bk-out" id="bkOut" hidden>
          <span class="bk-l">Your 6-Character Booking Code</span>
          <b class="bk-code num" id="bkCode"></b>
          <div class="bk-link-box">
            <input type="text" id="bkLink" readonly placeholder="Share link will appear here" aria-label="Shareable link">
          </div>
          <div class="bk-acts">
            <button type="button" id="bkCopy"><i class="fa-solid fa-copy"></i>Copy Code</button>
            <button type="button" id="bkCopyLink"><i class="fa-solid fa-link"></i>Copy Link</button>
            <button type="button" id="bkSend"><i class="fa-solid fa-paper-plane"></i>Share</button>
          </div>
        </div>
      </div>
    </section>

    <section class="panel feed only-wide skel" aria-label="Live bets">
      <div class="ph" style="margin-bottom:4px"><h2 class="sm"><i class="fa-solid fa-circle-check"></i>Live Bets</h2></div>
      <div id="feed"></div>
    </section>
    <div class="board only-wide skel"><i class="fa-solid fa-trophy tr"></i><div><h3>Monthly Leaderboard</h3><p>Top 100 players win big!</p></div><i class="fa-solid fa-crown crown"></i></div>
  </aside>
</div>

<div class="ticker" id="ticker"></div>

<button class="selbar" id="selbar" aria-label="Open bet slip">
  <span class="n num" id="selN">0</span>
  <span class="t"><span id="selLbl">selections</span><small>Tap to review your slip</small></span>
  <span class="o num" id="selOdds"></span>
  <i class="fa-solid fa-chevron-up up"></i>
</button>
<div class="scrim slipscrim" id="scrim"></div>

<nav class="bnav" aria-label="Primary">
  <a href="#home" data-nav="home"><svg class="svg-inline--fa" aria-hidden="true" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M2 8L11.7317 3.13416C11.9006 3.04971 12.0994 3.0497 12.2683 3.13416L22 8" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/><path d="M20 11V19C20 20.1046 19.1046 21 18 21H6C4.89543 21 4 20.1046 4 19V11" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>Home</a>
  <a href="#live" data-nav="live"><i class="fa-solid fa-satellite-dish"></i>Live<span class="badge" id="liveBadge">12</span></a>
  <a href="#my-bets" data-nav="my-bets"><i class="fa-solid fa-ticket"></i>My Bets</a>
  <a href="#casino" data-nav="casino"><i class="fa-solid fa-gamepad"></i>Casino</a>
  <button id="menuBtn" aria-label="Open menu"><i class="fa-solid fa-sliders"></i>Menu</button>
</nav>
<div class="scrim" id="menuScrim" style="z-index:85"></div>
<div class="modal" id="md" role="dialog" aria-modal="true" aria-labelledby="mdTitle"><div class="mdbox" id="mdBox"></div></div>
<div class="modal" id="slipModal" role="dialog" aria-modal="true" aria-labelledby="slipModalTitle"><div class="mdbox slip-box" id="slipModalBox"></div></div>
<div class="modal" id="showOffModal" role="dialog" aria-modal="true" aria-labelledby="soTitle"><div class="so-box" id="showOffBox"></div></div>

<script src="app.js?v=3.2"></script>
<script>
(function(){
const {Store,ic,money,esc}=App;
const $=s=>document.querySelector(s),$$=s=>[...document.querySelectorAll(s)];

const serverUser = <?php echo json_encode($serverSessionUser); ?>;
if (serverUser && serverUser.email) {
  try {
    const uMap = Store.get('users', {});
    uMap[serverUser.email] = {
      name: serverUser.name,
      email: serverUser.email,
      phone: serverUser.phone,
      balance: parseFloat(serverUser.balance),
      vip: !!serverUser.vip
    };
    Store.set('users', uMap);
    Store.set('session', serverUser.email);
  } catch(e) {}
}

/* data */
let TEAM={Arsenal:['ARS','#d4202a','#fff'],Chelsea:['CHE','#1f4fb5','#fff'],'Real Madrid':['RMA','#ece8df','#1c2a5a'],Barcelona:['BAR','#a50044','#ffd23f'],'AC Milan':['ACM','#c8102e','#111'],'Inter Milan':['INT','#0b3d91','#fff'],'Bayern Munich':['BAY','#dc052d','#fff'],Dortmund:['BVB','#fdd900','#111'],Lakers:['LAL','#552583','#fdb927'],Warriors:['GSW','#1d428a','#ffc72c'],Celtics:['BOS','#007a33','#fff'],Bucks:['MIL','#00471b','#eee1c6']};

function getTeamLogoUrl(name) {
  const t = TEAM[name];
  if (!t) return null;
  if (Array.isArray(t) && t[4]) return t[4];
  if (typeof t === 'object' && t.logo_url) return t.logo_url;
  return null;
}

function crest(name) {
  return '';
}

function getSportRealDuration(sport) {
  switch (sport) {
    case 'basketball': return 48;   // NBA: 4 x 12 min
    case 'ice-hockey': return 60;   // 3 x 20 min
    case 'rugby': return 80;        // 2 x 40 min
    case 'football': return 90;     // 2 x 45 min
    case 'formula-1': return 90;    // Standard GP
    case 'volleyball': return 105;  // 3-5 sets match
    case 'tennis': return 120;      // Best of 3 sets
    case 'esports': return 120;     // Best of 3 series
    case 'baseball': return 160;    // 9 innings standard game
    case 'cricket': return 180;     // T20 match ~3 hours
    default: return 90;
  }
}

function emblem(name, sport, directLogo) {
  const logo = directLogo || getTeamLogoUrl(name);
  if (logo) {
    return `<img src="${esc(logo)}" alt="${esc(name)}" class="team-emblem-detail" loading="lazy" style="width:52px;height:52px;max-width:52px;max-height:52px;object-fit:contain;border-radius:8px;display:block;flex-shrink:0;">`;
  }
  // Team emblems only enabled for football; removed for all other sports
  if (sport && sport !== 'football') return '';
  const t = TEAM[name] || [(name || '???').replace(/[^a-zA-Z0-9]/g, '').slice(0, 3).toUpperCase(), '#0ab646', '#ffffff'];
  const short = (t[0] || '???').toUpperCase(), c1 = t[1] || '#0ab646', c2 = t[2] || '#ffffff';
  const pathShape = `<path d="M32 3 57 11v19c0 15-10.5 25-25 31C17.5 55 7 45 7 30V11z" fill="${c1}" stroke="rgba(255,255,255,.85)" stroke-width="2.5" stroke-linejoin="round"/>
       <path d="M32 8 52 14.5V30c0 12-8 20.5-20 26" fill="none" stroke="rgba(0,0,0,.15)" stroke-width="2"/>`;
  const fontSize = short.length > 2 ? 15 : 18;
  return `<svg class="emb" viewBox="0 0 64 64" role="img" aria-label="${esc(name)} emblem">
    ${pathShape}
    <text x="32" y="32" text-anchor="middle" dominant-baseline="central" font-family="Sora, system-ui, sans-serif" font-weight="800" font-size="${fontSize}" fill="${c2}">${esc(short)}</text>
  </svg>`;
}
TEAM.Rangers=['NYR','#0038a8','#fff'];TEAM.Bruins=['BOS','#fdb927','#111'];TEAM.Brazil=['BRA','#009c3b','#ffdf00'];TEAM.Poland=['POL','#ffffff','#dc143c'];

let MATCHES=[];

let serverTimeOffset = 0;

function calcInPlayOdds(base1, baseX, base2, hScore, aScore, clock, duration = 90) {
  let p1 = 1 / Math.max(1.05, base1), pX = 1 / Math.max(1.05, baseX), p2 = 1 / Math.max(1.05, base2);
  const sum = p1 + pX + p2;
  p1 /= sum; pX /= sum; p2 /= sum;

  const diff = (parseInt(hScore, 10) || 0) - (parseInt(aScore, 10) || 0);
  const dur = Math.max(20, parseInt(duration, 10) || 90);
  const ft = Math.min(0.98, Math.max(0.02, clock / dur));
  const rt = Math.max(0.04, 1 - ft);

  let newP1, newPX, newP2;

  if (diff > 0) {
    const effDiff = Math.min(2, diff);
    const leadFactor = Math.pow(rt, effDiff * 0.38);
    newP1 = Math.min(0.88, 1 - (1 - p1) * leadFactor);
    newP2 = Math.max(0.075, p2 * Math.pow(rt, effDiff * 0.45));
    newPX = Math.max(0.08, 1 - newP1 - newP2);
  } else if (diff < 0) {
    const absDiff = Math.min(2, -diff);
    const leadFactor = Math.pow(rt, absDiff * 0.38);
    newP2 = Math.min(0.88, 1 - (1 - p2) * leadFactor);
    newP1 = Math.max(0.075, p1 * Math.pow(rt, absDiff * 0.45));
    newPX = Math.max(0.08, 1 - newP1 - newP2);
  } else {
    newPX = Math.min(0.78, pX + (0.75 - pX) * Math.pow(ft, 1.2));
    const rem = 1 - newPX;
    const ratio = (p1 + p2) > 0 ? (p1 / (p1 + p2)) : 0.5;
    newP1 = Math.max(0.09, rem * ratio);
    newP2 = Math.max(0.09, rem * (1 - ratio));
  }

  const pTot = newP1 + newPX + newP2;
  newP1 /= pTot; newPX /= pTot; newP2 /= pTot;

  const maxTrailingOdds = Math.abs(diff) >= 2 ? 13.50 : 10.50;
  const rawO1 = parseFloat((1 / (newP1 * 1.04)).toFixed(2));
  const rawOX = parseFloat((1 / (newPX * 1.04)).toFixed(2));
  const rawO2 = parseFloat((1 / (newP2 * 1.04)).toFixed(2));

  const o1 = Math.min(diff < 0 ? maxTrailingOdds : 8.50, Math.max(1.05, rawO1));
  const oX = Math.min(8.50, Math.max(1.05, rawOX));
  const o2 = Math.min(diff > 0 ? maxTrailingOdds : 8.50, Math.max(1.05, rawO2));

  const locked = (clock >= (dur - 2)) || (clock >= (dur - 5) && Math.abs(diff) >= 2);

  return { o1, oX, o2, locked };
}

function isMatchLocked(m, timing) {
  if (m.odds_locked || m.is_odds_locked || (m.odds && m.odds.locked) || m.status === 'finished') return true;
  if (!timing) timing = getMatchTiming(m);
  if (!timing.isLive) return false;
  const dur = Math.max(20, parseInt(m.duration_minutes, 10) || getSportRealDuration(m.sport));
  const diff = Math.abs((parseInt(m.hs, 10) || 0) - (parseInt(m.as, 10) || 0));
  return (timing.clock >= (dur - 2)) || (timing.clock >= (dur - 5) && diff >= 2);
}


function getMatchTiming(m) {
  let ko = m.kickoff_ts;
  if (!ko && m.kickoff_at) {
    const s = String(m.kickoff_at).trim().replace(' ', 'T');
    ko = new Date(s.endsWith('Z') ? s : s + 'Z').getTime();
  }
  if (!ko || isNaN(ko)) ko = Date.now();

  // Scheduled match real-time duration per sport
  const duration = Math.max(20, parseInt(m.duration_minutes, 10) || getSportRealDuration(m.sport));

  // Real-time on user local device synchronized with global real time
  const now = Date.now() - serverTimeOffset;

  // Subtract start time from global real time to get elapsed time
  const diffMs = now - ko;
  const diffMins = Math.floor(diffMs / 60000);

  // If match has status = 'live', it is definitely live
  const isLive = m.status === 'live' || (m.status !== 'finished' && m.status !== 'cancelled' && diffMs >= 0 && diffMins < duration);
  const isFinished = m.status === 'finished' || (!isLive && diffMins >= duration);
  const isUpcoming = !isLive && !isFinished;

  // Format Ghana Time (GMT / UTC+0)
  const d = new Date(ko);
  const ghanaTimeStr = d.toLocaleTimeString('en-GB', { timeZone: 'Africa/Accra', hour: '2-digit', minute: '2-digit', hour12: false });
  const koDateStr = d.toLocaleDateString('en-GB', { timeZone: 'Africa/Accra', year: 'numeric', month: '2-digit', day: '2-digit' });
  const nowDateStr = new Date(now).toLocaleDateString('en-GB', { timeZone: 'Africa/Accra', year: 'numeric', month: '2-digit', day: '2-digit' });
  const isToday = (koDateStr === nowDateStr);
  const ghanaDayMonth = d.toLocaleDateString('en-GB', { timeZone: 'Africa/Accra', day: '2-digit', month: 'short' });
  const dateDisplay = isToday ? 'Today' : ghanaDayMonth;
  const timeDisplay = ghanaTimeStr;
  const ghanaFullDisplay = (isToday ? 'Today ' : ghanaDayMonth + ' ') + ghanaTimeStr + ' GMT';

  let clock = 0;
  let clockDisplay = '';

  if (isUpcoming) {
    const absDiffMs = Math.abs(diffMs);
    const absMins = Math.floor(absDiffMs / 60000);
    const absHours = Math.floor(absMins / 60);
    const remMins = absMins % 60;

    if (absMins < 60) {
      clockDisplay = `Starts in ${Math.max(1, absMins)}m`;
    } else if (absHours < 24) {
      clockDisplay = `Starts in ${absHours}h ${remMins}m`;
    } else {
      const days = Math.floor(absHours / 24);
      clockDisplay = `Starts in ${days}d ${absHours % 24}h`;
    }
  } else if (isLive) {
    // Live match: clock starts at kickoff or uses server clock / API elapsed
    const isApiMatch = (m.api_fixture_id && String(m.api_fixture_id).length > 0) || m.source === 'api';
    if (isApiMatch) {
      clock = (m.api_elapsed != null && m.api_elapsed > 0) 
        ? parseInt(m.api_elapsed, 10) 
        : ((m.clock != null && m.clock > 0) ? parseInt(m.clock, 10) : 1);
      if (m.match_status === 'HT' || m.per === 'HT') {
        clockDisplay = 'HT';
      } else if (m.match_status === 'FT' || m.per === 'FT') {
        clockDisplay = 'FT';
      } else {
        clockDisplay = `${clock}'`;
      }
    } else {
      clock = (m.clock_minutes != null && m.clock_minutes > 0) ? parseInt(m.clock_minutes, 10) : ((m.clock != null && m.clock > 0) ? parseInt(m.clock, 10) : Math.max(1, Math.min(duration, diffMins)));
      if (m.match_status === 'HT') {
        clockDisplay = 'HT';
      } else if (m.match_status === 'FT') {
        clockDisplay = 'FT';
      } else if (m.sport === 'football') {
        if (diffMins === 45) {
          clockDisplay = "45'+";
        } else if (diffMins > 45 && diffMins <= 60) {
          clockDisplay = "HT";
        } else if (diffMins >= duration) {
          const extra = diffMins - duration;
          clockDisplay = `${duration}'+${extra > 0 ? extra : ''}`;
        } else {
          clockDisplay = `${clock}'`;
        }
      } else if (m.sport === 'basketball') {
        const qtr = Math.min(4, Math.ceil(clock / 12));
        clockDisplay = `Q${qtr} ${clock}'`;
      } else if (m.sport === 'tennis') {
        clockDisplay = m.per || `Set 2`;
      } else {
        clockDisplay = `${clock}'`;
      }
    }
  } else {
    clock = duration;
    clockDisplay = 'FT';
  }

  return {
    isUpcoming,
    isLive,
    isFinished,
    clock,
    clockDisplay,
    diffMins,
    duration,
    ko,
    dateDisplay,
    timeDisplay,
    ghanaTime: ghanaTimeStr + ' GMT',
    ghanaFullDisplay
  };
}

function updateSportCounts(counts){
  if (!counts) return;
  SPORTS.forEach(s=>{
    if(s[0]==='all') s[3]=counts['all']||MATCHES.length;
    else if(counts[s[0]]!==undefined) s[3]=counts[s[0]];
  });
  MORE.forEach(s=>{
    if(counts[s[0]]!==undefined) s[3]=counts[s[0]];
  });
  // Update sidebar count pills in-place without rebuilding the buttons
  SPORTS.filter(s=>s[0]!=='all').forEach(s=>{
    const btn=document.querySelector('#sideSports .lnk[data-sport="'+s[0]+'"]');
    if(btn){
      let cEl=btn.querySelector('.c');
      if(!cEl && s[3]!=null){
        cEl=document.createElement('span');cEl.className='c';btn.appendChild(cEl);
      }
      if(cEl) cEl.textContent=s[3];
    }
  });
  MORE.forEach(s=>{
    const btn=document.querySelector('#sideMore .lnk[data-sport="'+s[0]+'"]');
    if(btn){
      let cEl=btn.querySelector('.c');
      if(!cEl && s[3]!=null){
        cEl=document.createElement('span');cEl.className='c';btn.appendChild(cEl);
      }
      if(cEl) cEl.textContent=s[3]||0;
    }
  });
}

function syncMatchesData(incomingMatches, sportCounts){
  if (!Array.isArray(incomingMatches) || !incomingMatches.length) return;
  S.loading = false;
  document.body.classList.remove('loading');

  const liveBox = $('#matches');
  // Initial load: populate MATCHES and render the match list once
  if (MATCHES.length === 0 || (liveBox && liveBox.querySelector('.sk-card'))) {
    MATCHES.length = 0;
    incomingMatches.forEach(m => MATCHES.push(m));
    if (sportCounts) updateSportCounts(sportCounts);
    renderMatches();
    return;
  }

  if (sportCounts) updateSportCounts(sportCounts);

  // Check if match structure, statuses, or count changed (requiring re-render of list)
  let needFullRerender = (MATCHES.length !== incomingMatches.length);
  if (!needFullRerender) {
    for (let i = 0; i < incomingMatches.length; i++) {
      const nm = incomingMatches[i];
      const om = MATCHES.find(x => String(x.id) === String(nm.id));
      if (!om || om.status !== nm.status) {
        needFullRerender = true;
        break;
      }
    }
  }

  MATCHES.length = 0;
  incomingMatches.forEach(m => MATCHES.push(m));

  if (needFullRerender) {
    renderMatches();
  } else {
    // Dynamic In-place DOM update of scores, clocks, and odds on pulse
    MATCHES.forEach(m => {
      const timing = getMatchTiming(m);
      const scEls = document.querySelectorAll(`[data-sc="${m.id}"]`);
      scEls.forEach(scEl => {
        const newScoreStr = `${m.hs} - ${m.as}`;
        if (scEl.textContent !== newScoreStr) {
          scEl.textContent = newScoreStr;
          scEl.classList.add('score-pop');
          setTimeout(() => scEl.classList.remove('score-pop'), 1200);
        }
      });

      const clkEls = document.querySelectorAll(`[data-clk="${m.id}"]`);
      clkEls.forEach(clkEl => {
        clkEl.textContent = timing.clockDisplay;
      });

      const card = document.querySelector(`[data-card="${m.id}"]`);
      if (card) {
        const curOdds = cells(m);
        curOdds.forEach(c => {
          const k = m.id + ':' + c.mk + ':' + c.p;
          const oddBtn = card.querySelector(`[data-k="${k}"] .num`);
          if (oddBtn && oddBtn.textContent !== c.v.toFixed(2)) {
            oddBtn.textContent = c.v.toFixed(2);
          }
        });
      }
    });

    if (mdId) {
      const activeM = MATCHES.find(x => String(x.id) === String(mdId));
      if (activeM) {
        const modalScore = document.querySelector(`#mdBox [data-sc="${activeM.id}"]`);
        if (modalScore) modalScore.textContent = `${activeM.hs} - ${activeM.as}`;
        const modalClock = document.querySelector(`#mdBox [data-clk="${activeM.id}"]`);
        if (modalClock) modalClock.textContent = getMatchTiming(activeM).clockDisplay;
      }
    }
  }
}

async function loadDbMatches(pulse=false){
  try {
    const res=await fetch(pulse?'api/matches.php?action=live_pulse':'api/matches.php?action=list');
    const data=await res.json();
    if(data.ok&&Array.isArray(data.matches)&&data.matches.length){
      if(data.server_ts) serverTimeOffset = Date.now() - data.server_ts;
      if(data.teams)Object.assign(TEAM,data.teams);
      syncMatchesData(data.matches, data.sport_counts);
      renderTicker();

      if(data.user_balance !== null && data.user_balance !== undefined){
        const u = App.user();
        if(u && Math.abs(u.balance - parseFloat(data.user_balance)) > 0.001){
          u.balance = parseFloat(data.user_balance);
          App.save(u);
          const b=$('#bal'),pfB=$('#pfBal'),sideB=$('#sideBal');
          if(b)b.textContent=money(u.balance);
          if(pfB)pfB.textContent=money(u.balance);
          if(sideB)sideB.textContent=money(u.balance);
          document.querySelectorAll('[data-user-balance]').forEach(el=>el.textContent=money(u.balance));
          renderBets();
        }
      }
    }
  }catch(e){}
}
const SPORTS=[
  ['football','Football','futbol',5],
  ['all','All','border-all',11],
  ['basketball','Basketball','basketball',2],
  ['tennis','Tennis','table-tennis-paddle-ball',2],
  ['ice-hockey','Ice Hockey','hockey-puck',1],
  ['volleyball','Volleyball','volleyball',1]
];
const MORE=[
  ['baseball','Baseball','baseball',0],
  ['rugby','Rugby','football',0],
  ['cricket','Cricket','baseball-bat-ball',0],
  ['esports','eSports','gamepad',0],
  ['formula-1','Formula 1','flag-checkered',0]
];
const MARKETS=[['1x2','Match Result','1X2','crosshairs'],['ou','Over/Under','Total Goals','chart-area'],['btts','Both Teams to Score','Yes / No','arrows-left-right'],['ah','Handicap','Asian Handicap','sliders']];
const SORTS=[['default','Featured','star'],['time','Match time (latest)','clock'],['odds-low','Home odds: low to high','arrow-down-1-9'],['odds-high','Home odds: high to low','arrow-down-9-1'],['goals','Most goals or points','futbol'],['league','League: A to Z','arrow-down-a-z'],['fav','Favourites first','star']];
const FEED=[['KM','Kofi Mensah','won','GHS 120.00','Arsenal vs Chelsea','2m ago'],['AS','Ama Serwaa','placed','GHS 50.00','Lakers vs Warriors','4m ago'],['KB','Kwame Baah','won','GHS 250.00','AC Milan vs Inter','7m ago'],['NY','Nana Yaw','placed','GHS 100.00','Bayern vs Dortmund','12m ago']];

/* state */
const S={sport:'football',mkt:'1x2',q:'',sort:Store.get('sort','default'),mode:'single',stake:100,err:'',view:'home',
  fav:new Set(Store.get('fav',[])),sel:Store.get('sel',[]),anim:true,loading:true,upcomingLimit:10};
if(!SORTS.some(s=>s[0]===S.sort))S.sort='default';
const sportName=id=>(SPORTS.find(s=>s[0]===id)||MORE.find(s=>s[0]===id)||[0,id])[1];
const isWide=()=>matchMedia('(min-width:1180px)').matches;

function cells(m){return marketCells(m,(m.sport!=='football'||S.mkt==='1x2')?'1x2':S.mkt)}

/* match markets and details */
const TOT={basketball:['Total points','220.5'],tennis:['Total games','22.5'],'ice-hockey':['Total goals','5.5'],volleyball:['Total points','190.5']};
/* Correct score: every final score from 0 to 6 goals per team. Scores already passed are listed but locked. The rest are priced from a Poisson model of the goals still to come, and rebuilt whenever the score changes. */
function buildCs(m){
  const key=m.hs+'-'+m.as;if(m.cs&&m.cs.k===key)return m.cs;
  const rem=Math.max(90-m.clock,3),tot=2.7*rem/90;
  const ph=1/m.o[0],pd=1/m.o[1],pa=1/m.o[2],share=(ph+pd/2)/(ph+pd+pa);
  const lh=tot*share,la=tot*(1-share),fact=[1,1,2,6,24,120,720];
  const pois=(l,k)=>Math.exp(-l)*Math.pow(l,k)/fact[k];
  const price=p=>Math.min(500,Math.max(1.05,+(0.92/p).toFixed(2)));
  const list=[];let sum=0;
  for(let h=0;h<=6;h++)for(let a=0;a<=6;a++){
    const g=h>a?'h':h<a?'a':'d',c={p:h+'-'+a,l:h+' - '+a,pick:h+' - '+a,g,h,a};
    if(h<m.hs||a<m.as){c.off=true;c.v=null}
    else{const p=pois(lh,h-m.hs)*pois(la,a-m.as);sum+=p;c.v=price(p)}
    list.push(c);
  }
  const ky=c=>c.g==='a'?c.a*10+c.h:c.h*10+c.a;list.sort((x,y)=>ky(x)-ky(y));
  list.push({p:'other',l:'Any other score',pick:'Any other score',g:'o',v:price(Math.max(1-sum,.002))});
  m.cs={k:key,list,vals:list.map(c=>c.v)};
  return m.cs;
}
function marketCells(m,id){
  if(id==='cs'){const c=buildCs(m);return c.list.map((x,i)=>({p:x.p,l:x.l,v:c.vals[i],arr:c.vals,i,mk:'Correct Score',pick:x.pick,g:x.g,off:!!x.off}))}
  if(id==='1x2'){const l=m.o.length===3?['1','X','2']:['1','2'];return m.o.map((v,i)=>({p:l[i],l:l[i],v,arr:m.o,i,mk:'1X2',pick:l[i]==='1'?m.home:l[i]==='2'?m.away:'Draw'}))}
  if(id==='dc'){
    if(!m.dc){const a=m.o[0],x=m.o[1],b=m.o[2],f=(p,q)=>Math.max(1.05,+(0.97/(1/p+1/q)).toFixed(2));m.dc=[f(a,x),f(a,b),f(x,b)]}
    const l=['1X','12','X2'],pk=[m.home+' or Draw',m.home+' or '+m.away,'Draw or '+m.away];
    return m.dc.map((v,i)=>({p:l[i],l:l[i],v,arr:m.dc,i,mk:'Double Chance',pick:pk[i]}));
  }
  if(id==='tot'){
    const t=TOT[m.sport]||['Total','2.5'];if(!m.tt)m.tt=[1.90,1.90];
    return m.tt.map((v,i)=>({p:i?'U':'O',l:(i?'U ':'O ')+t[1],v,arr:m.tt,i,mk:t[0],pick:(i?'Under ':'Over ')+t[1]}));
  }
  if(id==='tot_alt1'||id==='tot_alt2'){
    const t=TOT[m.sport]||['Total','2.5'];
    const baseLine=parseFloat(t[1])||2.5;
    const step=baseLine>100?10:(baseLine>10?2:1);
    const line=(id==='tot_alt1'?(baseLine-step):(baseLine+step)).toFixed(1);
    const vals=id==='tot_alt1'?[1.52,2.42]:[2.38,1.54];
    return [['O '+line,'Over '+line],['U '+line,'Under '+line]].map((x,i)=>({p:x[0],l:x[0],v:vals[i],arr:vals,i,mk:t[0]+' '+line,pick:x[1]}));
  }
  if(id==='dnb'){
    const a=m.o[0]||2.0,b=m.o[2]||2.0,pa=1/a,pb=1/b,sum=pa+pb;
    const vals=[Math.max(1.05,+(0.95/(pa/sum)).toFixed(2)),Math.max(1.05,+(0.95/(pb/sum)).toFixed(2))];
    return [['1',m.home+' (DNB)'],['2',m.away+' (DNB)']].map((x,i)=>({p:x[0],l:x[1],v:vals[i],arr:vals,i,mk:'Draw No Bet',pick:x[1]}));
  }
  if(id==='ou05'||id==='ou15'||id==='ou35'||id==='ou45'){
    const base=(m.ou&&m.ou[0])?m.ou[0]:1.85;
    const cfg={ou05:['0.5',0.58,4.6],ou15:['1.5',0.72,1.68],ou35:['3.5',1.65,0.74],ou45:['4.5',2.85,0.61]}[id];
    const vals=[Math.min(18,Math.max(1.06,+(base*cfg[1]).toFixed(2))),Math.min(18,Math.max(1.06,+(base*cfg[2]).toFixed(2)))];
    return [['O '+cfg[0],'Over '+cfg[0]],['U '+cfg[0],'Under '+cfg[0]]].map((x,i)=>({p:x[0],l:x[0],v:vals[i],arr:vals,i,mk:'Over/Under '+cfg[0],pick:x[1]}));
  }
  if(id==='ah15'){
    const a=m.o[0]||2.0,b=m.o[2]||2.0;
    const vals=[Math.min(12,Math.max(1.25,+(a*1.75).toFixed(2))),Math.min(12,Math.max(1.12,+(b*0.62).toFixed(2)))];
    return [['1 -1.5',m.home+' -1.5'],['2 +1.5',m.away+' +1.5']].map((x,i)=>({p:x[0],l:x[0],v:vals[i],arr:vals,i,mk:'Handicap -1.5 / +1.5',pick:x[1]}));
  }
  if(id==='eh1'){
    const a=m.o[0]||2.0,x=m.o[1]||3.2,b=m.o[2]||3.0;
    const vals=[Math.min(14,Math.max(1.30,+(a*1.85).toFixed(2))),Math.min(14,Math.max(2.60,+(x*1.12).toFixed(2))),Math.min(14,Math.max(1.12,+(b*0.58).toFixed(2)))];
    return [['1 (-1)',m.home+' (-1)'],['X (-1)','Draw (-1)'],['2 (+1)',m.away+' (+1)']].map((o,i)=>({p:o[0],l:o[0],v:vals[i],arr:vals,i,mk:'3-Way Handicap 0:1',pick:o[1]}));
  }
  if(id==='home_ou'||id==='away_ou'){
    const ref=id==='home_ou'?(m.o[0]||2.1):(m.o[2]||2.6);
    const over=Math.min(9,Math.max(1.25,+(ref*0.95).toFixed(2)));
    const under=Math.min(9,Math.max(1.18,+(3.3/Math.max(1.3,over)).toFixed(2)));
    const tm=id==='home_ou'?m.home:m.away;
    const vals=[over,under];
    return [['O 1.5',tm+' Over 1.5'],['U 1.5',tm+' Under 1.5']].map((x,i)=>({p:x[0],l:x[0],v:vals[i],arr:vals,i,mk:tm+' Total Goals 1.5',pick:x[1]}));
  }
  if(id==='clean_sheet_h'||id==='clean_sheet_a'){
    const opp=id==='clean_sheet_h'?(m.o[2]||2.8):(m.o[0]||2.1);
    const yes=Math.min(8,Math.max(1.45,+(opp*1.05).toFixed(2)));
    const no=Math.max(1.12,+(1/(1-0.92/yes)).toFixed(2));
    const tm=id==='clean_sheet_h'?m.home:m.away;
    const vals=[yes,no];
    return [['Yes',tm+' Clean Sheet: Yes'],['No',tm+' Clean Sheet: No']].map((x,i)=>({p:x[0],l:x[0],v:vals[i],arr:vals,i,mk:tm+' Clean Sheet',pick:x[1]}));
  }
  if(id==='goal_band'){
    const vals=[3.15,1.98,2.85];
    return [['0-1','0-1 Goals'],['2-3','2-3 Goals'],['4+','4+ Goals']].map((x,i)=>({p:x[0],l:x[1],v:vals[i],arr:vals,i,mk:'Total Goal Band',pick:x[1]}));
  }
  if(id==='ht_1x2'){
    const a=m.o[0]||2.1,x=m.o[1]||3.2,b=m.o[2]||3.1;
    const vals=[Math.min(12,Math.max(1.35,+(a*1.32).toFixed(2))),Math.max(1.65,+(x*0.66).toFixed(2)),Math.min(12,Math.max(1.35,+(b*1.35).toFixed(2)))];
    return [['1',m.home+' (1st Half)'],['X','Draw (1st Half)'],['2',m.away+' (1st Half)']].map((o,i)=>({p:o[0],l:o[0],v:vals[i],arr:vals,i,mk:'1st Half Result',pick:o[1]}));
  }
  if(id==='ht_dc'){
    const vals=[1.22,1.58,1.34];
    return [['1X',m.home+' or Draw (1H)'],['12',m.home+' or '+m.away+' (1H)'],['X2','Draw or '+m.away+' (1H)']].map((o,i)=>({p:o[0],l:o[0],v:vals[i],arr:vals,i,mk:'1st Half Double Chance',pick:o[1]}));
  }
  if(id==='ht_ou05'||id==='ht_ou15'){
    const line=id==='ht_ou05'?'0.5':'1.5';
    const vals=id==='ht_ou05'?[1.36,2.95]:[2.65,1.42];
    return [['O '+line,'1H Over '+line],['U '+line,'1H Under '+line]].map((x,i)=>({p:x[0],l:x[0],v:vals[i],arr:vals,i,mk:'1st Half Over/Under '+line,pick:x[1]}));
  }
  if(id==='ht_btts'){
    const vals=[4.15,1.20];
    return [['Yes','1H BTTS: Yes'],['No','1H BTTS: No']].map((x,i)=>({p:x[0],l:x[0],v:vals[i],arr:vals,i,mk:'1st Half BTTS',pick:x[1]}));
  }
  if(id==='high_half'){
    const vals=[3.10,2.05,3.45];
    return [['1st Half','1st Half'],['2nd Half','2nd Half'],['Tie','Equal']].map((x,i)=>({p:x[0],l:x[1],v:vals[i],arr:vals,i,mk:'Highest Scoring Half',pick:x[1]}));
  }
  if(id==='htft'){
    const o1=m.o[0]||2.1,ox=m.o[1]||3.2,o2=m.o[2]||3.1;
    const combos=[
      ['1/1',+(o1*1.45).toFixed(2)],['1/X',+(ox*4.2).toFixed(2)],['1/2',+(o2*7.5).toFixed(2)],
      ['X/1',+(o1*2.4).toFixed(2)],['X/X',+(ox*1.75).toFixed(2)],['X/2',+(o2*2.5).toFixed(2)],
      ['2/1',+(o1*7.2).toFixed(2)],['2/X',+(ox*4.3).toFixed(2)],['2/2',+(o2*1.5).toFixed(2)]
    ];
    const vals=combos.map(c=>Math.min(60,Math.max(1.40,c[1])));
    return combos.map((c,i)=>({p:c[0],l:c[0],v:vals[i],arr:vals,i,mk:'Half Time / Full Time',pick:'HT/FT '+c[0]}));
  }
  if(id==='res_btts'){
    const o1=m.o[0]||2.1,ox=m.o[1]||3.2,o2=m.o[2]||3.1;
    const combos=[
      ['1 & Yes',m.home+' & Yes',+(o1*1.75).toFixed(2)],['1 & No',m.home+' & No',+(o1*1.65).toFixed(2)],
      ['X & Yes','Draw & Yes',+(ox*1.42).toFixed(2)],['X & No','Draw & No',+(ox*2.85).toFixed(2)],
      ['2 & Yes',m.away+' & Yes',+(o2*1.85).toFixed(2)],['2 & No',m.away+' & No',+(o2*1.72).toFixed(2)]
    ];
    const vals=combos.map(c=>Math.min(25,Math.max(1.50,c[2])));
    return combos.map((c,i)=>({p:c[0],l:c[0],v:vals[i],arr:vals,i,mk:'Result & BTTS',pick:c[1]}));
  }
  if(id==='res_ou25'){
    const o1=m.o[0]||2.1,ox=m.o[1]||3.2,o2=m.o[2]||3.1;
    const combos=[
      ['1 & O2.5',m.home+' & Over 2.5',+(o1*1.58).toFixed(2)],['1 & U2.5',m.home+' & Under 2.5',+(o1*1.92).toFixed(2)],
      ['X & O2.5','Draw & Over 2.5',+(ox*3.4).toFixed(2)],['X & U2.5','Draw & Under 2.5',+(ox*1.32).toFixed(2)],
      ['2 & O2.5',m.away+' & Over 2.5',+(o2*1.65).toFixed(2)],['2 & U2.5',m.away+' & Under 2.5',+(o2*1.98).toFixed(2)]
    ];
    const vals=combos.map(c=>Math.min(28,Math.max(1.50,c[2])));
    return combos.map((c,i)=>({p:c[0],l:c[0],v:vals[i],arr:vals,i,mk:'Result & Over/Under 2.5',pick:c[1]}));
  }
  if(id==='dc_btts'){
    const vals=[2.15,2.35,1.95,2.60,2.45,2.55];
    return [
      ['1X & Yes',m.home+'/Draw & Yes'],['1X & No',m.home+'/Draw & No'],
      ['12 & Yes',m.home+'/'+m.away+' & Yes'],['12 & No',m.home+'/'+m.away+' & No'],
      ['X2 & Yes','Draw/'+m.away+' & Yes'],['X2 & No','Draw/'+m.away+' & No']
    ].map((x,i)=>({p:x[0],l:x[0],v:vals[i],arr:vals,i,mk:'Double Chance & BTTS',pick:x[1]}));
  }
  if(id==='first_goal'){
    const o1=m.o[0]||2.1,o2=m.o[2]||3.1;
    const vals=[Math.max(1.30,+(o1*0.86).toFixed(2)),9.50,Math.max(1.30,+(o2*0.88).toFixed(2))];
    return [['1',m.home+' First'],['None','No Goal'],['2',m.away+' First']].map((x,i)=>({p:x[0],l:x[1],v:vals[i],arr:vals,i,mk:'First Team to Score',pick:x[1]}));
  }
  if(id==='win_margin'){
    const o1=m.o[0]||2.1,ox=m.o[1]||3.2,o2=m.o[2]||3.1;
    const vals=[+(o1*1.7).toFixed(2),+(o1*2.1).toFixed(2),ox,+(o2*1.8).toFixed(2),+(o2*2.3).toFixed(2)].map(v=>Math.min(18,Math.max(1.6,v)));
    return [['H1','Home by 1'],['H2+','Home by 2+'],['X','Draw'],['A1','Away by 1'],['A2+','Away by 2+']].map((x,i)=>({p:x[0],l:x[1],v:vals[i],arr:vals,i,mk:'Winning Margin',pick:x[1]}));
  }
  if(id==='corners_ou'){
    const vals=[1.88,1.92];
    return [['O 9.5','Corners Over 9.5'],['U 9.5','Corners Under 9.5']].map((x,i)=>({p:x[0],l:x[0],v:vals[i],arr:vals,i,mk:'Total Corners 9.5',pick:x[1]}));
  }
  if(id==='cards_ou'){
    const vals=[1.82,1.98];
    return [['O 3.5','Cards Over 3.5'],['U 3.5','Cards Under 3.5']].map((x,i)=>({p:x[0],l:x[0],v:vals[i],arr:vals,i,mk:'Total Cards 3.5',pick:x[1]}));
  }
  if(id==='oe'){
    const vals=[1.92,1.88];
    return [['Odd','Odd'],['Even','Even']].map((x,i)=>({p:x[0],l:x[0],v:vals[i],arr:vals,i,mk:'Odd / Even',pick:x[1]}));
  }
  if(id==='hcap'||id==='hcap_alt'){
    const baseLine=({basketball:2.5,volleyball:1.5,rugby:3.5}[m.sport]||1.5);
    const line=(id==='hcap'?baseLine:(baseLine+2)).toFixed(1);
    const a=m.o[0]||1.85,b=m.o[1]||1.95;
    const mult=id==='hcap'?[1.08,0.96]:[1.38,0.78];
    const vals=[Math.max(1.20,+(a*mult[0]).toFixed(2)),Math.max(1.20,+(b*mult[1]).toFixed(2))];
    return [['1 -'+line,m.home+' -'+line],['2 +'+line,m.away+' +'+line]].map((x,i)=>({p:x[0],l:x[0],v:vals[i],arr:vals,i,mk:'Handicap '+line,pick:x[1]}));
  }
  if(id==='first_period'){
    const a=m.o[0]||1.85,b=m.o[1]||1.95;
    const vals=[Math.max(1.25,+(a*1.04).toFixed(2)),Math.max(1.25,+(b*1.04).toFixed(2))];
    const lbl=({basketball:'1st Quarter',tennis:'1st Set','ice-hockey':'1st Period',volleyball:'1st Set'}[m.sport]||'1st Period');
    return [['1',m.home+' ('+lbl+')'],['2',m.away+' ('+lbl+')']].map((x,i)=>({p:x[0],l:x[1],v:vals[i],arr:vals,i,mk:lbl+' Winner',pick:x[1]}));
  }
  if(id==='first_period_ou'){
    const t=TOT[m.sport]||['Total','20.5'];
    const line=(Math.max(1.5,Math.round((parseFloat(t[1])||20)/4*2)/2)).toFixed(1);
    const vals=[1.87,1.93];
    return [['O '+line,'1st Period Over '+line],['U '+line,'1st Period Under '+line]].map((x,i)=>({p:x[0],l:x[0],v:vals[i],arr:vals,i,mk:'1st Period Total '+line,pick:x[1]}));
  }
  const L={ou:[['O 2.5','Over 2.5'],['U 2.5','Under 2.5']],btts:[['Yes','Yes'],['No','No']],ah:[['1 -0.5',m.home+' -0.5'],['2 +0.5',m.away+' +0.5']]}[id];
  const MK={ou:'Over/Under',btts:'Both Teams to Score',ah:'Asian Handicap'}[id];
  if (!m[id]) {
    if (id === 'ou') m.ou = [1.85, 1.95];
    else if (id === 'btts') m.btts = [1.75, 2.05];
    else if (id === 'ah') m.ah = [1.90, 1.90];
    else return [];
  }
  return m[id].map((v,i)=>({p:L[i][0],l:L[i][0],v,arr:m[id],i,mk:MK,pick:L[i][1]}));
}
const FB_MKT_CATS={
  all:['1x2','dc','dnb','ou05','ou15','ou','ou35','ou45','btts','ah','ah15','eh1','home_ou','away_ou','ht_1x2','ht_dc','ht_ou05','ht_ou15','ht_btts','htft','high_half','res_btts','res_ou25','dc_btts','first_goal','win_margin','goal_band','clean_sheet_h','clean_sheet_a','corners_ou','cards_ou','oe','cs'],
  main:['1x2','dc','dnb','ah','ah15','eh1'],
  goals:['ou05','ou15','ou','ou35','ou45','btts','home_ou','away_ou','goal_band','oe','clean_sheet_h','clean_sheet_a'],
  halves:['ht_1x2','ht_dc','ht_ou05','ht_ou15','ht_btts','htft','high_half'],
  combos:['res_btts','res_ou25','dc_btts','win_margin'],
  specials:['first_goal','corners_ou','cards_ou','cs']
};
const marketIds=m=>m.sport==='football'?FB_MKT_CATS.all:['1x2','tot','tot_alt1','tot_alt2','hcap','hcap_alt','first_period','first_period_ou','oe'];
const marketName=(m,id)=>({
  '1x2':m.sport==='football'?'Match result':'Match winner',
  dc:'Double chance',
  dnb:'Draw no bet (refund on draw)',
  ou05:'Total goals, over or under 0.5',
  ou15:'Total goals, over or under 1.5',
  ou:'Total goals, over or under 2.5',
  ou35:'Total goals, over or under 3.5',
  ou45:'Total goals, over or under 4.5',
  btts:'Both teams to score',
  ah:'Asian handicap (-0.5 / +0.5)',
  ah15:'Handicap (-1.5 / +1.5)',
  eh1:'3-Way European handicap (0:1)',
  home_ou:m.home+' total goals (1.5)',
  away_ou:m.away+' total goals (1.5)',
  clean_sheet_h:m.home+' clean sheet',
  clean_sheet_a:m.away+' clean sheet',
  goal_band:'Total goal band',
  ht_1x2:'1st half result',
  ht_dc:'1st half double chance',
  ht_ou05:'1st half over / under 0.5',
  ht_ou15:'1st half over / under 1.5',
  ht_btts:'1st half both teams to score',
  htft:'1st half / full time',
  high_half:'Highest scoring half',
  res_btts:'Match result & both teams to score',
  res_ou25:'Match result & over / under 2.5',
  dc_btts:'Double chance & both teams to score',
  first_goal:'First team to score',
  win_margin:'Winning margin',
  corners_ou:'Total corners over / under 9.5',
  cards_ou:'Total bookings over / under 3.5',
  oe:'Total odd / even',
  hcap:'Point / goal handicap',
  hcap_alt:'Alternative handicap',
  first_period:'1st period / set winner',
  first_period_ou:'1st period / set total',
  cs:'Correct score (final result)',
  tot:m.sport in TOT?TOT[m.sport][0]+' '+TOT[m.sport][1]:'Total',
  tot_alt1:'Alternative total (lower)',
  tot_alt2:'Alternative total (higher)'
})[id];
function findCell(m,k){for(const id of marketIds(m)){const c=marketCells(m,id).find(c=>m.id+':'+c.mk+':'+c.p===k);if(c)return c}}

function rng(seed){return function(){seed|=0;seed=seed+0x6D2B79F5|0;let t=Math.imul(seed^seed>>>15,1|seed);t=t+Math.imul(t^t>>>7,61|t)^t;return((t^t>>>14)>>>0)/4294967296}}
const STATN={football:['Possession %','Shots','Shots on target','Corners','Fouls','Yellow cards'],basketball:['Field goal %','Rebounds','Assists','Turnovers'],tennis:['Aces','Double faults','First serve %','Break points won'],'ice-hockey':['Shots on goal','Power plays','Hits','Faceoff %'],volleyball:['Attack points','Blocks','Aces','Errors'],baseball:['Hits','Runs','Strikeouts','Errors'],rugby:['Tries','Territory %','Tackles made','Penalties'],cricket:['Runs','Run rate','Boundaries','Wickets'],esports:['Map score','Kills','Objectives','Economy'],'formula-1':['Sector 1 time','Sector 2 time','Sector 3 time','Top speed']};
function statRows(m){
  const r=rng(m.id*7919);
  const list = STATN[m.sport] || ['Performance rating','Key actions','Efficiency %'];
  return list.map(n=>{
    let a,b;
    if(/^(Possession|Faceoff|Territory)/.test(n)){a=42+Math.round(r()*16);b=100-a}
    else if(/%/.test(n)){a=45+Math.round(r()*25);b=45+Math.round(r()*25)}
    else{const k=/Shots$|Shots on|Rebounds|Attack|Hits|Runs|Kills/.test(n)?2:1;a=2+Math.round(r()*7*k);b=2+Math.round(r()*7*k)}
    return{n,a,b};
  });
}
function matchEvents(m){
  const ev = [];
  const timing = getMatchTiming(m);
  const matchDur = parseInt(m.duration_minutes, 10) || getSportRealDuration(m.sport);
  const curClock = timing.isUpcoming ? 0 : (timing.isFinished ? matchDur : timing.clock);

  // Staged fixed games or matches with real goal timings
  const stagedGoals = (m.director_plan && Array.isArray(m.director_plan.goals))
    ? m.director_plan.goals
    : (Array.isArray(m.goal_times) ? m.goal_times : []);

  if (stagedGoals.length > 0) {
    stagedGoals.forEach(g => {
      const gMin = parseInt(g.minute, 10) || 1;
      // Staged fixed game: only goals whose minute <= curClock have happened
      if (curClock >= gMin) {
        ev.push({
          t: gMin,
          type: 'goal',
          side: (g.team === 'home' || g.team === 'h') ? 'h' : 'a'
        });
      }
    });
  } else {
    // Regular manual matches without director plan: use current score
    const top = Math.max(curClock, 1);
    const hs = parseInt(m.hs, 10) || 0;
    const as = parseInt(m.as, 10) || 0;
    for (let i = 0; i < hs; i++) {
      ev.push({ t: Math.min(top, Math.max(1, Math.round((i + 1) * (top / (hs + as + 1))))), type: 'goal', side: 'h' });
    }
    for (let i = 0; i < as; i++) {
      ev.push({ t: Math.min(top, Math.max(1, Math.round((i + 1 + hs) * (top / (hs + as + 1))))), type: 'goal', side: 'a' });
    }
  }

  if (curClock >= 1) {
    ev.push({ t: 1, type: 'ko', side: '' });
  }
  return ev.sort((x, y) => y.t - x.t);
}
function periodRows(m){
  const r=rng(m.id*13);
  if(m.sport==='tennis'){const h=String(m.hs).split(' '),a=String(m.as).split(' ');return{labels:h.map((_,i)=>'Set '+(i+1)),h,a}}
  if(m.sport==='volleyball'){
    const n=m.hs+m.as,wins=[...Array(m.hs).fill('h'),...Array(m.as).fill('a')].sort(()=>r()-.5);
    const h=[],a=[];wins.forEach(w=>{const lo=15+Math.floor(r()*8);if(w==='h'){h.push(25);a.push(lo)}else{a.push(25);h.push(lo)}});
    return{labels:wins.map((_,i)=>'Set '+(i+1)),h,a};
  }
  const n=parseInt((m.per.match(/\d+/)||[1])[0]),pre={basketball:'Q','ice-hockey':'P'}[m.sport]||'P';
  const split=t=>{const w=Array.from({length:n},()=>.6+r()),sum=w.reduce((x,y)=>x+y,0);let rest=t;return w.map((x,i)=>{if(i===n-1)return rest;const v=Math.min(rest,Math.round(t*x/sum));rest-=v;return v})};
  return{labels:Array.from({length:n},(_,i)=>pre+(i+1)),h:split(m.hs),a:split(m.as)};
}
function formRow(name,id){
  const r=rng(id*97+name.length*13+name.charCodeAt(0));
  return Array.from({length:5},()=>{const x=r();return x<.45?'W':x<.7?'D':'L'});
}

let mdId=null,mdTab='markets',mdMktCat='all';
function oddBtn(m,c){
  const timing = getMatchTiming(m);
  const locked = c.off || isMatchLocked(m, timing);
  if(locked) return `<button class="odd wide off locked" disabled aria-label="${esc(c.pick)}, Locked"><small>${esc(c.l)}</small><b class="num">${c.off ? '&ndash;' : '<i class="fa-solid fa-lock" style="font-size:10px;"></i>'}</b></button>`;
  const k=m.id+':'+c.mk+':'+c.p,on=S.sel.some(s=>s.key===k);
  return `<button class="odd wide${on?' sel':''}" data-k="${k}" data-m="${m.id}" data-p="${c.p}" aria-pressed="${on}" aria-label="${esc(c.pick)}, odds ${c.v.toFixed(2)}"><small>${esc(c.l)}</small><b class="num">${c.v.toFixed(2)}</b></button>`;
}
function csBlock(m){
  const cs=marketCells(m,'cs'),col=g=>cs.filter(c=>c.g===g),head={h:esc(m.home),d:'Draw',a:esc(m.away)};
  return `<section class="mkt"><h4>${marketName(m,'cs')}</h4><p class="mnote">Pick the exact full-time score, from 0 to 6 goals per team. Scores that can no longer happen from ${m.hs} - ${m.as} are locked.</p>
    <div class="cs3">${['h','d','a'].map(g=>`<div class="col"><h5>${head[g]}</h5>${col(g).map(c=>oddBtn(m,c)).join('')}</div>`).join('')}</div>
    <div class="cs-other">${col('o').map(c=>oddBtn(m,c)).join('')}</div></section>`;
}
function renderMd(){
  const m=MATCHES.find(x=>String(x.id)===String(mdId));if(!m)return;
  const fav=S.fav.has(m.id)||S.fav.has(+m.id),fb=m.sport==='football',tennis=m.sport==='tennis';
  const timing=getMatchTiming(m);
  const isFin = timing.isFinished || m.status === 'finished';
  const center=isFin
    ? `<b class="big num" data-sc="${m.id}">${m.hs} - ${m.as}</b><small class="num" style="color:#94a3b8;">Final &middot; FT</small>`
    : (timing.isUpcoming
      ? `<span style="background:rgba(255,255,255,0.08);padding:6px 14px;border-radius:8px;font-size:16px;font-weight:700;color:#fff;">VS</span><small style="color:var(--accent);font-size:12.5px;margin-top:6px;"><i class="fa-regular fa-clock" style="margin-right:4px;"></i>${timing.ghanaFullDisplay} &middot; <span style="color:var(--muted);">${timing.clockDisplay}</span></small>`
      : (tennis?`<b class="sc2">${m.hs}</b><b class="sc2">${m.as}</b><small>${timing.clockDisplay}</small>`
        :`<b class="big num" data-sc="${m.id}">${m.hs} - ${m.as}</b><small class="num" data-clk="${m.id}">${timing.clockDisplay}</small>`));
  const tabs=[['markets','Markets'],['stats','Stats'],[fb?'timeline':'scores',fb?'Timeline':'Scores']];
  let body='';
  if(mdTab==='markets'){
    const ids = fb ? (FB_MKT_CATS[mdMktCat] || FB_MKT_CATS.all) : marketIds(m);
    const catBar = fb
      ? `<div class="mkt-cats" role="tablist" aria-label="Market categories">${[
          ['all','All ('+FB_MKT_CATS.all.length+')'],['main','Main'],['goals','Goals'],['halves','Halves'],['combos','Combos'],['specials','Specials']
        ].map(c=>`<button type="button" class="${mdMktCat===c[0]?'on':''}" data-mktcat="${c[0]}">${c[1]}</button>`).join('')}</div>`
      : '';
    body = catBar + ids.map(id=>id==='cs'?csBlock(m):`<section class="mkt"><h4>${marketName(m,id)}</h4><div class="mo c${marketCells(m,id).length}">${marketCells(m,id).map(c=>oddBtn(m,c)).join('')}</div></section>`).join('');
  }else if(mdTab==='stats'){
    body=`<section class="mkt"><h4>Match stats</h4>${statRows(m).map(s=>`<div class="sr"><b class="num">${s.a}</b><span>${s.n}</span><b class="num">${s.b}</b></div><div class="bar"><i style="flex:${s.a}"></i><i style="flex:${s.b}"></i></div>`).join('')}</section>
      <section class="mkt"><h4>Recent form</h4>${[m.home,m.away].map(t=>`<div class="fm"><span>${esc(t)}</span><span class="fb">${formRow(t,m.id).map(x=>`<i class="f${x}">${x}</i>`).join('')}</span></div>`).join('')}</section>`;
  }else if(mdTab==='timeline'){
    const events = matchEvents(m);
    body = `<section class="mkt"><h4>Match Timeline</h4>
      ${timing.isUpcoming 
        ? `<div style="text-align:center;padding:26px 14px;color:var(--muted);font-size:12.5px;"><i class="fa-regular fa-clock" style="font-size:24px;display:block;margin-bottom:8px;color:var(--accent);"></i>Match scheduled to kick off <b>${timing.clockDisplay}</b>.<br>Default score is <b>0 - 0</b>. Goals will update in real time as scheduled minutes are reached.</div>`
        : (events.length === 0 
            ? `<div style="text-align:center;padding:24px 14px;color:var(--muted);font-size:12px;"><i class="fa-solid fa-futbol" style="font-size:20px;display:block;margin-bottom:6px;color:var(--muted);"></i>Score is currently <b>0 - 0</b>. No goals scored yet.</div>`
            : `<div class="tl">${events.map(e => {
                const who = e.side === 'h' ? m.home : e.side === 'a' ? m.away : '';
                const label = e.type === 'goal' ? 'Goal' : e.type === 'card' ? 'Yellow card' : 'Kick off';
                const icon = e.type === 'goal' ? '<i class="fa-solid fa-futbol" style="color:var(--primary-hover)"></i>' : e.type === 'card' ? '<i class="yc"></i>' : '<i class="fa-solid fa-flag"></i>';
                return `<div class="te ${e.side}"><span class="min num">${e.t}'</span><span class="ev">${icon}</span><span class="tx"><b>${label}</b>${who ? '<small>' + esc(who) + '</small>' : ''}</span></div>`;
              }).join('')}</div>`
          )}
    </section>`;
  }else{
    const p=periodRows(m);
    body=`<section class="mkt"><h4>Score by period</h4><div class="pt"><table><thead><tr><th></th>${p.labels.map(l=>`<th>${l}</th>`).join('')}<th>Total</th></tr></thead><tbody>
      <tr><td>${esc(m.home)}</td>${p.h.map(x=>`<td class="num">${x}</td>`).join('')}<td class="num"><b>${tennis||m.sport==='volleyball'?m.hs:m.hs}</b></td></tr>
      <tr><td>${esc(m.away)}</td>${p.a.map(x=>`<td class="num">${x}</td>`).join('')}<td class="num"><b>${m.as}</b></td></tr></tbody></table></div></section>
      <section class="mkt"><h4>Recent form</h4>${[m.home,m.away].map(t=>`<div class="fm"><span>${esc(t)}</span><span class="fb">${formRow(t,m.id).map(x=>`<i class="f${x}">${x==='D'?'L':x}</i>`).join('')}</span></div>`).join('')}</section>`;
  }
  const box=$('#mdBox');
  if(!box)return;
  const isApi = (m.api_fixture_id != null && String(m.api_fixture_id).length > 0) || m.source === 'api';
  const srcBadge = '';
  let locksHtml = '';
  if (m.is_odds_locked || m.odds_locked) {
    locksHtml += `<span style="font-size:10px;font-weight:700;color:#ef4444;background:rgba(239,68,68,0.15);padding:2px 8px;border-radius:4px;display:inline-flex;align-items:center;gap:4px;margin-left:4px;"><i class="fa-solid fa-lock"></i> Odds Locked</span>`;
  }
  if (m.is_cashout_locked) {
    locksHtml += `<span style="font-size:10px;font-weight:700;color:#f97316;background:rgba(249,115,22,0.15);padding:2px 8px;border-radius:4px;display:inline-flex;align-items:center;gap:4px;margin-left:4px;"><i class="fa-solid fa-ban"></i> Cashout Suspended</span>`;
  }
  const pillHtml = isFin
    ? `<span class="pill pill-finished">FT</span>`
    : (timing.isUpcoming
      ? `<span class="pill pill-upcoming"><i class="fa-regular fa-clock"></i> Upcoming</span>`
      : `<span class="pill">Live</span>`);
  box.innerHTML=`
    <div class="md-h">${pillHtml}${srcBadge}${locksHtml}<span class="lg" id="mdTitle" style="margin-left:8px;">${esc(m.league)} &middot; ${esc(sportName(m.sport))}</span>
      <button class="star${fav?' on':''}" data-fav="${m.id}" aria-label="${fav?'Remove from':'Add to'} favourites" aria-pressed="${fav}"><i class="${fav?'fa-solid':'fa-regular'} fa-star"></i></button>
      <button class="x" id="mdClose" aria-label="Close match details"><i class="fa-solid fa-xmark"></i></button></div>
    <div class="md-scroll">
      <div class="md-score"><div class="tm">${emblem(m.home,m.sport,m.home_logo)}<span>${esc(m.home)}</span></div><div class="mid">${center}</div><div class="tm">${emblem(m.away,m.sport,m.away_logo)}<span>${esc(m.away)}</span></div></div>
      <div class="seg3" role="tablist">${tabs.map(t=>`<button role="tab" aria-selected="${mdTab===t[0]}" data-mdtab="${t[0]}" class="${mdTab===t[0]?'on':''}">${t[1]}</button>`).join('')}</div>
      <div class="md-body" key="${mdTab}">${body}</div>
    </div>
    <div class="md-foot" id="mdFoot" hidden><button id="mdSlip"><span class="n num" id="mdN">0</span><span id="mdTxt">View bet slip</span><i class="fa-solid fa-chevron-up"></i></button></div>`;
  renderMdFoot();
}
function renderMdFoot(){
  const f=$('#mdFoot');if(!f)return;
  const n=S.sel.length;f.hidden=!(n>0&&!isWide());
  if(n){$('#mdN').textContent=n;$('#mdTxt').textContent='View bet slip · Odds '+totalOdds().toFixed(2)}
}
function openMatch(id){
  mdId=id;
  mdTab='markets';
  mdMktCat='all';
  renderMd();
  const mdEl=$('#md');
  if(mdEl){
    mdEl.classList.add('on');
    document.body.style.overflow='hidden';
    const s=$('#mdBox .md-scroll');
    if(s)s.scrollTop=0;
  }
}
function closeMatch(){
  mdId=null;
  const mdEl=$('#md');
  if(mdEl)mdEl.classList.remove('on');
  document.body.style.overflow='';
}

/* sorting and filtering */
const total=m=>[m.hs,m.as].map(x=>String(x).split(' ').reduce((a,n)=>a+(+n||0),0)).reduce((a,b)=>a+b,0);
function visible(){
  const list=MATCHES.map((m,i)=>({m,i})).filter(({m})=>(S.sport==='all'||m.sport===S.sport)&&(!S.q||(m.home+' '+m.away+' '+m.league).toLowerCase().includes(S.q)));
  const key={
    'default':x=>x.i,
    'time':x=>-(x.m.clock!=null?x.m.clock:x.m.t),
    'odds-low':x=>x.m.o[0],
    'odds-high':x=>-x.m.o[0],
    'goals':x=>-total(x.m),
    'league':x=>x.m.league.toLowerCase(),
    'fav':x=>S.fav.has(x.m.id)?0:1
  }[S.sort];
  list.sort((a,b)=>{const ka=key(a),kb=key(b);return ka<kb?-1:ka>kb?1:a.i-b.i});
  return list.map(x=>x.m);
}

/* skeletons */
const skMatches=()=>Array.from({length:4},()=>`<div class="sk-card"><div class="l"><div class="sk" style="height:11px;width:40%"></div><div class="sk" style="height:14px;width:70%"></div><div class="sk" style="height:14px;width:55%"></div></div><div class="r"><div class="sk"></div><div class="sk"></div><div class="sk"></div></div></div>`).join('');
const skTabs=()=>Array.from({length:6},()=>`<div class="sk sk-tab"></div>`).join('');

/* renders */
const rise=i=>S.anim?` rise" style="--i:${i}`:'';
function renderTabs(){
  $('#tabs').innerHTML=SPORTS.map((s,i)=>`<button class="tab${S.sport===s[0]?' on':''}${S.anim?' rise':''}" style="--i:${i}" role="tab" aria-selected="${S.sport===s[0]}" data-sport="${s[0]}">${ic(s[2])}${s[1]}</button>`).join('');
  const row=(s,c)=>`<button class="lnk${S.sport===s[0]?' on':''}" data-sport="${s[0]}" data-go>${ic(s[2])}${s[1]}${c!==undefined&&c!==null?`<span class="c">${c}</span>`:''}</button>`;
  $('#sideSports').innerHTML=SPORTS.filter(s=>s[0]!=='all').map(s=>row(s,s[3])).join('');
  $('#sideMore').innerHTML=MORE.map(s=>row(s,s[3]!==undefined?s[3]:0)).join('');
}
function renderMarkets(){
  $('#mk').innerHTML=MARKETS.map((m,i)=>`<button data-mkt="${m[0]}" class="${S.mkt===m[0]?'on':''}${S.anim?' rise':''}" style="--i:${i}" aria-pressed="${S.mkt===m[0]}"><span class="ic">${ic(m[3])}</span><span><b>${m[1]}</b><span class="s">${m[2]}</span></span></button>`).join('');
  $('#mkNote').textContent=S.mkt==='1x2'?'Showing Match Result odds on every live match.':'Showing '+MARKETS.find(m=>m[0]===S.mkt)[1]+' on football matches. Other sports keep their match winner odds.';
}
function renderSortMenu(){
  const cur=SORTS.find(s=>s[0]===S.sort);
  $('#sortLbl').textContent=cur[1].replace(/ \(.*\)/,'').replace('Home odds: ','Odds ');
  $('#smenu').innerHTML=SORTS.map(s=>`<button role="menuitemradio" aria-checked="${s[0]===S.sort}" class="${s[0]===S.sort?'on':''}" data-sort="${s[0]}">${ic(s[2])}<span>${s[1]}</span><i class="fa-solid fa-check ck" aria-hidden="true"></i></button>`).join('');
}
function smallTeamLogoHtml(name, directLogo) {
  const logo = directLogo || getTeamLogoUrl(name);
  if (logo) {
    return `<img src="${esc(logo)}" class="tm-emblem" alt="" style="width:15px;height:15px;object-fit:contain;margin-right:5px;vertical-align:middle;border-radius:2px;display:inline-block;flex-shrink:0;">`;
  }
  const t = TEAM[name] || [(name || '???').replace(/[^a-zA-Z0-9]/g, '').slice(0, 3).toUpperCase(), '#0ab646', '#ffffff'];
  const short = (t[0] || '???').toUpperCase(), c1 = t[1] || '#0ab646', c2 = t[2] || '#ffffff';
  const fontSize = short.length > 2 ? 15 : 18;
  return `<svg class="tm-emblem" viewBox="0 0 64 64" aria-hidden="true" style="width:15px;height:15px;margin-right:5px;vertical-align:middle;display:inline-block;flex-shrink:0;">
    <path d="M32 3 57 11v19c0 15-10.5 25-25 31C17.5 55 7 45 7 30V11z" fill="${c1}" stroke="rgba(255,255,255,.85)" stroke-width="3" stroke-linejoin="round"/>
    <text x="32" y="33" text-anchor="middle" dominant-baseline="central" font-family="Sora, system-ui, sans-serif" font-weight="800" font-size="${fontSize}" fill="${c2}">${esc(short)}</text>
  </svg>`;
}

function matchCardHtml(m, isLive, idx = 0) {
  const cs = cells(m), fav = S.fav.has(m.id);
  const timing = getMatchTiming(m);
  const isApi = (m.api_fixture_id != null && String(m.api_fixture_id).length > 0) || m.source === 'api';
  const hEmblem = smallTeamLogoHtml(m.home, m.home_logo);
  const aEmblem = smallTeamLogoHtml(m.away, m.away_logo);
  const srcBadge = '';
  const displayLeague = (!isApi && (m.sport === 'football' || !m.sport)) ? 'Friendly' : (m.league || 'League');

  const schedDate = new Date(timing.ko);
  const schedDateStr = schedDate.toLocaleDateString('en-GB', { timeZone: 'Africa/Accra', year: 'numeric', month: '2-digit', day: '2-digit' });
  const nowDateStr = new Date(Date.now() - serverTimeOffset).toLocaleDateString('en-GB', { timeZone: 'Africa/Accra', year: 'numeric', month: '2-digit', day: '2-digit' });
  const schedTime = schedDate.toLocaleTimeString('en-GB', { timeZone: 'Africa/Accra', hour: '2-digit', minute: '2-digit', hour12: false });
  const schedDisplay = (schedDateStr === nowDateStr ? '' : schedDate.toLocaleDateString('en-GB', { timeZone: 'Africa/Accra', month: 'short', day: 'numeric' }) + ' ') + schedTime;

  if (timing.isFinished || m.status === 'finished') {
    const sc = m.sport === 'tennis'
      ? `<b>${m.hs}</b><b style="color:var(--ink);font-size:11.5px">${m.as}</b>`
      : `<b data-sc="${m.id}">${m.hs} - ${m.as}</b>`;
    const res = m.result || (m.hs > m.as ? 'home' : (m.as > m.hs ? 'away' : 'draw'));
    return `<article class="match finished-match${fav ? ' fav' : ''}${S.anim ? ' rise' : ''}" style="--i:${idx}" data-card="${m.id}" data-match-status="FT" tabindex="0" aria-label="${esc(m.home)} vs ${esc(m.away)}, Final ${m.hs}-${m.as}">
      <div class="meta"><span class="pill pill-finished">FT</span><span>${esc(displayLeague)}</span>${srcBadge}</div>
      <div class="teams"><div class="team">${hEmblem}<span class="n">${esc(m.home)}</span></div><div class="team">${aEmblem}<span class="n">${esc(m.away)}</span></div></div>
      <div class="score num">${sc}<small style="color:var(--muted);display:block;margin-top:2px;">Final</small></div>
      <div class="odds">${cs.map(c => {
        const won = (res === 'home' && c.p === '1') || (res === 'away' && c.p === '2') || (res === 'draw' && (c.p === 'X' || c.p === 'draw'));
        return `<button class="odd off locked${won ? ' won-odd' : ''}" disabled aria-label="${esc(c.pick)}, ${won ? 'Won' : 'Final'}"><small>${esc(c.l)}</small><b class="num">${c.v.toFixed(2)}</b></button>`;
      }).join('')}</div>
      <button class="star${fav ? ' on' : ''}" data-fav="${m.id}" aria-label="${fav ? 'Remove from' : 'Add to'} favourites" aria-pressed="${fav}"><i class="${fav ? 'fa-solid' : 'fa-regular'} fa-star"></i></button>
    </article>`;
  } else if (isLive) {
    m.clock = timing.clock;
    const sc = m.sport === 'tennis'
      ? `<b>${m.hs}</b><b style="color:var(--ink);font-size:12.5px">${m.as}</b>`
      : `<b data-sc="${m.id}">${m.hs} - ${m.as}</b>`;
    const isHT = (m.match_status === 'HT');
    const pill = isHT ? `<span class="pill pill-ht" style="background:#f59e0b;color:#000;font-weight:700;">HT</span>` : `<span class="pill">Live</span>`;
    const sub = `<small class="num" data-clk="${m.id}">${timing.clockDisplay}</small>`;
    const lastSyncMs = m.last_sync_timestamp ? (m.last_sync_timestamp * 1000) : Date.now();
    return `<article class="match${fav ? ' fav' : ''}${S.anim ? ' rise' : ''}" style="--i:${idx}" data-card="${m.id}" data-api-fixture="${isApi ? '1' : '0'}" data-api-elapsed="${m.api_elapsed != null ? m.api_elapsed : (m.clock || 0)}" data-last-sync="${lastSyncMs}" data-match-status="${m.match_status || '1H'}" tabindex="0" aria-label="${esc(m.home)} vs ${esc(m.away)}, open match details">
      <div class="meta">${pill}<span>${esc(displayLeague)}</span>${srcBadge}</div>
      <div class="teams"><div class="team">${hEmblem}<span class="n">${esc(m.home)}</span></div><div class="team">${aEmblem}<span class="n">${esc(m.away)}</span></div></div>
      <div class="score num">${sc}${sub}</div>
      <div class="odds">${cs.map(c => {
        const k = m.id + ':' + c.mk + ':' + c.p;
        const locked = isMatchLocked(m, timing);
        if (locked) {
          return `<button class="odd off locked" disabled aria-label="${esc(c.pick)}, Locked"><small>${esc(c.l)}</small><b class="num"><i class="fa-solid fa-lock" style="font-size:10px;"></i></b></button>`;
        }
        return `<button class="odd${S.sel.some(s => s.key === k) ? ' sel' : ''}" data-k="${k}" data-m="${m.id}" data-p="${c.p}" aria-pressed="${S.sel.some(s => s.key === k)}" aria-label="${esc(c.pick)}, odds ${c.v.toFixed(2)}"><small>${esc(c.l)}</small><b class="num">${c.v.toFixed(2)}</b></button>`;
      }).join('')}</div>
      <button class="star${fav ? ' on' : ''}" data-fav="${m.id}" aria-label="${fav ? 'Remove from' : 'Add to'} favourites" aria-pressed="${fav}"><i class="${fav ? 'fa-solid' : 'fa-regular'} fa-star"></i></button>
    </article>`;
  } else {
    return `<article class="match upcoming-match${fav ? ' fav' : ''}${S.anim ? ' rise' : ''}" style="--i:${idx}" data-card="${m.id}" data-match-status="NS" tabindex="0" aria-label="${esc(m.home)} vs ${esc(m.away)}, scheduled ${esc(timing.ghanaFullDisplay)}">
      <div class="meta"><span>${esc(displayLeague)}</span>${srcBadge}</div>
      <div class="teams"><div class="team">${hEmblem}<span class="n">${esc(m.home)}</span></div><div class="team">${aEmblem}<span class="n">${esc(m.away)}</span></div></div>
      <div class="score num match-time-box" style="display:flex;flex-direction:column;align-items:center;justify-content:center;line-height:1.1;min-width:32px;max-width:44px;text-align:center;padding:0 2px;">
        <span class="ko-date" style="font-size:7.5px;font-weight:700;color:var(--muted);text-transform:uppercase;letter-spacing:0.02em;white-space:nowrap;display:block;">${esc(timing.dateDisplay)}</span>
        <span class="ko-time" style="font-size:8.5px;font-weight:800;color:var(--accent,#0ab646);letter-spacing:0.02em;white-space:nowrap;display:block;margin-top:1.5px;">${esc(timing.timeDisplay)}</span>
      </div>
      <div class="odds">${cs.map(c => {
        const k = m.id + ':' + c.mk + ':' + c.p;
        return `<button class="odd${S.sel.some(s => s.key === k) ? ' sel' : ''}" data-k="${k}" data-m="${m.id}" data-p="${c.p}" aria-pressed="${S.sel.some(s => s.key === k)}" aria-label="${esc(c.pick)}, odds ${c.v.toFixed(2)}"><small>${esc(c.l)}</small><b class="num">${c.v.toFixed(2)}</b></button>`;
      }).join('')}</div>
      <button class="star${fav ? ' on' : ''}" data-fav="${m.id}" aria-label="${fav ? 'Remove from' : 'Add to'} favourites" aria-pressed="${fav}"><i class="${fav ? 'fa-solid' : 'fa-regular'} fa-star"></i></button>
    </article>`;
  }
}

function renderPopularBets(){
  const wrap=$('#popularBetsWrap'), track=$('#popularBetsTrack'), fill=$('#popProgressFill');
  if(!wrap || !track) return;
  if(S.loading){
    track.innerHTML = Array.from({length:3},()=>`<div class="pop-card" style="min-height:146px;opacity:.7"><div class="sk" style="height:100%;width:100%;border-radius:12px"></div></div>`).join('');
    return;
  }
  const v = visible();
  const pool = v.filter(m => !getMatchTiming(m).isFinished && m.status !== 'finished');
  const featured = pool.slice(0, 8);
  if(!featured.length){
    wrap.style.display = 'none';
    return;
  }
  wrap.style.display = '';
  track.innerHTML = featured.map(m => {
    const t = getMatchTiming(m);
    const cs = cells(m);
    const c1 = cs[0] || {mk:'1x2',p:'1',v:m.o[0]||1.85};
    const c2 = cs[cs.length - 1] || {mk:'1x2',p:'2',v:m.o[2]||2.10};
    const k1 = m.id + ':' + c1.mk + ':' + c1.p;
    const k2 = m.id + ':' + c2.mk + ':' + c2.p;
    const sel1 = S.sel.some(s => s.key === k1);
    const sel2 = S.sel.some(s => s.key === k2);
    const locked = isMatchLocked(m, t);
    const hCrest = emblem(m.home, m.sport || 'football', m.home_logo);
    const aCrest = emblem(m.away, m.sport || 'football', m.away_logo);
    const leagueLbl = m.league || 'League';
    const koText = t.isLive ? ('LIVE ' + t.clockDisplay) : (t.timeDisplay + ' K.O');
    const dateText = t.isLive ? 'In Play' : t.dateDisplay;

    return `<article class="pop-card" data-card="${m.id}">
      <div class="pop-card-top">
        <div class="pop-team">
          <div class="pop-crest">${hCrest}</div>
          <span class="pop-team-name">${esc(m.home)}</span>
        </div>
        <div class="pop-mid">
          <span class="pop-league">${esc(leagueLbl)}</span>
          <span class="pop-date">${esc(dateText)}</span>
          <span class="pop-ko${t.isLive ? ' is-live' : ''}">${esc(koText)}</span>
        </div>
        <div class="pop-team">
          <div class="pop-crest">${aCrest}</div>
          <span class="pop-team-name">${esc(m.away)}</span>
        </div>
      </div>
      <div class="pop-actions">
        ${locked
          ? `<button type="button" class="pop-bet-now is-locked" disabled aria-label="${esc(m.home)} vs ${esc(m.away)} locked"><i class="fa-solid fa-lock"></i> LOCKED</button>`
          : `<button type="button" class="pop-bet-now" data-open-pop="${m.id}">BET NOW</button>`
        }
      </div>
    </article>`;
  }).join('');

  if (fill) {
    const syncBar = () => {
      const max = Math.max(1, track.scrollWidth - track.clientWidth);
      const pct = Math.min(1, Math.max(0, track.scrollLeft / max));
      fill.style.transform = `translateX(${pct * 160}%)`;
    };
    track.onscroll = syncBar;
    syncBar();
  }
}

function renderMatches(){
  renderPopularBets();
  if(S.loading){
    $('#matches').innerHTML=skMatches();
    const upEl=$('#upcomingMatches');if(upEl)upEl.innerHTML=skMatches();
    const upMore=$('#upcomingLoadMoreWrap');if(upMore)upMore.style.display='none';
    const finEl=$('#finishedMatches');if(finEl)finEl.innerHTML=skMatches();
    return;
  }
  const v=visible();

  // Separate matches logically by checking local start time against global real time
  const liveList=v.filter(m=>getMatchTiming(m).isLive);
  const upcomingList=v.filter(m=>getMatchTiming(m).isUpcoming).sort((a,b)=>getMatchTiming(a).ko-getMatchTiming(b).ko);
  const finishedList=v.filter(m=>getMatchTiming(m).isFinished).sort((a,b)=>getMatchTiming(b).ko-getMatchTiming(a).ko);

  // 1. Live Matches container
  $('#liveCnt').textContent=liveList.length+(liveList.length===1?' match live':' matches live');
  if(!liveList.length){
    $('#matches').innerHTML=`<div class="empty">${ic('tower-broadcast')}No live ${S.q?'matches for "'+esc(S.q)+'"':sportName(S.sport)+' matches'} right now. See upcoming fixtures below.</div>`;
  } else {
    $('#matches').innerHTML=liveList.map((m,idx)=>matchCardHtml(m, true, idx)).join('');
  }

  // 2. Upcoming Matches container (placed below live match container)
  const upCntEl=$('#upcomingCnt'), upListEl=$('#upcomingMatches');
  const upMoreWrap=$('#upcomingLoadMoreWrap'), upRemBadge=$('#upcomingRemainingBadge');
  const totalUpcoming = upcomingList.length;
  if(upCntEl) upCntEl.textContent=totalUpcoming+(totalUpcoming===1?' upcoming':' upcoming');
  if(upListEl){
    if(!totalUpcoming){
      upListEl.innerHTML=`<div class="empty">${ic('calendar-days')}No upcoming ${S.q?'matches for "'+esc(S.q)+'"':sportName(S.sport)+' matches'} scheduled.</div>`;
      if(upMoreWrap) upMoreWrap.style.display='none';
    } else {
      const curLimit = S.upcomingLimit || 10;
      const sliced = upcomingList.slice(0, curLimit);
      upListEl.innerHTML=sliced.map((m,idx)=>matchCardHtml(m, false, idx)).join('');
      if(upMoreWrap){
        if(totalUpcoming > curLimit){
          upMoreWrap.style.display='block';
          const remaining = totalUpcoming - curLimit;
          if(upRemBadge) upRemBadge.textContent = remaining + ' more';
        } else {
          upMoreWrap.style.display='none';
        }
      }
    }
  }

  // 3. Finished / Results Matches container
  const finCntEl=$('#finishedCnt'), finListEl=$('#finishedMatches');
  if(finCntEl) finCntEl.textContent=finishedList.length+(finishedList.length===1?' finished':' finished');
  if(finListEl){
    if(!finishedList.length){
      finListEl.innerHTML=`<div class="empty">${ic('flag-checkered')}No recently finished ${S.q?'matches for "'+esc(S.q)+'"':sportName(S.sport)+' matches'}.</div>`;
    } else {
      finListEl.innerHTML=finishedList.map((m,idx)=>matchCardHtml(m, false, idx)).join('');
    }
  }
}
function syncSel(){
  $$('.odd').forEach(b=>{const on=S.sel.some(s=>s.key===b.dataset.k);b.classList.toggle('sel',on);b.setAttribute('aria-pressed',on)});
  Store.set('sel',S.sel);
}

/* bet slip */
const totalOdds=()=>S.sel.reduce((a,s)=>a*s.odds,1);
function calc(){
  const n=S.sel.length,st=+S.stake||0;
  if(S.mode==='single')return{stake:st*n,ret:S.sel.reduce((a,s)=>a+st*s.odds,0),odds:null};
  return{stake:st,ret:st*totalOdds(),odds:totalOdds()};
}
const TICKET_SVG='<svg class="svg-inline--fa fa-ticket" aria-hidden="true" focusable="false" data-prefix="fas" data-icon="ticket" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 576 512"><path fill="currentColor" d="M64 64C28.7 64 0 92.7 0 128v64c0 8.8 7.4 15.7 15.7 18.6C34.5 217.1 48 235 48 256s-13.5 38.9-32.3 45.4C7.4 304.3 0 311.2 0 320v64c0 35.3 28.7 64 64 64H512c35.3 0 64-28.7 64-64V320c0-8.8-7.4-15.7-15.7-18.6C541.5 294.9 528 277 528 256s13.5-38.9 32.3-45.4c8.3-2.9 15.7-9.8 15.7-18.6V128c0-35.3-28.7-64-64-64H64zm64 112l0 160c0 8.8 7.2 16 16 16H432c8.8 0 16-7.2 16-16V176c0-8.8-7.2-16-16-16H144c-8.8 0-16 7.2-16 16zM96 160c0-17.7 14.3-32 32-32H448c17.7 0 32 14.3 32 32V352c0 17.7-14.3 32-32 32H128c-17.7 0-32-14.3-32-32V160z"></path></svg>';
let lastN=0;
function renderBar(){
  const n=S.sel.length,open=$('#slip').classList.contains('open');
  const nEl=$('#selN');
  if(n)nEl.textContent=n;else nEl.innerHTML=TICKET_SVG;
  $('#selLbl').textContent=n+(n===1?' selection':' selections');
  $('#selOdds').textContent=n?'Odds '+totalOdds().toFixed(2):'';
  const sb=$('#selbar');
  sb.classList.toggle('on',!isWide()&&!open&&mdId===null);
  sb.classList.toggle('empty',n===0);
  sb.setAttribute('aria-label',n?'Open bet slip, '+n+(n===1?' selection':' selections'):'Open bet slip');
  renderMdFoot();
  if(n!==lastN&&n>0){const el=$('#selN');el.classList.remove('bump');void el.offsetWidth;el.classList.add('bump')}
  lastN=n;
}
function renderSlip(){
  const n=S.sel.length,u=App.user();
  $('#slipCount').textContent=n;
  $('#bkGen').hidden=!n;if(!n)bkOutHide();
  $$('#seg button').forEach(b=>b.classList.toggle('on',b.dataset.mode===S.mode));
  $('#legs').innerHTML=n?S.sel.map(s=>`<div class="sl">${crest(s.home)}<b>${esc(s.pick)}</b><span class="m">${esc(s.home)} vs ${esc(s.away)}<br>${esc(s.market)}</span><div class="ov"><button data-rm="${s.key}" aria-label="Remove ${esc(s.pick)}"><i class="fa-solid fa-xmark"></i></button><strong class="num">${s.odds.toFixed(2)}</strong></div></div>`).join('')
   :`<div class="slip-empty">${ic('ticket')}<b style="display:block;color:var(--ink)">Your bet slip is empty</b>Tap any odds to add a selection.</div>`;
  if(!n){$('#slipBody').innerHTML='';renderBar();return}
  const c=calc(),sys=S.mode==='system',combo=S.mode==='combo'&&n<2;
  $('#slipBody').innerHTML=`
   <div class="stake"><label for="stakeIn">${S.mode==='single'?'Stake per bet (Min GHS 100.00)':'Stake (Min GHS 100.00)'}<input id="stakeIn" type="number" inputmode="decimal" min="100" step="10" value="${S.stake}"></label>
     <button data-step="-10" aria-label="Decrease stake"><i class="fa-solid fa-minus"></i></button><button data-step="10" aria-label="Increase stake"><i class="fa-solid fa-plus"></i></button></div>
   <div class="chips">${[100,200,500,1000].map(v=>`<button data-stake="${v}">${v}</button>`).join('')}</div>
   <div class="tot">
     ${c.odds?`<div><span>Total Odds</span><b class="num">${c.odds.toFixed(2)}</b></div>`:`<div><span>Selections</span><b class="num">${n}</b></div>`}
     <div><span>Total Stake</span><b class="num" id="tStake">${money(c.stake)}</b></div>
     <div><span>Potential Return</span><span class="big num" id="tRet">${money(c.ret)}</span></div>
   </div>
   <p class="err" id="err">${sys?'System bets are not available yet. Use Single or Multiplier.':combo?'Multiplier bets need at least 2 selections.':esc(S.err)}</p>
   <button class="place" id="placeBtn" ${sys||combo?'disabled':''}>${u?ic('bolt')+'Place Bet':ic('right-to-bracket')+'Log in to place bet'}</button>
   <button class="clear" id="clearBtn">Remove all selections</button>`;
  renderBar();
}
function updateTotals(){const c=calc();const a=$('#tStake'),b=$('#tRet');if(a)a.textContent=money(c.stake);if(b)b.textContent=money(c.ret);renderBar()}
function toggleSel(k,m,p){
  const i=S.sel.findIndex(s=>s.key===k);
  if(i>-1)S.sel.splice(i,1);
  else{const mt=MATCHES.find(x=>x.id==m),c=findCell(mt,k);
    S.sel=S.sel.filter(s=>s.mid!==mt.id);
    S.sel.push({key:k,mid:mt.id,home:mt.home,away:mt.away,market:c.mk,pick:c.pick,odds:c.v})}
  S.err='';syncSel();renderSlip();
}
/* 6-character database-backed booking codes & shareable links */
const cleanCode=v=>String(v).toUpperCase().replace(/[^A-Z0-9]/g,'');
function bkMsg(t,ok){const m=$('#bkMsg');if(m){m.textContent=t;m.classList.toggle('ok',!!ok)}}
function bkOutHide(){const o=$('#bkOut');if(o)o.hidden=true}

async function shareCode(){
  if(!S.sel.length){
    App.toast('Select at least one match to generate a booking code');
    return;
  }
  const btn = $('#bkShare');
  const origHtml = btn.innerHTML;
  btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Generating...';
  btn.disabled = true;

  try {
    const res = await fetch('api/matches.php?action=create_booking_code', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ selections: S.sel })
    });
    const data = await res.json();
    if(data.ok && data.code){
      const code = data.code;
      const shareUrl = window.location.origin + window.location.pathname + '?code=' + code;
      $('#bkCode').textContent = code;
      const linkEl = $('#bkLink');
      if(linkEl) linkEl.value = shareUrl;
      $('#bkOut').hidden = false;
      App.toast('6-character booking code created: ' + code);
    } else {
      App.toast(data.msg || 'Could not create booking code');
    }
  } catch(e) {
    App.toast('Error generating booking code. Please try again.');
  } finally {
    btn.innerHTML = origHtml;
    btn.disabled = false;
  }
}

function copyCode(){
  const code = ($('#bkCode').textContent || '').trim();
  if(!code) return;
  const done = () => App.toast('Booking code ' + code + ' copied!');
  if(navigator.clipboard && navigator.clipboard.writeText){
    navigator.clipboard.writeText(code).then(done).catch(() => copyFallback(code, done));
  } else {
    copyFallback(code, done);
  }
}

function copyLink(){
  const code = ($('#bkCode').textContent || '').trim();
  const linkEl = $('#bkLink');
  const shareUrl = (linkEl && linkEl.value) ? linkEl.value : (window.location.origin + window.location.pathname + '?code=' + code);
  if(!code && !shareUrl) return;
  const done = () => App.toast('Share link copied to clipboard!');
  if(navigator.clipboard && navigator.clipboard.writeText){
    navigator.clipboard.writeText(shareUrl).then(done).catch(() => copyFallback(shareUrl, done));
  } else {
    copyFallback(shareUrl, done);
  }
}

function copyFallback(text, cb){
  const t = document.createElement('textarea');
  t.value = text;
  t.style.cssText = 'position:fixed;opacity:0';
  document.body.appendChild(t);
  t.select();
  try { document.execCommand('copy'); if(cb) cb(); }
  catch(e) { App.toast('Copy manually: ' + text); }
  t.remove();
}

function sendCode(){
  const code = ($('#bkCode').textContent || '').trim();
  if(!code) return;
  const linkEl = $('#bkLink');
  const shareUrl = (linkEl && linkEl.value) ? linkEl.value : (window.location.origin + window.location.pathname + '?code=' + code);
  const text = 'Stake my bet slip picks with booking code ' + code + ' on Stake Prime:';
  if(navigator.share){
    navigator.share({
      title: 'Stake Prime - Booking Code ' + code,
      text: text,
      url: shareUrl
    }).catch(()=>{});
  } else {
    copyLink();
  }
}

async function loadCode(explicitCode){
  let raw = explicitCode || ($('#bkIn') ? $('#bkIn').value : '');
  raw = String(raw).trim();
  if(!raw){
    bkMsg('Enter a booking code or paste share link.');
    return;
  }

  if(raw.includes('code=') || raw.includes('share=')){
    try {
      const u = new URL(raw, window.location.origin);
      raw = u.searchParams.get('code') || u.searchParams.get('share') || raw;
    } catch(e){}
  }

  const clean = raw.toUpperCase().replace(/[^A-Z0-9]/g, '');
  if(!clean){
    bkMsg('Please enter a valid 6-character booking code.');
    return;
  }

  const loadBtn = $('#bkLoad');
  if(loadBtn) { loadBtn.disabled = true; loadBtn.textContent = '...'; }

  try {
    const res = await fetch('api/matches.php?action=get_booking_code&code=' + encodeURIComponent(clean));
    const data = await res.json();
    if(data.ok && Array.isArray(data.selections) && data.selections.length > 0){
      let added = 0;
      data.selections.forEach(sel => {
        S.sel = S.sel.filter(s => s.mid !== sel.mid);
        S.sel.push({
          key: sel.key,
          mid: sel.mid,
          home: sel.home,
          away: sel.away,
          market: sel.market,
          pick: sel.pick,
          odds: parseFloat(sel.odds) || 1.50
        });
        added++;
      });
      S.err = '';
      syncSel();
      renderSlip();
      openSlip();
      if($('#bkIn')) $('#bkIn').value = '';
      const msg = added + (added === 1 ? ' selection' : ' selections') + ' loaded into bet slip' + (data.skipped ? ' (' + data.skipped + ' concluded match skipped)' : '') + '.';
      bkMsg(msg, true);
      App.toast(msg);
    } else {
      bkMsg(data.msg || "That booking code isn't valid or has expired.", false);
    }
  } catch(e) {
    bkMsg('Error loading booking code. Check connection and try again.', false);
  } finally {
    if(loadBtn) { loadBtn.disabled = false; loadBtn.textContent = 'Load'; }
  }
}
function toggleBk(open){
  const b=$('#bkBox'),on=open!==undefined?open:b.hidden;b.hidden=!on;
  $('#bkToggle').setAttribute('aria-expanded',on);$('#bk').classList.toggle('open',on);
  if(on)setTimeout(()=>$('#bkIn').focus(),30);else bkMsg('');
}
async function placeBet(){
  const u=App.user();
  if(!u){Store.set('sel',S.sel);App.toast('Log in to place your bet');setTimeout(()=>{location.href='login.php'},600);return}
  const c=calc();
  if(!(+S.stake>=100) || c.stake<100){S.err='Enter a stake of at least GHS 100.00.';renderSlip();return}
  if(c.stake>u.balance){S.err='Your balance is too low for this stake. Add funds to continue.';renderSlip();return}

  const placeBtn = $('#placeBtn');
  if(placeBtn){
    placeBtn.disabled = true;
    placeBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Placing Bet...';
  }

  try {
    const res = await fetch('api/bets.php?action=place', {
      method: 'POST',
      headers: {'Content-Type': 'application/json'},
      body: JSON.stringify({email: u.email, stake: c.stake, mode: S.mode, legs: S.sel})
    });
    const data = await res.json();
    if(!data.ok){
      S.err = data.msg || 'Could not place bet. Please try again.';
      renderSlip();
      App.toast(S.err);
      if(placeBtn){
        placeBtn.disabled = false;
        placeBtn.textContent = 'Place Bet';
      }
      return;
    }

    if(data.balance !== undefined){
      u.balance = parseFloat(data.balance);
    } else {
      u.balance -= c.stake;
    }
    App.save(u);
    App.refreshBal();

    const placedSlipRef = data.slip_ref || ('SLIP-' + Date.now().toString(36).toUpperCase());
    const newBet = {
      id: data.slip_id || Date.now(),
      slip_ref: placedSlipRef,
      legs: S.sel.map(s => ({
        match_id: s.mid,
        market_label: s.market,
        pick_text: s.pick,
        home_team: s.home,
        away_team: s.away,
        odds: s.odds,
        result: 'pending'
      })),
      mode: S.mode,
      stake: c.stake,
      total_odds: c.odds || totalOdds(),
      potential_return: data.potential_return || c.ret,
      actual_return: 0,
      status: 'pending',
      created_at: new Date().toISOString(),
      time: Date.now()
    };

    const b = App.bets();
    b.unshift(newBet);
    App.saveBets(b);
    displayBetList(b);

    const f = S.sel[0];
    App.notify('bet', 'Bet placed', money(c.stake) + ' on ' + (S.sel.length > 1 ? S.sel.length + ' selections' : f.pick + ' (' + f.home + ' vs ' + f.away + ')') + '. Potential return ' + money(c.ret) + '.', {
      href: 'index.php#my-bets',
      cta: 'View my bets',
      details: S.sel.map(x => [x.home + ' vs ' + x.away, x.market + ': ' + x.pick + ' @ ' + x.odds.toFixed(2)]).concat([
        ['Bet type', c.odds ? 'Multiplier @ ' + c.odds.toFixed(2) : 'Single' + (S.sel.length > 1 ? 's' : '')],
        ['Slip Ref', placedSlipRef],
        ['Total stake', money(c.stake)],
        ['Potential return', money(c.ret)],
        ['Placed', new Date().toLocaleString('en-GB', {day: 'numeric', month: 'short', hour: '2-digit', minute: '2-digit'})]
      ])
    });

    FEED.unshift([App.initials(u.name), u.name, 'placed', money(c.stake), f.home + ' vs ' + f.away, 'just now']);
    S.sel = [];
    S.err = '';
    syncSel();
    App.refreshBal();
    renderSlip();
    closeSlip();
    renderFeed();
    App.toast('Bet placed successfully! Slip #' + placedSlipRef);

    // Synchronize full slip history from backend
    renderBets();
  } catch(err) {
    console.error('Error placing bet:', err);
    S.err = 'Network error while placing bet. Check your connection.';
    renderSlip();
    App.toast(S.err);
  } finally {
    if(placeBtn){
      placeBtn.disabled = false;
      placeBtn.textContent = 'Place Bet';
    }
  }
}

let MY_BETS = [];
let activeSlip = null;

function openSlipDetails(slip) {
  if (!slip) return;
  activeSlip = slip;
  renderSlipModal(slip);
  const m = $('#slipModal');
  if (m) {
    m.classList.add('on');
    document.body.style.overflow = 'hidden';
    const s = $('#slipModalBox .slip-scroll');
    if (s) s.scrollTop = 0;
  }
}

function closeSlipDetails() {
  activeSlip = null;
  const m = $('#slipModal');
  if (m) m.classList.remove('on');
  document.body.style.overflow = '';
}

let soText='';
function closeShowOff(){const m=$('#showOffModal');if(m)m.classList.remove('on')}
function showOffWin(slipId) {
  const slip = activeSlip || MY_BETS.find(b => String(b.id) === String(slipId) || String(b.slip_ref) === String(slipId));
  if (!slip) return;
  const payout = parseFloat(slip.actual_return || slip.potential_return || slip.ret || 0) || 0;
  const ref = slip.slip_ref || ('SLIP-' + (slip.id || 'WON'));
  const odds = parseFloat(slip.total_odds || slip.odds || 1).toFixed(2);
  const n = (slip.legs || []).length;
  const kind = (slip.mode === 'single' || n <= 1) ? 'Single' : (n + '-Fold Multiplier');
  let wt = new Date(slip.settled_at || slip.won_at || slip.updated_at || slip.time || slip.created_at || Date.now());
  if (isNaN(wt)) wt = new Date();
  const when = wt.toLocaleString('en-GB', {day: 'numeric', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit'});
  soText = `🏆 Boom! Just won ${money(payout)} on Stake Prime! 🔥\nSlip #${ref} (${odds}x Odds)\nPlay Smart. Win Big at Stake Prime!`;
  const box = $('#showOffBox');
  if (!box) return;
  const cols = ['#ffd23f', '#4dea86', '#fff6bf', '#ffffff', '#ffb020'];
  const confetti = Array.from({length: 26}, (_, i) => {
    const w = 5 + Math.round(Math.random() * 5);
    return `<i style="left:${Math.round(Math.random() * 100)}%;width:${w}px;height:${Math.round(w * 1.6)}px;--d:${(Math.random() * 2.6).toFixed(2)}s;--t:${(3.2 + Math.random() * 2.4).toFixed(2)}s;--c:${cols[i % cols.length]};--r:${Math.round(Math.random() * 360)}deg"></i>`;
  }).join('');
  box.innerHTML = `
    <div class="so-confetti" aria-hidden="true">${confetti}</div>
    <div class="so-stage">
      <div class="so-rays"></div>
      <div class="so-glow"></div>
      <div class="so-tw">
        <img class="so-trophy" src="golden-trophy.png" alt="Golden trophy" />
        <i class="so-shine"></i>
      </div>
      <div class="so-floor"></div>
      <i class="so-spark s1"></i><i class="so-spark s2"></i><i class="so-spark s3"></i><i class="so-spark s4"></i>
    </div>
    <div class="so-ribbon"><i class="fa-solid fa-crown"></i>CHAMPION VICTORY</div>
    <h3 id="soTitle">BIG WIN SHOW OFF!</h3>
    <div class="so-amt num">${money(payout)}</div>
    <p class="so-line first"><span>TICKET NAME / REF</span><b class="gold">${esc(ref)} (${esc(kind)})</b></p>
    <p class="so-line"><span>TIME OF WIN</span><b>${esc(when)}</b></p>
    <div class="so-foot"><i class="fa-solid fa-bolt"></i>STAKE PRIME OFFICIAL VICTORY TICKET</div>
    <div class="so-acts">
      <button id="soShare" class="so-share"><i class="fa-solid fa-share-nodes"></i>SHARE VICTORY</button>
      <button id="soClose" class="so-close">Close</button>
    </div>`;
  const m = $('#showOffModal');
  if (m) m.classList.add('on');
}
function soCopy(){
  const done=()=>App.toast('Win copied! Paste it anywhere to show off.');
  const fb=()=>{const t=document.createElement('textarea');t.value=soText;t.style.cssText='position:fixed;opacity:0';document.body.appendChild(t);t.select();try{document.execCommand('copy');done()}catch(e){App.toast('Press and hold to copy')}t.remove()};
  if(navigator.clipboard&&navigator.clipboard.writeText)navigator.clipboard.writeText(soText).then(done,fb);else fb();
}
function soShare(){
  if(navigator.share)navigator.share({title:'My win on Stake Prime',text:soText,url:location.origin+location.pathname+'#my-bets'}).catch(()=>{});
  else soCopy();
}

function formatOpenSlipShareText(slip, code) {
  const ref = slip.slip_ref || ('SLIP-' + (slip.id || 'OPEN'));
  const totalOddsVal = parseFloat(slip.total_odds || (slip.legs && slip.legs.reduce((a,l)=>a*(parseFloat(l.odds)||1), 1)) || 1).toFixed(2);
  const retVal = parseFloat(slip.potential_return || slip.ret || 0);
  const lines = (slip.legs || []).map((l, idx) => {
    const h = l.home_team || l.home || 'Home';
    const a = l.away_team || l.away || 'Away';
    const p = l.pick_text || l.pick || 'Pick';
    const o = parseFloat(l.odds || 1).toFixed(2);
    return `${idx + 1}. ${h} vs ${a} — ${p} (@${o})`;
  });
  const codeLine = code ? `\nBooking Code: ${code}` : '';
  return `🎟️ Stake Prime Open Slip #${ref} (${totalOddsVal}x Odds | Pot. Return: ${money(retVal)})\n` + lines.join('\n') + codeLine;
}

async function shareOpenSlip() {
  if (!activeSlip) return;
  const btn = $('#btnShareOpenSlip');
  const box = $('#openSlipShareBox');
  const codeEl = $('#openSlipBkCode');
  const linkEl = $('#openSlipBkLink');

  if (activeSlip._bookingCode && box) {
    box.hidden = false;
    if (codeEl) codeEl.textContent = activeSlip._bookingCode;
    if (linkEl) linkEl.value = window.location.origin + window.location.pathname + '?code=' + activeSlip._bookingCode;
    sendOpenSlipShare();
    return;
  }

  const origHtml = btn ? btn.innerHTML : '';
  if (btn) {
    btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Generating share code...';
    btn.disabled = true;
  }

  const selections = (activeSlip.legs || []).map(l => {
    const mid = l.match_id || l.mid || 0;
    const mkt = l.market_label || l.market || '1x2';
    const pick = l.pick_text || l.pick || '1';
    const key = l.selection_key || l.key || `${mid}:${mkt}:${pick}`;
    return {
      key: key,
      mid: mid,
      home: l.home_team || l.home || 'Home',
      away: l.away_team || l.away || 'Away',
      market: mkt,
      pick: pick,
      odds: parseFloat(l.odds) || 1.50
    };
  });

  try {
    const res = await fetch('api/matches.php?action=create_booking_code', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ selections })
    });
    const data = await res.json();
    if (data && data.ok && data.code) {
      activeSlip._bookingCode = data.code;
      const shareUrl = window.location.origin + window.location.pathname + '?code=' + data.code;
      if (codeEl) codeEl.textContent = data.code;
      if (linkEl) linkEl.value = shareUrl;
      if (box) box.hidden = false;
      sendOpenSlipShare();
    } else {
      const txt = formatOpenSlipShareText(activeSlip, '');
      copyFallback(txt, () => App.toast('Open bet slip copied to clipboard!'));
    }
  } catch (e) {
    const txt = formatOpenSlipShareText(activeSlip, '');
    copyFallback(txt, () => App.toast('Open bet slip copied to clipboard!'));
  } finally {
    if (btn) {
      btn.innerHTML = origHtml;
      btn.disabled = false;
    }
  }
}

function copyOpenSlipCode() {
  const code = ($('#openSlipBkCode')?.textContent || (activeSlip && activeSlip._bookingCode) || '').trim();
  if (!code) return;
  const done = () => App.toast('Booking code ' + code + ' copied!');
  if (navigator.clipboard && navigator.clipboard.writeText) {
    navigator.clipboard.writeText(code).then(done).catch(() => copyFallback(code, done));
  } else {
    copyFallback(code, done);
  }
}

function copyOpenSlipLink() {
  const code = ($('#openSlipBkCode')?.textContent || (activeSlip && activeSlip._bookingCode) || '').trim();
  const shareUrl = $('#openSlipBkLink')?.value || (window.location.origin + window.location.pathname + (code ? '?code=' + code : ''));
  const txt = activeSlip ? (formatOpenSlipShareText(activeSlip, code) + '\n' + shareUrl) : shareUrl;
  const done = () => App.toast('Open bet slip & link copied!');
  if (navigator.clipboard && navigator.clipboard.writeText) {
    navigator.clipboard.writeText(txt).then(done).catch(() => copyFallback(txt, done));
  } else {
    copyFallback(txt, done);
  }
}

function sendOpenSlipShare() {
  if (!activeSlip) return;
  const code = ($('#openSlipBkCode')?.textContent || activeSlip._bookingCode || '').trim();
  const shareUrl = $('#openSlipBkLink')?.value || (window.location.origin + window.location.pathname + (code ? '?code=' + code : ''));
  const text = formatOpenSlipShareText(activeSlip, code);
  if (navigator.share) {
    navigator.share({
      title: 'Stake Prime Open Slip' + (code ? ' (' + code + ')' : ''),
      text: text,
      url: shareUrl
    }).catch(() => {});
  } else {
    copyOpenSlipLink();
  }
}

function renderSlipModal(x) {
  const box = $('#slipModalBox');
  if (!box) return;

  const isWon = x.status === 'won';
  const isLost = x.status === 'lost';
  const isOpen = !isWon && !isLost;

  const totalOddsVal = parseFloat(x.total_odds || (x.legs && x.legs.reduce((a,l)=>a*(parseFloat(l.odds)||1), 1)) || 1).toFixed(2);
  const stakeVal = parseFloat(x.stake || 0);
  const retVal = parseFloat(isWon ? (x.actual_return || x.potential_return || x.ret || 0) : (x.potential_return || x.ret || 0));
  const rawModalTime = x.time || x.created_at;
  let mdDate = new Date(typeof rawModalTime === 'number' ? rawModalTime : (rawModalTime ? String(rawModalTime).replace(' ', 'T') : Date.now()));
  const placedTimeStr = isNaN(mdDate) ? '' : mdDate.toLocaleString('en-GB', {
    timeZone: 'Africa/Accra',
    day: 'numeric',
    month: 'short',
    year: 'numeric',
    hour: '2-digit',
    minute: '2-digit',
    hour12: false
  });

  const stBadge = isWon
    ? `<span class="st-badge win"><i class="fa-solid fa-check"></i> Won</span>`
    : (isLost
      ? `<span class="st-badge lose"><i class="fa-solid fa-xmark"></i> Lost</span>`
      : `<span class="st-badge pending"><i class="fa-regular fa-clock"></i> Open</span>`);

  const heroHtml = isWon
    ? `<div class="slip-detail-hero won">
        <div class="hero-cup"><i class="fa-solid fa-trophy"></i></div>
        <h3>CONGRATULATIONS!</h3>
        <p>Settled as a winning ticket &middot; Credited to Wallet</p>
        <div class="payout-num">+${money(retVal)}</div>
      </div>`
    : (isLost
      ? `<div class="slip-detail-hero" style="background:linear-gradient(135deg,#1f1315,#2a1215);">
          <div class="hero-cup" style="background:rgba(235,87,87,.15);border-color:rgba(235,87,87,.3);color:#eb5757;"><i class="fa-solid fa-ticket"></i></div>
          <h3>Bet Settled</h3>
          <p>Not a winning ticket this time.</p>
          <div class="payout-num" style="color:var(--muted);font-size:15px;">GHS 0.00</div>
        </div>`
      : `<div class="slip-detail-hero">
          <div class="hero-cup" style="background:rgba(91,240,140,.12);border-color:rgba(91,240,140,.3);color:#5bf08c;"><i class="fa-solid fa-tower-broadcast"></i></div>
          <h3>In Play / Open Slip</h3>
          <p>Potential payout: <b style="color:#5bf08c">${money(retVal)}</b> &middot; Odds: <b>${totalOddsVal}</b></p>
        </div>`);

  const legsHtml = (x.legs || []).map((l, idx) => {
    const pText = l.pick_text || l.pick || 'Selection';
    const mktLabel = l.market_label || l.market || 'Match Winner';
    const hText = l.home_team || l.home || 'Home';
    const aText = l.away_team || l.away || 'Away';
    const oVal = parseFloat(l.odds || 1.0).toFixed(2);
    const legRes = l.result || (isWon ? 'win' : (isLost ? 'lose' : 'pending'));

    const legCardCls = legRes === 'win' ? ' leg-win' : (legRes === 'lose' ? ' leg-lose' : '');
    const badge = legRes === 'win'
      ? `<span class="st-badge win"><i class="fa-solid fa-check"></i> Won</span>`
      : (legRes === 'lose'
        ? `<span class="st-badge lose"><i class="fa-solid fa-xmark"></i> Lost</span>`
        : `<span class="st-badge pending"><i class="fa-regular fa-clock"></i> Open</span>`);

    return `
      <div class="slip-leg-card${legCardCls}">
        <div class="slip-leg-header">
          <span>#${idx + 1} &middot; ${esc(mktLabel)}</span>
          ${badge}
        </div>
        <div class="slip-leg-pick">
          <span>${esc(pText)}</span>
          <b class="num" style="color:${legRes === 'win' ? '#0ab646' : 'var(--ink)'};">@ ${oVal}</b>
        </div>
        <div class="slip-leg-match">
          <i class="fa-solid fa-futbol" style="font-size:8.5px;margin-right:3px;color:var(--muted)"></i>${esc(hText)} vs ${esc(aText)}
        </div>
      </div>
    `;
  }).join('');

  const hasSavedCode = !!x._bookingCode;
  const savedShareUrl = hasSavedCode ? (window.location.origin + window.location.pathname + '?code=' + x._bookingCode) : '';

  box.innerHTML = `
    <div class="md-h">
      <span class="pill ${isWon ? 'pill-finished' : (isOpen ? 'pill-upcoming' : '')}" style="font-size:9px;padding:1.5px 6px;">${esc(x.mode === 'single' ? 'Single' : 'Multiplier')}</span>
      <span class="lg" id="slipModalTitle">Slip #${esc(x.slip_ref || x.id)}</span>
      ${stBadge}
      <button class="x" id="slipModalClose" aria-label="Close betslip details"><i class="fa-solid fa-xmark"></i></button>
    </div>
    ${heroHtml}
    <div class="slip-scroll">
      <div style="font-weight:800;font-size:10px;text-transform:uppercase;letter-spacing:.04em;color:var(--muted);">
        Selections (${(x.legs || []).length})
      </div>
      ${legsHtml}

      <div class="slip-meta-grid">
        <div class="slip-meta-item"><span>Total Stake</span><b>${money(stakeVal)}</b></div>
        <div class="slip-meta-item"><span>Total Odds</span><b>${totalOddsVal}</b></div>
        <div class="slip-meta-item"><span>Potential Return</span><b>${money(isWon ? retVal : (x.potential_return || x.ret || 0))}</b></div>
        <div class="slip-meta-item"><span>Placed Date</span><b style="font-size:10px">${placedTimeStr}</b></div>
      </div>

      ${isOpen ? `
        <button type="button" class="btn-share-open-slip" id="btnShareOpenSlip">
          <i class="fa-solid fa-share-nodes"></i> Share Open Bet Slip
        </button>
        <div class="open-slip-share-box" id="openSlipShareBox" ${hasSavedCode ? '' : 'hidden'}>
          <span class="os-lbl">Shareable Booking Code</span>
          <b class="os-code num" id="openSlipBkCode">${hasSavedCode ? esc(x._bookingCode) : ''}</b>
          <input type="hidden" id="openSlipBkLink" value="${esc(savedShareUrl)}">
          <div class="os-acts">
            <button type="button" id="openSlipCopyCode"><i class="fa-solid fa-copy"></i> Copy Code</button>
            <button type="button" id="openSlipCopyLink"><i class="fa-solid fa-link"></i> Copy Slip</button>
            <button type="button" id="openSlipSendShare"><i class="fa-solid fa-paper-plane"></i> Share</button>
          </div>
        </div>
      ` : ''}

      ${isWon ? `<button class="btn-show-off" id="btnShowOff" data-slip-id="${esc(x.id || x.slip_ref)}">
        <i class="fa-solid fa-trophy tr-cup"></i> Show Off Win
      </button>` : ''}
    </div>
  `;
}

function displayBetList(b){
  MY_BETS = Array.isArray(b) ? b : [];
  const u = App.user();
  if(!u) return;

  const cntEl = $('#betCnt');
  if(cntEl) cntEl.textContent = MY_BETS.length ? MY_BETS.length + (MY_BETS.length === 1 ? ' placed' : ' placed') : '';

  const listEl = $('#betList');
  if(!listEl) return;

  listEl.innerHTML = MY_BETS.length ? MY_BETS.map((x, i) => {
    const isWon = x.status === 'won';
    const isLost = x.status === 'lost';
    const isCashout = x.status === 'cashout';
    const isOpen = !isWon && !isLost && !isCashout;

    let stBadge = `<span class="st" style="background:rgba(242,153,74,.18);color:#f2994a;font-weight:800;padding:2px 8px;border-radius:6px;font-size:11px;">Open</span>`;
    if(isWon){
      const winVal = parseFloat(x.actual_return || x.potential_return || x.ret || 0);
      stBadge = `<span class="st" style="background:rgba(10,182,70,.18);color:#0ab646;font-weight:800;padding:2px 8px;border-radius:6px;font-size:11px;">Won +${money(winVal)}</span>`;
    } else if(isLost){
      stBadge = `<span class="st" style="background:rgba(235,87,87,.18);color:#eb5757;font-weight:800;padding:2px 8px;border-radius:6px;font-size:11px;">Lost</span>`;
    } else if(isCashout){
      const coVal = parseFloat(x.actual_return || x.cashout_amount || 0);
      stBadge = `<span class="st" style="background:rgba(59,130,246,.18);color:#3b82f6;font-weight:800;padding:2px 8px;border-radius:6px;font-size:11px;">Cashed Out ${money(coVal)}</span>`;
    }

    const legsHtml = (x.legs || []).map(l => {
      const pText = l.pick_text || l.pick || 'Pick';
      const hText = l.home_team || l.home || 'Home';
      const aText = l.away_team || l.away || 'Away';
      const oVal = parseFloat(l.odds || 1.0).toFixed(2);
      let resBadge = `<span class="num">${oVal}</span>`;
      if(l.result === 'win'){
        resBadge = `<span class="num" style="color:#0ab646;font-weight:700;"><i class="fa-solid fa-check" style="font-size:10px;margin-right:3px;"></i>${oVal}</span>`;
      } else if(l.result === 'lose'){
        resBadge = `<span class="num" style="color:#eb5757;font-weight:700;"><i class="fa-solid fa-xmark" style="font-size:10px;margin-right:3px;"></i>${oVal}</span>`;
      }
      return `<div class="leg" data-open-slip="${i}" tabindex="0" role="button" aria-label="Open slip details"><span>${esc(pText)}<br><small style="color:var(--muted)">${esc(hText)} vs ${esc(aText)}</small></span>${resBadge}</div>`;
    }).join('');

    const retVal = isWon 
      ? parseFloat(x.actual_return || x.potential_return || x.ret || 0)
      : (isCashout ? parseFloat(x.actual_return || x.cashout_amount || 0) : parseFloat(x.potential_return || x.ret || 0));
    const stakeVal = parseFloat(x.stake || 0);

    const rawTime = x.time || x.created_at;
    let d = new Date(typeof rawTime === 'number' ? rawTime : (rawTime ? String(rawTime).replace(' ', 'T') : Date.now()));
    const timeDisplay = isNaN(d) ? '' : d.toLocaleTimeString([], {hour:'2-digit',minute:'2-digit'});

    return `<div class="bet rise${isWon ? ' bet-won' : ''}" style="--i:${i}" data-open-slip="${i}">
      <div class="top">
        <span>${x.mode === 'single' ? 'Single' : 'Multiplier'}${x.slip_ref ? ' #' + esc(x.slip_ref) : ''}</span>
        <span class="num">${timeDisplay}</span>
        ${stBadge}
      </div>
      ${legsHtml}
      <div class="sum">
        <span>Stake <span class="num">${money(stakeVal)}</span></span>
        <span style="color:${isWon ? '#0ab646' : (isCashout ? '#3b82f6' : 'var(--green-ink)')};font-weight:${isWon ? '800' : '600'}">
          ${isWon ? 'Payout' : (isCashout ? 'Cashed Out' : 'Return')} <span class="num">${money(retVal)}</span>
        </span>
      </div>
    </div>`;
  }).join('')
  : `<div class="empty">${ic('receipt')}You have no open bets. Pick some odds to get started.<br><br><a class="cta" href="#live" style="display:inline-flex">Browse Live Matches</a></div>`;
}

function renderBets(){
  const u = App.user();
  if(!u){
    const cntEl = $('#betCnt');
    if(cntEl) cntEl.textContent = '';
    const listEl = $('#betList');
    if(listEl) listEl.innerHTML = `<div class="empty">${ic('lock')}Log in to see your bets.<br><br><a class="cta" href="login.php" style="display:inline-flex">Log in</a></div>`;
    return;
  }
  const cached = App.bets();
  displayBetList(cached);

  fetch('api/bets.php?action=my_bets&email=' + encodeURIComponent(u.email))
    .then(r => r.json())
    .then(data => {
      if(data && data.ok && Array.isArray(data.bets)){
        App.saveBets(data.bets);
        displayBetList(data.bets);
      }
    }).catch(err => {
      console.warn('Could not sync bets from server:', err);
    });
}
function renderFeed(){
  $('#feed').innerHTML=FEED.slice(0,5).map(f=>`<div class="fi"><span class="a">${esc(f[0])}</span><div><b>${esc(f[1])}</b><span class="${f[2]==='won'?'w':'p'}">${f[2]==='won'?'Won':'Placed'} ${f[3]}</span> on ${esc(f[4])}</div><time>${f[5]}</time></div>`).join('');
}
function renderTicker(){
  const liveFb = MATCHES.filter(m=>m.sport==='football' && getMatchTiming(m).isLive);
  $('#ticker').innerHTML=`<span class="lv"><i class="fa-solid fa-circle"></i>LIVE</span>`+
    (liveFb.length ? liveFb.map(m=>`<span class="it"><span>${m.home}</span><b class="num" data-tsc="${m.id}">${m.hs} - ${m.as}</b><span>${m.away}</span><span class="num" style="color:#5bf08c" data-clk="${m.id}">${getMatchTiming(m).clockDisplay}</span></span>`).join('') : `<span class="it" style="color:var(--muted)"><span>Premier League &middot; La Liga &middot; Serie A</span></span>`)
    +`<span class="rt"><span>${ic('tower-broadcast')} Live Odds</span><span>${ic('lock')} Secure</span><span>${ic('headset')} 24/7 Support</span></span>`;
}
function renderAcct(){
  const u=App.user();
  $('#acct').innerHTML=u
   ?`<div class="panel" style="margin-bottom:12px"><div class="sidehead"><span class="av">${esc(App.initials(u.name))}</span><div><b>${esc(u.name)}</b><small class="num" id="sideBal">${money(u.balance)}</small></div></div>
      <a class="lnk" href="profile.php">${ic('user')}My Profile</a>
      <button class="lnk" data-open-notifs>${ic('bell')}Notifications<span class="badge inl" data-notif-count${App.unread()?'':' hidden'}>${App.unread()>9?'9+':App.unread()}</span></button>
      <button class="lnk" id="logoutBtn">${ic('right-from-bracket')}Log out</button></div>`
   :`<div class="panel" style="margin-bottom:12px"><div class="sidehead"><span class="av">${ic('user')}</span><div><b>Welcome</b><small>Log in to start betting</small></div></div>
      <div style="display:flex;gap:8px;padding:0 4px 4px"><a class="hbtn ghost" style="flex:1" href="login.php">Log in</a><a class="hbtn solid" style="flex:1" href="signup.php">Sign up</a></div></div>`;
}
function renderAll(){renderTabs();renderMarkets();renderSortMenu();renderMatches();renderSlip();renderBets();renderFeed();renderAcct()}

/* views, panels */
function setView(){
  let v=location.hash.slice(1);if(!['home','live','my-bets','casino'].includes(v))v='home';
  S.view=v;
  $$('[data-views]').forEach(el=>el.hidden=!el.dataset.views.split(' ').includes(v));
  $$('[data-nav]').forEach(a=>{const on=a.dataset.nav===v;a.classList.toggle('on',on);if(on)a.setAttribute('aria-current','page');else a.removeAttribute('aria-current')});
  closeMenu();
  if(v === 'my-bets'){
    renderBets();
  }
  if(location.hash==='#live'&&!S.loading){}scrollTo({top:0});
}
function openSlip(){if(isWide())return;const s=$('#slip');s.classList.add('open');s.setAttribute('aria-hidden','false');$('#scrim').classList.add('on');renderBar()}
function closeSlip(){const s=$('#slip');s.classList.remove('open');s.setAttribute('aria-hidden',isWide()?'false':'true');$('#scrim').classList.remove('on');renderBar()}
function openMenu(){$('#side').classList.add('open');$('#menuScrim').classList.add('on')}
function closeMenu(){$('#side').classList.remove('open');$('#menuScrim').classList.remove('on')}
function toggleSort(open){const on=open!==undefined?open:!$('#smenu').classList.contains('on');$('#smenu').classList.toggle('on',on);$('#sortBtn').setAttribute('aria-expanded',on)}

/* events */
document.addEventListener('click',e=>{
  if(!e.target.closest('.tools'))toggleSort(false);
  if(e.target.id==='md'){closeMatch();return}
  if(e.target.id==='showOffModal'){closeShowOff();return}
  if(e.target.id==='slipModal'||e.target.closest('#slipModalClose')){closeSlipDetails();return}
  if(e.target.closest('#btnShowOff')){
    const slipId = e.target.closest('#btnShowOff').dataset.slipId;
    showOffWin(slipId);
    return;
  }
  if(e.target.closest('#btnShareOpenSlip')){shareOpenSlip();return}
  if(e.target.closest('#openSlipCopyCode')){copyOpenSlipCode();return}
  if(e.target.closest('#openSlipCopyLink')){copyOpenSlipLink();return}
  if(e.target.closest('#openSlipSendShare')){sendOpenSlipShare();return}
  if(e.target.closest('[data-open-pop]')){
    openMatch(e.target.closest('[data-open-pop]').dataset.openPop);
    return;
  }
  const legEl = e.target.closest('.leg, [data-open-slip]');
  if(legEl && !e.target.closest('button,a')){
    const idx = legEl.dataset.openSlip || legEl.closest('[data-open-slip]')?.dataset.openSlip;
    if(idx !== undefined && MY_BETS[idx]){
      openSlipDetails(MY_BETS[idx]);
      return;
    }
  }
  const card=e.target.closest('.match');
  if(card&&!e.target.closest('button,a')){openMatch(card.dataset.card);return}
  const t=e.target.closest('button,a');if(!t)return;
  if(t.id==='mdClose'){closeMatch();return}
  if(t.id==='mdSlip'){closeMatch();openSlip();return}
  if(t.dataset.mktcat){mdMktCat=t.dataset.mktcat;renderMd();return}
  if(t.dataset.mdtab){mdTab=t.dataset.mdtab;renderMd();return}
  if(t.dataset.k){toggleSel(t.dataset.k,t.dataset.m,t.dataset.p);return}
  if(t.dataset.fav){const id=+t.dataset.fav;S.fav.has(id)?S.fav.delete(id):S.fav.add(id);Store.set('fav',[...S.fav]);S.anim=false;renderMatches();if(S.sort==='fav'){S.anim=true;renderMatches()}if(mdId)renderMd();return}
  if(t.dataset.sort){S.upcomingLimit=10;S.sort=t.dataset.sort;Store.set('sort',S.sort);S.anim=true;renderSortMenu();renderMatches();toggleSort(false);return}
  if(t.dataset.sport){S.upcomingLimit=10;S.sport=t.dataset.sport;if(S.view!=='live'&&S.view!=='home')location.hash='#home';S.anim=true;renderTabs();renderMatches();if(t.dataset.go){closeMenu();setTimeout(()=>$('#live').scrollIntoView({behavior:'smooth'}),60)}return}
  if(t.dataset.mkt){S.mkt=t.dataset.mkt;S.anim=false;renderMarkets();renderMatches();return}
  if(t.dataset.rm){S.sel=S.sel.filter(s=>s.key!==t.dataset.rm);S.err='';syncSel();renderSlip();if(!S.sel.length)closeSlip();return}
  if(t.dataset.mode){S.mode=t.dataset.mode;S.err='';renderSlip();return}
  if(t.dataset.step){S.stake=Math.max(100,(+S.stake||0)+ +t.dataset.step);S.err='';renderSlip();return}
  if(t.dataset.stake){S.stake=+t.dataset.stake;S.err='';renderSlip();return}
  if(t.dataset.scroll){closeMenu();if(S.view!=='home'&&S.view!=='live')location.hash='#home';setTimeout(()=>document.getElementById(t.dataset.scroll).scrollIntoView({behavior:'smooth'}),40);return}
  if(t.dataset.bonus){App.deposit(true);return}
  switch(t.id){
    case'btnUpcomingLoadMore':
      S.upcomingLimit = (S.upcomingLimit || 10) + 10;
      S.anim = false;
      renderMatches();
      break;
    case'placeBtn':placeBet();break;
    case'clearBtn':S.sel=[];S.err='';syncSel();renderSlip();closeSlip();break;
    case'selbar':openSlip();break;
    case'bkToggle':toggleBk();break;
    case'bkLoad':loadCode();break;
    case'bkShare':shareCode();break;
    case'bkCopy':copyCode();break;
    case'bkCopyLink':copyLink();break;
    case'bkSend':sendCode();break;
    case'slipClose':closeSlip();break;
    case'menuBtn':openMenu();break;
    case'sortBtn':toggleSort();break;
    case'lbBtn':$('#lb').classList.toggle('open');break;
    case'logoutBtn':App.logout();location.href='login.php';break;
    case'soClose':closeShowOff();break;
    case'soCopy':soCopy();break;
    case'soShare':soShare();break;
  }
});
$('#scrim').addEventListener('click',closeSlip);
$('#menuScrim').addEventListener('click',closeMenu);
document.addEventListener('input',e=>{
  if(e.target.id==='bkIn'){bkMsg('')}
  if(e.target.id==='stakeIn'){S.stake=e.target.value;S.err='';updateTotals()}
  if(e.target.id==='q'||e.target.id==='q2'){S.upcomingLimit=10;S.q=e.target.value.trim().toLowerCase();const o=e.target.id==='q'?$('#q2'):$('#q');if(o)o.value=e.target.value;S.anim=false;renderMatches()}
});
document.addEventListener('keydown',e=>{
  if(e.key==='Enter'&&e.target.id==='bkIn'){e.preventDefault();loadCode();return}
  if(e.key==='Escape'){if($('#showOffModal.on')){closeShowOff();return}closeMatch();closeSlipDetails();closeSlip();closeMenu();toggleSort(false)}
  if((e.key==='Enter'||e.key===' ')&&e.target.classList&&e.target.classList.contains('match')){e.preventDefault();openMatch(e.target.dataset.card)}
  if((e.key==='Enter'||e.key===' ')&&e.target.classList&&e.target.classList.contains('leg')){e.preventDefault();const idx=e.target.dataset.openSlip;if(idx!==undefined&&MY_BETS[idx])openSlipDetails(MY_BETS[idx])}
});
addEventListener('hashchange',setView);
addEventListener('resize',()=>{const s=$('#slip');if(isWide()){$('#scrim').classList.remove('on');s.classList.remove('open');s.setAttribute('aria-hidden','false')}else if(!s.classList.contains('open'))s.setAttribute('aria-hidden','true');renderBar()});

/* hero carousel: slides cross-fade in one grid cell; each dot fills over 6s and its animationend advances the slide */
const slides=$$('.slide'),hero=$('#hero'),reduceMotion=matchMedia('(prefers-reduced-motion:reduce)').matches;
let si=0;
$('#dots').innerHTML=slides.map((_,i)=>`<button aria-label="Show slide ${i+1}" data-i="${i}"></button>`).join('');
function showSlide(i,dir){
  const prev=si,n=slides.length;
  si=(i+n)%n;
  hero.classList.toggle('back',dir==='back');
  slides.forEach((s,j)=>{s.classList.toggle('on',j===si);s.classList.toggle('prev',j===prev&&j!==si);if(j===si)s.removeAttribute('aria-hidden');else s.setAttribute('aria-hidden','true')});
  $$('#dots button').forEach((b,j)=>{b.classList.remove('on');if(j===si){void b.offsetWidth;b.classList.add('on')}});
}
$('#dots').addEventListener('click',e=>{const b=e.target.closest('button');if(b){const i=+b.dataset.i;showSlide(i,i<si?'back':'next')}});
$('#dots').addEventListener('animationend',e=>{if(!reduceMotion&&e.target.classList.contains('on'))showSlide(si+1,'next')});
const hPrev=$('#heroPrev'),hNext=$('#heroNext');
if(hPrev)hPrev.addEventListener('click',()=>showSlide(si-1,'back'));
if(hNext)hNext.addEventListener('click',()=>showSlide(si+1,'next'));
let px=null;
hero.addEventListener('pointerdown',e=>{px=e.clientX});
hero.addEventListener('pointerup',e=>{if(px===null)return;const d=e.clientX-px;px=null;if(Math.abs(d)>45)showSlide(si+(d<0?1:-1),d<0?'next':'back')});
hero.addEventListener('pointercancel',()=>{px=null});
showSlide(0);

// Live matches table and match details are kept static after initial load (no automatic background refreshing or table re-rendering)

/* pull to refresh: drag down from the top of the page, release past the threshold to refresh matches, bets and balance (no full reload) */
(function(){
  const el=document.createElement('div');el.id='ptr';el.setAttribute('aria-hidden','true');el.innerHTML='<i class="ptr-spin"></i>';document.body.appendChild(el);
  const sp=el.firstChild,TH=56,MAXP=96;
  let y0=0,x0=0,pull=0,busy=false,track=false,lock=false;
  const top=()=>(window.scrollY||document.documentElement.scrollTop||0)<=0;
  const blocked=()=>busy||document.getElementById('intro')||$('#md.on')||$('#slipModal.on')||$('#showOffModal.on')||$('#slip.open')||$('#side.open')||$('#smenu.on');
  function set(p){el.style.transform='translate(-50%,'+(p-44)+'px)';el.style.opacity=Math.min(1,p/28);sp.style.transform='rotate('+(p*5)+'deg)'}
  function reset(){el.classList.add('rel');el.style.transform='translate(-50%,-44px)';el.style.opacity=0;setTimeout(()=>{el.classList.remove('rel','spin');sp.style.transform='';busy=false},260)}
  function refresh(){
    busy=true;pull=0;
    el.classList.add('rel','spin');el.style.transform='translate(-50%,12px)';el.style.opacity=1;sp.style.transform='';
    try{sessionStorage.setItem('bs_ptr','1')}catch(e){}
    setTimeout(()=>{location.reload()},650);
  }
  document.addEventListener('touchstart',e=>{
    track=false;if(blocked()||!top()||e.touches.length!==1)return;
    y0=e.touches[0].clientY;x0=e.touches[0].clientX;pull=0;lock=false;track=true;el.classList.remove('rel');
  },{passive:true});
  document.addEventListener('touchmove',e=>{
    if(!track)return;
    const t=e.touches[0],dy=t.clientY-y0,dx=Math.abs(t.clientX-x0);
    if(!top()){track=false;if(pull){pull=0;set(0)}return}
    if(dy<=0){if(pull){pull=0;set(0)}return}
    if(!lock){
      if(dy<6&&dx<6)return;
      if(dx>dy){track=false;return}
      lock=true;
    }
    pull=Math.min(MAXP,dy*0.55);set(pull);
    if(e.cancelable)e.preventDefault();
  },{passive:false});
  function end(){
    if(!track)return;track=false;
    if(pull>=TH)refresh();else if(pull>0){pull=0;reset();busy=true}
  }
  document.addEventListener('touchend',end);
  document.addEventListener('touchcancel',end);
})();

/* boot */
App.mountHeader({search:true});
loadDbMatches(false).then(()=>{
  S.loading=false;
  document.body.classList.remove('loading');
  renderAll();
  const urlP = new URLSearchParams(window.location.search);
  const sharedCode = urlP.get('code') || urlP.get('share');
  if (sharedCode) {
    loadCode(sharedCode);
  }
}).catch(()=>{
  S.loading=false;
  document.body.classList.remove('loading');
  renderAll();
});

// Real-Time Live Sync Heartbeat: continuously polls database and triggers API score sync every 6 seconds
setInterval(() => {
  if (!document.hidden && !S.loading) {
    loadDbMatches(true);
  }
}, 6000);

document.addEventListener('visibilitychange', () => {
  if (!document.hidden && !S.loading) {
    loadDbMatches(true);
  }
});
renderTabs();renderMarkets();renderSortMenu();renderMatches();renderSlip();renderAcct();renderTicker();
$('#feed').innerHTML=Array.from({length:4},()=>`<div class="sk" style="height:34px;margin:8px 0"></div>`).join('');
setView();
$('#slip').setAttribute('aria-hidden',isWide()?'false':'true');
setTimeout(()=>{
  S.loading=false;S.anim=true;document.body.classList.remove('loading');
  renderAll();setView();showSlide(0);
  $$('.hero,.feat,.board,.panel').forEach((el,i)=>{el.classList.add('rise');el.style.setProperty('--i',i)});
}, 120);
})();
</script>

<div class="intro-ov" id="intro" role="status" aria-live="polite" aria-label="Loading Stake Prime">
  <div class="field" aria-hidden="true">
    <span style="left:8%;top:14%;font-size:44px;--d:8s"><i class="fa-solid fa-futbol"></i></span>
    <span style="right:10%;top:18%;font-size:36px;--d:10s;--l:-2s"><i class="fa-solid fa-basketball"></i></span>
    <span style="left:12%;bottom:16%;font-size:38px;--d:9s;--l:-4s"><i class="fa-solid fa-table-tennis-paddle-ball"></i></span>
    <span style="right:14%;bottom:14%;font-size:32px;--d:11s;--l:-1s"><i class="fa-solid fa-hockey-puck"></i></span>
    <span style="left:48%;top:7%;font-size:28px;--d:12s;--l:-6s"><i class="fa-solid fa-volleyball"></i></span>
  </div>
  <div class="mark"><i class="fa-solid fa-bolt"></i></div>
  <div class="brand" id="introBrand" aria-label="Stake Prime"></div>
  <p class="tag">Play Smart. Win Big.</p>
  <div class="spin" aria-hidden="true"></div>
  <div class="msg" id="introMsg">Starting up</div>
  <a class="skip" href="#" id="introSkip">Skip intro</a>
</div>
<script>
(function(){
  var ov=document.getElementById('intro'),b=document.getElementById('introBrand'),m=document.getElementById('introMsg');
  if(!window.__bs.showIntro){if(ov&&ov.parentNode)ov.parentNode.removeChild(ov);return}
  'STAKE PRIME'.split('').forEach(function(c,i){var s=document.createElement('span');s.style.setProperty('--i',i);s.textContent=c===' '?'\u00a0':c;b.appendChild(s)});
  var msgs=['Starting up','Loading live odds','Securing your connection','Preparing your bet slip'],k=0;
  var iv=setInterval(function(){k=Math.min(k+1,msgs.length-1);m.textContent=msgs[k]},Math.max(200,Math.round(window.__bs.intro/4)));
  var done=false;
  function finish(){
    if(done)return;done=true;clearInterval(iv);
    ov.classList.add('out');document.body.classList.remove('intro');
    setTimeout(function(){if(ov.parentNode)ov.parentNode.removeChild(ov)},900);
  }
  setTimeout(finish,window.__bs.intro);
  document.getElementById('introSkip').addEventListener('click',function(e){e.preventDefault();finish()});
})();
</script>

</body></html>