# PASC Real Time Tracking System

A full-stack real-time GPS device tracking system built with PHP, MySQL, HTML, CSS, and JavaScript.

---

## Features
- **Admin Authentication** — Register/login with username & password; sessions expire when browser closes
- **Generate Tracking Links** — Create unique tracking links per device/person
- **Real-Time GPS Tracking** — Tracked devices send coordinates every 5 seconds
- **Live Dashboard Map** — OpenStreetMap with live markers, movement trails, and auto-refresh
- **Device Management** — Start/stop/delete sessions, copy links, view history
- **Responsive UI** — Works on all screen sizes (mobile, tablet, desktop)

---

## Requirements
- PHP 7.4+ with `mysqli` extension
- MySQL 5.7+ or MariaDB 10+
- A web server (Apache or Nginx) — XAMPP, WAMP, Laragon all work
- HTTPS recommended for GPS access on mobile (localhost works for testing)

---

## Installation

### 1. Place Files
Copy the `pasc-tracking/` folder into your web server's document root:
- XAMPP: `C:/xampp/htdocs/pasc-tracking/`
- Linux Apache: `/var/www/html/pasc-tracking/`
- Laragon: `C:/laragon/www/pasc-tracking/`

### 2. Create the Database
1. Open phpMyAdmin or MySQL CLI
2. Run the contents of `database.sql`
   ```sql
   SOURCE /path/to/pasc-tracking/database.sql;
   ```
   Or paste it directly into phpMyAdmin's SQL tab.

### 3. Configure Database Connection
Edit `includes/db.php` and update:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');       // Your MySQL username
define('DB_PASS', '');           // Your MySQL password
define('DB_NAME', 'pasc_tracking');
define('SITE_URL', 'http://localhost/pasc-tracking'); // Your site URL
```

### 4. Access the System
Open: `http://localhost/pasc-tracking/`

You will be redirected to the login page.

---

## How to Use

### As Administrator
1. Go to `http://localhost/pasc-tracking/login.php`
2. **Register** a new admin account or use defaults
3. **Login** with your credentials
4. On the **Dashboard**:
   - Click **+ GEN LINK** to generate a new tracking link
   - Enter a label (e.g., "John's Phone", "Delivery Van")
   - Copy the generated link
   - Share it via WhatsApp, SMS, email, etc.

### Tracked Device
1. The recipient opens the link in their browser
2. They allow location access when prompted
3. Their GPS coordinates are sent to the server every 5 seconds
4. The admin sees their live position on the dashboard map

---

## File Structure
```
pasc-tracking/
├── index.php               # Entry point (auto-redirects)
├── login.php               # Admin login & register
├── dashboard.php           # Admin live tracking dashboard
├── track.php               # Tracking page (for tracked devices)
├── database.sql            # Database schema
├── includes/
│   ├── db.php              # Database config & connection
│   └── auth.php            # Session / authentication helpers
└── api/
    ├── auth.php            # Login / register / logout API
    ├── log_location.php    # Receives GPS from tracked devices
    ├── get_locations.php   # Returns sessions + latest coords for dashboard
    ├── get_history.php     # Returns full path trail for a session
    └── manage_session.php  # Create / delete / toggle sessions
```

---

## Security Notes
- Sessions are set to expire when the browser closes (`session.cookie_lifetime = 0`)
- Passwords are hashed with `password_hash()` using BCRYPT
- All inputs are sanitized before database queries
- Prepared statements used throughout to prevent SQL injection
- For production: enable HTTPS, change DB credentials, restrict file permissions

---

## GPS Accuracy Note
The browser Geolocation API requires:
- **HTTPS** or **localhost** for GPS access on most mobile browsers
- User must grant location permission
- GPS accuracy depends on device hardware and signal

For production deployment, ensure your server has an SSL certificate.
