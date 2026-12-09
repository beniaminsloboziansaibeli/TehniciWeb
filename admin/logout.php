<?php
/**
 * Admin Logout
 */

require_once __DIR__ . '/../helpers/admin-auth.php';

logout();
header('Location: /admin/login.php', true, 302);
exit;
