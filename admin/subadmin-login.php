<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
  <title>Subadmin Partner Sign In &middot; Stake Prime</title>

  <!-- Google Fonts: Sora & Plus Jakarta Sans -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Sora:wght@600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap">

  <!-- FontAwesome 6 -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" crossorigin="anonymous">

  <style>
    :root {
      --primary: #2e47ff;
      --primary-hover: #4b61ff;
      --primary-glow: rgba(46, 71, 255, 0.35);
      --bg-body: #080c24;
      --bg-card: #111842;
      --bg-input: #090e2b;
      --border: #1e295e;
      --border-light: #2b3a80;
      --text-main: #f8fafc;
      --text-muted: #94a3b8;
      --text-dim: #64748b;
      --danger: #ef4444;
      --font-display: 'Sora', system-ui, sans-serif;
      --font-body: 'Plus Jakarta Sans', system-ui, sans-serif;
    }

    * { box-sizing: border-box; margin: 0; padding: 0; }

    body {
      font-family: var(--font-body);
      background-color: var(--bg-body);
      color: var(--text-main);
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      padding: 24px;
      position: relative;
      overflow-x: hidden;
      -webkit-font-smoothing: antialiased;
    }

    /* Ambient Partner Glow */
    .ambient-glow {
      position: fixed;
      inset: 0;
      pointer-events: none;
      background: radial-gradient(circle at 50% 12%, rgba(2, 132, 199, 0.22) 0%, transparent 60%);
      z-index: 0;
    }

    .login-container {
      position: relative;
      z-index: 10;
      width: 100%;
      max-width: 440px;
    }

    .auth-card {
      background: var(--bg-card);
      border: 1px solid var(--border);
      border-radius: 20px;
      padding: 38px 32px;
      box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.6);
      position: relative;
      overflow: hidden;
      border-top: 4px solid var(--primary);
      transition: border-color 0.3s ease;
    }

    .auth-header {
      text-align: center;
      margin-bottom: 28px;
    }

    .brand-logo-icon {
      width: 60px;
      height: 60px;
      background: linear-gradient(135deg, #38bdf8, #0284c7);
      border-radius: 16px;
      display: grid;
      place-items: center;
      margin: 0 auto 16px;
      color: #fff;
      font-size: 26px;
      box-shadow: 0 10px 25px var(--primary-glow);
      transition: all 0.3s ease;
    }

    .auth-header h2 {
      font-family: var(--font-display);
      font-size: 21px;
      font-weight: 800;
      color: #fff;
      letter-spacing: -0.02em;
    }

    .partner-badge {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      font-size: 11px;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.08em;
      padding: 3px 12px;
      border-radius: 9999px;
      background: rgba(2, 132, 199, 0.15);
      color: var(--primary-hover);
      border: 1px solid rgba(2, 132, 199, 0.35);
      margin-top: 6px;
    }

    .form-group {
      margin-bottom: 18px;
    }

    .form-group label {
      display: block;
      font-size: 12.5px;
      font-weight: 600;
      color: var(--text-muted);
      margin-bottom: 6px;
    }

    .input-wrap {
      display: flex;
      align-items: center;
      background: var(--bg-input);
      border: 1px solid var(--border);
      border-radius: 10px;
      padding: 0 14px;
      transition: all 0.2s ease;
    }

    .input-wrap:focus-within {
      border-color: var(--primary);
      box-shadow: 0 0 0 2px var(--primary-glow);
    }

    .input-wrap i {
      color: var(--text-dim);
      font-size: 14px;
      margin-right: 10px;
    }

    .input-wrap input {
      width: 100%;
      background: none;
      border: none;
      outline: none;
      padding: 13px 0;
      font-size: 14px;
      color: #fff;
      font-family: inherit;
    }

    .btn-login {
      width: 100%;
      padding: 13px;
      border-radius: 10px;
      background: var(--primary);
      color: #fff;
      font-size: 14.5px;
      font-weight: 700;
      border: none;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      box-shadow: 0 4px 18px var(--primary-glow);
      transition: all 0.2s ease;
      margin-top: 10px;
    }

    .btn-login:hover {
      background: var(--primary-hover);
      transform: translateY(-1px);
    }

    .portal-switch-box {
      margin-top: 24px;
      padding: 14px 16px;
      background: rgba(16, 185, 129, 0.06);
      border: 1px solid rgba(16, 185, 129, 0.22);
      border-radius: 12px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 10px;
    }

    .portal-switch-box div {
      font-size: 12px;
      color: var(--text-muted);
    }

    .portal-switch-box strong {
      color: #fff;
    }

    .portal-switch-box a {
      color: #10b981;
      font-weight: 700;
      font-size: 12px;
      text-decoration: none;
      display: flex;
      align-items: center;
      gap: 5px;
      white-space: nowrap;
    }

    .portal-switch-box a:hover {
      text-decoration: underline;
    }

    .footer-note {
      text-align: center;
      margin-top: 24px;
      font-size: 12px;
      color: var(--text-dim);
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 6px;
    }

    .footer-note i {
      color: var(--primary-hover);
    }

    /* Toast */
    .toast {
      position: fixed;
      top: 24px;
      right: 24px;
      background: #1e293b;
      border: 1px solid var(--border-light);
      color: #fff;
      padding: 12px 20px;
      border-radius: 8px;
      font-size: 13.5px;
      font-weight: 600;
      display: flex;
      align-items: center;
      gap: 10px;
      opacity: 0;
      transform: translateY(-20px);
      transition: all 0.3s ease;
      pointer-events: none;
      z-index: 1000;
    }

    .toast.show {
      opacity: 1;
      transform: translateY(0);
      pointer-events: auto;
    }
  
    .btn-login:disabled { opacity: .6; cursor: wait; }
    .pw-toggle { background: none; border: none; color: var(--text-dim); cursor: pointer; padding: 6px; }
    .pw-toggle:hover { color: #fff; }
    .role-hint { font-size: 12px; color: var(--text-dim); text-align: center; margin-top: 16px; line-height: 1.5; }
  </style>
</head>
<body>

<div class="ambient-glow" id="ambientGlow"></div>

<div class="login-container">
  <div class="auth-card" id="authCard">
    <div class="auth-header">
      <div class="brand-logo-icon" id="brandIcon"><i class="fa-solid fa-user-tie"></i></div>
      <h2>ROVIXO BET &middot; PARTNER</h2>
      <span class="partner-badge" id="roleBadge"><i class="fa-solid fa-shield-halved"></i> Subadmin Portal</span>
      <p style="font-size:12.5px;color:var(--text-dim);margin-top:8px;">Sign in to view your attributed players &amp; deposit requests.</p>
    </div>

    <form id="subadminLoginForm" autocomplete="on">
      <div class="form-group">
        <label for="loginEmail">Subadmin Partner Email</label>
        <div class="input-wrap">
          <i class="fa-solid fa-envelope"></i>
          <input type="email" id="loginEmail" required placeholder="agent@rovixobet.com" autocomplete="username">
        </div>
      </div>

      <div class="form-group">
        <label for="loginPass">Password</label>
        <div class="input-wrap">
          <i class="fa-solid fa-key"></i>
          <input type="password" id="loginPass" required placeholder="&bull;&bull;&bull;&bull;&bull;&bull;&bull;&bull;" autocomplete="current-password">
          <button type="button" class="pw-toggle" id="pwToggle" aria-label="Show password"><i class="fa-solid fa-eye"></i></button>
        </div>
      </div>

      <button type="submit" class="btn-login" id="loginBtn">
        <i class="fa-solid fa-right-to-bracket"></i> Sign In to Partner Portal
      </button>
    </form>

    <p class="role-hint">
      <i class="fa-solid fa-eye" style="color:var(--primary-hover);"></i>
      <strong>View-Only Scoped Access:</strong> You can monitor your players, tracking codes, and live deposit requests.
    </p>

    <div class="portal-switch-box">
      <div>
        <strong>Super Administrator?</strong><br>
        Access full platform control
      </div>
      <a href="login.php">Superadmin Login <i class="fa-solid fa-arrow-right"></i></a>
    </div>

    <div class="footer-note">
      <i class="fa-solid fa-shield-halved"></i>
      <span>Protected by 256-Bit SSL &amp; Traffic DDoS Guard</span>
    </div>
  </div>
</div>

<div class="toast" id="toast">
  <i class="fa-solid fa-circle-check" style="color:#10b981" id="toastIcon"></i>
  <span id="toastMsg"></span>
</div>

<script>
  function read(key, fallback) {
    try { var v = localStorage.getItem(key); return v ? JSON.parse(v) : fallback; } catch (e) { return fallback; }
  }

  function showToast(msg, ok) {
    var t = document.getElementById('toast'), icon = document.getElementById('toastIcon');
    icon.className = ok ? 'fa-solid fa-circle-check' : 'fa-solid fa-circle-exclamation';
    icon.style.color = ok ? '#10b981' : '#ef4444';
    document.getElementById('toastMsg').textContent = msg;
    t.classList.add('show');
    setTimeout(function () { t.classList.remove('show'); }, 3000);
  }

  function tint(color) {
    if (!color) return;
    var r = document.documentElement.style;
    r.setProperty('--primary', color);
    r.setProperty('--primary-hover', color);
    r.setProperty('--primary-glow', color + '47');
    document.getElementById('brandIcon').style.background = color;
    document.getElementById('authCard').style.borderTopColor = color;
  }

  async function signIn(e) {
    e.preventDefault();
    var email = document.getElementById('loginEmail').value.trim().toLowerCase();
    var pass = document.getElementById('loginPass').value;
    var btn = document.getElementById('loginBtn');

    if (!email || !pass) {
      showToast('Please enter both email and password', false);
      return;
    }

    btn.disabled = true;
    btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Authenticating...';

    var auth = null;

    try {
      var res = await fetch('../api/admin_auth.php?action=login', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({email: email, password: pass})
      });
      var data = await res.json();
      if (data && data.ok && data.admin) {
        if (data.admin.role === 'superadmin' || data.admin.role === 'super' || data.admin.role === 'admin') {
          showToast('Superadmin detected. Redirecting to Superadmin Control...', true);
          auth = {
            role: 'superadmin',
            id: data.admin.id,
            name: data.admin.name,
            email: data.admin.email,
            token: data.token,
            loginTime: Date.now()
          };
          localStorage.setItem('bs_admin_auth', JSON.stringify(auth));
          localStorage.removeItem('bs_active_role');
          setTimeout(function() { window.location.href = 'index.php#dashboard'; }, 800);
          return;
        }

        // Subadmin Partner
        auth = {
          role: 'subadmin',
          id: data.admin.id,
          code: data.admin.agent_code,
          name: data.admin.name,
          email: data.admin.email,
          color: data.admin.color || '#0284c7',
          token: data.token,
          loginTime: Date.now()
        };
      } else {
        showToast((data && data.msg) || 'Invalid email or password', false);
        btn.disabled = false;
        btn.innerHTML = '<i class="fa-solid fa-right-to-bracket"></i> Sign In to Partner Portal';
        return;
      }
    } catch (err) {
      showToast('Connection error. Please try again.', false);
      btn.disabled = false;
      btn.innerHTML = '<i class="fa-solid fa-right-to-bracket"></i> Sign In to Partner Portal';
      return;
    }

    if (auth) {
      localStorage.setItem('bs_admin_auth', JSON.stringify(auth));
      localStorage.removeItem('bs_active_role');
      showToast('Welcome, ' + auth.name + '! Opening portal...', true);
      setTimeout(function () {
        window.location.href = 'index.php#dashboard';
      }, 600);
    }
  }

  document.addEventListener('DOMContentLoaded', function () {
    // If already signed in as subadmin, go straight to dashboard
    var cur = read('bs_admin_auth', null);
    if (cur && cur.role === 'subadmin') {
      window.location.replace('index.php#dashboard');
      return;
    }

    var emailEl = document.getElementById('loginEmail');
    var code = new URLSearchParams(window.location.search).get('code');
    if (code) {
      emailEl.value = code;
    }

    document.getElementById('subadminLoginForm').addEventListener('submit', signIn);
    document.getElementById('pwToggle').addEventListener('click', function () {
      var p = document.getElementById('loginPass');
      var show = p.type === 'password';
      p.type = show ? 'text' : 'password';
      this.innerHTML = '<i class="fa-solid fa-eye' + (show ? '-slash' : '') + '"></i>';
    });
  });
</script>

</body>
</html>
