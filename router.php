<?php
/**
 * Router for PHP's built-in server:  php -S localhost:8000 router.php
 *
 * The built-in server ignores .htaccess, so this blocks direct access to the
 * same folders that the .htaccess files protect on Apache (reservations data,
 * helpers, partials, build scripts) and to dotfiles.
 */
$path = rawurldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '/');

if (preg_match('#^/(data|helpers|partials|scripts)(/|$)#', $path)
    || preg_match('#/\.#', $path)
    || in_array($path, ['/config.php', '/router.php'], true)) {
    http_response_code(403);
    header('Content-Type: text/plain; charset=UTF-8');
    echo "403 Forbidden\n";
    return true;
}

return false; // let the built-in server handle the request normally
