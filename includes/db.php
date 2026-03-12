<?php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'pasc_tracking');

/**
 * Returns the server's real LAN IP address.
 * Uses only standard built-in PHP — no socket extension needed.
 */
function getServerLanIP() {
    $ip = false;

    // Method 1: fsockopen UDP trick (no data sent, works everywhere)
    try {
        $sock = @fsockopen('udp://8.8.8.8', 80, $errno, $errstr, 1);
        if ($sock) {
            $name = stream_socket_get_name($sock, false); // returns "1.2.3.4:port"
            fclose($sock);
            if ($name && strpos($name, ':') !== false) {
                $ip = explode(':', $name)[0];
            }
        }
    } catch (Exception $e) {
        $ip = false;
    }

    // Method 2: hostname resolution
    if (!$ip || $ip === '0.0.0.0' || $ip === '127.0.0.1') {
        $hostname = gethostname();
        $resolved = gethostbyname($hostname);
        if ($resolved && $resolved !== $hostname) {
            $ip = $resolved;
        }
    }

    // Method 3: Apache SERVER_ADDR
    if (!$ip || $ip === '0.0.0.0' || $ip === '127.0.0.1') {
        $ip = $_SERVER['SERVER_ADDR'] ?? '';
    }

    // Validate it is a proper IPv4 address
    if (!$ip || !filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4)) {
        $ip = 'localhost';
    }

    return $ip;
}

/**
 * Builds the full base URL using the real LAN IP.
 * e.g. http://192.168.1.45/pasc-tracking
 */
function getBaseUrl() {
    $proto   = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    $port    = $_SERVER['SERVER_PORT'] ?? 80;
    $portStr = ($port == 80 || $port == 443) ? '' : ':' . $port;
    $ip      = getServerLanIP();

    // Determine sub-folder path (e.g. /pasc-tracking)
    $script  = str_replace('\\', '/', dirname(dirname($_SERVER['SCRIPT_FILENAME'] ?? '')));
    $docRoot = str_replace('\\', '/', $_SERVER['DOCUMENT_ROOT'] ?? '');
    if ($docRoot && strpos($script, $docRoot) === 0) {
        $sub = substr($script, strlen($docRoot));
    } else {
        $sub = '/pasc-tracking';
    }

    return rtrim($proto . '://' . $ip . $portStr . $sub, '/');
}

class Database {
    private static $instance = null;
    private $conn;
    private function __construct() {
        $this->conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        if ($this->conn->connect_error) {
            http_response_code(500);
            die(json_encode(['success' => false, 'error' => 'Database connection failed.']));
        }
        $this->conn->set_charset('utf8mb4');
    }
    public static function getInstance() {
        if (self::$instance === null) self::$instance = new Database();
        return self::$instance;
    }
    public function getConnection() { return $this->conn; }
}

function db()         { return Database::getInstance()->getConnection(); }
function sanitize($v) { return htmlspecialchars(strip_tags(trim($v))); }