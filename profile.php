<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title>Profile - Stake Prime</title>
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
<body class="loading">
<header class="hdr" id="hdr"></header>
<main class="wrap pf" id="pf" aria-live="polite">
  <div class="pf-hero skel" style="min-height:110px"></div>
  <div class="pf-grid"><div class="panel skel" style="min-height:170px"></div><div class="panel skel" style="min-height:170px"></div></div>
</main>
<div class="modal" id="slipModal" role="dialog" aria-modal="true" aria-labelledby="slipModalTitle"><div class="mdbox slip-box" id="slipModalBox"></div></div>
<script src="app.js?v=3.2"></script>
<script>
(function(){
  const {Store,ic,money,esc}=App;
  const $=s=>document.querySelector(s);
  const u0=App.user();
  if(!u0){location.replace('login.php');return}
  App.mountHeader({});

  let MY_BETS = [];
  let MY_WITHDRAWALS = [];
  let MY_KYC = { kyc_step: 0, kyc_status: 'unverified', kyc_submitted_at: null, kyc_notes: null, has_won_bet: false, won_bets_count: 0, can_withdraw: false };
  let activeSlip = null;

  async function loadMyKycStatus() {
    try {
      const u = App.user();
      if (!u || !u.email) return;
      const res = await fetch(`api/wallet.php?action=kyc_status&email=${encodeURIComponent(u.email)}`);
      const data = await res.json();
      if (data && data.ok) {
        const oldStep = MY_KYC.kyc_step;
        const oldStatus = MY_KYC.kyc_status;
        MY_KYC = {
          kyc_step: parseInt(data.kyc_step, 10) || 0,
          kyc_status: data.kyc_status || 'unverified',
          kyc_submitted_at: data.kyc_submitted_at,
          kyc_notes: data.kyc_notes,
          has_won_bet: !!data.has_won_bet,
          won_bets_count: parseInt(data.won_bets_count, 10) || 0,
          can_withdraw: !!data.can_withdraw
        };
        u.kyc_step = MY_KYC.kyc_step;
        u.kyc_status = MY_KYC.kyc_status;
        u.has_won_bet = MY_KYC.has_won_bet;
        App.save(u);
        if (oldStep !== MY_KYC.kyc_step || oldStatus !== MY_KYC.kyc_status) {
          render();
        }
      }
    } catch(e) {}
  }
  window.loadMyKycStatus = loadMyKycStatus;

  async function loadMyBets() {
    try {
      const u = App.user();
      if (!u || !u.email) return;
      const res = await fetch(`api/bets.php?action=my_bets&email=${encodeURIComponent(u.email)}`);
      const data = await res.json();
      if (data && data.ok && Array.isArray(data.bets)) {
        MY_BETS = data.bets;
        App.saveBets(data.bets);
        if (MY_BETS.some(b => b.status === 'won')) {
          MY_KYC.has_won_bet = true;
        }
      }
    } catch(e) {}
  }

  async function loadMyWithdrawals() {
    try {
      const u = App.user();
      if (!u || !u.email) return;
      const res = await fetch(`api/wallet.php?action=my_withdrawals&email=${encodeURIComponent(u.email)}`);
      const data = await res.json();
      if (data && data.ok && Array.isArray(data.withdrawals)) {
        MY_WITHDRAWALS = data.withdrawals;
      }
    } catch(e) {}
  }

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

  function showOffWin(slipId) {
    const slip = activeSlip || MY_BETS.find(b => String(b.id) === String(slipId) || String(b.slip_ref) === String(slipId));
    if (!slip) return;

    const isWon = slip.status === 'won';
    const payout = slip.actual_return || slip.potential_return || slip.ret || 0;
    const slipRef = slip.slip_ref || ('SLIP-' + (slip.id || 'WON'));
    const totalOdds = (slip.total_odds || slip.odds || 1.0);

    const bragText = isWon
      ? `🏆 Boom! Just won GHS ${parseFloat(payout).toFixed(2)} on Stake Prime! 🔥\nSlip #${slipRef} (${parseFloat(totalOdds).toFixed(2)}x Odds)\nPlay Smart. Win Big at Stake Prime!`
      : `🎯 Check out my betslip on Stake Prime! (Potential return: GHS ${parseFloat(payout).toFixed(2)})\nSlip #${slipRef} 🏆`;

    if (navigator.share) {
      navigator.share({
        title: '🏆 My Win on Stake Prime!',
        text: bragText,
        url: window.location.origin + window.location.pathname.replace('profile.php', 'index.php') + '#my-bets'
      }).catch(() => {});
    }

    if (navigator.clipboard && navigator.clipboard.writeText) {
      navigator.clipboard.writeText(bragText).catch(() => {});
    }

    const btn = $('#btnShowOff');
    if (btn) {
      const origHtml = btn.innerHTML;
      btn.innerHTML = `<i class="fa-solid fa-trophy tr-cup"></i> Win Copied! Share Anywhere 🏆`;
      btn.style.filter = 'brightness(1.18)';
      setTimeout(() => {
        if (btn) {
          btn.innerHTML = origHtml;
          btn.style.filter = '';
        }
      }, 2800);
    }

    App.toast('🏆 Win copied to clipboard! Ready to show off with friends!');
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
    const placedTimeStr = new Date(x.time || x.created_at || Date.now()).toLocaleString([], {
      day: 'numeric',
      month: 'short',
      year: 'numeric',
      hour: '2-digit',
      minute: '2-digit'
    });

    const stBadge = isWon
      ? `<span class="st-badge win"><i class="fa-solid fa-check"></i> Won</span>`
      : (isLost
        ? `<span class="st-badge lose"><i class="fa-solid fa-xmark"></i> Lost</span>`
        : `<span class="st-badge pending"><i class="fa-regular fa-clock"></i> In Progress</span>`);

    const heroHtml = isWon
      ? `<div class="slip-detail-hero won">
          <div class="hero-cup"><i class="fa-solid fa-trophy"></i></div>
          <h3>CONGRATULATIONS!</h3>
          <p>This betslip was settled as a winning ticket!</p>
          <div class="payout-num">+${money(retVal)}</div>
          <small style="color:#fef08a;font-weight:700;">Credited to Wallet Balance</small>
        </div>`
      : (isLost
        ? `<div class="slip-detail-hero" style="background:linear-gradient(135deg,#1f1315,#2a1215);">
            <div class="hero-cup" style="background:rgba(235,87,87,.15);border-color:rgba(235,87,87,.3);color:#eb5757;"><i class="fa-solid fa-ticket"></i></div>
            <h3>Bet Settled</h3>
            <p>Not a winning ticket this time. Better luck on the next one!</p>
            <div class="payout-num" style="color:var(--muted);font-size:22px;">GHS 0.00</div>
          </div>`
        : `<div class="slip-detail-hero">
            <div class="hero-cup" style="background:rgba(91,240,140,.12);border-color:rgba(91,240,140,.3);color:#5bf08c;"><i class="fa-solid fa-tower-broadcast"></i></div>
            <h3>In Play / Open</h3>
            <p>Match is underway or scheduled. Potential payout:</p>
            <div class="payout-num">${money(retVal)}</div>
            <small style="color:var(--muted);">Total Odds: ${totalOddsVal}</small>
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
          : `<span class="st-badge pending"><i class="fa-regular fa-clock"></i> Active</span>`);

      return `
        <div class="slip-leg-card${legCardCls}">
          <div class="slip-leg-header">
            <span>Leg ${idx + 1} &middot; ${esc(mktLabel)}</span>
            ${badge}
          </div>
          <div class="slip-leg-pick">
            <span>${esc(pText)}</span>
            <b class="num" style="color:${legRes === 'win' ? '#0ab646' : 'var(--ink)'};">@ ${oVal}</b>
          </div>
          <div class="slip-leg-match">
            <i class="fa-solid fa-futbol" style="font-size:10px;margin-right:4px;color:var(--muted)"></i>${esc(hText)} vs ${esc(aText)}
          </div>
        </div>
      `;
    }).join('');

    box.innerHTML = `
      <div class="md-h">
        <span class="pill ${isWon ? 'pill-finished' : (isOpen ? 'pill-upcoming' : '')}">${esc(x.mode === 'single' ? 'Single' : 'Multiplier')}</span>
        <span class="lg" id="slipModalTitle">Slip #${esc(x.slip_ref || x.id)}</span>
        ${stBadge}
        <button class="x" id="slipModalClose" aria-label="Close betslip details"><i class="fa-solid fa-xmark"></i></button>
      </div>
      ${heroHtml}
      <div class="slip-scroll">
        <div style="font-weight:800;font-size:12px;text-transform:uppercase;letter-spacing:.05em;color:var(--muted);margin-top:4px;">
          Selections (${(x.legs || []).length})
        </div>
        ${legsHtml}

        <div class="slip-meta-grid">
          <div class="slip-meta-item"><span>Total Stake</span><b>${money(stakeVal)}</b></div>
          <div class="slip-meta-item"><span>Total Odds</span><b>${totalOddsVal}</b></div>
          <div class="slip-meta-item"><span>Potential Return</span><b>${money(isWon ? retVal : (x.potential_return || x.ret || 0))}</b></div>
          <div class="slip-meta-item"><span>Placed Date</span><b style="font-size:11.5px">${placedTimeStr}</b></div>
        </div>

        <button class="btn-show-off" id="btnShowOff" data-slip-id="${esc(x.id || x.slip_ref)}">
          <i class="fa-solid fa-trophy tr-cup"></i> Show Off Win
        </button>
      </div>
    `;
  }

  function render(){
    pwOld='';
    const u=App.user(),bets=App.bets();
    MY_BETS = bets || [];
    const staked=bets.reduce((a,b)=>a+b.stake,0),ret=bets.reduce((a,b)=>a+b.ret,0);
    const joined=new Date(u.joined).toLocaleDateString('en-GB',{month:'long',year:'numeric'});
    const theme=Store.get('theme','system');
    $('#pf').innerHTML=`
    <section class="pf-hero rise" style="--i:0">
      <span class="big">${esc(App.initials(u.name))}</span>
      <div style="min-width:0"><h1>${esc(u.name)}${u.vip?'<span class="vip">VIP</span>':''}</h1><p>${esc(u.email)}</p><p>Member since ${joined}</p></div>
      <div class="out"><a href="index.php">${ic('compass')}Home</a><button data-open-notifs>${ic('bell')}Alerts<span class="badge inl" data-notif-count${App.unread()?'':' hidden'}>${App.unread()>9?'9+':App.unread()}</span></button><button id="logout">${ic('right-from-bracket')}Log out</button></div>
    </section>

    <div class="pf-grid">
      <section class="panel wallet rise" style="--i:1">
        <h2 class="card-t">${ic('coins')}Wallet</h2>
        <div><small>Available balance</small><div class="amt-big num" id="pfBal">${money(u.balance)}</div></div>
        <div class="row" style="margin:0;gap:8px;display:flex;flex-wrap:wrap;"><button class="go" id="pfDep" style="flex:1;min-width:100px;min-height:42px;border-radius:10px;font-weight:700;background:var(--green);color:#fff">${ic('plus')} Deposit</button>
        <button class="btn" id="pfWithdraw" style="flex:1;min-width:100px;min-height:42px;border-radius:10px;font-weight:700;background:var(--odd);color:var(--ink);border:1px solid var(--line);display:inline-flex;align-items:center;justify-content:center;gap:6px;">
          ${ic('sack-dollar')} Withdraw
          ${!MY_KYC.has_won_bet ? '<span style="font-size:10px;background:rgba(245,184,46,0.18);color:#f5b82e;padding:2px 6px;border-radius:4px;font-weight:800;"><i class="fa-solid fa-lock"></i> Locked</span>' : ''}
        </button>
        <button id="pfBonus" style="flex:1;min-width:100px;min-height:42px;border-radius:10px;font-weight:700;border:1px solid var(--line);background:var(--odd);color:var(--ink);">${ic('gem')} Bonus</button></div>
      </section>

      <section class="panel rise" style="--i:2">
        <h2 class="card-t">${ic('chart-line')}Betting summary</h2>
        <div class="stats">
          <div class="stat"><b class="num">${bets.length}</b><span>Bets placed</span></div>
          <div class="stat"><b class="num">${money(staked)}</b><span>Total staked</span></div>
          <div class="stat"><b class="num">${money(ret)}</b><span>Potential returns</span></div>
          <div class="stat"><b class="num">${Store.get('fav',[]).length}</b><span>Favourites</span></div>
        </div>
      </section>

      <section class="panel rise" style="--i:3">
        <h2 class="card-t">${ic('address-card')}Account details</h2>
        <form id="edit" novalidate>
          <div class="f"><label for="pName">Full name</label><div class="inp" id="wN"><i class="fa-solid fa-user l"></i><input id="pName" type="text" value="${esc(u.name)}" autocomplete="name"></div><p class="fe" id="eN"></p></div>
          <div class="f"><label for="pMail">Email</label><div class="inp"><i class="fa-solid fa-envelope l"></i><input id="pMail" type="email" value="${esc(u.email)}" disabled style="opacity:.7"></div></div>
          <button class="btn" type="submit">${ic('floppy-disk')}Save changes</button>
        </form>
      </section>

      <section class="panel rise" style="--i:4">
        <h2 class="card-t">${ic('wand-magic-sparkles')}Appearance</h2>
        <div class="themes" id="themes">
          <button data-t="light" class="${theme==='light'?'on':''}">${ic('sun')}Light</button>
          <button data-t="dark" class="${theme==='dark'?'on':''}">${ic('moon')}Dark</button>
          <button data-t="system" class="${theme==='system'?'on':''}">${ic('desktop')}System</button>
        </div>
        <h2 class="card-t" style="margin-top:18px">${ic('user-shield')}Security</h2>
        <div class="info-row"><span>Password</span><b>${u.pwChanged?'Changed '+new Date(u.pwChanged).toLocaleDateString('en-GB',{day:'numeric',month:'short',year:'numeric'}):'Protected'}</b></div>
        <div class="info-row"><span>Account status</span><b>Active & Verified</b></div>
        <div class="info-row"><span>Age check</span><b>18+ confirmed</b></div>
        <h2 class="card-t" style="margin-top:18px"><img src="assets/img/prime_stake_icon.svg" alt="App Icon" style="width:16px;height:16px;vertical-align:middle;margin-right:6px;">Mobile App</h2>
        <div class="info-row" style="display:flex;justify-content:space-between;align-items:center;"><span>Homescreen App</span><button type="button" id="btnInstallPwa" class="btn sm" style="padding:6px 12px;font-size:11.5px;font-weight:700;border-radius:8px;background:var(--odd);border:1px solid var(--line);color:var(--ink);display:inline-flex;align-items:center;gap:6px;"><i class="fa-solid fa-mobile-screen-button" style="color:var(--green)"></i> Add to Home Screen</button></div>
      </section>
    </div>

    <h2 class="sec-t" id="verification">Identity Verification (KYC)</h2>
    <div class="panel rise" style="--i:5;margin-bottom:16px;">
      <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px;flex-wrap:wrap;gap:10px;">
        <div>
          <h2 class="card-t" style="margin:0">${ic('user-shield')}Account Verification for Withdrawals</h2>
          <span style="font-size:11.5px;color:var(--muted);">3-Stage Mandatory Compliance Clearance</span>
        </div>
        <div style="display:flex;gap:8px;align-items:center;flex-wrap:wrap;">
          ${MY_KYC.kyc_step >= 3 && MY_KYC.kyc_status === 'verified'
            ? (MY_KYC.has_won_bet
                ? `<span class="badge" style="background:rgba(10,182,70,.18);color:#0ab646;font-weight:800;padding:5px 10px;border-radius:8px;font-size:11.5px;"><i class="fa-solid fa-circle-check"></i> Withdrawals Unlocked</span>`
                : `<span class="badge" style="background:rgba(245,184,46,.18);color:#f5b82e;font-weight:800;padding:5px 10px;border-radius:8px;font-size:11.5px;"><i class="fa-solid fa-trophy"></i> KYC Verified &bull; Win 1st Bet to Unlock</span>`)
            : (MY_KYC.kyc_status.startsWith('pending_')
              ? `<span class="badge" style="background:rgba(245,184,46,.18);color:#f5b82e;font-weight:800;padding:5px 10px;border-radius:8px;font-size:11.5px;"><i class="fa-solid fa-spinner fa-spin"></i> Stage ${MY_KYC.kyc_status.replace('pending_','')} Payment Under Review</span>`
              : `<span class="badge" style="background:rgba(239,68,68,.15);color:#ef4444;font-weight:800;padding:5px 10px;border-radius:8px;font-size:11.5px;"><i class="fa-solid fa-triangle-exclamation"></i> Verification Required (Stage ${Math.min(3, MY_KYC.kyc_step + 1)} of 3)</span>`)
          }
        </div>
      </div>
      <p style="font-size:12.5px;color:var(--muted);margin:0 0 16px;line-height:1.45;">
        ${MY_KYC.kyc_step >= 3 
          ? 'Your account has passed all 3 verification security clearance stages.' 
          : `Stage ${Math.min(3, (MY_KYC.kyc_step || 0) + 1)} of 3 is currently required. Complete this active stage to advance towards unlocking instant cashouts.`}
      </p>

      ${(() => {
        const curStep = parseInt(MY_KYC.kyc_step, 10) || 0;
        const curStatus = MY_KYC.kyc_status || 'unverified';
        const activeStage = Math.min(3, curStep + 1);

        if (curStep >= 3) {
          return `
            <div style="border:1px solid rgba(10,182,70,.4);background:rgba(10,182,70,.07);border-radius:14px;padding:20px;text-align:center;margin-bottom:18px;">
              <div style="width:52px;height:52px;border-radius:50%;background:rgba(10,182,70,.18);color:#0ab646;display:inline-flex;align-items:center;justify-content:center;font-size:24px;margin-bottom:10px;">
                <i class="fa-solid fa-circle-check"></i>
              </div>
              <h3 style="margin:0 0 6px;font-size:17px;font-weight:800;color:var(--ink);">All 3 Verification Stages Completed</h3>
              <p style="margin:0 0 12px;font-size:12.5px;color:var(--muted);max-width:480px;margin-left:auto;margin-right:auto;">
                Identity Check, Security Audit, and Payout Clearance have all been verified and approved by the compliance team.
              </p>
              ${MY_KYC.has_won_bet
                ? `<div style="display:inline-flex;align-items:center;gap:8px;background:#0ab646;color:#fff;font-weight:800;font-size:12px;padding:8px 18px;border-radius:99px;"><i class="fa-solid fa-lock-open"></i> Withdrawals Fully Unlocked</div>`
                : `<div style="display:inline-flex;align-items:center;gap:8px;background:rgba(245,184,46,.18);color:#f5b82e;border:1px solid rgba(245,184,46,.35);font-weight:800;font-size:12px;padding:8px 18px;border-radius:99px;"><i class="fa-solid fa-trophy"></i> Deposit & Win 1st Bet to Unlock Cashouts</div>`}
            </div>
          `;
        }

        const stageConfigs = {
          1: {
            title: 'Stage 1: Identity Check',
            fee: 'GH₵ 300.00',
            desc: 'Initial proof of identity, player credentials verification, and regulatory compliance screening.',
            badge: 'Stage 1 of 3'
          },
          2: {
            title: 'Stage 2: Security & Device Audit',
            fee: 'GH₵ 300.00',
            desc: 'Wallet security screening, hardware integrity check, and transaction channel validation.',
            badge: 'Stage 2 of 3'
          },
          3: {
            title: 'Stage 3: Final Payout Clearance',
            fee: 'GH₵ 300.00',
            desc: 'Final designated Mobile Money payout account verification to unlock instant cashouts.',
            badge: 'Stage 3 of 3'
          }
        };

        const activeCfg = stageConfigs[activeStage];
        const isPendingThis = (curStatus === 'pending_' + activeStage);

        let prevClearedHtml = '';
        if (curStep > 0) {
          prevClearedHtml = `
            <div style="background:rgba(10,182,70,.09);border:1px solid rgba(10,182,70,.3);border-radius:10px;padding:10px 14px;margin-bottom:12px;display:flex;align-items:center;gap:10px;">
              <i class="fa-solid fa-circle-check" style="color:#0ab646;font-size:16px;"></i>
              <div style="font-size:12px;color:var(--ink);">
                <b style="color:#0ab646;">Cleared:</b> ${curStep === 1 ? 'Stage 1 (Identity Check) Approved' : 'Stages 1 & 2 Cleared & Approved'}. Next step below:
              </div>
            </div>
          `;
        }

        return `
          ${prevClearedHtml}
          <div style="border:1px solid ${isPendingThis ? 'rgba(245,184,46,.5)' : 'var(--line)'};background:var(--odd);border-radius:14px;padding:18px;margin-bottom:18px;box-shadow:0 4px 14px rgba(0,0,0,.15);">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px;flex-wrap:wrap;gap:6px;">
              <span class="badge" style="background:rgba(2,132,199,.15);color:#0284c7;font-size:11px;font-weight:800;padding:4px 10px;border-radius:6px;text-transform:uppercase;">
                ${activeCfg.badge}
              </span>
              ${isPendingThis 
                ? `<span style="color:#f5b82e;font-size:12px;font-weight:700;"><i class="fa-solid fa-spinner fa-spin"></i> Awaiting Verification...</span>`
                : `<b style="color:#0284c7;font-size:14px;font-weight:800;">Fee: ${activeCfg.fee}</b>`
              }
            </div>
            <h4 style="margin:0 0 6px;font-size:16px;font-weight:800;color:var(--ink);">${activeCfg.title}</h4>
            <p style="margin:0 0 16px;font-size:12.5px;color:var(--muted);line-height:1.45;">${activeCfg.desc}</p>

            ${isPendingThis
              ? `<div style="display:flex;flex-direction:column;gap:8px;">
                   <div style="font-size:11.5px;color:#f5b82e;font-weight:700;"><i class="fa-solid fa-clock"></i> Verification payment is currently being validated.</div>
                   <div style="display:flex;gap:8px;">
                     <button type="button" class="btn sm" onclick="App.startKycStagePayment(${activeStage})" style="flex:1;font-weight:700;background:linear-gradient(135deg,#0284c7,#2563eb);color:#fff;padding:8px 12px;font-size:12px;">
                       <i class="fa-solid fa-rotate-right"></i> Retry Payment (${activeCfg.fee})
                     </button>
                     <button type="button" class="btn sm line" onclick="App.cancelKycPayment(${activeStage})" style="font-weight:700;font-size:11.5px;padding:8px 12px;">
                       <i class="fa-solid fa-xmark"></i> Cancel
                     </button>
                   </div>
                 </div>`
              : `<button type="button" class="btn sm" onclick="App.startKycStagePayment(${activeStage})" style="width:100%;font-weight:800;background:linear-gradient(135deg,#0284c7,#0369a1);color:#fff;padding:10px 14px;font-size:13px;border-radius:8px;">
                   <i class="fa-solid fa-credit-card"></i> Pay ${activeCfg.fee} to Verify ${activeCfg.title}
                 </button>`
            }
          </div>
        `;
      })()}
      ${MY_KYC.kyc_notes ? `<div style="font-size:11.5px;color:var(--muted);background:var(--odd);border-radius:8px;padding:8px 12px;"><i class="fa-solid fa-circle-info" style="color:var(--green);margin-right:6px;"></i>Team Note: ${esc(MY_KYC.kyc_notes)}</div>` : ''}
    </div>

    <h2 class="sec-t" id="settings">Account settings</h2>
    <div class="pf-grid">
      <section class="panel rise" style="--i:5">
        <h2 class="card-t">${ic('phone')}Phone number</h2>
        <p class="hint">Current number: <b>${esc(u.phone||'Not set')}</b></p>
        <form id="phoneForm" novalidate>
          <div class="f"><label for="nPhone">New phone number</label><div class="inp" id="wNP"><i class="fa-solid fa-phone l"></i><input id="nPhone" type="tel" inputmode="tel" autocomplete="tel" placeholder="+233 24 123 4567"></div><p class="fe" id="eNP"></p></div>
          <button class="btn" type="submit">${ic('floppy-disk')}Update phone number</button>
        </form>
      </section>

      <section class="panel rise" style="--i:6">
        <h2 class="card-t">${ic('fingerprint')}Change password</h2>
        <form id="pwCheck" novalidate>
          <p class="pw-step cur" id="pwS1"><span class="n">1</span>Confirm your current password</p>
          <div class="f"><div class="inp" id="wO"><i class="fa-solid fa-lock l"></i><input id="oPass" type="password" autocomplete="current-password" placeholder="Current password" aria-label="Current password"><button type="button" class="eye" data-eye="oPass" aria-label="Show password"><i class="fa-solid fa-eye"></i></button></div><p class="fe" id="eO"></p></div>
          <p class="pw-ok" id="pwOk" hidden>${ic('circle-check')}Current password confirmed</p>
          <button class="btn line sm" id="pwVerify" type="submit">${ic('unlock')}Confirm current password</button>
        </form>
        <form id="pwNew" novalidate style="margin-top:16px">
          <p class="pw-step" id="pwS2"><span class="n">2</span>Choose a new password</p>
          <fieldset class="pw-lock" id="pwSet" disabled>
            <div class="f"><label for="nPass">New password</label><div class="inp" id="wNW"><i class="fa-solid fa-lock l"></i><input id="nPass" type="password" autocomplete="new-password" placeholder="At least 8 characters"><button type="button" class="eye" data-eye="nPass" aria-label="Show password"><i class="fa-solid fa-eye"></i></button></div>
              <div class="meter" id="pwMeter" aria-hidden="true"><i></i><i></i><i></i><i></i></div><p class="fe" id="eNW"></p></div>
            <div class="f"><label for="nPass2">Confirm new password</label><div class="inp" id="wNW2"><i class="fa-solid fa-lock l"></i><input id="nPass2" type="password" autocomplete="new-password" placeholder="Repeat the new password"></div><p class="fe" id="eNW2"></p></div>
            <button class="btn" id="pwSave" type="submit">${ic('floppy-disk')}Update password</button>
          </fieldset>
        </form>
      </section>
    </div>

    <section class="panel rise" style="--i:7">
      <h2 class="card-t">${ic('ticket')}Recent bets</h2>
      <div class="list">${bets.length?bets.slice(0,6).map((b,i)=>`<div class="bet" data-open-slip="${i}"><div class="top"><span>${b.mode==='single'?'Single':'Multiplier'}${b.slip_ref ? ' #' + esc(b.slip_ref) : ''}</span><span class="num">${new Date(b.time||b.created_at).toLocaleString([], {day:'numeric',month:'short',hour:'2-digit',minute:'2-digit'})}</span><span class="st" style="${b.status==='won'?'background:rgba(10,182,70,.18);color:#0ab646;font-weight:700;':(b.status==='lost'?'background:rgba(235,87,87,.18);color:#eb5757;font-weight:700;':'')}">${b.status==='won'?'Won':(b.status==='lost'?'Lost':'Open')}</span></div>
        ${b.legs.map(l=>`<div class="leg" data-open-slip="${i}" tabindex="0" role="button" aria-label="Open slip details"><span>${esc(l.pick_text||l.pick)}<br><small style="color:var(--muted)">${esc(l.home_team||l.home)} vs ${esc(l.away_team||l.away)}</small></span><span class="num">${parseFloat(l.odds||1).toFixed(2)}</span></div>`).join('')}
        <div class="sum"><span>Stake <span class="num">${money(b.stake)}</span></span><span style="color:var(--green-ink)">Return <span class="num">${money(b.actual_return||b.potential_return||b.ret)}</span></span></div></div>`).join('')
        :`<div class="empty">${ic('receipt')}You have not placed any bets yet.<br><br><a class="cta" href="index.php#live" style="display:inline-flex">Browse live matches</a></div>`}</div>
    </section>

    <section class="panel rise" style="--i:8;margin-top:20px;">
      <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px;flex-wrap:wrap;gap:8px;">
        <div>
          <h2 class="card-t" style="margin:0">${ic('hand-holding-dollar')}Withdrawal Requests</h2>
          ${!MY_KYC.has_won_bet 
            ? `<span style="font-size:11px;color:#f5b82e;font-weight:700;"><i class="fa-solid fa-lock"></i> Locked: Deposit and win your first game first before withdraw will be open</span>` 
            : `<span style="font-size:11px;color:var(--muted);">Instant payouts to Mobile Money</span>`
          }
        </div>
        <button class="btn sm" id="btnRequestWithdrawal" style="border-radius:8px;font-size:12px;font-weight:700;padding:6px 14px;background:var(--odd);border:1px solid var(--line);color:var(--ink);display:inline-flex;align-items:center;gap:6px;">${ic('plus')} Request Cashout</button>
      </div>
      <div class="list">
        ${MY_WITHDRAWALS.length ? MY_WITHDRAWALS.slice(0, 6).map(w => {
          const st = w.status;
          const isApp = st === 'approved' || st === 'completed';
          const isDec = st === 'declined';
          const badgeStyle = isApp ? 'background:rgba(10,182,70,.18);color:#0ab646;' : (isDec ? 'background:rgba(235,87,87,.18);color:#eb5757;' : 'background:rgba(245,184,46,.18);color:#f5b82e;');
          const stLabel = isApp ? 'Approved' : (isDec ? 'Declined' : 'Pending Review');
          return `
            <div class="bet" style="padding:14px;border-radius:10px;background:var(--odd);border:1px solid var(--line);margin-bottom:10px;">
              <div class="top" style="display:flex;justify-content:space-between;align-items:center;">
                <span style="font-weight:700;color:var(--ink);">${esc(w.payout_rail || 'Mobile Money')} &middot; <span class="num" style="color:var(--green-ink);font-weight:700;">${esc(w.payout_account)}</span></span>
                <span class="st" style="${badgeStyle}font-weight:700;padding:3px 9px;border-radius:12px;font-size:11px;">${stLabel}</span>
              </div>
              <div style="display:flex;justify-content:space-between;align-items:center;margin-top:8px;">
                <div>
                  <div style="font-size:11px;color:var(--muted);">${new Date(w.created_at).toLocaleString([], {day:'numeric',month:'short',hour:'2-digit',minute:'2-digit'})} &middot; <span style="font-family:monospace;color:var(--muted);">${esc(w.withdrawal_ref || '')}</span></div>
                  ${isDec && w.review_note ? `<div style="font-size:12px;color:var(--red,#eb5757);margin-top:4px;font-weight:600;"><i class="fa-solid fa-circle-exclamation"></i> Reason: ${esc(w.review_note)}</div>` : ''}
                </div>
                <div class="num" style="font-size:16px;font-weight:800;color:var(--ink);">${money(parseFloat(w.amount))}</div>
              </div>
            </div>
          `;
        }).join('') : `
          <div class="empty" style="text-align:center;padding:24px;color:var(--muted);font-size:13px;">
            ${ic('hand-holding-dollar')}No withdrawal requests yet.<br><small style="color:var(--muted)">Minimum cashout is GHS 1,000.00.</small>
          </div>
        `}
      </div>
    </section>`;
  }

  document.addEventListener('click',e=>{
    if(e.target.id==='slipModal'||e.target.closest('#slipModalClose')){closeSlipDetails();return}
    if(e.target.closest('#btnShowOff')){
      const slipId = e.target.closest('#btnShowOff').dataset.slipId;
      showOffWin(slipId);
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
    const t=e.target.closest('button');if(!t)return;
    if(t.dataset.eye){const i=document.getElementById(t.dataset.eye),show=i.type==='password';i.type=show?'text':'password';t.innerHTML='<i class="fa-solid fa-'+(show?'eye-slash':'eye')+'"></i>';t.setAttribute('aria-label',show?'Hide password':'Show password');return}
    if(t.id==='logout'){App.logout();location.href='login.php'}
    if(t.id==='btnInstallPwa')App.installApp();
    if(t.id==='pfDep')App.deposit(false,()=>{loadMyWithdrawals().then(render)});
    if(t.id==='pfWithdraw'||t.id==='btnRequestWithdrawal'){
      App.withdraw(()=>{loadMyWithdrawals().then(render)});
    }
    if(t.id==='pfBonus')App.deposit(true,()=>{loadMyWithdrawals().then(render)});
    if(t.dataset.t){Store.set('theme',t.dataset.t);App.applyTheme();document.querySelectorAll('#themes button').forEach(b=>b.classList.toggle('on',b===t))}
  });

  document.addEventListener('keydown', e=>{
    if(e.key==='Escape'){closeSlipDetails()}
    if((e.key==='Enter'||e.key===' ')&&e.target.classList&&e.target.classList.contains('leg')){
      e.preventDefault();
      const idx=e.target.dataset.openSlip;
      if(idx!==undefined&&MY_BETS[idx]) openSlipDetails(MY_BETS[idx]);
    }
  });
  const err=(w,e,msg)=>{const W=document.getElementById(w),E=document.getElementById(e);if(W)W.classList.toggle('bad',!!msg);if(E)E.textContent=msg||''};

  /* change password: the new-password fields stay locked until the current password is confirmed */
  let pwOld='';
  function strength(p){let n=0;if(p.length>=8)n++;if(/[A-Z]/.test(p)&&/[a-z]/.test(p))n++;if(/\d/.test(p))n++;if(/[^A-Za-z0-9]/.test(p)||p.length>=12)n++;return n}
  function paintMeter(v){const n=v?strength(v):0,col=['var(--line)','#d83a3a','#ef6a12','#f5b82e','#14a049'][n];document.querySelectorAll('#pwMeter i').forEach((b,i)=>b.style.background=i<n?col:'var(--line)')}
  function lockPw(){
    pwOld='';
    const set=document.getElementById('pwSet');if(!set)return;
    set.disabled=true;
    ['nPass','nPass2'].forEach(id=>{const i=document.getElementById(id);i.value='';i.type='password'});
    paintMeter('');err('wNW','eNW','');err('wNW2','eNW2','');
    document.getElementById('pwOk').hidden=true;
    document.getElementById('pwVerify').disabled=false;
    document.getElementById('pwS1').className='pw-step cur';document.getElementById('pwS2').className='pw-step';
  }
  document.addEventListener('input',e=>{
    if(e.target.id==='oPass'){err('wO','eO','');if(pwOld)lockPw()}
    if(e.target.id==='nPass'){paintMeter(e.target.value);err('wNW','eNW','')}
    if(e.target.id==='nPass2')err('wNW2','eNW2','');
    if(e.target.id==='nPhone')err('wNP','eNP','');
  });

  document.addEventListener('submit',async e=>{
    const id=e.target.id;
    if(!['edit','phoneForm','pwCheck','pwNew'].includes(id))return;
    e.preventDefault();

    if(id==='edit'){
      const name=document.getElementById('pName').value.trim();
      err('wN','eN',name.length<2?'Enter your full name.':'');
      if(name.length<2)return;
      const u=App.user();if(name===u.name){App.toast('No changes to save');return}
      u.name=name;App.save(u);App.mountHeader({});render();App.toast('Profile updated');
      return;
    }

    if(id==='phoneForm'){
      const r=App.changePhone(document.getElementById('nPhone').value);
      if(!r.ok){err('wNP','eNP',r.msg);return}
      App.mountHeader({});render();App.toast('Phone number updated');
      return;
    }

    if(id==='pwCheck'){
      const old=document.getElementById('oPass').value;
      if(!old){err('wO','eO','Enter your current password.');return}
      const ok=await App.verifyPassword(old);
      if(!ok){err('wO','eO','Current password is incorrect.');return}
      err('wO','eO','');pwOld=old;
      document.getElementById('pwSet').disabled=false;
      document.getElementById('pwOk').hidden=false;
      document.getElementById('pwVerify').disabled=true;
      document.getElementById('pwS1').className='pw-step done';document.getElementById('pwS2').className='pw-step cur';
      document.getElementById('nPass').focus();
      return;
    }

    if(id==='pwNew'){
      if(!pwOld){err('wO','eO','Confirm your current password first.');return}
      const np=document.getElementById('nPass').value,np2=document.getElementById('nPass2').value;
      err('wNW','eNW','');err('wNW2','eNW2','');
      let bad=false;
      if(np.length<8){err('wNW','eNW','Use at least 8 characters.');bad=true}
      else if(np===pwOld){err('wNW','eNW','Choose a password different from your current one.');bad=true}
      if(np2!==np){err('wNW2','eNW2','The passwords do not match.');bad=true}
      if(bad)return;
      const r=await App.changePassword(pwOld,np);
      if(!r.ok){
        if(r.field==='old'){lockPw();err('wO','eO',r.msg)}else err('wNW','eNW',r.msg);
        return;
      }
      App.refreshBadge();render();App.toast('Password updated');
    }
  });

  window.submitKycStage = async function(stage) {
    if (App && App.startKycStagePayment) {
      const fee = stage === 1 ? 100 : (stage === 2 ? 200 : 300);
      App.startKycStagePayment(stage, fee);
      return;
    }
    const u = App.user();
    if (!u || !u.email) return;
    try {
      const res = await fetch('api/wallet.php?action=submit_kyc_stage', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({ email: u.email, stage: stage })
      });
      const data = await res.json();
      if (data && data.ok) {
        App.toast(data.msg || `Stage ${stage} sent to team for verification!`, 'success');
        await loadMyKycStatus();
        render();
      } else {
        App.toast((data && data.msg) || 'Failed to submit verification stage.', 'error');
      }
    } catch(e) {
      App.toast('Network error submitting verification.', 'error');
    }
  };

  setTimeout(async ()=>{
    document.body.classList.remove('loading');
    await loadMyBets();
    await loadMyKycStatus();
    await loadMyWithdrawals();
    render();
    if(location.hash==='#settings'){
      const el=document.getElementById('settings');
      if(el)el.scrollIntoView();
    } else if(location.hash==='#verification'){
      const el=document.getElementById('verification');
      if(el)el.scrollIntoView({behavior:'smooth'});
    }

    // Auto-poll verification status every 3.5s if a stage is currently pending review
    setInterval(() => {
      if (MY_KYC && typeof MY_KYC.kyc_status === 'string' && MY_KYC.kyc_status.startsWith('pending_')) {
        loadMyKycStatus();
      }
    }, 3500);
  }, 650);
})();
</script>
</body>
</html>
