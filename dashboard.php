<?php
require_once 'includes/auth.php';
require_once 'includes/db.php';
requireLogin();
$admin   = getCurrentAdmin();
$baseUrl = getBaseUrl();   // e.g. http://192.168.1.45/pasc-tracking
$lanIp   = getServerLanIP();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>PASC Tracking — Dashboard</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700;900&family=Rajdhani:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
<style>
:root{
  --bg:#030810;--panel:#060f1e;--panel2:#08152a;--border:#0d2845;
  --cyan:#00d4ff;--green:#00ff88;--yellow:#ffd700;--red:#ff3b5c;
  --text:#c8dff5;--muted:#4a6b8a;
}
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0;}
html,body{height:100%;overflow:hidden;}
body{background:var(--bg);font-family:'Rajdhani',sans-serif;color:var(--text);display:flex;flex-direction:column;}

/* TOPBAR */
.topbar{display:flex;align-items:center;justify-content:space-between;padding:0 18px;height:54px;min-height:54px;background:var(--panel);border-bottom:1px solid var(--border);position:relative;z-index:100;gap:10px;}
.topbar::after{content:'';position:absolute;bottom:0;left:0;right:0;height:1px;background:linear-gradient(90deg,transparent,var(--cyan),transparent);opacity:0.5;}
.tb-left{display:flex;align-items:center;gap:12px;min-width:0;}
.brand{font-family:'Orbitron',monospace;font-size:12px;font-weight:900;color:var(--cyan);letter-spacing:2px;white-space:nowrap;}
.brand span{color:var(--text);font-weight:400;}
.badge-live{padding:3px 8px;background:rgba(0,255,136,0.1);border:1px solid rgba(0,255,136,0.3);border-radius:2px;font-size:9px;letter-spacing:2px;color:var(--green);display:flex;align-items:center;gap:5px;white-space:nowrap;}
.live-dot{width:6px;height:6px;border-radius:50%;background:var(--green);box-shadow:0 0 5px var(--green);animation:pulsate 1.5s ease-in-out infinite;flex-shrink:0;}
@keyframes pulsate{0%,100%{opacity:1}50%{opacity:0.3}}
.tb-right{display:flex;align-items:center;gap:10px;flex-shrink:0;}
.admin-pill{display:flex;align-items:center;gap:7px;font-size:13px;white-space:nowrap;}
.admin-pill .dot{width:7px;height:7px;border-radius:50%;background:var(--green);box-shadow:0 0 5px var(--green);flex-shrink:0;}
.btn-sm{padding:6px 12px;background:transparent;border:1px solid var(--border);border-radius:3px;font-family:'Orbitron',monospace;font-size:9px;letter-spacing:2px;color:var(--muted);cursor:pointer;transition:all .2s;white-space:nowrap;}
.btn-sm:hover{border-color:var(--red);color:var(--red);}

/* IP NOTICE BAR */
.ip-bar{padding:6px 18px;background:rgba(255,215,0,0.06);border-bottom:1px solid rgba(255,215,0,0.2);display:flex;align-items:center;gap:10px;font-size:12px;flex-wrap:wrap;}
.ip-bar-label{color:var(--yellow);font-family:'Orbitron',monospace;font-size:9px;letter-spacing:2px;white-space:nowrap;}
.ip-bar-val{font-family:monospace;color:var(--text);font-size:12px;}
.ip-edit-btn{padding:3px 10px;background:transparent;border:1px solid rgba(255,215,0,0.4);border-radius:2px;font-family:'Orbitron',monospace;font-size:8px;letter-spacing:2px;color:var(--yellow);cursor:pointer;transition:all .2s;white-space:nowrap;}
.ip-edit-btn:hover{background:rgba(255,215,0,0.1);}
.ip-input{background:rgba(255,215,0,0.05);border:1px solid rgba(255,215,0,0.4);border-radius:2px;padding:3px 8px;color:var(--text);font-family:monospace;font-size:12px;width:160px;outline:none;}

/* LAYOUT */
.main{display:flex;flex:1;overflow:hidden;}

/* SIDEBAR */
.sidebar{width:290px;min-width:290px;background:var(--panel);border-right:1px solid var(--border);display:flex;flex-direction:column;overflow:hidden;}
@media(max-width:768px){
  .sidebar{position:fixed;bottom:0;left:0;right:0;width:100%;min-width:unset;height:56%;border-right:none;border-top:2px solid var(--border);z-index:200;transform:translateY(calc(100% - 46px));transition:transform .3s;}
  .sidebar.open{transform:translateY(0);}
  .ip-bar{display:none;}
}
.sb-toggle{display:none;width:100%;padding:12px;background:var(--panel2);border:none;border-bottom:1px solid var(--border);font-family:'Orbitron',monospace;font-size:9px;letter-spacing:3px;color:var(--cyan);cursor:pointer;}
@media(max-width:768px){.sb-toggle{display:block;}}
.sb-header{padding:12px 14px;border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between;gap:8px;}
.sb-title{font-family:'Orbitron',monospace;font-size:9px;letter-spacing:3px;color:var(--cyan);}
.btn-gen{padding:7px 11px;background:var(--cyan);border:none;border-radius:3px;font-family:'Orbitron',monospace;font-size:8px;font-weight:700;letter-spacing:2px;color:#000;cursor:pointer;transition:all .2s;white-space:nowrap;}
.btn-gen:hover{background:#00eeff;box-shadow:0 0 14px rgba(0,212,255,.5);}
.sessions-list{flex:1;overflow-y:auto;padding:7px;}
.sessions-list::-webkit-scrollbar{width:3px;}
.sessions-list::-webkit-scrollbar-thumb{background:var(--border);}

/* SESSION CARD */
.session-card{background:var(--panel2);border:1px solid var(--border);border-left-width:3px;border-radius:4px;padding:11px 10px;margin-bottom:7px;cursor:pointer;transition:all .2s;}
.session-card:hover,.session-card.selected{border-color:rgba(255,255,255,.2);box-shadow:0 2px 12px rgba(0,0,0,.5);}
.sc-top{display:flex;align-items:center;gap:7px;margin-bottom:7px;}
.sc-dot{width:9px;height:9px;border-radius:50%;flex-shrink:0;}
.sc-name{font-size:13px;font-weight:600;flex:1;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;}
.sc-badge{font-family:'Orbitron',monospace;font-size:8px;letter-spacing:1px;padding:2px 5px;border-radius:2px;flex-shrink:0;}
.sc-badge.live{background:rgba(0,255,136,.1);color:var(--green);border:1px solid rgba(0,255,136,.3);}
.sc-badge.off{background:rgba(255,59,92,.08);color:var(--red);border:1px solid rgba(255,59,92,.2);}
.sc-coords{font-size:10px;color:var(--muted);font-family:monospace;margin-bottom:4px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;}
.sc-meta{font-size:10px;color:var(--muted);margin-bottom:7px;}
.sc-actions{display:flex;gap:4px;}
.sc-btn{flex:1;padding:4px 2px;border:1px solid var(--border);background:transparent;border-radius:2px;font-size:8px;letter-spacing:1px;cursor:pointer;color:var(--muted);transition:all .2s;font-family:'Orbitron',monospace;}
.sc-btn:hover{border-color:var(--cyan);color:var(--cyan);}
.sc-btn.danger:hover{border-color:var(--red);color:var(--red);}
.empty-state{text-align:center;padding:36px 14px;color:var(--muted);}
.empty-state p{font-size:11px;letter-spacing:2px;margin-top:8px;}

/* MAP */
.map-wrap{flex:1;position:relative;}
#map{width:100%;height:100%;}
.leaflet-tile{filter:brightness(.65) saturate(.55) hue-rotate(195deg);}
.leaflet-container{background:#030810;}
.leaflet-popup-content-wrapper{background:var(--panel);border:1px solid var(--border);color:var(--text);border-radius:4px;font-family:'Rajdhani',sans-serif;}
.leaflet-popup-tip{background:var(--panel);}
.leaflet-popup-content{margin:10px 14px;font-size:13px;}

/* MAP OVERLAY STATS */
.map-stats{position:absolute;top:10px;right:10px;z-index:500;pointer-events:none;}
.stat-card{background:rgba(3,8,16,.88);backdrop-filter:blur(8px);border:1px solid var(--border);border-radius:4px;padding:9px 13px;min-width:160px;}
.stat-card h4{font-family:'Orbitron',monospace;font-size:8px;letter-spacing:3px;color:var(--cyan);margin-bottom:7px;}
.stat-row{display:flex;justify-content:space-between;align-items:center;margin-bottom:3px;font-size:12px;}
.stat-val{font-weight:700;font-size:13px;}

/* ANIMATED MARKER CSS */
.pm-wrap{display:flex;flex-direction:column;align-items:center;pointer-events:auto;}
.pm-label{font-family:'Orbitron',monospace;font-size:9px;font-weight:700;letter-spacing:.5px;padding:2px 7px;border-radius:3px;white-space:nowrap;margin-bottom:3px;border:1px solid;background:rgba(3,8,16,.85);backdrop-filter:blur(4px);cursor:pointer;}
.pm-dot-wrap{position:relative;display:flex;align-items:center;justify-content:center;}
.pm-dot{border-radius:50%;border:2px solid rgba(0,0,0,.6);cursor:pointer;position:relative;z-index:2;}
.pm-ring{position:absolute;border-radius:50%;border:2px solid;animation:pm-ring-anim 2s ease-out infinite;z-index:1;}
.pm-ring2{position:absolute;border-radius:50%;border:1.5px solid;animation:pm-ring-anim 2s ease-out .7s infinite;z-index:1;}
@keyframes pm-ring-anim{0%{transform:scale(1);opacity:.7}100%{transform:scale(3.2);opacity:0}}

/* MODAL */
.modal-backdrop{position:fixed;inset:0;background:rgba(0,0,0,.78);backdrop-filter:blur(5px);z-index:1000;display:flex;align-items:center;justify-content:center;opacity:0;pointer-events:none;transition:opacity .25s;}
.modal-backdrop.show{opacity:1;pointer-events:all;}
.modal{background:var(--panel);border:1px solid var(--border);border-top:2px solid var(--cyan);border-radius:4px;padding:28px;width:100%;max-width:480px;margin:16px;box-shadow:0 0 60px rgba(0,0,0,.9),0 0 20px rgba(0,212,255,.15);transform:translateY(14px);transition:transform .25s;}
.modal-backdrop.show .modal{transform:translateY(0);}
.modal h3{font-family:'Orbitron',monospace;font-size:12px;letter-spacing:2px;color:var(--cyan);margin-bottom:16px;}
.field-label{font-size:9px;letter-spacing:3px;color:var(--muted);display:block;margin-bottom:6px;text-transform:uppercase;}
.modal-input{width:100%;background:rgba(0,212,255,.03);border:1px solid var(--border);border-radius:3px;padding:10px 13px;color:var(--text);font-family:'Rajdhani',sans-serif;font-size:15px;outline:none;transition:border .2s;}
.modal-input:focus{border-color:var(--cyan);}
.link-result-box{margin-top:14px;}
.link-box{background:var(--panel2);border:1px solid var(--border);border-radius:3px;padding:11px 13px;font-family:monospace;font-size:11px;color:var(--cyan);word-break:break-all;line-height:1.6;margin-bottom:4px;}
.link-note{font-size:10px;color:var(--muted);padding:6px 10px;background:rgba(0,255,136,.04);border:1px solid rgba(0,255,136,.15);border-radius:3px;}
.modal-btns{display:flex;gap:8px;margin-top:14px;flex-wrap:wrap;}
.btn-primary{flex:1;min-width:80px;padding:10px;background:var(--cyan);border:none;border-radius:3px;font-family:'Orbitron',monospace;font-size:9px;font-weight:700;letter-spacing:2px;color:#000;cursor:pointer;transition:all .2s;}
.btn-primary:hover{background:#00eeff;}
.btn-primary:disabled{opacity:.5;cursor:not-allowed;}
.btn-green{background:var(--green);color:#000;}
.btn-green:hover{background:#00ffaa!important;}
.btn-cancel{padding:10px 16px;background:transparent;border:1px solid var(--border);border-radius:3px;font-family:'Orbitron',monospace;font-size:9px;letter-spacing:2px;color:var(--muted);cursor:pointer;transition:all .2s;}
.btn-cancel:hover{border-color:var(--muted);}

/* TOAST */
.toast{position:fixed;bottom:18px;left:50%;transform:translateX(-50%) translateY(16px);background:var(--panel);border:1px solid var(--border);border-radius:4px;padding:9px 20px;font-size:12px;letter-spacing:1px;z-index:9999;opacity:0;transition:all .3s;pointer-events:none;white-space:nowrap;max-width:90vw;text-align:center;}
.toast.show{opacity:1;transform:translateX(-50%) translateY(0);}
.toast.success{border-color:rgba(0,255,136,.5);color:var(--green);}
.toast.error{border-color:rgba(255,59,92,.5);color:var(--red);}
.spinner{width:11px;height:11px;border:2px solid rgba(0,0,0,.3);border-top-color:#000;border-radius:50%;animation:spin .6s linear infinite;display:inline-block;margin-right:5px;vertical-align:middle;}
@keyframes spin{to{transform:rotate(360deg)}}
</style>
</head>
<body>

<!-- TOPBAR -->
<div class="topbar">
  <div class="tb-left">
    <div class="brand">PASC <span>TRACKING</span></div>
    <div class="badge-live"><div class="live-dot"></div>LIVE</div>
  </div>
  <div class="tb-right">
    <div class="admin-pill"><div class="dot"></div><?= htmlspecialchars($admin['full_name']) ?></div>
    <button class="btn-sm" onclick="doLogout()">LOGOUT</button>
  </div>
</div>

<!-- IP BAR — shows detected server IP, lets admin correct it -->
<div class="ip-bar" id="ip-bar">
  <span class="ip-bar-label">SERVER IP</span>
  <span class="ip-bar-val" id="ip-display"><?= htmlspecialchars($lanIp) ?></span>
  <span style="color:var(--muted);font-size:11px;">→ links will use this IP</span>
  <button class="ip-edit-btn" onclick="toggleIpEdit()">CHANGE IP</button>
  <span id="ip-edit-wrap" style="display:none;align-items:center;gap:6px;">
    <input class="ip-input" id="ip-input" placeholder="192.168.x.x or ngrok host" value="<?= htmlspecialchars($lanIp) ?>">
    <button class="ip-edit-btn" onclick="saveIp()">SAVE</button>
  </span>
</div>

<!-- HTTPS WARNING BAR — GPS won't work on HTTP for other devices -->
<?php if (empty($_SERVER['HTTPS']) || $_SERVER['HTTPS'] === 'off'): ?>
<div style="padding:7px 18px;background:rgba(255,140,0,.07);border-bottom:1px solid rgba(255,140,0,.3);display:flex;align-items:center;gap:10px;flex-wrap:wrap;font-size:12px;">
  <span style="color:#ff8c00;font-family:'Orbitron',monospace;font-size:9px;letter-spacing:2px;white-space:nowrap;">⚠ HTTP MODE</span>
  <span style="color:var(--muted);">GPS tracking requires <strong style="color:var(--text)">HTTPS</strong>. Tracking links won't work on other devices until you set up HTTPS or use ngrok.</span>
  <a href="https-setup.php" style="padding:3px 10px;background:rgba(255,140,0,.1);border:1px solid rgba(255,140,0,.35);border-radius:2px;font-family:'Orbitron',monospace;font-size:8px;letter-spacing:2px;color:#ff8c00;text-decoration:none;white-space:nowrap;">VIEW SETUP GUIDE</a>
</div>
<?php endif; ?>

<div class="main">
  <!-- SIDEBAR -->
  <div class="sidebar" id="sidebar">
    <button class="sb-toggle" onclick="document.getElementById('sidebar').classList.toggle('open')">▲ TRACKED DEVICES</button>
    <div class="sb-header">
      <div class="sb-title">TRACKED DEVICES</div>
      <button class="btn-gen" onclick="openModal()">+ GEN LINK</button>
    </div>
    <div class="sessions-list" id="sessions-list">
      <div class="empty-state">
        <svg width="38" height="38" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" opacity=".25"><circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="3"/></svg>
        <p>NO DEVICES</p>
        <p style="font-size:10px;margin-top:4px;letter-spacing:1px;">Generate a tracking link to begin</p>
      </div>
    </div>
  </div>

  <!-- MAP -->
  <div class="map-wrap">
    <div id="map"></div>
    <div class="map-stats">
      <div class="stat-card">
        <h4>SYSTEM STATUS</h4>
        <div class="stat-row"><span>Active Now</span><span class="stat-val" id="st-active" style="color:var(--green)">0</span></div>
        <div class="stat-row"><span>Total Sessions</span><span class="stat-val" id="st-total">0</span></div>
        <div class="stat-row"><span style="display:flex;align-items:center;gap:5px"><span class="live-dot"></span>Poll Rate</span><span style="color:var(--cyan);font-size:11px;font-weight:600">4s</span></div>
      </div>
    </div>
  </div>
</div>

<!-- GENERATE MODAL -->
<div class="modal-backdrop" id="gen-modal">
  <div class="modal">
    <h3>GENERATE TRACKING LINK</h3>
    <label class="field-label">Device / Person Label</label>
    <input class="modal-input" type="text" id="gen-label" placeholder="e.g. John's Phone, Delivery Van…" maxlength="100">

    <div class="link-result-box" id="link-result" style="display:none">
      <label class="field-label" style="margin-top:2px">Shareable Tracking Link</label>
      <div class="link-box" id="link-text"></div>
      <div class="link-note">✓ Share via WhatsApp, SMS, or email. Works on any device on the same network as this server.</div>
    </div>

    <div class="modal-btns">
      <button class="btn-primary" id="gen-btn" onclick="generateLink()">GENERATE</button>
      <button class="btn-primary btn-green" id="copy-btn" style="display:none" onclick="copyGeneratedLink()">COPY LINK</button>
      <button class="btn-cancel" onclick="closeModal()">CLOSE</button>
    </div>
  </div>
</div>

<div class="toast" id="toast"></div>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
// ══════════════════════════════════════════════════════════════
//  BASE URL — PHP-injected LAN IP (overridable by admin)
//  Falls back to window.location if PHP gave localhost
// ══════════════════════════════════════════════════════════════
const PHP_BASE   = <?= json_encode(rtrim($baseUrl, '/')) ?>;  // e.g. http://192.168.1.45/pasc-tracking
const PHP_IP     = <?= json_encode($lanIp) ?>;

// If PHP detected localhost (admin is accessing via localhost),
// try to use window.location.hostname as a fallback hint.
// The admin can also manually override via the IP bar.
function getBaseUrl() {
  const stored = localStorage.getItem('pasc_base_url');
  if (stored) return stored;
  // If PHP gave a real LAN IP, use it
  if (PHP_IP && PHP_IP !== 'localhost' && PHP_IP !== '127.0.0.1') return PHP_BASE;
  // PHP saw localhost — build from window.location
  const h = window.location;
  const path = h.pathname.replace(/\/dashboard\.php.*$/i, '');
  return h.protocol + '//' + h.hostname + (h.port && h.port !== '80' && h.port !== '443' ? ':' + h.port : '') + path;
}

let BASE_URL = getBaseUrl();

// ── IP override UI ────────────────────────────────────────────
function toggleIpEdit() {
  const w = document.getElementById('ip-edit-wrap');
  w.style.display = w.style.display === 'none' ? 'flex' : 'none';
}
function saveIp() {
  const val = document.getElementById('ip-input').value.trim();
  if (!val) return;
  // Build new base with custom IP, preserving path and port
  const h    = window.location;
  const port = h.port && h.port !== '80' && h.port !== '443' ? ':' + h.port : '';
  const path = h.pathname.replace(/\/dashboard\.php.*$/i, '');
  BASE_URL   = h.protocol + '//' + val + port + path;
  localStorage.setItem('pasc_base_url', BASE_URL);
  document.getElementById('ip-display').textContent = val;
  document.getElementById('ip-edit-wrap').style.display = 'none';
  showToast('Server IP updated — new links will use ' + val, 'success');
}

// ══════════════════════════════════════════════════════════════
//  COLORS
// ══════════════════════════════════════════════════════════════
const COLORS = [
  '#00d4ff','#00ff88','#ffd700','#ff6b35','#c77dff',
  '#ff3b5c','#00f5d4','#fb5607','#8338ec','#3a86ff',
  '#ff006e','#ffbe0b','#06d6a0','#ef476f','#118ab2',
];
const colorMap = {};
let   colorIdx = 0;
function getColor(token) {
  if (!colorMap[token]) { colorMap[token] = COLORS[colorIdx++ % COLORS.length]; }
  return colorMap[token];
}

// ══════════════════════════════════════════════════════════════
//  MAP
// ══════════════════════════════════════════════════════════════
const map = L.map('map', { zoomControl: true, attributionControl: false }).setView([1.3, 32.3], 7);
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 19 }).addTo(map);

// ── Animated marker ───────────────────────────────────────────
function makeMarkerIcon(label, color, isActive) {
  const sz   = 14;
  const rings = isActive ? `
    <div class="pm-ring"  style="width:${sz}px;height:${sz}px;border-color:${color};"></div>
    <div class="pm-ring2" style="width:${sz}px;height:${sz}px;border-color:${color};"></div>` : '';
  return L.divIcon({
    className: '',
    html: `<div class="pm-wrap">
      <div class="pm-label" style="color:${color};border-color:${color};">${esc(label)}</div>
      <div class="pm-dot-wrap" style="width:${sz}px;height:${sz}px;">
        ${rings}
        <div class="pm-dot" style="width:${sz}px;height:${sz}px;background:${color};box-shadow:0 0 8px ${color};"></div>
      </div>
    </div>`,
    iconSize:   [130, 44],
    iconAnchor: [65,  44],
    popupAnchor:[0,  -46],
  });
}

// ══════════════════════════════════════════════════════════════
//  STATE
// ══════════════════════════════════════════════════════════════
let sessions = [], markers = {}, polylines = {}, paths = {}, selectedToken = null;

// ══════════════════════════════════════════════════════════════
//  FETCH
// ══════════════════════════════════════════════════════════════
async function fetchSessions() {
  try {
    const res  = await fetch('api/get_locations.php');
    const data = await res.json();
    if (!data.success) return;
    sessions = data.sessions || [];
    renderSidebar();
    renderMap();
    renderStats();
  } catch(e) {}
}

// ══════════════════════════════════════════════════════════════
//  SIDEBAR
// ══════════════════════════════════════════════════════════════
function renderSidebar() {
  const el = document.getElementById('sessions-list');
  if (!sessions.length) {
    el.innerHTML = `<div class="empty-state">
      <svg width="38" height="38" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" opacity=".25"><circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="3"/></svg>
      <p>NO DEVICES</p><p style="font-size:10px;margin-top:4px;letter-spacing:1px;">Generate a tracking link to begin</p>
    </div>`;
    return;
  }
  el.innerHTML = sessions.map(s => {
    const col    = getColor(s.session_token);
    const active = parseInt(s.is_active);
    const hasLoc = s.latitude != null;
    const lbl    = esc(s.label || 'Unnamed');
    return `<div class="session-card${selectedToken===s.session_token?' selected':''}"
                 style="border-left-color:${col}"
                 onclick="selectSession('${s.session_token}')">
      <div class="sc-top">
        <span class="sc-dot" style="background:${col};box-shadow:0 0 5px ${col}"></span>
        <span class="sc-name" title="${lbl}">${lbl}</span>
        <span class="sc-badge ${active?'live':'off'}">${active?'LIVE':'OFF'}</span>
      </div>
      <div class="sc-coords">${hasLoc
        ? `${parseFloat(s.latitude).toFixed(5)}, ${parseFloat(s.longitude).toFixed(5)}`
        : 'Awaiting first location…'}</div>
      <div class="sc-meta">Last seen: ${s.last_seen?timeAgo(s.last_seen):'Never'}${s.speed?' · '+parseFloat(s.speed).toFixed(1)+' m/s':''}</div>
      <div class="sc-actions">
        <button class="sc-btn" onclick="event.stopPropagation();copyLink('${s.session_token}')">LINK</button>
        <button class="sc-btn" onclick="event.stopPropagation();focusDevice('${s.session_token}')">ZOOM</button>
        <button class="sc-btn" onclick="event.stopPropagation();toggleSession('${s.session_token}',${active?0:1})">${active?'STOP':'START'}</button>
        <button class="sc-btn danger" onclick="event.stopPropagation();deleteSession('${s.session_token}')">DEL</button>
      </div>
    </div>`;
  }).join('');
}

// ══════════════════════════════════════════════════════════════
//  MAP RENDERING
// ══════════════════════════════════════════════════════════════
function renderMap() {
  const seen = new Set();
  sessions.forEach(s => {
    const token  = s.session_token;
    const active = parseInt(s.is_active);
    const color  = getColor(token);
    const label  = s.label || 'Unnamed';
    seen.add(token);
    if (!s.latitude) return;

    const lat = parseFloat(s.latitude);
    const lng = parseFloat(s.longitude);

    if (markers[token]) {
      markers[token].setLatLng([lat, lng]);
      markers[token].setIcon(makeMarkerIcon(label, color, active));
    } else {
      markers[token] = L.marker([lat, lng], { icon: makeMarkerIcon(label, color, active) })
        .addTo(map)
        .bindPopup(makePopup(s, color, lat, lng));
    }

    // Trail
    if (!paths[token]) paths[token] = [];
    const trail = paths[token];
    const last  = trail[trail.length - 1];
    if (!last || last[0] !== lat || last[1] !== lng) trail.push([lat, lng]);

    if (polylines[token]) {
      polylines[token].setLatLngs(trail);
    } else if (trail.length > 1) {
      polylines[token] = L.polyline(trail, { color, weight:2, opacity:.5, dashArray:'6 5' }).addTo(map);
    }
  });

  // Remove stale markers
  Object.keys(markers).forEach(t => {
    if (!seen.has(t)) {
      map.removeLayer(markers[t]);   delete markers[t];
      if (polylines[t]) { map.removeLayer(polylines[t]); delete polylines[t]; }
      delete paths[t];
    }
  });
}

function makePopup(s, color, lat, lng) {
  return `<div>
    <div style="font-weight:700;font-size:14px;color:${color};margin-bottom:5px;">${esc(s.label||'Unnamed')}</div>
    <div style="font-size:11px;color:var(--muted)">Lat: <b style="color:var(--text)">${lat.toFixed(7)}</b></div>
    <div style="font-size:11px;color:var(--muted)">Lng: <b style="color:var(--text)">${lng.toFixed(7)}</b></div>
    ${s.accuracy?`<div style="font-size:11px;color:var(--muted)">Accuracy: <b style="color:var(--text)">${Math.round(s.accuracy)}m</b></div>`:''}
    ${s.speed?`<div style="font-size:11px;color:var(--muted)">Speed: <b style="color:var(--text)">${parseFloat(s.speed).toFixed(1)} m/s</b></div>`:''}
    <div style="font-size:10px;color:var(--muted);margin-top:4px">${s.last_seen?timeAgo(s.last_seen):'—'}</div>
  </div>`;
}

function renderStats() {
  const a = sessions.filter(s => parseInt(s.is_active)).length;
  document.getElementById('st-active').textContent = a;
  document.getElementById('st-total').textContent  = sessions.length;
}

// ══════════════════════════════════════════════════════════════
//  SELECT / FOCUS
// ══════════════════════════════════════════════════════════════
function selectSession(token) {
  selectedToken = token;
  renderSidebar();
  focusDevice(token);
  loadHistory(token);
}

function focusDevice(token) {
  const s = sessions.find(x => x.session_token === token);
  if (s && s.latitude) {
    map.flyTo([parseFloat(s.latitude), parseFloat(s.longitude)], 17, { duration: 1.5 });
    setTimeout(() => { if (markers[token]) markers[token].openPopup(); }, 1600);
  }
}

async function loadHistory(token) {
  try {
    const res  = await fetch('api/get_history.php?token=' + token);
    const data = await res.json();
    if (!data.success || data.history.length < 2) return;
    paths[token] = data.history.map(p => [parseFloat(p.latitude), parseFloat(p.longitude)]);
    const color  = getColor(token);
    if (polylines[token]) map.removeLayer(polylines[token]);
    polylines[token] = L.polyline(paths[token], { color, weight:2, opacity:.5, dashArray:'6 5' }).addTo(map);
  } catch(e) {}
}

// ══════════════════════════════════════════════════════════════
//  SESSION ACTIONS
// ══════════════════════════════════════════════════════════════
async function toggleSession(token, active) {
  await fetch('api/manage_session.php', {
    method:'POST', headers:{'Content-Type':'application/json'},
    body: JSON.stringify({ action:'toggle', token, active })
  });
  fetchSessions();
}

async function deleteSession(token) {
  if (!confirm('Delete this session and all location history?')) return;
  await fetch('api/manage_session.php', {
    method:'POST', headers:{'Content-Type':'application/json'},
    body: JSON.stringify({ action:'delete', token })
  });
  if (markers[token])   { map.removeLayer(markers[token]);   delete markers[token]; }
  if (polylines[token]) { map.removeLayer(polylines[token]); delete polylines[token]; }
  delete paths[token]; delete colorMap[token];
  if (selectedToken === token) selectedToken = null;
  showToast('Session deleted', 'success');
  fetchSessions();
}

// ══════════════════════════════════════════════════════════════
//  LINK GENERATION & COPY — uses BASE_URL (real LAN IP)
// ══════════════════════════════════════════════════════════════
function buildLink(token) {
  return BASE_URL.replace(/\/$/, '') + '/track.php?t=' + token;
}

function copyLink(token) {
  const link = buildLink(token);
  navigator.clipboard.writeText(link)
    .then(() => showToast('Link copied! (' + link.split('/')[2] + ')', 'success'))
    .catch(() => prompt('Copy this tracking link:', link));
}

let _genToken = null;
function openModal() {
  _genToken = null;
  document.getElementById('gen-label').value        = '';
  document.getElementById('link-result').style.display = 'none';
  document.getElementById('gen-btn').textContent    = 'GENERATE';
  document.getElementById('gen-btn').disabled       = false;
  document.getElementById('copy-btn').style.display = 'none';
  document.getElementById('gen-modal').classList.add('show');
  setTimeout(() => document.getElementById('gen-label').focus(), 250);
}
function closeModal() {
  document.getElementById('gen-modal').classList.remove('show');
  if (_genToken) fetchSessions();
}
async function generateLink() {
  const label = document.getElementById('gen-label').value.trim() || 'Device ' + new Date().toLocaleTimeString();
  const btn   = document.getElementById('gen-btn');
  btn.innerHTML = '<span class="spinner"></span>Generating…';
  btn.disabled  = true;
  try {
    const res  = await fetch('api/manage_session.php', {
      method:'POST', headers:{'Content-Type':'application/json'},
      body: JSON.stringify({ action:'create', label })
    });
    const data = await res.json();
    if (data.success) {
      _genToken = data.token;
      const link = buildLink(data.token);
      document.getElementById('link-text').textContent      = link;
      document.getElementById('link-result').style.display  = 'block';
      document.getElementById('copy-btn').style.display     = 'inline-flex';
      btn.textContent = '+ ANOTHER';
      btn.disabled    = false;
      fetchSessions();
    } else {
      showToast(data.error || 'Failed to generate', 'error');
      btn.textContent = 'GENERATE';
      btn.disabled    = false;
    }
  } catch(e) {
    showToast('Network error', 'error');
    btn.textContent = 'GENERATE';
    btn.disabled    = false;
  }
}
function copyGeneratedLink() {
  const text = document.getElementById('link-text').textContent;
  navigator.clipboard.writeText(text)
    .then(() => showToast('Link copied!', 'success'))
    .catch(() => prompt('Copy this tracking link:', text));
}

// ══════════════════════════════════════════════════════════════
//  LOGOUT
// ══════════════════════════════════════════════════════════════
async function doLogout() {
  await fetch('api/auth.php', {
    method:'POST', headers:{'Content-Type':'application/json'},
    body: JSON.stringify({ action:'logout' })
  });
  window.location.href = 'login.php';
}

// ══════════════════════════════════════════════════════════════
//  HELPERS
// ══════════════════════════════════════════════════════════════
function showToast(msg, type='success') {
  const t = document.getElementById('toast');
  t.textContent = msg; t.className = `toast ${type} show`;
  setTimeout(() => t.className = 'toast', 3500);
}
function timeAgo(dt) {
  const d = Math.floor((Date.now() - new Date(dt)) / 1000);
  if (d < 5)     return 'just now';
  if (d < 60)    return d + 's ago';
  if (d < 3600)  return Math.floor(d/60) + 'm ago';
  if (d < 86400) return Math.floor(d/3600) + 'h ago';
  return Math.floor(d/86400) + 'd ago';
}
function esc(s) {
  return String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
}
document.getElementById('gen-modal').addEventListener('click', e => { if (e.target.id==='gen-modal') closeModal(); });
document.getElementById('gen-label').addEventListener('keydown', e => { if (e.key==='Enter') generateLink(); });

// ══════════════════════════════════════════════════════════════
//  BOOT
// ══════════════════════════════════════════════════════════════
fetchSessions();
setInterval(fetchSessions, 4000);
</script>
</body>
</html>