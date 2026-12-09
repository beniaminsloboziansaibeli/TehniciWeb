<?php
/**
 * Application Configuration
 */

// Admin credentials.
// On a real server set ADMIN_USERNAME / ADMIN_PASSWORD_HASH as environment variables
// (generate the hash with: php -r "echo password_hash('your-password', PASSWORD_DEFAULT);").
// Without them the local demo login is admin / admin123.
define('ADMIN_USERNAME', getenv('ADMIN_USERNAME') ?: 'admin');
define('ADMIN_PASSWORD_HASH', getenv('ADMIN_PASSWORD_HASH') ?: '$2y$12$/yKSo4CtRsZsWKiLxah/iOv6/fTtsjTbyfwiM6QIqkls5GWM9dSji');

// Login protection: after this many failed attempts the IP must wait.
define('LOGIN_MAX_ATTEMPTS', 5);
define('LOGIN_LOCKOUT_SECONDS', 900); // 15 minutes

// Data storage path
define('DATA_DIR', __DIR__ . '/data');
define('RESERVATIONS_FILE', DATA_DIR . '/reservations.json');
define('PRODUCTS_FILE', DATA_DIR . '/products.json');
define('PRODUCTS_UPLOAD_DIR', __DIR__ . '/uploads/products');
define('PRODUCTS_UPLOAD_WEB_PATH', '/uploads/products');
define('PRODUCTS_ALLOWED_EXTENSIONS', ['jpg', 'jpeg', 'png', 'webp']);
define('PRODUCTS_MAX_IMAGE_SIZE', 2 * 1024 * 1024); // 2MB

// Session configuration
define('SESSION_LIFETIME', 3600); // 1 hour
define('SESSION_TIMEOUT_WARNING', 300); // Show warning at 5 minutes before timeout

// Application settings
define('APP_NAME', 'TehniciWeb - Admin Panel');
define('APP_TIME_FORMAT', 'H:i');
define('APP_DATE_FORMAT', 'Y-m-d');
define('OPENING_HOURS_START', '07:00');
define('OPENING_HOURS_END', '22:00');

// Reservation areas
define('RESERVATION_AREAS', [
    'window' => 'Window Seating',
    'main-lounge' => 'Main Lounge',
    'private-corner' => 'Private Corner',
    'outdoor' => 'Outdoor Terrace'
]);

// Reservation status values
define('RESERVATION_STATUSES', [
    'new' => 'New',
    'confirmed' => 'Confirmed',
    'cancelled' => 'Cancelled'
]);

// CSRF token name
define('CSRF_TOKEN_NAME', '_csrf_token');
define('CSRF_TOKEN_LIFETIME', 3600); // 1 hour

// Security headers
define('SECURITY_HEADERS', [
    'X-Content-Type-Options' => 'nosniff',
    'X-Frame-Options' => 'SAMEORIGIN',
    'X-XSS-Protection' => '1; mode=block'
]);
