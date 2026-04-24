<?php
/**
 * Funcții de ajutor pentru protecția CSRF
 */

require_once __DIR__ . '/../config.php';

/**
 * Generează un token nou sau îl returnează pe cel curent din sesiune.
 * Dacă token-ul vechi a expirat conform config-ului, facem unul proaspăt.
 */
function csrf_token() {
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        $_SESSION['csrf_token_time'] = time();
    }
    
    // Îl regenerăm dacă a depășit durata de viață setată
    if (time() - $_SESSION['csrf_token_time'] > CSRF_TOKEN_LIFETIME) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        $_SESSION['csrf_token_time'] = time();
    }
    
    return $_SESSION['csrf_token'];
}

/**
 * Trântește un input HTML de tip hidden cu token-ul CSRF.
 * Se folosește direct în form-uri.
 */
function csrf_field() {
    return sprintf(
        '<input type="hidden" name="%s" value="%s" />',
        htmlspecialchars(CSRF_TOKEN_NAME),
        htmlspecialchars(csrf_token())
    );
}

/**
 * Verifică dacă token-ul primit (din POST sau parametru) este valid.
 * Folosim hash_equals ca să fim acoperiți împotriva timing attacks.
 */
function validate_csrf_token($token = null) {
    if ($token === null) {
        $token = $_POST[CSRF_TOKEN_NAME] ?? '';
    }
    
    if (!isset($_SESSION['csrf_token'])) {
        return false;
    }
    
    // Comparăm token-ul din sesiune cu cel primit în request
    return hash_equals($_SESSION['csrf_token'], $token ?? '');
}