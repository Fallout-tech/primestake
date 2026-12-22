/* Shared helpers: storage, accounts, header, deposit dialog, toast. */
// Automatically capture and persist referral code from URL across the site
try {
  const urlP = new URLSearchParams(window.location.search);
  const refCode = urlP.get('ref') || urlP.get('code') || urlP.get('referral');
  if (refCode && refCode.trim()) {
    const cleanRef = refCode.trim().replace(/[^a-zA-Z0-9_-]/g, '').toUpperCase();
    if (cleanRef) localStorage.setItem('rovixo_ref', cleanRef);
  }
} catch (e) {}

window.App=(function(){
  const mem={};
  const Store={
    get(k,d){try{const v=localStorage.getItem('bs_'+k);if(v!==null)return JSON.parse(v)}catch(e){}return k in mem?mem[k]:d},
    set(k,v){mem[k]=v;try{localStorage.setItem('bs_'+k,JSON.stringify(v))}catch(e){}},
    del(k){delete mem[k];try{localStorage.removeItem('bs_'+k)}catch(e){}}
  };
  const $=s=>document.querySelector(s);
  const ic=n=>n==='sp-home'?`<svg class="svg-inline--fa" aria-hidden="true" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M2 8L11.7317 3.13416C11.9006 3.04971 12.0994 3.0497 12.2683 3.13416L22 8" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/><path d="M20 11V19C20 20.1046 19.1046 21 18 21H6C4.89543 21 4 20.1046 4 19V11" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>`:`<i class="fa-solid fa-${n}" aria-hidden="true"></i>`;
  const money=n=>'GHS '+Number(n||0).toLocaleString('en-US',{minimumFractionDigits:2,maximumFractionDigits:2});
  const esc=s=>String(s).replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
  const initials=n=>(n||'?').trim().split(/\s+/).map(w=>w[0]).join('').slice(0,2).toUpperCase();

  async function sha(s){
    try{const b=await crypto.subtle.digest('SHA-256',new TextEncoder().encode(s));return [...new Uint8Array(b)].map(x=>x.toString(16).padStart(2,'0')).join('')}
    catch(e){return 'x'+btoa(unescape(encodeURIComponent(s)))}
  }
  const users=()=>Store.get('users',{});
  const user=()=>{const e=Store.get('session',null);return e?(users()[e]||null):null};
  function save(u){const all=users();all[u.email]=u;Store.set('users',all)}
  async function seed(){
    // Demo seed removed - all user accounts authenticated against MySQL database
  }
  async function signup(d){
    const email=d.email.trim().toLowerCase();
    try {
      const res = await fetch('api/auth.php?action=signup', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({name: d.name.trim(), email, phone: d.phone.trim(), pass: d.pass, ref: d.ref || ''})
      });
      const data = await res.json();
      if (!data.ok) return data;
      save({name: d.name.trim(), email, phone: d.phone.trim(), pass: await sha(d.pass), balance: data.user.balance, joined: Date.now(), vip: false});
      Store.set('session', email);
      return {ok: true};
    } catch (e) {
      console.error('Signup error:', e);
      return {ok: false, field: 'general', msg: 'Could not connect to registration server. Please check your network and try again.'};
    }
  }
  async function login(email,pass){
    email=email.trim().toLowerCase();
    try {
      const res = await fetch('api/auth.php?action=login', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({email, pass})
      });
      const data = await res.json();
      if (!data.ok) return data;
      const u = data.user;
      save({name: u.name, email: u.email, phone: u.phone, pass: await sha(pass), balance: u.balance, joined: Date.now(), vip: u.vip});
      Store.set('session', email);
      return {ok: true};
    } catch (e) {
      const u=users()[email];
      if(!u)return{ok:false,field:'email',msg:'No account found with this email. Sign up to create one.'};
      if(u.pass!==await sha(pass))return{ok:false,field:'pass',msg:'Incorrect password. Check it and try again.'};
      Store.set('session',email);return{ok:true};
    }
  }
  const logout=()=>{
    fetch('api/auth.php?action=logout').catch(()=>{});
    Store.del('session');
  };
  const digits=v=>String(v||'').replace(/\D/g,'');
  const stamp=(t)=>new Date(t||Date.now()).toLocaleString('en-GB',{day:'numeric',month:'short',year:'numeric',hour:'2-digit',minute:'2-digit'});
  function ago(t){
    const s=Math.max(0,Math.round((Date.now()-t)/1000));
    if(s<60)return'Just now';if(s<3600)return Math.floor(s/60)+'m ago';if(s<86400)return Math.floor(s/3600)+'h ago';if(s<172800)return'Yesterday';
    return new Date(t).toLocaleDateString('en-GB',{day:'numeric',month:'short'});
  }
  async function verifyPassword(p){const u=user();return !!u&&!!p&&u.pass===await sha(p)}
  /* Always re-checks the old password, so a new one can never be saved without it. */
  async function changePassword(oldP,newP){
    const u=user();
    if(!u)return{ok:false,field:'old',msg:'Please log in again.'};
    if(!oldP||u.pass!==await sha(oldP))return{ok:false,field:'old',msg:'Current password is incorrect.'};
    if(!newP||newP.length<8)return{ok:false,field:'new',msg:'Use at least 8 characters.'};
    if(newP===oldP)return{ok:false,field:'new',msg:'Choose a password different from your current one.'};
    u.pass=await sha(newP);u.pwChanged=Date.now();save(u);
    notify('account','Password changed','Your password was updated. If this was not you, contact support right away.',{icon:'key',href:'profile.php#settings',cta:'Open security settings',details:[['Change','Password updated'],['When',stamp()],['Account',u.email]]});
    return{ok:true};
  }
  function changePhone(phone){
    const u=user();phone=String(phone||'').trim();
    if(!u)return{ok:false,msg:'Please log in again.'};
    if(digits(phone).length<9)return{ok:false,msg:'Enter a valid phone number.'};
    if(digits(phone)===digits(u.phone))return{ok:false,msg:'That is already your phone number.'};
    const prev=u.phone;u.phone=phone;save(u);
    notify('account','Phone number updated','Your phone number is now '+phone+'. If this was not you, change your password and contact support.',{icon:'phone',href:'profile.php#settings',cta:'Open account settings',details:[['New number',phone],['Previous number',prev||'Not set'],['When',stamp()]]});
    return{ok:true};
  }

  /* notifications: stored per user, newest first */
  const NK=()=>{const u=user();return u?'notifs:'+u.email:null};
  function notifs(){
    const k=NK();if(!k)return[];
    let l=Store.get(k,null);
    if(!Array.isArray(l)){
      const n=Date.now(),H=3600000;
      l=[
        {id:'s1',type:'promo',icon:'gift',title:'Your welcome bonus is waiting',body:'Deposit GHS 300 or more and we match it 100% in free bets, up to GHS 2,500.',time:n-2*H,read:false,href:'profile.php',cta:'Open my wallet',details:[['Offer','100% match in free bets'],['Minimum deposit','GHS 300.00'],['Maximum bonus','GHS 2,500.00']]},
        {id:'s2',type:'bet',icon:'tower-broadcast',title:'Real Madrid vs Barcelona is live',body:'Odds are moving. Open the match to see every market, including correct score.',time:n-5*H,read:false,href:'index.php#live',cta:'Watch live matches',details:[['Match','Real Madrid vs Barcelona'],['League','La Liga'],['Status','Live now'],['New market','Correct score']]},
        {id:'s3',type:'account',icon:'shield-halved',title:'Welcome to Stake Prime',body:'Your account is ready. You can change your password and phone number from your profile.',time:n-26*H,read:false,href:'profile.php#settings',cta:'Open account settings',details:[['Member since',stamp(user().joined)],['Tip','Change your password or phone number any time']]}
      ];
      Store.set(k,l);
    }
    /* rename: notifications saved before the rebrand still say the old name */
    const OLD=['Welcome to Betting Site','Welcome to ROX'+'IVO','Welcome to ROVIXO BET'];
    if(l.some(n=>OLD.includes(n.title))){l.forEach(n=>{if(OLD.includes(n.title))n.title='Welcome to Stake Prime'});Store.set(k,l)}
    return l;
  }
  const saveNotifs=l=>{const k=NK();if(k){Store.set(k,l);refreshBadge();if(nm&&nm.classList.contains('on'))renderN()}};
  const unread=()=>notifs().filter(n=>!n.read).length;
  function notify(type,title,body,o={}){
    const k=NK();if(!k)return;
    const l=notifs();
    l.unshift({id:Date.now().toString(36)+Math.random().toString(36).slice(2,6),type,icon:o.icon||({bet:'receipt',wallet:'wallet',promo:'gift',account:'user'}[type]||'bell'),title,body,time:Date.now(),read:false,href:o.href||null,cta:o.cta||null,details:o.details||[]});
    saveNotifs(l.slice(0,100));
  }
  const badgeText=n=>n>9?'9+':String(n);
  function refreshBadge(){
    const n=unread(),b=document.querySelector('#bell .badge'),bell=document.getElementById('bell');
    if(b){b.textContent=badgeText(n);b.hidden=!n}
    if(bell)bell.setAttribute('aria-label',n?'Notifications, '+n+' unread':'Notifications');
    document.querySelectorAll('[data-notif-count]').forEach(el=>{el.textContent=badgeText(n);el.hidden=!n});
  }
  const bets=()=>{const u=user();if(!u)return[];const l=Store.get('bets:'+u.email,[]);return Array.isArray(l)?l:[]};
  const saveBets=b=>{const u=user();if(u)Store.set('bets:'+u.email,Array.isArray(b)?b:[])};

  function applyTheme(){const t=Store.get('theme','system');const r=document.documentElement;if(t==='light'||t==='dark')r.setAttribute('data-theme',t);else r.removeAttribute('data-theme')}
  applyTheme();

  let tt;
  function toast(msg){
    let t=$('#toast');if(!t){t=document.createElement('div');t.id='toast';t.className='toast';t.setAttribute('role','status');t.setAttribute('aria-live','polite');document.body.appendChild(t)}
    t.innerHTML=ic('circle-check')+'<span></span>';t.querySelector('span').textContent=msg;t.classList.add('on');clearTimeout(tt);tt=setTimeout(()=>t.classList.remove('on'),2600);
  }

  function header(o={}){
    const u=user(),nn=u?unread():0;
    const nav=[['home','Home','sp-home','index.php#home'],['live','Live','satellite-dish','index.php#live'],['my-bets','My Bets','ticket','index.php#my-bets'],['casino','Casino','gamepad','index.php#casino']];
    const right=u
      ?`<button class="bal" id="balBtn" aria-label="Add funds, balance ${money(u.balance)}"><span class="num" id="bal">${money(u.balance)}</span><span class="plus">${ic('plus')}</span></button>
        <button class="dep" id="depBtn">Deposit</button>
        <a class="avl" href="profile.php" aria-label="Open profile"><span class="av">${esc(initials(u.name))}</span></a>`
      :`<a class="hbtn ghost" href="login.php">Log in</a><a class="hbtn solid" href="signup.php">Sign up</a>`;
    return `<div class="wrap${u?' in':''}">
      <a class="logo" href="index.php#home" aria-label="Prime Stake home"><img src="assets/img/prime_stake_icon.svg" alt="Prime Stake" style="width:30px;height:30px;object-fit:contain;flex-shrink:0;border-radius:8px;">
        <span><b>Prime Stake</b><small>Play Smart. Win Big.</small></span></a>
      <nav class="nav" aria-label="Main">${nav.map(n=>`<a href="${n[3]}" data-nav="${n[0]}">${ic(n[2])}${n[1]}</a>`).join('')}</nav>
      ${o.search?`<div class="search"><i class="fa-solid fa-magnifying-glass"></i><input id="q" type="search" placeholder="Search matches, teams, or tournaments" aria-label="Search matches"></div>`:''}
      <div class="spacer"></div>
      ${u?`<button class="ibtn" id="bell" aria-haspopup="dialog" aria-label="${nn?'Notifications, '+nn+' unread':'Notifications'}"><i class="fa-solid fa-bell"></i><span class="badge"${nn?'':' hidden'}>${badgeText(nn)}</span></button>`:''}
      ${right}
    </div>`;
  }
  function mountHeader(o){
    const h=$('#hdr');
    if(h)h.innerHTML=header(o);
    refreshBal();
  }
  function refreshBal(cb){
    const u=user();
    if(!u)return;
    const b=$('#bal'),pfB=$('#pfBal'),sideB=$('#sideBal');
    if(b)b.textContent=money(u.balance);
    if(pfB)pfB.textContent=money(u.balance);
    if(sideB)sideB.textContent=money(u.balance);
    document.querySelectorAll('[data-user-balance]').forEach(el=>el.textContent=money(u.balance));
    const btn=$('#balBtn');
    if(btn)btn.setAttribute('aria-label','Add funds, balance '+money(u.balance));

    fetch('api/auth.php?action=me&email='+encodeURIComponent(u.email)).then(r=>r.json()).then(data=>{
      if(data.ok&&data.user&&data.user.balance!==undefined){
        const dbBal=parseFloat(data.user.balance);
        u.balance=dbBal;
        save(u);
        if(b)b.textContent=money(dbBal);
        if(pfB)pfB.textContent=money(dbBal);
        if(sideB)sideB.textContent=money(dbBal);
        document.querySelectorAll('[data-user-balance]').forEach(el=>el.textContent=money(dbBal));
        if(btn)btn.setAttribute('aria-label','Add funds, balance '+money(dbBal));
        if(typeof cb==='function')cb(dbBal);
      }
    }).catch(()=>{});
  }

  // Continuously sync balance with MySQL database every 4 seconds
  setInterval(()=>{
    if(user()) refreshBal();
  }, 4000);
  if(user()) refreshBal();

  /* notification popup: list, then a detailed view of one notification */
  let nm=null,nView='list',nFilter='all',nId=null,nBack=null;
  const CTA=[['#my-bets','View my bets'],['#live','Watch live matches'],['#settings','Open account settings'],['profile.php','Open my profile']];
  const ctaFor=n=>n.cta||((CTA.find(c=>(n.href||'').includes(c[0]))||[0,'Open'])[1]);
  function buildN(){
    nm=document.createElement('div');nm.className='modal';nm.id='nm';nm.setAttribute('role','dialog');nm.setAttribute('aria-modal','true');nm.setAttribute('aria-labelledby','nT');
    nm.innerHTML='<div class="mdbox nbox" id="nBox"></div>';
    document.body.appendChild(nm);
    nm.addEventListener('click',onN);
  }
  function renderN(){
    const box=$('#nBox');if(!box)return;
    const all=notifs(),un=all.filter(n=>!n.read).length;
    if(nView==='detail'){
      const n=all.find(x=>String(x.id)===nId);
      if(!n){nView='list'}
      else{
        const det=(n.details||[]).map(d=>`<div class="info-row"><span>${esc(d[0])}</span><b>${esc(d[1])}</b></div>`).join('');
        box.innerHTML=`<div class="md-h"><button class="x" data-nback aria-label="Back to notifications">${ic('arrow-left')}</button><span class="lg" id="nT">Notification</span><button class="x" data-nclose aria-label="Close notifications">${ic('xmark')}</button></div>
        <div class="md-scroll"><div class="n-det">
          <span class="nt-ic big ${esc(n.type)}">${ic(n.icon||'bell')}</span>
          <h3>${esc(n.title)}</h3>
          <time class="n-when" title="${esc(stamp(n.time))}">${esc(stamp(n.time))} &middot; ${ago(n.time)}</time>
          <p class="n-body">${esc(n.body)}</p>
          ${det?`<div class="n-dl">${det}</div>`:''}
          <div class="n-acts">
            ${n.href?`<button class="btn" data-ngo="${esc(n.id)}">${esc(ctaFor(n))}${ic('arrow-right')}</button>`:''}
            <div class="two"><button class="btn line" data-ntoggle="${esc(n.id)}">${ic(n.read?'envelope':'envelope-open')}Mark as ${n.read?'unread':'read'}</button>
            <button class="btn line del" data-ndel="${esc(n.id)}">${ic('trash-can')}Delete</button></div>
          </div></div></div>`;
        return;
      }
    }
    const list=all.filter(n=>nFilter==='unread'?!n.read:true);
    box.innerHTML=`<div class="md-h"><span class="lg" id="nT">Notifications${un?' &middot; '+un+' unread':''}</span><button class="x" data-nclose aria-label="Close notifications">${ic('xmark')}</button></div>
    <div class="md-scroll">
      <div class="n-bar"><div class="seg3 two" role="tablist"><button role="tab" aria-selected="${nFilter==='all'}" class="${nFilter==='all'?'on':''}" data-nf="all">All</button><button role="tab" aria-selected="${nFilter==='unread'}" class="${nFilter==='unread'?'on':''}" data-nf="unread">Unread</button></div>
        <button class="n-link" data-nreadall ${un?'':'disabled'}>${ic('check-double')}Mark all read</button></div>
      <div class="n-list">${list.length?list.map(n=>`<button class="n-item${n.read?'':' unread'}" data-nopen="${esc(n.id)}"><span class="nt-ic ${esc(n.type)}">${ic(n.icon||'bell')}</span>
        <span class="n-tx"><b>${esc(n.title)}${n.read?'':'<i class="dot" aria-hidden="true"></i>'}</b><span class="sn">${esc(n.body)}</span><time>${ago(n.time)}</time></span>${ic('chevron-right')}</button>`).join('')
        :`<div class="empty">${ic('bell-slash')}${all.length?'You are all caught up.':'You have no notifications yet.'}</div>`}</div>
    </div>`;
  }
  function openN(){
    if(!user())return;
    if(!nm)buildN();
    nBack=document.activeElement;nView='list';nFilter='all';nId=null;notifs();renderN();
    nm.classList.add('on');document.body.style.overflow='hidden';
    setTimeout(()=>{const c=nm.querySelector('[data-nclose]');if(c)c.focus({preventScroll:true})},60);
  }
  function closeN(){
    if(!nm||!nm.classList.contains('on'))return;
    nm.classList.remove('on');document.body.style.overflow='';
    if(nBack&&nBack.focus)nBack.focus({preventScroll:true});
  }
  function onN(e){
    if(e.target===nm){closeN();return}
    const t=e.target.closest('button');if(!t)return;
    const d=t.dataset;
    if('nclose' in d){closeN();return}
    if('nback' in d){nView='list';renderN();return}
    if(d.nf){nFilter=d.nf;renderN();return}
    if('nreadall' in d){const l=notifs();l.forEach(x=>{x.read=true});saveNotifs(l);toast('All notifications marked as read');return}
    if(d.nopen){const l=notifs(),n=l.find(x=>String(x.id)===d.nopen);if(n){n.read=true;saveNotifs(l)}nId=d.nopen;nView='detail';renderN();const sc=nm.querySelector('.md-scroll');if(sc)sc.scrollTop=0;return}
    if(d.ntoggle){const l=notifs(),n=l.find(x=>String(x.id)===d.ntoggle);if(n){n.read=!n.read;saveNotifs(l)}return}
    if(d.ndel){saveNotifs(notifs().filter(x=>String(x.id)!==d.ndel));nView='list';renderN();toast('Notification deleted');return}
    if(d.ngo){const n=notifs().find(x=>String(x.id)===d.ngo);closeN();if(n&&n.href)location.href=n.href}
  }

  /* deposit dialog */
  let dm,bonusMode=false,afterDeposit=null,activeGateway=null;

  function openActivePaymentLink(url, amount, ref) {
    if (!url) return;
    url = url.replace('{amt}', encodeURIComponent(amount)).replace('{ref}', encodeURIComponent(ref));

    // Copy amount to clipboard for convenience
    try {
      if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(String(amount)).catch(()=>{});
      }
    } catch(e) {}

    // Use window.open (only mark opened if browser actually allowed the popup)
    let opened = false;
    try {
      const w = window.open(url, '_blank', 'noreferrer,noopener');
      if (w && !w.closed && typeof w.closed !== 'undefined') {
        opened = true;
      }
    } catch (e) {}

    // Direct same-tab navigation fallback if popup blockers prevented new window
    if (!opened) {
      window.location.href = url;
    }
  }

  // Pre-load active payment gateway from database
  fetch('api/gateways.php?action=active')
    .then(r => r.json())
    .then(res => {
      if (res && res.ok && res.gateway) {
        activeGateway = res.gateway;
        Store.set('active_gateway', activeGateway);
      }
    }).catch(()=>{});

  function buildModal(){
    dm=document.createElement('div');dm.className='modal';dm.setAttribute('role','dialog');dm.setAttribute('aria-modal','true');dm.setAttribute('aria-labelledby','dmT');
    dm.innerHTML=`<div class="box"><h2 id="dmT">Deposit</h2><p id="dmSub">Submit your deposit request using the active payment method.</p>
      <div id="dmGwInfo" style="margin:8px 0 12px;padding:10px 12px;background:rgba(255,255,255,0.04);border:1px solid var(--line);border-radius:10px;font-size:12px;line-height:1.4;">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:4px;">
          <b style="color:var(--text,#fff);font-size:12px;" id="dmGwName">Payment Gateway</b>
          <span style="font-size:10px;background:var(--green);color:#fff;padding:2px 7px;border-radius:12px;font-weight:700;" id="dmGwBadge">Active Method</span>
        </div>
        <div style="color:var(--muted);font-size:11px;" id="dmGwNotes">Instant payment processing</div>
      </div>
      <div class="amt" id="dmAmt"></div>
      <div class="field"><span>GHS</span><input id="dmIn" type="number" inputmode="decimal" min="10" step="10" value="300" aria-label="Deposit amount"></div>
      <div class="bonus" id="dmBonus" hidden>${ic('gift')}<span>Deposit GHS 300 or more and we match it 100% in free bets, up to GHS 2,500.</span></div>
      <div class="row"><button class="ghost" id="dmCancel">Cancel</button><button class="go" id="dmOk">Proceed to Payment</button></div></div>`;
    document.body.appendChild(dm);
    dm.addEventListener('click',e=>{
      if(e.target===dm||e.target.closest('#dmCancel')){dm.classList.remove('on');return}
      const a=e.target.closest('[data-a]');
      if(a){dm.querySelectorAll('#dmAmt button').forEach(b=>b.classList.toggle('on',b===a));$('#dmIn').value=a.dataset.a;return}
      if(e.target.closest('#dmOk')){
        const currentGw = activeGateway || Store.get('active_gateway', null);
        if (routeActiveGateway(currentGw, bonusMode)) {
          dm.classList.remove('on');
          return;
        }
        const minDep = currentGw && Number(currentGw.min_deposit) > 0 ? Number(currentGw.min_deposit) : 10;
        const maxDep = currentGw && Number(currentGw.max_deposit) > 0 ? Number(currentGw.max_deposit) : 50000;
        const n=+$('#dmIn').value,u=user();
        if(!(n>=minDep)){toast('Minimum deposit is '+money(minDep));return}
        if(n>maxDep){toast('Maximum deposit is '+money(maxDep));return}
        if(!u){return}
        const bonus=bonusMode&&n>=300?Math.min(n,2500):0;
        dm.classList.remove('on');

        const depRef = 'DEP-' + (new Date()).toISOString().slice(0,10).replace(/-/g,'') + '-' + Math.random().toString(36).substring(2,6).toUpperCase();
        const gwSlug = currentGw ? (currentGw.slug || '') : '';
        const gwUrl  = currentGw ? String(currentGw.payment_url || '') : '';
        const isPaypulse = gwSlug === 'paypulse' || gwUrl.includes('checkout.php');
        const isAkwapay = gwSlug === 'akwapay';
        const isVelopay = gwSlug === 'velopay';

        if (isVelopay) {
          toast('Connecting to VeloPay...');
        }

        fetch('api/wallet.php?action=deposit', {
          method: 'POST',
          headers: {'Content-Type': 'application/json'},
          body: JSON.stringify({email: u.email, amount: n, bonus: bonusMode, gateway_id: currentGw ? currentGw.id : null, deposit_ref: depRef}),
          keepalive: true
        }).then(r=>r.json()).then(data=>{
          if (isVelopay) {
            if (data.checkout_url) {
              window.location.href = data.checkout_url;
              return;
            } else {
              toast(data.error || data.msg || 'Unable to initialize VeloPay checkout. Please try again.');
            }
          } else {
            toast(data.msg || 'Deposit request submitted! Waiting for admin approval...');
            if (!isAkwapay && !isPaypulse && !gwUrl && data.checkout_url) {
              window.location.href = data.checkout_url;
              return;
            }
          }
          notify('wallet','Deposit request submitted',money(n)+' deposit request ('+(data.deposit_ref||depRef)+') submitted. Waiting for admin approval.',{icon:'wallet',href:'profile.php',cta:'Open my wallet',details:[['Amount',money(n)],['Method',(currentGw&&currentGw.name)||'Payment']].concat(bonus?[['Bonus requested',money(bonus)]]:[],[['Status','Pending Admin Approval'],['When',stamp()]])});
          if(afterDeposit)afterDeposit(u);
        }).catch(()=>{
          toast(isVelopay ? 'Unable to connect to VeloPay. Please try again.' : 'Deposit request submitted!');
          if(afterDeposit)afterDeposit(u);
        });

        if (isAkwapay) {
          const akwaUrl = `akwapay_checkout.php?ref=${encodeURIComponent(depRef)}&amt=${encodeURIComponent(n)}&phone=${encodeURIComponent(u.phone || '')}`;
          openActivePaymentLink(akwaUrl, n, depRef);
        } else if (isPaypulse) {
          const checkoutUrl = `checkout.php?ref=${encodeURIComponent(depRef)}&amt=${encodeURIComponent(n)}&email=${encodeURIComponent(u.email || '')}&name=${encodeURIComponent(u.name || '')}&phone=${encodeURIComponent(u.phone || '')}`;
          openActivePaymentLink(checkoutUrl, n, depRef);
        } else if (!isVelopay && gwUrl) {
          openActivePaymentLink(gwUrl, n, depRef);
        }
      }
    });
  }

  function routeActiveGateway(gw, bonus){
    if (!gw) return false;
    const slug = String(gw.slug || '').toLowerCase();
    const pUrl = String(gw.payment_url || '');
    const bParam = bonus ? 'bonus=1' : '';
    if (slug === 'manual-momo' || pUrl === 'deposit/' || pUrl.endsWith('/deposit') || pUrl.includes('deposit/index.php')) {
      window.location.href = 'deposit/index.php' + (bParam ? '?' + bParam : '');
      return true;
    }
    if (slug === 'mtn-momo') {
      window.location.href = 'deposit/index.php?network=mtn' + (bParam ? '&' + bParam : '');
      return true;
    }
    if (slug === 'telecel-cash') {
      window.location.href = 'deposit/index.php?network=telecel' + (bParam ? '&' + bParam : '');
      return true;
    }
    return false;
  }

  async function deposit(bonus,cb){
    if(!user()){toast('Create an account to continue');setTimeout(()=>{location.href='signup.php'},700);return}

    // Check active gateway live from server so Admin dashboard toggles apply immediately
    try {
      const r = await fetch('api/gateways.php?action=active&_t=' + Date.now(), { cache: 'no-store' });
      const res = await r.json();
      if (res && res.ok && res.gateway) {
        activeGateway = res.gateway;
        Store.set('active_gateway', activeGateway);
        if (routeActiveGateway(activeGateway, bonus)) return;
      } else {
        activeGateway = null;
        Store.del('active_gateway');
        toast('Deposits are currently unavailable. Please try again later.');
        return;
      }
    } catch (e) {
      const cachedGw = activeGateway || Store.get('active_gateway', null);
      if (!cachedGw) {
        toast('Could not check active payment method. Please check your connection.');
        return;
      }
      if (routeActiveGateway(cachedGw, bonus)) return;
      activeGateway = cachedGw;
    }

    if(!dm)buildModal();
    bonusMode=!!bonus;afterDeposit=cb||null;
    const minDep = Number(activeGateway.min_deposit) > 0 ? Number(activeGateway.min_deposit) : 10;
    const maxDep = Number(activeGateway.max_deposit) > 0 ? Number(activeGateway.max_deposit) : 50000;
    const chips = [minDep, Math.max(minDep, 300), Math.max(minDep, 500), Math.max(minDep, 1000), 2000]
      .filter((v, i, arr) => v >= minDep && v <= maxDep && arr.indexOf(v) === i)
      .slice(0, 4);

    $('#dmBonus').hidden=!bonus;$('#dmT').textContent=bonus?'Claim Welcome Bonus':'Deposit';
    $('#dmAmt').innerHTML=chips.map((v,i)=>`<button data-a="${v}" class="${i===0?'on':''}">${v}</button>`).join('');
    $('#dmIn').min = minDep;
    $('#dmIn').max = maxDep;
    $('#dmIn').value = chips[0] || minDep;

    const gwBox = $('#dmGwInfo');
    if (gwBox) {
      gwBox.style.display = 'block';
      $('#dmGwName').textContent = activeGateway.name || 'Active Payment';
      const cfg = activeGateway.config || {};
      let noteHtml = activeGateway.instructions || '';
      if (cfg.bank && cfg.account) {
        noteHtml = `Bank: <b>${esc(cfg.bank)}</b> &bull; Account: <b>${esc(cfg.account)}</b>` + (cfg.branch ? ` (${esc(cfg.branch)})` : '');
      } else if (cfg.merchant_number) {
        noteHtml = `Number: <b>${esc(cfg.merchant_number)}</b>` + (cfg.merchant_name ? ` (${esc(cfg.merchant_name)})` : '');
      } else if (!noteHtml) {
        noteHtml = `Min: ${money(minDep)} &bull; Max: ${money(maxDep)}`;
      }
      $('#dmGwNotes').innerHTML = noteHtml;
    }
    if ($('#dmOk')) {
      $('#dmOk').textContent = (activeGateway.payment_url || activeGateway.slug === 'paypulse' || activeGateway.slug === 'akwapay' || activeGateway.slug === 'velopay') ? 'Proceed to Payment' : 'Submit Request';
    }

    dm.classList.add('on');setTimeout(()=>$('#dmIn').focus({preventScroll:true}),120);
  }

  /* withdrawal dialog */
  let wm, afterWithdraw = null;

  function buildWithdrawModal() {
    wm = document.createElement('div');
    wm.className = 'modal';
    wm.setAttribute('role', 'dialog');
    wm.setAttribute('aria-modal', 'true');
    wm.setAttribute('aria-labelledby', 'wmT');
    wm.innerHTML = `
      <!-- LOCKED STATE VIEW -->
      <div class="box" id="wmLockedBox" style="max-width:440px;text-align:center;padding:34px 24px;display:none;">
        <div style="width:72px;height:72px;border-radius:50%;background:rgba(245,184,46,0.15);border:2px solid rgba(245,184,46,0.35);display:flex;align-items:center;justify-content:center;margin:0 auto 16px;color:#f5b82e;font-size:30px;">
          <i class="fa-solid fa-lock"></i>
        </div>

        <h2 style="font-family:var(--display);font-size:22px;font-weight:800;color:var(--ink);margin:0 0 10px;letter-spacing:-0.02em;">
          Withdrawal Locked
        </h2>

        <p style="font-size:15px;color:var(--ink);line-height:1.55;margin:0 0 12px;font-weight:700;">
          Deposit and win your first game first before withdraw will be open.
        </p>

        <p style="font-size:13px;color:var(--muted);margin:0 0 24px;font-weight:600;line-height:1.5;">
          To activate cashouts, please complete a deposit and place your winning bet on Stake Prime.
        </p>

        <div style="display:flex;flex-direction:column;gap:10px;">
          <button type="button" class="btn" id="wmGoDeposit" style="width:100%;background:linear-gradient(135deg,#0ab646,#059669);color:#fff;font-weight:800;font-size:14px;padding:12px 18px;border-radius:12px;border:none;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:8px;box-shadow:0 4px 14px rgba(10,182,70,0.35);">
            <i class="fa-solid fa-wallet"></i> Deposit Funds Now
          </button>
          <a href="index.php" class="btn" style="width:100%;background:rgba(255,255,255,0.06);color:var(--ink);border:1px solid var(--line);font-weight:700;font-size:13.5px;padding:11px 18px;border-radius:12px;text-decoration:none;display:flex;align-items:center;justify-content:center;gap:8px;">
            <i class="fa-solid fa-futbol" style="color:var(--green);"></i> Stake a Game Now
          </a>
          <button type="button" class="btn line" id="wmCloseLocked" style="width:100%;border-radius:12px;font-size:12.5px;font-weight:700;padding:10px;color:var(--muted);border:1px solid var(--line);background:transparent;cursor:pointer;">
            Close
          </button>
        </div>
      </div>

      <!-- ACTIVE WITHDRAWAL FORM VIEW -->
      <div class="box" id="wmFormBox" style="max-width:440px;">
        <h2 id="wmT" style="display:flex;align-items:center;gap:8px;">
          ${ic('hand-holding-dollar')} Withdraw Funds
        </h2>
        <p id="wmSub" style="font-size:12px;color:var(--muted);margin-bottom:12px;line-height:1.4;">
          Transfer funds securely to your Mobile Money account. Minimum withdrawal is <b>GHS 1,000.00</b>.
        </p>

        <div style="background:var(--odd);border:1px solid var(--line);border-radius:10px;padding:10px 12px;margin-bottom:14px;display:flex;justify-content:space-between;align-items:center;">
          <span style="font-size:12px;color:var(--muted);">Available balance</span>
          <b class="num" id="wmAvailBal" style="color:var(--green);font-size:16px;">GHS 0.00</b>
        </div>

        <div style="margin-bottom:12px;">
          <label style="display:block;font-size:11px;font-weight:700;text-transform:uppercase;color:var(--muted);margin-bottom:4px;">Payout Network / Rail</label>
          <select id="wmRail" style="width:100%;height:40px;background:var(--odd);border:1px solid var(--line);border-radius:8px;padding:0 10px;color:var(--ink);font-size:13px;font-weight:600;outline:none;">
            <option value="MTN Mobile Money">MTN Mobile Money (MoMo)</option>
            <option value="Telecel Cash">Telecel Cash</option>
            <option value="AirtelTigo Money">AirtelTigo Money (AT Money)</option>
          </select>
        </div>

        <div style="margin-bottom:12px;">
          <label style="display:block;font-size:11px;font-weight:700;text-transform:uppercase;color:var(--muted);margin-bottom:4px;">Mobile Money Phone Number</label>
          <input id="wmAccount" type="tel" inputmode="tel" placeholder="e.g. 0541234567" style="width:100%;height:40px;background:var(--odd);border:1px solid var(--line);border-radius:8px;padding:0 12px;color:var(--ink);font-size:14px;outline:none;">
        </div>

        <div style="margin-bottom:12px;">
          <label style="display:block;font-size:11px;font-weight:700;text-transform:uppercase;color:var(--muted);margin-bottom:4px;">Account Holder Name</label>
          <input id="wmName" type="text" placeholder="e.g. Kwame Mensah" style="width:100%;height:40px;background:var(--odd);border:1px solid var(--line);border-radius:8px;padding:0 12px;color:var(--ink);font-size:14px;outline:none;">
        </div>

        <div style="margin-bottom:12px;">
          <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:4px;">
            <label style="font-size:11px;font-weight:700;text-transform:uppercase;color:var(--muted);">Amount to Withdraw (Min GHS 1,000.00)</label>
            <button type="button" id="wmMaxBtn" style="background:none;border:none;color:var(--green);font-size:11px;font-weight:700;cursor:pointer;padding:0;">All Balance</button>
          </div>
          <div class="field" style="margin-top:0;background:var(--odd);border:1px solid var(--line);">
            <span>GHS</span>
            <input id="wmAmtIn" type="number" inputmode="decimal" min="1000" step="10" value="1000" aria-label="Withdrawal amount" style="color:var(--ink);">
          </div>
          <div class="amt" id="wmQuickAmt" style="margin-top:6px;">
            <button type="button" data-wa="1000" class="on" style="color:inherit;">1,000</button>
            <button type="button" data-wa="2000" style="color:inherit;">2,000</button>
            <button type="button" data-wa="5000" style="color:inherit;">5,000</button>
          </div>
        </div>

        <div class="row" style="margin-top:16px;">
          <button class="ghost" id="wmCancel">Cancel</button>
          <button class="go" id="wmOk" style="background:var(--green);color:#fff;">Request Withdrawal</button>
        </div>
      </div>
    `;
    document.body.appendChild(wm);

    wm.addEventListener('click', e => {
      if (e.target === wm || e.target.closest('#wmCancel') || e.target.closest('#wmCloseLocked')) {
        wm.classList.remove('on');
        return;
      }

      if (e.target.closest('#wmGoDeposit')) {
        wm.classList.remove('on');
        deposit();
        return;
      }

      const qBtn = e.target.closest('[data-wa]');
      if (qBtn) {
        wm.querySelectorAll('#wmQuickAmt button').forEach(b => b.classList.toggle('on', b === qBtn));
        $('#wmAmtIn').value = qBtn.dataset.wa;
        return;
      }

      if (e.target.closest('#wmMaxBtn')) {
        const u = user();
        if (u && u.balance > 0) {
          $('#wmAmtIn').value = Math.max(1000, Math.floor(u.balance));
          wm.querySelectorAll('#wmQuickAmt button').forEach(b => b.classList.remove('on'));
        }
        return;
      }

      if (e.target.closest('#wmOk')) {
        const u = user();
        if (!u) {
          toast('Please log in to withdraw');
          return;
        }

        const amt = parseFloat($('#wmAmtIn').value || 0);
        const rail = $('#wmRail').value;
        const account = ($('#wmAccount').value || '').trim();
        const name = ($('#wmName').value || '').trim() || u.name;

        if (isNaN(amt) || amt < 1000) {
          toast('Minimum withdrawal amount is GHS 1,000.00');
          return;
        }

        if (amt > u.balance) {
          toast(`Insufficient funds. Available: ${money(u.balance)}`);
          return;
        }

        if (!account || account.length < 8) {
          toast('Please enter a valid Mobile Money phone number');
          return;
        }

        const okBtn = $('#wmOk');
        okBtn.disabled = true;
        okBtn.textContent = 'Submitting...';

        fetch('api/wallet.php?action=withdraw', {
          method: 'POST',
          headers: {'Content-Type': 'application/json'},
          body: JSON.stringify({
            email: u.email,
            amount: amt,
            rail: rail,
            account: account,
            name: name
          })
        })
        .then(r => r.json())
        .then(data => {
          okBtn.disabled = false;
          okBtn.textContent = 'Request Withdrawal';
          if (!data.ok) {
            if (data.require_kyc) {
              wm.classList.remove('on');
              toast(data.msg || 'Verification required before withdrawal.', 'error');
              setTimeout(() => {
                openKycModal();
              }, 300);
              return;
            }
            if (data.require_win) {
              wm.classList.remove('on');
              toast(data.msg || 'Withdrawals are locked until you stake and win your first bet.', 'error');
              return;
            }
            toast(data.msg || 'Withdrawal failed', 'error');
            return;
          }

          u.balance = data.balance !== undefined ? data.balance : (u.balance - amt);
          save(u);
          mountHeader({});

          wm.classList.remove('on');
          toast(`Withdrawal of ${money(amt)} submitted! Awaiting admin review.`, 'success');

          notify('wallet', 'Withdrawal Request Submitted', `${money(amt)} withdrawal request (${data.withdrawal_ref || 'pending'}) submitted to ${rail} (${account}). Waiting for admin approval.`, {
            icon: 'hand-holding-dollar',
            href: 'profile.php',
            cta: 'View my wallet',
            details: [
              ['Amount', money(amt)],
              ['Payout Rail', rail],
              ['Account', account],
              ['Status', 'Pending Admin Review'],
              ['When', stamp()]
            ]
          });

          if (afterWithdraw) afterWithdraw(u);
        })
        .catch(err => {
          okBtn.disabled = false;
          okBtn.textContent = 'Request Withdrawal';
          toast('Network error submitting withdrawal');
        });
      }
    });
  }

  async function withdraw(cb) {
    const u = user();
    if (!u) {
      toast('Create an account or log in to withdraw');
      setTimeout(() => { location.href = 'login.php'; }, 700);
      return;
    }

    if (!wm) buildWithdrawModal();
    afterWithdraw = cb || null;

    const lockedBox = wm.querySelector('#wmLockedBox');
    const formBox = wm.querySelector('#wmFormBox');

    let kyc = null;
    try {
      kyc = await fetchUserKyc(u.email);
    } catch(e) {}

    const hasWon = kyc ? !!kyc.has_won_bet : (bets().some(b => b.status === 'won'));
    const isUnlocked = hasWon && (kyc ? kyc.can_withdraw : false);

    if (!isUnlocked) {
      if (lockedBox) lockedBox.style.display = 'block';
      if (formBox) formBox.style.display = 'none';
      wm.classList.add('on');
      toast('Deposit and win your first game first before withdraw will be open', 'warning');
      return;
    }

    if (lockedBox) lockedBox.style.display = 'none';
    if (formBox) formBox.style.display = 'block';

    $('#wmAvailBal').textContent = money(u.balance);
    $('#wmAmtIn').value = 1000;
    if ($('#wmAccount')) $('#wmAccount').value = u.phone || '';
    if ($('#wmName')) $('#wmName').value = u.name || '';

    wm.querySelectorAll('#wmQuickAmt button').forEach((b, i) => b.classList.toggle('on', i === 0));

    wm.classList.add('on');
    setTimeout(() => $('#wmAmtIn').focus({preventScroll: true}), 120);
  }

  document.addEventListener('click',e=>{
    if(e.target.closest('#balBtn,#depBtn'))deposit(false);
    if(e.target.closest('#bell,[data-open-notifs]'))openN();
    if(e.target.closest('[data-open-kyc]'))openKycModal();
  });
  document.addEventListener('keydown',e=>{
    if(e.key==='Escape'){
      if(km && km.classList.contains('on')){closeKycModal();return;}
      if(dm)dm.classList.remove('on');
      if(wm)wm.classList.remove('on');
      closeN();
    }
  });

  let km = null, currentKycData = null, kycPollTimer = null;

  async function fetchUserKyc(email) {
    try {
      const res = await fetch(`api/wallet.php?action=kyc_status&email=${encodeURIComponent(email)}`);
      const data = await res.json();
      if (data && data.ok) {
        return {
          kyc_step: parseInt(data.kyc_step, 10) || 0,
          kyc_status: data.kyc_status || 'unverified',
          kyc_notes: data.kyc_notes || null,
          kyc_submitted_at: data.kyc_submitted_at || null,
          has_deposited: !!data.has_deposited,
          has_won_bet: !!data.has_won_bet,
          won_bets_count: parseInt(data.won_bets_count, 10) || 0,
          total_bets: parseInt(data.total_bets, 10) || 0,
          can_withdraw: !!data.can_withdraw
        };
      }
    } catch(e) {}
    return { kyc_step: 0, kyc_status: 'unverified', kyc_notes: null, kyc_submitted_at: null, has_deposited: false, has_won_bet: false, won_bets_count: 0, total_bets: 0, can_withdraw: false };
  }

  function startKycStagePayment(stage) {
    const u = user();
    if (!u) {
      toast('Please log in to proceed with verification.');
      return;
    }
    executeKycPayment(stage, 300, 'gateway');
  }

  async function executeKycPayment(stage, amount, method) {
    const u = user();
    if (!u) return;

    toast(`Preparing Stage ${stage} verification payment...`, 'info');

    try {
      const res = await fetch('api/wallet.php?action=pay_kyc_stage', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
          email: u.email,
          stage: stage,
          amount: 300,
          method: 'gateway'
        })
      });
      const data = await res.json();

      if (!data.ok) {
        toast(data.msg || 'Payment initiation failed', 'error');
        return;
      }

      if (data.redirect_same_tab && data.checkout_url) {
        toast(data.msg || `Opening ${data.gateway_name || 'payment method'} for Stage ${stage}...`, 'info');
        window.location.href = data.checkout_url;
        return;
      }

      toast(data.msg || ('Opening ' + (data.gateway_name || 'payment checkout') + '...'), 'info');
      if (data.checkout_url) {
        openActivePaymentLink(data.checkout_url, 300, data.deposit_ref);
      }
      if (typeof window.loadMyKycStatus === 'function') {
        window.loadMyKycStatus();
      }
    } catch(e) {
      console.error('Error executing KYC payment:', e);
      toast('Network error processing verification payment.', 'error');
    }
  }

  async function cancelKycPayment(stage) {
    const u = user();
    if (!u) return;
    try {
      toast('Cancelling pending payment...', 'info');
      const res = await fetch('api/wallet.php?action=cancel_kyc_payment', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ email: u.email })
      });
      const data = await res.json();
      if (data.ok) {
        toast('Payment reset. You can now retry verification.', 'success');
        if (typeof window.loadMyKycStatus === 'function') {
          window.loadMyKycStatus();
        }
      } else {
        toast(data.msg || 'Unable to cancel payment.', 'error');
      }
    } catch(e) {
      toast('Failed to cancel verification payment.', 'error');
    }
  }

  function openKycModal() {
    const u = user();
    if (!u) {
      toast('Please log in to access account verification.');
      setTimeout(() => { location.href = 'login.php'; }, 700);
      return;
    }

    if (window.location.pathname.endsWith('profile.php')) {
      const el = document.getElementById('verification');
      if (el) {
        el.scrollIntoView({ behavior: 'smooth' });
        el.classList.add('pulse-highlight');
        setTimeout(() => el.classList.remove('pulse-highlight'), 1200);
      }
    } else {
      window.location.href = 'profile.php#verification';
    }
  }

  function closeKycModal() {
    // Portal overlay removed - verification lives directly in profile
  }

  // Check URL hash on page load
  try {
    if (window.location.hash === '#verification') {
      setTimeout(openKycModal, 350);
    }
  } catch(e) {}

  /* PWA Add to Homescreen prompt handling */
  let deferredPrompt = null;
  window.addEventListener('beforeinstallprompt', e => {
    e.preventDefault();
    deferredPrompt = e;
  });

  function installApp() {
    if (deferredPrompt) {
      deferredPrompt.prompt();
      deferredPrompt.userChoice.then(() => { deferredPrompt = null; });
    } else {
      toast('Tap your browser menu or Share button, then choose "Add to Home Screen"');
    }
  }

  return{Store,ic,money,esc,initials,users,user,save,seed,signup,login,logout,bets,saveBets,toast,header,mountHeader,refreshBal,deposit,withdraw,applyTheme,verifyPassword,changePassword,changePhone,notifs,saveNotifs,unread,notify,refreshBadge,openNotifications:openN,installApp,openKycModal,closeKycModal,startKycStagePayment,cancelKycPayment};
})();

/* Register PWA Service Worker */
if ('serviceWorker' in navigator) {
  window.addEventListener('load', () => {
    navigator.serviceWorker.register('sw.js').catch(() => {});
  });
}
