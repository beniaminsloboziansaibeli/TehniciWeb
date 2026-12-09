<?php
/**
 * Admin Edit Reservation Page
 */

require_once __DIR__ . '/../helpers/admin-auth.php';
require_once __DIR__ . '/../helpers/csrf.php';
require_once __DIR__ . '/../helpers/reservations-handler.php';
require_once __DIR__ . '/../helpers/ajax.php';

require_auth();

$isAjaxRequest = is_ajax_request();

$id = trim($_GET['id'] ?? '');
$reservation = null;
$errors = [];
$success = '';

if (empty($id)) {
    header('Location: /admin/', true, 302);
    exit;
}

// Get reservation
$reservation = get_reservation_by_id($id);
if (!$reservation) {
    header('Location: /admin/?error=not_found', true, 302);
    exit;
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validate_csrf_token()) {
        $errors['form'] = 'Security token invalid.';
    } else {
        // Collect updates
        $updates = [];
        
        if (!empty($_POST['date'])) {
            $updates['date'] = trim($_POST['date']);
        }
        
        if (!empty($_POST['time'])) {
            $updates['time'] = trim($_POST['time']);
        }
        
        if (!empty($_POST['guests'])) {
            $updates['guests'] = (int)$_POST['guests'];
        }
        
        if (isset($_POST['note'])) {
            $updates['note'] = trim($_POST['note']) ?: null;
        }
        
        if (!empty($_POST['status'])) {
            $updates['status'] = $_POST['status'];
        }
        
        // Validate updates
        $validation_errors = validate_reservation_update($updates);
        if (!empty($validation_errors)) {
            $errors = array_merge($errors, $validation_errors);
        }
        
        // If no errors, update
        if (empty($errors)) {
            if (update_reservation($id, $updates)) {
                if ($isAjaxRequest) {
                    json_response([
                        'success' => true,
                        'message' => 'Reservation updated successfully.',
                    ]);
                }

                header('Location: /admin/?success=updated', true, 302);
                exit;
            } else {
                $errors['form'] = 'Failed to update reservation. Please try again.';
            }
        }

        if ($isAjaxRequest && !empty($errors)) {
            json_response([
                'success' => false,
                'message' => $errors['form'] ?? 'Please fix the highlighted fields and try again.',
                'errors' => $errors,
            ], 422);
        }
        
        // Refresh reservation data
        $reservation = get_reservation_by_id($id);
    }
}

// Set default status if missing
if (empty($reservation['status'])) {
    $reservation['status'] = 'new';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Reservation - Admin</title>
    <link rel="stylesheet" href="/css/style.css">
    <style>
        .admin-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        
        .admin-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #e0e0e0;
        }
        
        .admin-title {
            font-size: 28px;
            color: #2c1810;
            margin: 0;
        }
        
        .admin-nav {
            display: flex;
            gap: 15px;
            align-items: center;
        }
        
        .admin-nav a {
            color: #d6b16a;
            text-decoration: none;
            padding: 8px 12px;
            border-radius: 4px;
            font-size: 14px;
            transition: background-color 0.2s;
        }
        
        .admin-nav a:hover {
            background-color: rgba(214, 177, 106, 0.1);
        }
        
        .modal-form {
            background: white;
            border-radius: 8px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
            padding: 30px;
            max-width: 600px;
            margin: 0 auto;
        }
        
        .modal-form h2 {
            color: #2c1810;
            margin-top: 0;
            margin-bottom: 25px;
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
        
        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
            box-sizing: border-box;
            font-family: inherit;
        }
        
        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #d6b16a;
            box-shadow: 0 0 0 3px rgba(214, 177, 106, 0.1);
        }
        
        .form-group textarea {
            resize: vertical;
            min-height: 80px;
        }
        
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }
        
        .form-actions {
            display: flex;
            gap: 10px;
            margin-top: 30px;
        }
        
        .btn {
            padding: 12px 20px;
            border: none;
            border-radius: 4px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.2s;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #d6b16a 0%, #c49a52 100%);
            color: white;
            flex: 1;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
        }
        
        .btn-secondary {
            background: #f0f0f0;
            color: #333;
            flex: 1;
        }
        
        .btn-secondary:hover {
            background: #e0e0e0;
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
        
        .info-box {
            background: #f9f9f9;
            border: 1px solid #e0e0e0;
            border-radius: 4px;
            padding: 15px;
            margin-bottom: 20px;
            font-size: 13px;
        }
        
        .info-box p {
            margin: 5px 0;
            color: #666;
        }
        
        @media (max-width: 600px) {
            .form-row {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <div class="admin-header">
            <h1 class="admin-title">Edit Reservation</h1>
            <div class="admin-nav">
                <a href="/admin/">← Back to Dashboard</a>
                <a href="/admin/logout.php">Logout</a>
            </div>
        </div>
        
        <div class="modal-form">
            <div class="info-box">
                <p><strong>Reservation ID:</strong> <?php echo htmlspecialchars($reservation['id']); ?></p>
                <p><strong>Submitted:</strong> <?php echo htmlspecialchars($reservation['created_at']); ?></p>
                <p><strong>Name:</strong> <?php echo htmlspecialchars($reservation['name']); ?></p>
                <p><strong>Phone:</strong> <?php echo htmlspecialchars($reservation['phone']); ?></p>
            </div>
            
            <div class="alert alert-error" data-form-message <?php echo !empty($errors['form']) ? '' : 'hidden'; ?>>
                <?php echo !empty($errors['form']) ? htmlspecialchars($errors['form']) : ''; ?>
            </div>
            
            <form method="POST" data-ajax-form>
                <?php echo csrf_field(); ?>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="date">Date</label>
                        <input 
                            type="date" 
                            id="date" 
                            name="date" 
                            value="<?php echo htmlspecialchars($reservation['date']); ?>"
                        >
                        <?php if (!empty($errors['date'])): ?>
                            <div class="error"><?php echo htmlspecialchars($errors['date']); ?></div>
                        <?php endif; ?>
                    </div>
                    
                    <div class="form-group">
                        <label for="time">Time</label>
                        <input 
                            type="time" 
                            id="time" 
                            name="time" 
                            value="<?php echo htmlspecialchars($reservation['time']); ?>"
                        >
                        <?php if (!empty($errors['time'])): ?>
                            <div class="error"><?php echo htmlspecialchars($errors['time']); ?></div>
                        <?php endif; ?>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="guests">Number of Guests</label>
                        <input 
                            type="number" 
                            id="guests" 
                            name="guests" 
                            min="1" 
                            max="12" 
                            value="<?php echo htmlspecialchars($reservation['guests']); ?>"
                        >
                        <?php if (!empty($errors['guests'])): ?>
                            <div class="error"><?php echo htmlspecialchars($errors['guests']); ?></div>
                        <?php endif; ?>
                    </div>
                    
                    <div class="form-group">
                        <label for="status">Status</label>
                        <select id="status" name="status">
                            <?php foreach (RESERVATION_STATUSES as $status_key => $status_label): ?>
                                <option 
                                    value="<?php echo htmlspecialchars($status_key); ?>"
                                    <?php echo ($reservation['status'] === $status_key) ? 'selected' : ''; ?>
                                >
                                    <?php echo htmlspecialchars($status_label); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <?php if (!empty($errors['status'])): ?>
                            <div class="error"><?php echo htmlspecialchars($errors['status']); ?></div>
                        <?php endif; ?>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="note">Special Notes</label>
                    <textarea 
                        id="note" 
                        name="note" 
                        maxlength="300" 
                        placeholder="Optional notes about the reservation..."
                    ><?php echo htmlspecialchars($reservation['note'] ?? ''); ?></textarea>
                    <small style="color: #999;">Max 300 characters</small>
                    <?php if (!empty($errors['note'])): ?>
                        <div class="error"><?php echo htmlspecialchars($errors['note']); ?></div>
                    <?php endif; ?>
                </div>
                
                <div class="form-actions">
                    <a href="/admin/" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary">Update Reservation</button>
                </div>
            </form>
        </div>
    </div>
    <script src="/js/ajax-form-handler.js" defer></script>
</body>
</html>
