<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title>Log in - Stake Prime</title>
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
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Sora:wght@600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap">
<link rel="stylesheet" href="styles.css?v=3.1">
<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/js/all.min.js" defer crossorigin="anonymous"></script>
</head>
<body>
<div class="auth">
  <section class="auth-art" aria-hidden="true">
    <i class="fa-solid fa-crown art"></i>
    <h1>Welcome back to <em>Stake Prime</em></h1>
    <p>Pick up where you left off. Electric live odds, fast payouts and your bet history are waiting.</p>
    <ul>
      <li><i class="fa-solid fa-gauge-high"></i>Withdrawals processed fast</li>
      <li><i class="fa-solid fa-satellite-dish"></i>Live betting on 12 matches right now</li>
      <li><i class="fa-solid fa-user-shield"></i>Your account is protected</li>
    </ul>
  </section>
  <main class="auth-main">
    <div class="auth-top">
      <a class="back" href="index.php"><i class="fa-solid fa-arrow-left"></i>Back to home</a>
      <a class="logo" href="index.php" aria-label="Prime Stake home"><img src="assets/img/prime_stake_icon.svg" alt="Prime Stake" style="width:28px;height:28px;object-fit:contain;margin-right:6px;vertical-align:middle;border-radius:7px;"><span><b>Prime Stake</b></span></a>
    </div>
    <div class="auth-card">
      <h1>Log in</h1>
      <p>Enter your details to access your account.</p>
      <form id="form" novalidate>
        <div class="f">
          <label for="email">Email</label>
          <div class="inp" id="wEmail"><i class="fa-solid fa-envelope l"></i><input id="email" name="email" type="email" inputmode="email" autocomplete="email" placeholder="Enter your email"></div>
          <p class="fe" id="eEmail"></p>
        </div>
        <div class="f">
          <label for="pass">Password</label>
          <div class="inp" id="wPass"><i class="fa-solid fa-lock l"></i><input id="pass" name="pass" type="password" autocomplete="current-password" placeholder="Enter your password"><button type="button" class="eye" id="eye" aria-label="Show password"><i class="fa-solid fa-eye"></i></button></div>
          <p class="fe" id="ePass"></p>
        </div>
        <button class="btn" id="go" type="submit"><span id="goT">Log in</span><i class="fa-solid fa-arrow-right"></i></button>
      </form>
      <p class="alt">New here? <a href="signup.php">Create an account</a></p>
    </div>
  </main>
</div>
<script src="app.js"></script>
<script>
(function(){
  const $=s=>document.querySelector(s);
  const rawNext = new URLSearchParams(location.search).get('next') || '';
  const safeNext = (rawNext && !/^(https?:)?\/\//i.test(rawNext) && !rawNext.includes('..')) ? rawNext : 'index.php';

  if(App.user()){
    if (rawNext) {
      fetch('api/auth.php?action=me&strict=1').then(r=>r.json()).then(d=>{
        if (d && d.ok && d.user) {
          location.replace(safeNext);
        } else {
          App.Store.del('session');
        }
      }).catch(()=>{});
    } else {
      location.replace('index.php');
      return;
    }
  }
  function err(f,msg){const w=f==='email'?'#wEmail':'#wPass',e=f==='email'?'#eEmail':'#ePass';$(w).classList.toggle('bad',!!msg);$(e).textContent=msg||''}
  $('#eye').addEventListener('click',()=>{const p=$('#pass'),show=p.type==='password';p.type=show?'text':'password';$('#eye').innerHTML='<i class="fa-solid fa-'+(show?'eye-slash':'eye')+'"></i>';$('#eye').setAttribute('aria-label',show?'Hide password':'Show password')});
  $('#form').addEventListener('submit',async e=>{
    e.preventDefault();
    const email=$('#email').value.trim(),pass=$('#pass').value;
    err('email','');err('pass','');
    let bad=false;
    if(!/^\S+@\S+\.\S+$/.test(email)){err('email','Enter a valid email address.');bad=true}
    if(!pass){err('pass','Enter your password.');bad=true}
    if(bad)return;
    const b=$('#go');b.disabled=true;$('#goT').textContent='Logging in';
    const r=await App.login(email,pass);
    if(!r.ok){err(r.field,r.msg);b.disabled=false;$('#goT').textContent='Log in';return}
    $('#goT').textContent='Welcome back';
    setTimeout(()=>{document.body.style.transition='opacity .35s';document.body.style.opacity='0';setTimeout(()=>{location.href=safeNext},330)},350);
  });
})();
</script>
</body>
</html>
