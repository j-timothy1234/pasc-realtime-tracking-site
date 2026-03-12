<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>PASC Real Time Tracking System — Login</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700;900&family=Rajdhani:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<style>
  :root {
    --bg:        #030810;
    --panel:     #060f1e;
    --border:    #0d2845;
    --cyan:      #00d4ff;
    --cyan-dim:  #007a99;
    --green:     #00ff88;
    --red:       #ff3b5c;
    --text:      #c8dff5;
    --muted:     #4a6b8a;
    --glow:      0 0 20px rgba(0,212,255,0.35);
  }
  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
  html, body { height: 100%; }
  body {
    background: var(--bg);
    font-family: 'Rajdhani', sans-serif;
    color: var(--text);
    display: flex;
    align-items: center;
    justify-content: center;
    min-height: 100vh;
    overflow: hidden;
    position: relative;
  }

  /* Animated grid bg */
  .grid-bg {
    position: fixed; inset: 0; z-index: 0;
    background-image:
      linear-gradient(rgba(0,212,255,0.04) 1px, transparent 1px),
      linear-gradient(90deg, rgba(0,212,255,0.04) 1px, transparent 1px);
    background-size: 50px 50px;
    animation: gridScroll 20s linear infinite;
  }
  @keyframes gridScroll { to { background-position: 0 50px, 50px 0; } }

  /* Glow orbs */
  .orb {
    position: fixed; border-radius: 50%; filter: blur(80px); z-index: 0; pointer-events: none;
  }
  .orb-1 { width: 400px; height: 400px; background: rgba(0,100,200,0.15); top: -100px; right: -100px; }
  .orb-2 { width: 300px; height: 300px; background: rgba(0,212,255,0.08); bottom: -80px; left: -80px; }

  /* Radar animation top */
  .radar {
    position: absolute; top: -80px; left: 50%; transform: translateX(-50%);
    width: 160px; height: 160px;
  }
  .radar circle { fill: none; stroke: var(--cyan); }
  .radar-sweep {
    transform-origin: 80px 80px;
    animation: sweep 3s linear infinite;
  }
  @keyframes sweep { to { transform: rotate(360deg); } }

  /* Card */
  .card {
    position: relative; z-index: 10;
    background: var(--panel);
    border: 1px solid var(--border);
    border-top: 2px solid var(--cyan);
    border-radius: 4px;
    padding: 50px 44px 44px;
    width: 100%; max-width: 440px;
    box-shadow: 0 0 60px rgba(0,0,0,0.8), var(--glow);
    margin: 20px;
  }
  .card::before {
    content: '';
    position: absolute; top: 0; left: 0; right: 0; height: 2px;
    background: linear-gradient(90deg, transparent, var(--cyan), transparent);
    animation: scanTop 4s linear infinite;
  }
  @keyframes scanTop { 0%,100%{opacity:0.3} 50%{opacity:1} }

  /* Header */
  .logo-row {
    display: flex; align-items: center; gap: 14px; margin-bottom: 6px;
  }
  .logo-icon {
    width: 44px; height: 44px; border: 2px solid var(--cyan);
    border-radius: 50%; display: flex; align-items: center; justify-content: center;
    box-shadow: var(--glow);
    position: relative; overflow: hidden;
  }
  .logo-icon svg { width: 22px; height: 22px; }
  .logo-icon::after {
    content: ''; position: absolute; top: 0; left: -100%; width: 50%; height: 100%;
    background: linear-gradient(90deg, transparent, rgba(0,212,255,0.3), transparent);
    animation: shimmer 3s ease-in-out infinite;
  }
  @keyframes shimmer { 0%{left:-100%} 100%{left:200%} }

  .brand { font-family: 'Orbitron', monospace; font-size: 15px; font-weight: 900; color: var(--cyan); letter-spacing: 2px; line-height: 1.2; }
  .brand-sub { font-size: 9px; letter-spacing: 4px; color: var(--muted); font-weight: 400; }

  .tagline { font-size: 12px; color: var(--muted); letter-spacing: 3px; text-transform: uppercase; margin-bottom: 32px; padding-bottom: 24px; border-bottom: 1px solid var(--border); }

  .tab-row { display: flex; gap: 0; margin-bottom: 30px; border: 1px solid var(--border); border-radius: 3px; overflow: hidden; }
  .tab-btn {
    flex: 1; padding: 11px; background: transparent; border: none; cursor: pointer;
    font-family: 'Orbitron', monospace; font-size: 11px; font-weight: 700; letter-spacing: 2px;
    color: var(--muted); transition: all 0.2s; text-transform: uppercase;
  }
  .tab-btn.active { background: var(--cyan); color: #000; }
  .tab-btn:not(.active):hover { color: var(--cyan); background: rgba(0,212,255,0.05); }

  .form-group { margin-bottom: 18px; position: relative; }
  label { display: block; font-size: 11px; letter-spacing: 3px; color: var(--muted); margin-bottom: 8px; text-transform: uppercase; }
  input {
    width: 100%; background: rgba(0,212,255,0.03); border: 1px solid var(--border);
    border-radius: 3px; padding: 13px 16px; color: var(--text);
    font-family: 'Rajdhani', sans-serif; font-size: 16px; font-weight: 500;
    outline: none; transition: all 0.2s;
  }
  input:focus { border-color: var(--cyan); box-shadow: 0 0 0 2px rgba(0,212,255,0.12); background: rgba(0,212,255,0.05); }
  input::placeholder { color: var(--muted); font-size: 14px; }

  .btn {
    width: 100%; padding: 14px; margin-top: 8px;
    background: var(--cyan); border: none; border-radius: 3px;
    font-family: 'Orbitron', monospace; font-size: 12px; font-weight: 700; letter-spacing: 3px;
    color: #000; cursor: pointer; position: relative; overflow: hidden;
    transition: all 0.2s; text-transform: uppercase;
  }
  .btn:hover { background: #00eeff; box-shadow: 0 0 30px rgba(0,212,255,0.5); }
  .btn:active { transform: scale(0.98); }
  .btn:disabled { opacity: 0.5; cursor: not-allowed; }
  .btn::after {
    content: ''; position: absolute; top: 0; left: -100%; width: 50%; height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
    transition: left 0.3s;
  }
  .btn:hover::after { left: 200%; }

  .alert {
    padding: 12px 16px; border-radius: 3px; font-size: 13px; font-weight: 500;
    margin-bottom: 18px; display: none; letter-spacing: 1px;
  }
  .alert.error  { background: rgba(255,59,92,0.1); border: 1px solid rgba(255,59,92,0.3); color: var(--red); }
  .alert.success{ background: rgba(0,255,136,0.08); border: 1px solid rgba(0,255,136,0.3); color: var(--green); }
  .alert.show   { display: block; }

  .panel-content { display: none; }
  .panel-content.active { display: block; }

  .status-bar {
    margin-top: 26px; padding-top: 18px; border-top: 1px solid var(--border);
    display: flex; align-items: center; gap: 8px; font-size: 11px; color: var(--muted); letter-spacing: 2px;
  }
  .pulse {
    width: 8px; height: 8px; border-radius: 50%; background: var(--green);
    box-shadow: 0 0 6px var(--green);
    animation: pulsate 2s ease-in-out infinite;
  }
  @keyframes pulsate { 0%,100%{opacity:1;transform:scale(1)} 50%{opacity:0.5;transform:scale(0.8)} }

  .spinner {
    width: 16px; height: 16px; border: 2px solid rgba(0,0,0,0.3); border-top-color: #000;
    border-radius: 50%; animation: spin 0.6s linear infinite; display: inline-block; margin-right: 8px;
  }
  @keyframes spin { to { transform: rotate(360deg); } }
</style>
</head>
<body>
<div class="grid-bg"></div>
<div class="orb orb-1"></div>
<div class="orb orb-2"></div>

<div class="card">
  <div style="position:relative; padding-top: 0;">
    <div class="logo-row">
      <div class="logo-icon">
        <svg viewBox="0 0 24 24" fill="none" stroke="#00d4ff" stroke-width="1.5">
          <circle cx="12" cy="12" r="3"/>
          <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2z" stroke-dasharray="4 2"/>
          <line x1="12" y1="2" x2="12" y2="22" opacity="0.3"/>
          <line x1="2" y1="12" x2="22" y2="12" opacity="0.3"/>
        </svg>
      </div>
      <div>
        <div class="brand">PASC</div>
        <div class="brand-sub">REAL TIME TRACKING</div>
      </div>
    </div>
    <div class="tagline">Administrator Access Portal</div>

    <div class="tab-row">
      <button class="tab-btn active" onclick="switchTab('login')">Login</button>
      <button class="tab-btn" onclick="switchTab('register')">Register</button>
    </div>

    <!-- ALERT -->
    <div class="alert" id="alert"></div>

    <!-- LOGIN PANEL -->
    <div class="panel-content active" id="panel-login">
      <div class="form-group">
        <label>Username or Email</label>
        <input type="text" id="login-user" placeholder="Enter username or email" autocomplete="username">
      </div>
      <div class="form-group">
        <label>Password</label>
        <input type="password" id="login-pass" placeholder="Enter password" autocomplete="current-password">
      </div>
      <button class="btn" id="btn-login" onclick="doLogin()">
        <span id="login-text">Access System</span>
      </button>
    </div>

    <!-- REGISTER PANEL -->
    <div class="panel-content" id="panel-register">
      <div class="form-group">
        <label>Full Name</label>
        <input type="text" id="reg-name" placeholder="Your full name">
      </div>
      <div class="form-group">
        <label>Username</label>
        <input type="text" id="reg-user" placeholder="Choose a username">
      </div>
      <div class="form-group">
        <label>Email Address</label>
        <input type="email" id="reg-email" placeholder="your@email.com">
      </div>
      <div class="form-group">
        <label>Password</label>
        <input type="password" id="reg-pass" placeholder="Min. 8 characters">
      </div>
      <div class="form-group">
        <label>Confirm Password</label>
        <input type="password" id="reg-confirm" placeholder="Repeat password">
      </div>
      <button class="btn" id="btn-register" onclick="doRegister()">
        <span id="reg-text">Create Account</span>
      </button>
    </div>

    <div class="status-bar">
      <div class="pulse"></div>
      SYSTEM ONLINE &nbsp;·&nbsp; PASC TRACKING v2.0
    </div>
  </div>
</div>

<script>
  function switchTab(tab) {
    document.querySelectorAll('.tab-btn').forEach((b,i) => b.classList.toggle('active', (i===0&&tab==='login')||(i===1&&tab==='register')));
    document.getElementById('panel-login').classList.toggle('active', tab==='login');
    document.getElementById('panel-register').classList.toggle('active', tab==='register');
    hideAlert();
  }

  function showAlert(msg, type) {
    const el = document.getElementById('alert');
    el.textContent = msg; el.className = `alert ${type} show`;
  }
  function hideAlert() {
    document.getElementById('alert').className = 'alert';
  }

  function setLoading(btnId, textId, loading, label) {
    const btn = document.getElementById(btnId);
    const txt = document.getElementById(textId);
    btn.disabled = loading;
    txt.innerHTML = loading ? `<span class="spinner"></span>Processing...` : label;
  }

  async function doLogin() {
    const username = document.getElementById('login-user').value.trim();
    const password = document.getElementById('login-pass').value;
    if (!username || !password) { showAlert('Please fill in all fields.', 'error'); return; }

    setLoading('btn-login', 'login-text', true, 'Access System');
    hideAlert();
    try {
      const res = await fetch('api/auth.php', {
        method: 'POST', headers: {'Content-Type':'application/json'},
        body: JSON.stringify({ action:'login', username, password })
      });
      const data = await res.json();
      if (data.success) {
        showAlert('Access granted. Redirecting...', 'success');
        setTimeout(() => window.location.href = 'dashboard.php', 900);
      } else {
        showAlert(data.error || 'Login failed.', 'error');
        setLoading('btn-login', 'login-text', false, 'Access System');
      }
    } catch(e) {
      showAlert('Network error. Please try again.', 'error');
      setLoading('btn-login', 'login-text', false, 'Access System');
    }
  }

  async function doRegister() {
    const full_name = document.getElementById('reg-name').value.trim();
    const username  = document.getElementById('reg-user').value.trim();
    const email     = document.getElementById('reg-email').value.trim();
    const password  = document.getElementById('reg-pass').value;
    const confirm   = document.getElementById('reg-confirm').value;

    if (!full_name||!username||!email||!password||!confirm) { showAlert('All fields are required.', 'error'); return; }

    setLoading('btn-register', 'reg-text', true, 'Create Account');
    hideAlert();
    try {
      const res = await fetch('api/auth.php', {
        method: 'POST', headers: {'Content-Type':'application/json'},
        body: JSON.stringify({ action:'register', full_name, username, email, password, confirm })
      });
      const data = await res.json();
      if (data.success) {
        showAlert('Account created! You can now login.', 'success');
        setTimeout(() => switchTab('login'), 1500);
      } else {
        showAlert(data.error || 'Registration failed.', 'error');
      }
    } catch(e) {
      showAlert('Network error. Please try again.', 'error');
    }
    setLoading('btn-register', 'reg-text', false, 'Create Account');
  }

  // Allow Enter key
  document.addEventListener('keydown', e => {
    if (e.key === 'Enter') {
      if (document.getElementById('panel-login').classList.contains('active')) doLogin();
      else doRegister();
    }
  });
</script>
</body>
</html>
