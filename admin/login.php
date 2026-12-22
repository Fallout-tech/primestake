<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
  <title>Sign In &middot; Stake Prime Control</title>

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
      --primary-glow: rgba(46, 71, 255, 0.32);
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

    /* Ambient Royal Blue Glow */
    .ambient-glow {
      position: fixed;
      inset: 0;
      pointer-events: none;
      background: radial-gradient(circle at 50% 12%, rgba(46, 71, 255, 0.24) 0%, transparent 60%);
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
    }

    .auth-header {
      text-align: center;
      margin-bottom: 28px;
    }

    .brand-logo-icon {
      width: 60px;
      height: 60px;
      background: linear-gradient(135deg, #281ce8, #2e47ff);
      border-radius: 16px;
      display: grid;
      place-items: center;
      margin: 0 auto 16px;
      color: #ffe600;
      font-size: 26px;
      box-shadow: 0 10px 25px var(--primary-glow);
    }

    .auth-header h2 {
      font-family: var(--font-display);
      font-size: 22px;
      font-weight: 800;
      color: #fff;
      letter-spacing: -0.02em;
    }

    .admin-badge {
      display: inline-block;
      font-size: 11px;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.08em;
      padding: 3px 10px;
      border-radius: 9999px;
      background: rgba(46, 71, 255, 0.18);
      color: #ffe600;
      border: 1px solid rgba(46, 71, 255, 0.4);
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

    .btn-demo {
      width: 100%;
      margin-top: 10px;
      padding: 9px;
      background: rgba(255, 255, 255, 0.04);
      border: 1px dashed var(--border-light);
      color: var(--text-muted);
      border-radius: 10px;
      cursor: pointer;
      font-size: 12.5px;
      font-weight: 600;
      transition: all 0.2s;
    }

    .btn-demo:hover {
      background: rgba(255, 255, 255, 0.08);
      color: #fff;
      border-color: var(--primary);
    }

    .portal-switch-box {
      margin-top: 24px;
      padding: 14px 16px;
      background: rgba(56, 189, 248, 0.06);
      border: 1px solid rgba(56, 189, 248, 0.2);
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

    .portal-switch-box a {
      color: #38bdf8;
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
    .role-hint { font-size: 12px; color: var(--text-dim); text-align: center; margin-top: 16px; }
  </style>
</head>
<body>

<div class="ambient-glow"></div>

<div class="login-container">
  <div class="auth-card" id="authCard">
    <div class="auth-header">
      <div class="brand-logo-icon" id="brandIcon"><i class="fa-solid fa-bolt"></i></div>
      <h2>ROVIXO BET &middot; CONTROL</h2>
      <span class="admin-badge" id="roleBadge"><i class="fa-solid fa-lock"></i> Staff Sign In</span>
      <p style="font-size:12.5px;color:var(--text-dim);margin-top:8px;">Sign in with your administrator or subadmin account.</p>
    </div>

    <form id="loginForm" autocomplete="on">
      <div class="form-group">
        <label for="loginEmail">Email</label>
        <div class="input-wrap">
          <i class="fa-solid fa-envelope"></i>
          <input type="email" id="loginEmail" required placeholder="you@rovixo.com" autocomplete="username">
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
        <i class="fa-solid fa-right-to-bracket"></i> Sign In
      </button>
    </form>

    <p class="role-hint">Super admins see the whole platform. Subadmins see only their own referred members.</p>

    <div class="portal-switch-box">
      <div>
        <strong>Subadmin Partner?</strong><br>
        Access your partner portal
      </div>
      <a href="subadmin-login.php">Partner Portal <i class="fa-solid fa-arrow-right"></i></a>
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

  function getSuperAdmin() {
    var sa = read('bs_super_admin', null);
    if (sa) return sa;
    var def = { email: 'admin@rovixo.com', pass: 'admin123', name: 'Super Administrator', role: 'superadmin' };
    try { localStorage.setItem('bs_super_admin', JSON.stringify(def)); } catch (e) {}
    return def;
  }

  function getSubadmins() {
    return read('bs_admin_subadmins', [
      { id: 'SUB-1', name: 'Alex Boateng', email: 'alex.boateng@agent.rovixo.com', code: 'SUB-ALEX', color: '#0284c7', pass: 'alex123' },
      { id: 'SUB-2', name: 'Jessica Frimpong', email: 'jessica.f@agent.rovixo.com', code: 'SUB-JESS', color: '#ec4899', pass: 'jess123' },
      { id: 'SUB-3', name: 'Emmanuel Owusu', email: 'emma.owusu@agent.rovixo.com', code: 'SUB-EMMA', color: '#f59e0b', pass: 'emma123' }
    ]);
  }

  function showToast(msg, ok) {
    var t = document.getElementById('toast'), icon = document.getElementById('toastIcon');
    icon.className = ok ? 'fa-solid fa-circle-check' : 'fa-solid fa-circle-exclamation';
    icon.style.color = ok ? '#10b981' : '#ef4444';
    document.getElementById('toastMsg').textContent = msg;
    t.classList.add('show');
    setTimeout(function () { t.classList.remove('show'); }, 2800);
  }

  function tint(color) {
    var r = document.documentElement.style;
    r.setProperty('--primary', color);
    r.setProperty('--primary-hover', color);
    r.setProperty('--primary-glow', color + '47');
    document.getElementById('brandIcon').style.background = color;
  }

  // Tint the page with a subadmin's colour as soon as their email is recognised
  function previewRole() {
    var email = document.getElementById('loginEmail').value.trim().toLowerCase();
    var badge = document.getElementById('roleBadge');
    var sub = getSubadmins().find(function (s) { return (s.email || '').toLowerCase() === email; });
    if (sub) {
      tint(sub.color || '#0284c7');
      badge.innerHTML = '<i class="fa-solid fa-user-tie"></i> Subadmin &middot; ' + sub.code;
    } else {
      tint('#0ab646');
      badge.innerHTML = '<i class="fa-solid fa-lock"></i> Staff Sign In';
    }
  }

  async function signIn(e) {
    e.preventDefault();
    var email = document.getElementById('loginEmail').value.trim().toLowerCase();
    var pass = document.getElementById('loginPass').value;
    var sa = getSuperAdmin();
    var auth = null;

    try {
      var res = await fetch('../api/admin_auth.php?action=login', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({email: email, password: pass})
      });
      var data = await res.json();
      if (data.ok && data.admin) {
        auth = {
          role: (data.admin.role === 'super' || data.admin.role === 'admin' || data.admin.role === 'superadmin') ? 'superadmin' : 'subadmin',
          id: data.admin.id,
          code: data.admin.agent_code,
          name: data.admin.name,
          email: data.admin.email,
          color: data.admin.color,
          token: data.token,
          loginTime: Date.now()
        };
      }
    } catch (err) {}

    if (!auth) {
      if (email === String(sa.email).toLowerCase() && pass === sa.pass) {
        auth = { role: 'superadmin', name: sa.name, email: sa.email, loginTime: Date.now() };
      } else {
        var sub = getSubadmins().find(function (s) { return (s.email || '').toLowerCase() === email; });
        if (sub && sub.status !== 'suspended' && pass === sub.pass) {
          auth = { role: 'subadmin', id: sub.id, code: sub.code, name: sub.name, email: sub.email, color: sub.color, loginTime: Date.now() };
        }
      }
    }

    if (!auth) { showToast('Incorrect email or password', false); return; }

    localStorage.setItem('bs_admin_auth', JSON.stringify(auth));
    localStorage.removeItem('bs_active_role');
    document.getElementById('loginBtn').disabled = true;
    showToast('Welcome, ' + auth.name + '!', true);
    setTimeout(function () { window.location.href = 'index.php#dashboard'; }, 500);
  }

  document.addEventListener('DOMContentLoaded', function () {
    // Already signed in? Go straight to the dashboard.
    var cur = read('bs_admin_auth', null);
    if (cur && cur.role) { window.location.replace('index.php#dashboard'); return; }

    var emailEl = document.getElementById('loginEmail');
    // Links like login.php?code=SUB-ALEX pre-fill the email (never the password)
    var code = new URLSearchParams(window.location.search).get('code');
    if (code) {
      var s = getSubadmins().find(function (x) { return x.code === code; });
      if (s) emailEl.value = s.email;
    }
    emailEl.addEventListener('input', previewRole);
    previewRole();

    document.getElementById('loginForm').addEventListener('submit', signIn);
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
