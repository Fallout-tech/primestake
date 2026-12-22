<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title>Sign up - Stake Prime</title>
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
    <h1>100% up to <em>GHS 2,500</em></h1>
    <p>Join Stake Prime and get your first deposit matched in free bets.</p>
    <ul>
      <li><i class="fa-solid fa-gem"></i>Welcome bonus on your first deposit</li>
      <li><i class="fa-solid fa-gauge-high"></i>Instant deposits &amp; fast withdrawals</li>
      <li><i class="fa-solid fa-headphones-simple"></i>24/7 support</li>
    </ul>
  </section>
  <main class="auth-main">
    <div class="auth-top">
      <a class="back" href="index.php"><i class="fa-solid fa-arrow-left"></i>Back to home</a>
      <a class="logo" href="index.php" aria-label="Prime Stake home"><img src="assets/img/prime_stake_icon.svg" alt="Prime Stake" style="width:28px;height:28px;object-fit:contain;margin-right:6px;vertical-align:middle;border-radius:7px;"><span><b>Prime Stake</b></span></a>
    </div>
    <div class="auth-card" id="authCard">
      <h1>Create your account</h1>
      <p>It takes less than a minute.</p>
      <div id="genErr" style="display:none;background:rgba(235,87,87,0.14);border:1px solid rgba(235,87,87,0.35);color:#ff6b6b;padding:11px 15px;border-radius:10px;margin-bottom:14px;font-size:12.5px;font-weight:600;text-align:center;"></div>
      <form id="form" novalidate>
        <div class="f">
          <label for="name">Full name</label>
          <div class="inp" id="wName"><i class="fa-solid fa-user l"></i><input id="name" type="text" autocomplete="name" placeholder="Enter your full name"></div>
          <p class="fe" id="eName"></p>
        </div>
        <div class="f">
          <label for="email">Email</label>
          <div class="inp" id="wEmail"><i class="fa-solid fa-envelope l"></i><input id="email" type="email" inputmode="email" autocomplete="email" placeholder="Enter your email"></div>
          <p class="fe" id="eEmail"></p>
        </div>
        <div class="f">
          <label for="phone">Phone number</label>
          <div class="inp" id="wPhone"><i class="fa-solid fa-phone l"></i><input id="phone" type="tel" inputmode="tel" autocomplete="tel" placeholder="Enter your phone number"></div>
          <p class="fe" id="ePhone"></p>
        </div>
        <div class="f">
          <label for="pass">Password</label>
          <div class="inp" id="wPass"><i class="fa-solid fa-lock l"></i><input id="pass" type="password" autocomplete="new-password" placeholder="Enter password (min. 8 characters)"><button type="button" class="eye" id="eye" aria-label="Show password"><i class="fa-solid fa-eye"></i></button></div>
          <div class="meter" id="meter" aria-hidden="true"><i></i><i></i><i></i><i></i></div>
          <p class="fe" id="ePass"></p>
        </div>
        <div class="f">
          <label for="pass2">Confirm password</label>
          <div class="inp" id="wPass2"><i class="fa-solid fa-lock l"></i><input id="pass2" type="password" autocomplete="new-password" placeholder="Confirm your password"></div>
          <p class="fe" id="ePass2"></p>
        </div>
        <div class="f" id="refFieldWrap">
          <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:4px;">
            <label for="ref" style="margin:0;">Referral code <span style="font-size:11px;font-weight:normal;opacity:0.65;">(Optional)</span></label>
            <span id="refBadge" style="display:none;font-size:10px;font-weight:700;color:#0ab646;background:rgba(10,182,70,0.14);padding:2px 8px;border-radius:6px;"><i class="fa-solid fa-check"></i> Code Applied</span>
          </div>
          <div class="inp" id="wRef"><i class="fa-solid fa-ticket l"></i><input id="ref" type="text" autocomplete="off" placeholder="e.g. SUB-ALEX (Optional)"></div>
          <p class="fe" id="eRef"></p>
        </div>
        <label class="chk" for="age"><input id="age" type="checkbox"><span>I am 18 or older and I accept the terms and the responsible gambling policy.</span></label>
        <p class="fe" id="eAge" style="margin:-6px 0 10px"></p>
        <button class="btn" id="go" type="submit"><span id="goT">Create account</span><i class="fa-solid fa-arrow-right"></i></button>
      </form>
      <p class="alt">Already have an account? <a href="login.php">Log in</a></p>
    </div>
    <div class="auth-card" id="alreadyLoggedInCard" style="display:none;text-align:center;">
      <i class="fa-solid fa-circle-user" style="font-size:48px;color:#0ab646;margin-bottom:14px;"></i>
      <h2 style="margin:0 0 8px;">Already Logged In</h2>
      <p style="margin:0 0 20px;color:#94a3b8;font-size:13px;">You are currently signed in as <b id="loggedInUserEmail" style="color:#fff;"></b>.</p>
      <div style="display:flex;gap:10px;justify-content:center;flex-wrap:wrap;">
        <a href="index.php" class="btn" style="flex:1;min-width:140px;">Go to Home</a>
        <button type="button" class="btn" id="switchAccountBtn" style="flex:1;min-width:140px;background:rgba(255,255,255,0.08);border:1px solid rgba(255,255,255,0.2);"><i class="fa-solid fa-right-from-bracket"></i> Log Out &amp; Sign Up</button>
      </div>
    </div>
  </main>
</div>
<script src="app.js"></script>
<script>
(function(){
  const $=s=>document.querySelector(s);
  const curUser = App.user();
  if (curUser) {
    const ac = $('#authCard');
    const al = $('#alreadyLoggedInCard');
    const em = $('#loggedInUserEmail');
    if (ac && al) {
      ac.style.display = 'none';
      al.style.display = 'block';
      if (em) em.textContent = curUser.email || curUser.name || 'Current User';
      const switchBtn = $('#switchAccountBtn');
      if (switchBtn) {
        switchBtn.addEventListener('click', () => {
          App.logout();
          al.style.display = 'none';
          ac.style.display = 'block';
        });
      }
      return;
    }
  }

  const urlParams = new URLSearchParams(window.location.search);
  let savedRef = '';
  try { savedRef = localStorage.getItem('rovixo_ref') || ''; } catch(e){}
  const activeRef = (urlParams.get('ref') || urlParams.get('code') || urlParams.get('referral') || savedRef || '').trim().toUpperCase();
  if (activeRef) {
    try { localStorage.setItem('rovixo_ref', activeRef); } catch(e){}
  }
  const refIn = $('#ref');
  const refBadge = $('#refBadge');
  if (refIn && activeRef) {
    refIn.value = activeRef;
    if (refBadge) refBadge.style.display = 'inline-flex';
  }

  const W={name:['#wName','#eName'],email:['#wEmail','#eEmail'],phone:['#wPhone','#ePhone'],pass:['#wPass','#ePass'],pass2:['#wPass2','#ePass2'],ref:['#wRef','#eRef'],age:[null,'#eAge']};
  function err(f,msg){
    const pair = W[f];
    if (!pair) {
      const banner = $('#genErr');
      if (banner) {
        banner.textContent = msg || 'An error occurred. Please check your details.';
        banner.style.display = msg ? 'block' : 'none';
      }
      return;
    }
    const [w, e] = pair;
    if (w && $(w)) $(w).classList.toggle('bad', !!msg);
    if (e && $(e)) $(e).textContent = msg || '';
  }

  $('#eye').addEventListener('click',()=>{const p=$('#pass'),show=p.type==='password';p.type=show?'text':'password';$('#eye').innerHTML='<i class="fa-solid fa-'+(show?'eye-slash':'eye')+'"></i>';$('#eye').setAttribute('aria-label',show?'Hide password':'Show password')});
  function strength(p){let s=0;if(p.length>=8)s++;if(/[A-Z]/.test(p)&&/[a-z]/.test(p))s++;if(/\d/.test(p))s++;if(/[^A-Za-z0-9]/.test(p)||p.length>=12)s++;return s}
  $('#pass').addEventListener('input',e=>{
    const s=e.target.value?strength(e.target.value):0,col=['var(--line)','#d83a3a','#ef6a12','#f5b82e','#14a049'][s];
    document.querySelectorAll('#meter i').forEach((b,i)=>b.style.background=i<s?col:'var(--line)');
  });

  $('#form').addEventListener('submit',async e=>{
    e.preventDefault();
    const banner = $('#genErr');
    if (banner) banner.style.display = 'none';
    Object.keys(W).forEach(k=>err(k,''));

    const typedRef = $('#ref') ? $('#ref').value.trim().toUpperCase() : '';
    const d={
      name:$('#name').value.trim(),
      email:$('#email').value.trim(),
      phone:$('#phone').value.trim(),
      pass:$('#pass').value,
      ref: typedRef || activeRef || ''
    };
    let bad=false;const f=(k,m)=>{err(k,m);bad=true};
    if(d.name.length<2)f('name','Enter your full name.');
    if(!/^\S+@\S+\.\S+$/.test(d.email))f('email','Enter a valid email address.');
    if(d.phone.replace(/\D/g,'').length<9)f('phone','Enter a valid phone number.');
    if(d.pass.length<8)f('pass','Use at least 8 characters.');
    if($('#pass2').value!==d.pass)f('pass2','The passwords do not match.');
    if(!$('#age').checked)f('age','You must confirm you are 18 or older.');
    if(bad)return;

    const b=$('#go');b.disabled=true;$('#goT').textContent='Creating account';
    try {
      const r=await App.signup(d);
      if(!r || !r.ok){
        err((r && r.field) || 'general', (r && r.msg) || 'Failed to create account.');
        b.disabled=false;
        $('#goT').textContent='Create account';
        return;
      }
      $('#goT').textContent='Account created';
      setTimeout(()=>{document.body.style.transition='opacity .35s';document.body.style.opacity='0';setTimeout(()=>{location.href='index.php'},330)},450);
    } catch(errEx) {
      err('general', 'Network error or server unavailable. Please try again.');
      b.disabled=false;
      $('#goT').textContent='Create account';
    }
  });
})();
</script>
</body>
</html>
