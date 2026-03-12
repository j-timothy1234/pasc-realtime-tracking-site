<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>PASC — HTTPS Setup Guide</title>
<link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700;900&family=Rajdhani:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>

:root{--bg:#030810;--panel:#060f1e;--border:#0d2845;--cyan:#00d4ff;--green:#00ff88;--yellow:#ffd700;--red:#ff3b5c;--text:#c8dff5;--muted:#4a6b8a;}
*{box-sizing:border-box;margin:0;padding:0;}
body{background:var(--bg);font-family:'Rajdhani',sans-serif;color:var(--text);padding:30px 20px;max-width:760px;margin:0 auto;}
h1{font-family:'Orbitron',monospace;font-size:16px;color:var(--cyan);letter-spacing:3px;margin-bottom:6px;}
.sub{font-size:12px;letter-spacing:2px;color:var(--muted);margin-bottom:32px;}
.step{background:var(--panel);border:1px solid var(--border);border-left:3px solid var(--cyan);border-radius:4px;padding:20px 24px;margin-bottom:16px;}
.step-num{font-family:'Orbitron',monospace;font-size:10px;letter-spacing:3px;color:var(--cyan);margin-bottom:8px;}
.step h3{font-size:15px;font-weight:700;margin-bottom:10px;}
.step p{font-size:13px;color:var(--muted);line-height:1.7;margin-bottom:8px;}
code{background:rgba(0,212,255,.08);border:1px solid rgba(0,212,255,.2);padding:2px 7px;border-radius:3px;font-family:monospace;font-size:12px;color:var(--cyan);}
pre{background:rgba(0,0,0,.4);border:1px solid var(--border);border-radius:4px;padding:14px 16px;font-family:monospace;font-size:13px;color:var(--green);overflow-x:auto;margin:10px 0;line-height:1.6;}
.note{background:rgba(255,215,0,.06);border:1px solid rgba(255,215,0,.25);border-radius:3px;padding:10px 14px;font-size:12px;color:var(--yellow);margin-top:10px;}
a{color:var(--cyan);}
.back{display:inline-block;margin-bottom:24px;padding:8px 18px;border:1px solid var(--border);border-radius:3px;font-family:'Orbitron',monospace;font-size:9px;letter-spacing:2px;color:var(--muted);text-decoration:none;transition:all .2s;}
.back:hover{border-color:var(--cyan);color:var(--cyan);}

</style>

</head>

<body>

<a class="back" href="dashboard.php">← BACK TO DASHBOARD</a>
<h1>HTTPS SETUP GUIDE</h1>
<div class="sub">Required for GPS tracking on real devices</div>

<div class="note">⚠ Browsers block GPS access on HTTP pages (non-localhost). You must serve PASC over HTTPS for tracking links to work on other devices.</div>

<div style="margin-top:24px"></div>

<div class="step">

  <div class="step-num">OPTION 1 — RECOMMENDED</div>
  <h3>Use ngrok (Free, 5 minutes, no config)</h3>
  <p>ngrok creates a secure HTTPS tunnel to your XAMPP server. No port forwarding, no SSL certs needed.</p>
  <p><strong>Step 1:</strong> Download ngrok from <a href="https://ngrok.com/download" target="_blank">ngrok.com/download</a> — sign up free.</p>
  <p><strong>Step 2:</strong> Extract and open a terminal/CMD in the ngrok folder.</p>
  <p><strong>Step 3:</strong> Authenticate once (from your ngrok dashboard):</p>
  <pre>ngrok config add-authtoken YOUR_TOKEN_HERE</pre>
  <p><strong>Step 4:</strong> Start the tunnel (make sure XAMPP Apache is running on port 80):</p>
  <pre>ngrok http 80</pre>
  <p><strong>Step 5:</strong> ngrok will show a line like:</p>
  <pre>Forwarding  https://abc123.ngrok-free.app -> http://localhost:80</pre>
  <p><strong>Step 6:</strong> Open your PASC dashboard at:</p>
  <pre>https://abc123.ngrok-free.app/pasc-tracking/dashboard.php</pre>
  <p>Generate tracking links from there — they will automatically use the ngrok HTTPS URL and GPS will work on all devices.</p>
  <div class="note">💡 Update the SERVER IP in the yellow dashboard bar to <code>abc123.ngrok-free.app</code> (without http/https) so links are built correctly.</div>

</div>

<div class="step">

  <div class="step-num">OPTION 2</div>
  <h3>Enable Chrome insecure-origin exception (Android only)</h3>
  <p>This lets Chrome on a specific Android device treat your HTTP server as if it were HTTPS.</p>
  <p><strong>Step 1:</strong> On the Android device, open Chrome and type in the address bar:</p>
  <pre>chrome://flags/#unsafely-treat-insecure-origin-as-secure</pre>
  <p><strong>Step 2:</strong> In the text box, enter your full server URL:</p>
  <pre>http://192.168.1.45</pre>
  <p><strong>Step 3:</strong> Set the flag to <strong>Enabled</strong>, tap <strong>Relaunch</strong>.</p>
  <p><strong>Step 4:</strong> Open the tracking link again — GPS should now work.</p>
  <div class="note">⚠ This only works per-device. Each device that needs tracking must do this separately.</div>

</div>

<div class="step">

  <div class="step-num">OPTION 3</div>
  <h3>Enable HTTPS in XAMPP (Self-signed certificate)</h3>
  <p><strong>Step 1:</strong> Open <code>C:\xampp\apache\conf\extra\httpd-ssl.conf</code></p>
  <p><strong>Step 2:</strong> Ensure these lines exist and are uncommented:</p>
  <pre>SSLCertificateFile "conf/ssl.crt/server.crt"
SSLCertificateKeyFile "conf/ssl.key/server.key"</pre>
  <p><strong>Step 3:</strong> In XAMPP Control Panel, enable <strong>SSL</strong> module, restart Apache.</p>
  <p><strong>Step 4:</strong> Access via <code>https://192.168.1.45/pasc-tracking/</code></p>
  <p>Browsers will show a security warning (self-signed cert) — tap <strong>Advanced → Proceed</strong>.</p>
  <div class="note">💡 For a trusted certificate on a local network, look into mkcert: <a href="https://github.com/FiloSottile/mkcert" target="_blank">github.com/FiloSottile/mkcert</a></div>

</div>

</body>

</html>