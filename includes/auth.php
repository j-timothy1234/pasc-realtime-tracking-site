<?php
// ============================================
// PASC Tracking - Auth / Session Helper
// ============================================

// Sessions expire when browser closes (no cookie lifetime set)
function startSecureSession() {
    if (session_status() === PHP_SESSION_NONE) {
        // ini_set MUST be called before session_start()
        ini_set('session.cookie_lifetime', 0);
        ini_set('session.use_strict_mode', 1);
        ini_set('session.cookie_httponly', 1);
        ini_set('session.use_only_cookies', 1);
        session_start();
    }
}

function isLoggedIn() {
    startSecureSession();
    return isset($_SESSION['admin_id']) && !empty($_SESSION['admin_id']);
}

function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: login.php');
        exit;
    }
}

function getCurrentAdmin() {
    if (isLoggedIn()) {
        return [
            'id'        => $_SESSION['admin_id'],
            'username'  => $_SESSION['admin_username'],
            'full_name' => $_SESSION['admin_name'],
        ];
    }
    return null;
}

function loginAdmin($adminData) {
    startSecureSession();
    session_regenerate_id(true);
    $_SESSION['admin_id']       = $adminData['id'];
    $_SESSION['admin_username'] = $adminData['username'];
    $_SESSION['admin_name']     = $adminData['full_name'];
}

function logoutAdmin() {
    startSecureSession();
    session_unset();
    session_destroy();
}

function generateToken($length = 32) {
    return bin2hex(random_bytes($length));
}
?>