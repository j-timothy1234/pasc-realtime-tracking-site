<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no">
<title>PASC — Share Location</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700;900&family=Rajdhani:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
:root{--bg:#030810;--panel:#060f1e;--border:#0d2845;--cyan:#00d4ff;--green:#00ff88;--red:#ff3b5c;--yellow:#ffd700;--orange:#ff8c00;--text:#c8dff5;--muted:#4a6b8a;}
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0;}
html,body{min-height:100%;background:var(--bg);font-family:'Rajdhani',sans-serif;color:var(--text);}
body{display:flex;align-items:center;justify-content:center;min-height:100vh;padding:16px;}
.grid-bg{position:fixed;inset:0;z-index:0;background-image:linear-gradient(rgba(0,212,255,.04) 1px,transparent 1px),linear-gradient(90deg,rgba(0,212,255,.04) 1px,transparent 1px);background-size:50px 50px;}
.orb{position:fixed;border-radius:50%;filter:blur(80px);z-index:0;pointer-events:none;}
.orb-1{width:400px;height:400px;background:rgba(0,100,200,.1);top:-100px;right:-100px;}
.orb-2{width:300px;height:300px;background:rgba(0,212,255,.06);bottom:-80px;left:-80px;}
.card{position:relative;z-index:10;background:var(--panel);border:1px solid var(--border);border-top:2px solid var(--cyan);border-radius:6px;padding:32px 28px;width:100%;max-width:420px;box-shadow:0 0 60px rgba(0,0,0,.85),0 0 20px rgba(0,212,255,.15);text-align:center;}
.brand{font-family:'Orbitron',monospace;font-size:13px;font-weight:900;color:var(--cyan);letter-spacing:3px;margin-bottom:3px;}
.subtitle{font-size:10px;letter-spacing:3px;color:var(--muted);margin-bottom:24px;}

/* Status */
.status-circle{width:72px;height:72px;border-radius:50%;border:2px solid var(--border);margin:0 auto 16px;display:flex;align-items:center;justify-content:center;position:relative;transition:all .5s;}
.status-circle.searching{border-color:var(--yellow);box-shadow:0 0 18px rgba(255,215,0,.3);}
.status-circle.active   {border-color:var(--green); box-shadow:0 0 18px rgba(0,255,136,.3);}
.status-circle.error    {border-color:var(--red);   box-shadow:0 0 18px rgba(255,59,92,.3);}
.status-circle.denied   {border-color:var(--red);   box-shadow:0 0 18px rgba(255,59,92,.3);}
.status-circle.https-err{border-color:var(--orange);box-shadow:0 0 18px rgba(255,140,0,.3);}
.status-ring{position:absolute;inset:-8px;border-radius:50%;border:1px solid currentColor;animation:ring-pulse 2s ease-in-out infinite;opacity:0;}
@keyframes ring-pulse{0%{transform:scale(1);opacity:.6}100%{transform:scale(1.4);opacity:0}}
.status-icon svg{width:32px;height:32px;}
.status-label{font-family:'Orbitron',monospace;font-size:12px;font-weight:700;letter-spacing:2px;margin-bottom:5px;}
.status-label.searching{color:var(--yellow);}
.status-label.active   {color:var(--green);}
.status-label.error,.status-label.denied{color:var(--red);}
.status-label.https-err{color:var(--orange);}
.status-msg{font-size:13px;color:var(--muted);margin-bottom:18px;line-height:1.6;}

/* HTTPS warning box */
.https-warn{background:rgba(255,140,0,.07);border:1px solid rgba(255,140,0,.35);border-radius:4px;padding:14px 16px;margin-bottom:16px;text-align:left;display:none;}
.https-warn h4{font-family:'Orbitron',monospace;font-size:10px;letter-spacing:2px;color:var(--orange);margin-bottom:10px;}
.https-warn p{font-size:12px;color:var(--text);line-height:1.7;margin-bottom:8px;}
.https-warn ol{padding-left:18px;font-size:12px;color:var(--muted);line-height:1.8;}
.https-warn ol li{margin-bottom:4px;}
.https-warn code{background:rgba(255,255,255,.07);padding:1px 5px;border-radius:2px;font-family:monospace;font-size:11px;color:var(--cyan);}
.https-warn .alt-link{color:var(--cyan);font-family:monospace;font-size:11px;word-break:break-all;}

/* Accuracy bar */
.acc-meter{background:rgba(0,212,255,.03);border:1px solid var(--border);border-radius:4px;padding:9px 12px;margin-bottom:12px;display:none;}
.acc-label{display:flex;justify-content:space-between;font-size:10px;color:var(--muted);margin-bottom:5px;}
.acc-bar-wrap{height:4px;background:var(--border);border-radius:3px;overflow:hidden;}
.acc-bar{height:100%;border-radius:3px;transition:width .6s,background .6s;}

/* Stats */
.stats{display:grid;grid-template-columns:1fr 1fr;gap:7px;margin-bottom:14px;}
.stat-box{background:rgba(0,212,255,.03);border:1px solid var(--border);border-radius:4px;padding:9px;text-align:left;}
.stat-lbl{font-size:9px;letter-spacing:2px;color:var(--muted);margin-bottom:2px;}
.stat-val{font-size:13px;font-weight:600;font-family:monospace;color:var(--text);}
.privacy-note{font-size:11px;color:var(--muted);line-height:1.6;padding:10px;background:rgba(0,212,255,.03);border:1px solid var(--border);border-radius:4px;text-align:left;margin-bottom:12px;}
.updates-bar{display:flex;align-items:center;justify-content:center;gap:6px;font-size:11px;color:var(--muted);letter-spacing:1px;margin-bottom:10px;}
.live-dot{width:6px;height:6px;border-radius:50%;background:var(--green);box-shadow:0 0 5px var(--green);animation:pulsate 1.5s ease-in-out infinite;flex-shrink:0;}
@keyframes pulsate{0%,100%{opacity:1}50%{opacity:.3}}
.btn-stop{width:100%;padding:11px;background:transparent;border:1px solid rgba(255,59,92,.4);border-radius:3px;font-family:'Orbitron',monospace;font-size:10px;letter-spacing:2px;color:var(--red);cursor:pointer;transition:all .2s;}
.btn-stop:hover{background:rgba(255,59,92,.1);}

/* Chrome flag button */
.flag-btn{display:inline-block;margin-top:8px;padding:8px 16px;background:rgba(0,212,255,.1);border:1px solid rgba(0,212,255,.3);border-radius:3px;font-family:'Orbitron',monospace;font-size:9px;letter-spacing:2px;color:var(--cyan);cursor:pointer;text-decoration:none;transition:all .2s;}
.flag-btn:hover{background:rgba(0,212,255,.2);}
</style>
</head>
<body>
<div class="grid-bg"></div>
<div class="orb orb-1"></div>
<div class="orb orb-2"></div>

<div class="card">
  <div class="brand">PASC</div>
  <div class="subtitle">REAL TIME TRACKING SYSTEM</div>

  <div class="status-circle searching" id="sc">
    <div class="status-ring" id="sc-ring" style="color:var(--yellow)"></div>
    <div id="sc-icon">
      <svg viewBox="0 0 24 24" fill="none" stroke="#ffd700" stroke-width="1.5">
        <circle cx="12" cy="12" r="3"/>
        <path d="M12 2v4M12 18v4M2 12h4M18 12h4" stroke-width="2"/>
        <path d="M4.93 4.93l2.83 2.83M16.24 16.24l2.83 2.83M4.93 19.07l2.83-2.83M16.24 7.76l2.83-2.83" opacity=".5"/>
      </svg>
    </div>
  </div>

  <div class="status-label searching" id="sl">INITIALISING</div>
  <div class="status-msg" id="sm">Checking connection…</div>

  <!-- HTTPS WARNING — shown when page is HTTP on a non-localhost address -->
  <div class="https-warn" id="https-warn">
    <h4>⚠ HTTPS REQUIRED FOR GPS</h4>
    <p>Your browser blocks GPS access on plain <strong>HTTP</strong> connections. This is a browser security rule — it applies to Chrome, Firefox, and Safari on Android and iPhone.</p>
    <p><strong>To fix this, choose one option:</strong></p>
    <ol>
      <li>
        <strong>Use ngrok (easiest — free, 5 min setup):</strong><br>
        <span style="color:var(--muted)">On your PC, open CMD and run:</span><br>
        <code>ngrok http 80</code><br>
        <span style="color:var(--muted)">Then share the <code>https://xxxx.ngrok.io</code> link instead.</span>
      </li>
      <li style="margin-top:6px">
        <strong>Chrome on Android — allow HTTP location:</strong><br>
        <span style="color:var(--muted)">Go to: </span><code>chrome://flags/#unsafely-treat-insecure-origin-as-secure</code><br>
        <span style="color:var(--muted)">Add your server URL, enable, relaunch Chrome.</span>
      </li>
      <li style="margin-top:6px">
        <strong>Enable HTTPS in XAMPP</strong> and use <code>https://192.168.x.x/...</code>
      </li>
    </ol>
    <div style="margin-top:10px">
      <span style="font-size:11px;color:var(--muted)">Current page URL:</span><br>
      <span class="alt-link" id="current-url"></span>
    </div>
    <div style="text-align:center;margin-top:12px">
      <a class="flag-btn" id="chrome-flag-link" href="#" onclick="openChromeFlag(event)">OPEN CHROME FLAG SETTINGS</a>
    </div>
  </div>

  <!-- Accuracy meter -->
  <div class="acc-meter" id="acc-meter">
    <div class="acc-label"><span>GPS ACCURACY</span><span id="acc-val">—</span></div>
    <div class="acc-bar-wrap"><div class="acc-bar" id="acc-bar" style="width:0%"></div></div>
  </div>

  <!-- Live stats -->
  <div class="stats" id="stats" style="display:none">
    <div class="stat-box"><div class="stat-lbl">LATITUDE</div><div class="stat-val" id="s-lat">—</div></div>
    <div class="stat-box"><div class="stat-lbl">LONGITUDE</div><div class="stat-val" id="s-lng">—</div></div>
    <div class="stat-box"><div class="stat-lbl">ACCURACY</div><div class="stat-val" id="s-acc">—</div></div>
    <div class="stat-box"><div class="stat-lbl">UPDATES SENT</div><div class="stat-val" id="s-count">0</div></div>
  </div>

  <div class="privacy-note" id="privacy-note" style="display:none">📍 Your location is being shared with the PASC administrator. Keep this page open to continue.</div>
  <div class="updates-bar" id="ub" style="display:none"><div class="live-dot"></div>Sending live updates every 5 seconds</div>
  <button class="btn-stop" id="btn-stop" style="display:none" onclick="stopTracking()">STOP SHARING LOCATION</button>
</div>

<script>
// ── BASE URL from this page's own href (link already has correct IP) ──────
const BASE_URL = (function() {
  const h   = window.location.href;
  const idx = h.toLowerCase().indexOf('/track.php');
  return idx !== -1 ? h.substring(0, idx) : h.replace(/\/[^/?#]*([?#].*)?$/, '');
})();

const TOKEN   = new URLSearchParams(window.location.search).get('t') || '';
const IS_HTTPS = location.protocol === 'https:';
const IS_LOCAL = ['localhost','127.0.0.1'].includes(location.hostname);

// ── Status helpers ────────────────────────────────────────────────────────
function setStatus(s) {
  document.getElementById('sc').className = 'status-circle ' + s;
  document.getElementById('sl').className = 'status-label ' + s;
  const ringColors = {searching:'var(--yellow)',active:'var(--green)',error:'var(--red)',denied:'var(--red)','https-err':'var(--orange)'};
  document.getElementById('sc-ring').style.color = ringColors[s] || 'var(--muted)';
}
function setLabel(t) { document.getElementById('sl').textContent = t; }
function setMsg(t)   { document.getElementById('sm').innerHTML   = t; }
function setIcon(html){ document.getElementById('sc-icon').innerHTML = html; }
const ICONS = {
  active: `<svg viewBox="0 0 24 24" fill="none" stroke="#00ff88" stroke-width="1.5"><circle cx="12" cy="12" r="3" fill="#00ff88"/><circle cx="12" cy="12" r="7" stroke-dasharray="2 2"/><circle cx="12" cy="12" r="11" stroke-dasharray="1 3" opacity=".5"/></svg>`,
  error:  `<svg viewBox="0 0 24 24" fill="none" stroke="#ff3b5c" stroke-width="1.5"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>`,
  denied: `<svg viewBox="0 0 24 24" fill="none" stroke="#ff3b5c" stroke-width="1.5"><path d="M12 9v4M12 17h.01"/><circle cx="12" cy="12" r="10"/></svg>`,
  warn:   `<svg viewBox="0 0 24 24" fill="none" stroke="#ff8c00" stroke-width="1.5"><path d="M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>`,
};

// ── HTTPS check ──────────────────────────────────────────────────────────
function checkHttps() {
  if (!TOKEN) {
    setStatus('error'); setIcon(ICONS.error);
    setLabel('INVALID LINK');
    setMsg('This tracking link is invalid or has expired.');
    return false;
  }

  if (!IS_HTTPS && !IS_LOCAL) {
    // HTTP + non-localhost = GPS will be blocked by browser
    setStatus('https-err'); setIcon(ICONS.warn);
    setLabel('HTTPS REQUIRED');
    setMsg('GPS is blocked on HTTP connections.<br>See instructions below to fix this.');
    document.getElementById('https-warn').style.display = 'block';
    document.getElementById('current-url').textContent  = location.href;
    return false;
  }
  return true;
}

// ── Accuracy meter ────────────────────────────────────────────────────────
function showAccMeter(accuracy) {
  document.getElementById('acc-meter').style.display = 'block';
  document.getElementById('acc-val').textContent     = Math.round(accuracy) + 'm';
  const pct = Math.max(4, 100 - Math.min(accuracy, 300) / 3);
  const bar = document.getElementById('acc-bar');
  bar.style.width      = pct + '%';
  bar.style.background = accuracy < 30 ? 'var(--green)' : accuracy < 100 ? 'var(--yellow)' : 'var(--red)';
}

// ── GPS state ─────────────────────────────────────────────────────────────
let watchId = null, sendTimer = null, bestCoords = null, bestAcc = Infinity, updateCount = 0;
const deviceInfo = navigator.userAgent.substring(0, 500);

function startTracking() {
  if (!navigator.geolocation) {
    setStatus('error'); setIcon(ICONS.error);
    setLabel('NOT SUPPORTED');
    setMsg('Geolocation is not available in this browser.<br>Try Chrome or Firefox.');
    return;
  }
  setStatus('searching');
  setLabel('ACQUIRING GPS');
  setMsg('Please tap <strong>Allow</strong> when your browser<br>asks for location permission.');

  watchId = navigator.geolocation.watchPosition(
    onSuccess, onError,
    { enableHighAccuracy: true, timeout: 30000, maximumAge: 0 }
  );
}

function onSuccess(pos) {
  const { latitude: lat, longitude: lng, accuracy, altitude, speed, heading } = pos.coords;
  showAccMeter(accuracy);

  // Filter: skip readings worse than 150 m (likely IP/WiFi geolocation)
  if (accuracy > 150) {
    setStatus('searching');
    setLabel('IMPROVING SIGNAL');
    setMsg(`Accuracy ${Math.round(accuracy)}m — waiting for better GPS fix.<br>Move outdoors or near a window.`);
    return;
  }

  if (accuracy < bestAcc) { bestAcc = accuracy; bestCoords = { lat, lng, accuracy, altitude, speed, heading }; }

  setStatus('active'); setIcon(ICONS.active);
  setLabel('TRANSMITTING');
  setMsg('Your location is being shared live.');
  document.getElementById('stats').style.display        = 'grid';
  document.getElementById('privacy-note').style.display = 'block';
  document.getElementById('btn-stop').style.display     = 'block';
  document.getElementById('ub').style.display           = 'flex';
  document.getElementById('s-lat').textContent = lat.toFixed(7);
  document.getElementById('s-lng').textContent = lng.toFixed(7);
  document.getElementById('s-acc').textContent = Math.round(accuracy) + 'm';

  sendLocation();
  if (!sendTimer) sendTimer = setInterval(sendLocation, 5000);
}

function onError(err) {
  if (err.code === 1) {
    setStatus('denied'); setIcon(ICONS.denied);
    setLabel('PERMISSION DENIED');
    setMsg('You denied location access.<br><br>'
      + '<strong>To fix on Android Chrome:</strong><br>'
      + 'Tap the 🔒 icon in the address bar → Site settings → Location → Allow<br><br>'
      + '<strong>To fix on iPhone Safari:</strong><br>'
      + 'Settings → Safari → Location → Allow');
  } else if (err.code === 2) {
    setStatus('error'); setIcon(ICONS.error);
    setLabel('GPS UNAVAILABLE');
    setMsg('Cannot get location.<br>Enable Location Services in your device settings,<br>then reload this page.');
  } else {
    // TIMEOUT — retry with lower accuracy to at least get a position
    setStatus('searching');
    setLabel('WEAK GPS SIGNAL');
    setMsg('GPS signal is weak. Trying with reduced accuracy…');
    if (watchId !== null) { navigator.geolocation.clearWatch(watchId); watchId = null; }
    // Retry without high accuracy (uses WiFi/cell — at least gets a position)
    watchId = navigator.geolocation.watchPosition(
      onSuccess, onErrorFinal,
      { enableHighAccuracy: false, timeout: 20000, maximumAge: 10000 }
    );
  }
}

function onErrorFinal(err) {
  setStatus('error'); setIcon(ICONS.error);
  setLabel('LOCATION FAILED');
  setMsg('Unable to get location.<br>Ensure GPS is enabled and reload.');
}

async function sendLocation() {
  if (!bestCoords || !TOKEN) return;
  try {
    const res  = await fetch(BASE_URL + '/api/log_location.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({
        token:    TOKEN,
        lat:      bestCoords.lat,
        lng:      bestCoords.lng,
        accuracy: bestCoords.accuracy,
        altitude: bestCoords.altitude,
        speed:    bestCoords.speed,
        heading:  bestCoords.heading,
        device:   deviceInfo,
      })
    });
    const data = await res.json();
    if (data.success) { updateCount++; document.getElementById('s-count').textContent = updateCount; }
    if (data.error === 'Invalid or inactive tracking token') {
      stopTracking(); setStatus('error');
      setLabel('SESSION ENDED'); setMsg('This session was stopped by the administrator.');
    }
  } catch(e) { /* retry next interval */ }
}

function stopTracking() {
  if (watchId  !== null) { navigator.geolocation.clearWatch(watchId); watchId = null; }
  if (sendTimer !== null) { clearInterval(sendTimer); sendTimer = null; }
  setStatus('error');
  setLabel('STOPPED');
  setMsg('You have stopped sharing your location.');
  document.getElementById('btn-stop').style.display = 'none';
  document.getElementById('ub').style.display       = 'none';
}

// Open Chrome insecure-origins flag page
function openChromeFlag(e) {
  e.preventDefault();
  // Copy the current URL to clipboard so user can paste it into the flag
  const url = location.href.replace(/\/track\.php.*$/, '');
  navigator.clipboard.writeText(url).catch(() => {});
  window.open('chrome://flags/#unsafely-treat-insecure-origin-as-secure', '_blank');
  // chrome:// won't open from web pages, so show instructions
  alert('Chrome blocked opening chrome://flags directly.\n\n'
      + 'Manually type in Chrome address bar:\n'
      + 'chrome://flags/#unsafely-treat-insecure-origin-as-secure\n\n'
      + 'Then paste your server URL:\n' + url
      + '\n\nEnable it, relaunch Chrome, then open the tracking link again.');
}

// Keep screen awake so GPS keeps running
if ('wakeLock' in navigator) { navigator.wakeLock.request('screen').catch(() => {}); }

window.addEventListener('beforeunload', () => {
  if (watchId !== null) navigator.geolocation.clearWatch(watchId);
  if (sendTimer) clearInterval(sendTimer);
});

// ── BOOT ──────────────────────────────────────────────────────────────────
if (checkHttps()) startTracking();
</script>
</body>
</html>