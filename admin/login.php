<?php
/**
 * Admin Login Page
 */

require_once __DIR__ . '/../helpers/admin-auth.php';
require_once __DIR__ . '/../helpers/csrf.php';
require_once __DIR__ . '/../helpers/ajax.php';
require_once __DIR__ . '/../helpers/rate-limit.php';

start_admin_session();

$error = '';
$success = '';
$isAjaxRequest = is_ajax_request();

// Check if already logged in
if (is_authenticated()) {
    header('Location: /admin/', true, 302);
    exit;
}

// Handle login form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate CSRF token
    if (!validate_csrf_token()) {
        $error = 'Security token invalid. Please try again.';
    } elseif (rate_limit_exceeded('login', LOGIN_MAX_ATTEMPTS, LOGIN_LOCKOUT_SECONDS)) {
        $error = 'Too many failed attempts. Please wait 15 minutes and try again.';
    } else {
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';
        
        if (empty($username) || empty($password)) {
            $error = 'Please enter both username and password.';
        } elseif (authenticate($username, $password)) {
            rate_limit_reset('login');
            if ($isAjaxRequest) {
                json_response([
                    'success' => true,
                    'message' => 'Login successful. Redirecting to the dashboard.',
                    'redirect' => '/admin/',
                ]);
            }

            header('Location: /admin/', true, 302);
            exit;
        } else {
            rate_limit_hit('login', LOGIN_LOCKOUT_SECONDS);
            $error = 'Invalid username or password.';
        }
    }

    if ($isAjaxRequest && !empty($error)) {
        json_response([
            'success' => false,
            'message' => $error,
        ], 422);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - TehniciWeb</title>
    <link rel="stylesheet" href="/css/style.css">
    <style>
        .admin-login-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #2c1810 0%, #1a0f0a 100%);
            padding: 20px;
        }
        
        .login-card {
            background: white;
            border-radius: 8px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
            width: 100%;
            max-width: 400px;
            padding: 40px;
        }
        
        .login-header {
            text-align: center;
            margin-bottom: 30px;
        }
        
        .login-header h1 {
            font-size: 28px;
            color: #2c1810;
            margin: 0 0 10px;
            font-weight: 600;
        }
        
        .login-header p {
            color: #888;
            font-size: 14px;
            margin: 0;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: 500;
            font-size: 14px;
        }
        
        .form-group input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
            box-sizing: border-box;
            transition: border-color 0.3s;
        }
        
        .form-group input:focus {
            outline: none;
            border-color: #d6b16a;
            box-shadow: 0 0 0 3px rgba(214, 177, 106, 0.1);
        }
        
        .login-button {
            width: 100%;
            padding: 12px;
            background: linear-gradient(135deg, #d6b16a 0%, #c49a52 100%);
            color: white;
            border: none;
            border-radius: 4px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.2s;
        }
        
        .login-button:hover {
            transform: translateY(-2px);
        }
        
        .login-button:active {
            transform: translateY(0);
        }
        
        .alert {
            padding: 12px;
            border-radius: 4px;
            margin-bottom: 20px;
            font-size: 14px;
        }
        
        .alert-error {
            background-color: #ffd1d1;
            color: #8b0000;
            border: 1px solid #ffb3b3;
        }
        
        .alert-success {
            background-color: #d1ffd1;
            color: #008b00;
            border: 1px solid #b3ffb3;
        }
        
        .login-footer {
            text-align: center;
            margin-top: 20px;
            font-size: 12px;
            color: #999;
        }
        
        .back-to-site {
            text-align: center;
            margin-top: 15px;
        }
        
        .back-to-site a {
            color: #d6b16a;
            text-decoration: none;
            font-size: 14px;
        }
        
        .back-to-site a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="admin-login-container">
        <div class="login-card">
            <div class="login-header">
                <h1>TehniciWeb Admin</h1>
                <p>Reservation Management</p>
            </div>
            
            <div class="alert alert-error" data-form-message <?php echo !empty($error) ? '' : 'hidden'; ?>>
                <?php echo !empty($error) ? htmlspecialchars($error) : ''; ?>
            </div>
            
            <?php if (!empty($success)): ?>
                <div class="alert alert-success">
                    <?php echo htmlspecialchars($success); ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" data-ajax-form data-ajax-redirect="/admin/">
                <?php echo csrf_field(); ?>
                
                <div class="form-group">
                    <label for="username">Username</label>
                    <input 
                        type="text" 
                        id="username" 
                        name="username" 
                        required 
                        autocomplete="username"
                        value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>"
                    >
                </div>
                
                <div class="form-group">
                    <label for="password">Password</label>
                    <input 
                        type="password" 
                        id="password" 
                        name="password" 
                        required 
                        autocomplete="current-password"
                    >
                </div>
                
                <button type="submit" class="login-button">
                    Login
                </button>
            </form>
            
            <div class="login-footer">
                <p>Default credentials: admin / admin123</p>
                <p style="color: #f00;">⚠️ Change password in production!</p>
            </div>
            
            <div class="back-to-site">
                <a href="/">← Back to Site</a>
            </div>
        </div>
    </div>
    <script src="/js/ajax-form-handler.js" defer></script>
</body>
</html>
