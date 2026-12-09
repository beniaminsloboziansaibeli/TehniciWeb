<?php
/**
 * Helper-e pentru autentificarea în zona de admin
 */

require_once __DIR__ . '/../config.php';

/**
 * Inițializează sesiunea cu setări stricte de securitate
 */
function start_admin_session() {
    if (session_status() === PHP_SESSION_NONE) {
        session_set_cookie_params([
            'lifetime' => SESSION_LIFETIME,
            'path' => '/',
            // Activăm secure doar pe HTTPS
            'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
            'httponly' => true,
            'samesite' => 'Strict'
        ]);
        session_start();
    }
}

/**
 * Verifică dacă utilizatorul este logat ca admin
 */
function is_authenticated() {
    start_admin_session();
    return isset($_SESSION['admin_authenticated']) && $_SESSION['admin_authenticated'] === true;
}

/**
 * Returnează datele adminului curent (dacă sesiunea e activă)
 */
function get_admin_user() {
    if (is_authenticated()) {
        return [
            'username' => $_SESSION['admin_username'] ?? 'Unknown',
            'login_time' => $_SESSION['admin_login_time'] ?? null
        ];
    }
    return null;
}

/**
 * Logica de login: verifică user/parolă și pornește sesiunea
 */
function authenticate($username, $password) {
    // Verificăm user-ul definit în config
    if ($username !== ADMIN_USERNAME) {
        return false;
    }
    
    // Verificăm hash-ul parolei
    if (!password_verify($password, ADMIN_PASSWORD_HASH)) {
        return false;
    }
    
    // Setăm datele în sesiune
    start_admin_session();
    $_SESSION['admin_authenticated'] = true;
    $_SESSION['admin_username'] = $username;
    $_SESSION['admin_login_time'] = time();
    $_SESSION['admin_ip'] = $_SERVER['REMOTE_ADDR'] ?? '';
    $_SESSION['admin_user_agent'] = $_SERVER['HTTP_USER_AGENT'] ?? '';
    
    // Regenerăm ID-ul pentru a preveni Session Fixation
    session_regenerate_id(true);
    
    return true;
}

/**
 * Distruge sesiunea curentă (Logout)
 */
function logout() {
    start_admin_session();
    session_destroy();
}

/**
 * Verifică dacă user agent-ul sau IP-ul s-au schimbat în timpul sesiunii
 */
function is_session_valid() {
    if (!is_authenticated()) {
        return false;
    }
    
    // Verificare IP (opțional, poate face probleme pe conexiuni mobile)
    // if (($_SESSION['admin_ip'] ?? '') !== $_SERVER['REMOTE_ADDR']) {
    //     return false;
    // }
    
    // Verificăm dacă browser-ul este același
    if (($_SESSION['admin_user_agent'] ?? '') !== ($_SERVER['HTTP_USER_AGENT'] ?? '')) {
        return false;
    }
    
    return true;
}

/**
 * Verifică timpul de inactivitate și dă logout automat dacă e cazul
 */
function check_session_timeout() {
    if (!is_authenticated()) {
        return false;
    }
    
    $now = time();
    $last_activity = $_SESSION['admin_last_activity'] ?? $now;
    
    if ($now - $last_activity > SESSION_LIFETIME) {
        logout();
        return false;
    }
    
    // Update la ultima activitate pentru a prelungi sesiunea
    $_SESSION['admin_last_activity'] = $now;
    return true;
}

/**
 * Middleware de autentificare: se pune la începutul paginilor de admin
 */
function require_auth() {
    start_admin_session();
    
    if (!is_authenticated() || !is_session_valid() || !check_session_timeout()) {
        header('Location: /admin/login.php', true, 302);
        exit;
    }
}

/**
 * Calculează câte secunde mai sunt până la expirarea sesiunii
 */
function get_session_expiry_seconds() {
    if (!is_authenticated()) {
        return 0;
    }
    
    $last_activity = $_SESSION['admin_last_activity'] ?? time();
    $elapsed = time() - $last_activity;
    $remaining = SESSION_LIFETIME - $elapsed;
    
    return max(0, $remaining);
}