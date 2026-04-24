<?php
/**
 * Admin Dashboard - Main Reservations Management Page
 */

require_once __DIR__ . '/../helpers/admin-auth.php';
require_once __DIR__ . '/../helpers/csrf.php';
require_once __DIR__ . '/../helpers/reservations-handler.php';

require_auth();

// Get current user
$user = get_admin_user();
$session_expires = get_session_expiry_seconds();

// Get filter parameters
$status_filter = $_GET['status'] ?? 'all';
$date_filter = $_GET['date'] ?? 'all';
$search_query = $_GET['search'] ?? '';
$sort_by = $_GET['sort'] ?? 'created_at';
$sort_order = $_GET['order'] ?? 'desc';

// Messages from redirect
$success = $_GET['success'] ?? '';
$error = $_GET['error'] ?? '';

// Build filter array
$filters = [];
if ($status_filter !== 'all') {
    $filters['status'] = $status_filter;
}
if ($date_filter !== 'all') {
    $filters['date_filter'] = $date_filter;
}
if (!empty($search_query)) {
    $filters['search'] = $search_query;
}

// Get filtered reservations
$reservations = get_filtered_reservations($filters);
sort_reservations($reservations, $sort_by, $sort_order);

// Count by status
$all_reservations = read_reservations();
$status_counts = [
    'all' => count($all_reservations),
    'new' => 0,
    'confirmed' => 0,
    'cancelled' => 0
];

foreach ($all_reservations as $res) {
    $status = $res['status'] ?? 'new';
    $status_counts[$status] = ($status_counts[$status] ?? 0) + 1;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Reservations</title>
    <link rel="stylesheet" href="/css/style.css">
    <style>
        * {
            box-sizing: border-box;
        }
        
        body {
            background: #f5f5f5;
            margin: 0;
            padding: 0;
        }
        
        .admin-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 20px;
        }
        
        .admin-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #d6b16a;
        }
        
        .admin-title {
            font-size: 32px;
            color: #2c1810;
            margin: 0;
            font-weight: 700;
        }
        
        .admin-nav {
            display: flex;
            gap: 15px;
            align-items: center;
        }
        
        .admin-nav .user-info {
            font-size: 13px;
            color: #666;
            text-align: right;
            padding-right: 15px;
            border-right: 1px solid #ddd;
        }
        
        .admin-nav a {
            color: white;
            text-decoration: none;
            padding: 10px 16px;
            border-radius: 4px;
            font-size: 13px;
            font-weight: 600;
            transition: transform 0.2s;
            background: linear-gradient(135deg, #4c6778 0%, #375361 100%);
        }

        .admin-nav a:hover {
            transform: translateY(-2px);
        }
        
        .admin-nav a.btn-logout {
            background: linear-gradient(135deg, #e74c3c 0%, #c0392b 100%);
        }
        
        .admin-nav a.btn-logout:hover {
            transform: translateY(-2px);
        }
        
        .controls-section {
            background: white;
            border-radius: 8px;
            padding: 25px;
            margin-bottom: 25px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
        }
        
        .status-badges {
            display: flex;
            gap: 15px;
            margin-bottom: 20px;
            padding-bottom: 20px;
            border-bottom: 1px solid #e0e0e0;
            flex-wrap: wrap;
        }
        
        .status-badge {
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
            border: 2px solid transparent;
        }
        
        .status-badge.all {
            background: #f0f0f0;
            color: #333;
        }
        
        .status-badge.new {
            background: #e3f2fd;
            color: #1976d2;
        }
        
        .status-badge.confirmed {
            background: #e8f5e9;
            color: #388e3c;
        }
        
        .status-badge.cancelled {
            background: #fbe9e7;
            color: #d32f2f;
        }
        
        .status-badge.active {
            border-color: #d6b16a;
        }
        
        .status-badge:hover {
            opacity: 0.8;
        }
        
        .filters-row {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr 1fr;
            gap: 15px;
            margin-bottom: 15px;
            align-items: flex-end;
        }
        
        .form-group {
            display: flex;
            flex-direction: column;
        }
        
        .form-group label {
            font-size: 13px;
            font-weight: 600;
            color: #333;
            margin-bottom: 6px;
        }
        
        .form-group input,
        .form-group select {
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 13px;
            font-family: inherit;
        }
        
        .form-group input:focus,
        .form-group select:focus {
            outline: none;
            border-color: #d6b16a;
            box-shadow: 0 0 0 3px rgba(214, 177, 106, 0.1);
        }
        
        .filter-actions {
            display: flex;
            gap: 10px;
        }
        
        .btn {
            padding: 10px 16px;
            border: none;
            border-radius: 4px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.2s;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #d6b16a 0%, #c49a52 100%);
            color: white;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
        }
        
        .btn-secondary {
            background: #f0f0f0;
            color: #333;
        }
        
        .btn-secondary:hover {
            background: #e0e0e0;
        }
        
        .btn-export {
            background: linear-gradient(135deg, #27ae60 0%, #229954 100%);
            color: white;
        }
        
        .btn-export:hover {
            transform: translateY(-2px);
        }
        
        .alert {
            padding: 12px 16px;
            border-radius: 4px;
            margin-bottom: 20px;
            font-size: 13px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .alert-success {
            background-color: #e8f5e9;
            color: #2e7d32;
            border: 1px solid #c8e6c9;
        }
        
        .alert-error {
            background-color: #fbe9e7;
            color: #c62828;
            border: 1px solid #ffccbc;
        }
        
        .alert-close {
            cursor: pointer;
            font-weight: bold;
            font-size: 16px;
        }
        
        .results-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
            padding: 15px 0;
        }
        
        .results-count {
            font-size: 14px;
            color: #666;
            font-weight: 600;
        }
        
        .table-container {
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
        }
        
        thead {
            background: #f9f9f9;
            border-bottom: 2px solid #e0e0e0;
        }
        
        th {
            padding: 15px;
            text-align: left;
            font-weight: 600;
            color: #333;
            cursor: pointer;
            user-select: none;
            white-space: nowrap;
        }
        
        th:hover {
            background: #f0f0f0;
        }
        
        th .sort-indicator {
            display: inline-block;
            margin-left: 5px;
            font-size: 11px;
        }
        
        tbody tr {
            border-bottom: 1px solid #e0e0e0;
            transition: background 0.2s;
        }
        
        tbody tr:hover {
            background: #fafafa;
        }
        
        td {
            padding: 15px;
            color: #555;
        }
        
        .status-badge-inline {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 11px;
            font-weight: 600;
        }
        
        .status-badge-inline.new {
            background: #e3f2fd;
            color: #1976d2;
        }
        
        .status-badge-inline.confirmed {
            background: #e8f5e9;
            color: #388e3c;
        }
        
        .status-badge-inline.cancelled {
            background: #fbe9e7;
            color: #d32f2f;
        }
        
        .actions-cell {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }
        
        .btn-sm {
            padding: 6px 10px;
            font-size: 11px;
            border: 1px solid #ddd;
            background: white;
            color: #333;
            border-radius: 3px;
            cursor: pointer;
            transition: all 0.2s;
        }
        
        .btn-sm:hover {
            border-color: #d6b16a;
            color: #d6b16a;
        }
        
        .btn-sm.danger {
            border-color: #e74c3c;
            color: #e74c3c;
        }
        
        .btn-sm.danger:hover {
            background: #fbe9e7;
        }
        
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #999;
        }
        
        .empty-state-icon {
            font-size: 48px;
            margin-bottom: 15px;
            opacity: 0.5;
        }
        
        .empty-state p {
            margin: 0;
            font-size: 14px;
        }
        
        .modal-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.5);
            z-index: 1000;
            align-items: center;
            justify-content: center;
        }
        
        .modal-overlay.active {
            display: flex;
        }
        
        .modal-content {
            background: white;
            border-radius: 8px;
            padding: 30px;
            max-width: 400px;
            text-align: center;
        }
        
        .modal-content h3 {
            color: #2c1810;
            margin-top: 0;
            margin-bottom: 15px;
        }
        
        .modal-content p {
            color: #666;
            margin: 0 0 20px;
            font-size: 14px;
        }
        
        .modal-actions {
            display: flex;
            gap: 10px;
            justify-content: center;
        }
        
        @media (max-width: 1024px) {
            .filters-row {
                grid-template-columns: 1fr 1fr;
            }
            
            .table-container {
                overflow-x: auto;
            }
        }
        
        @media (max-width: 768px) {
            .admin-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }
            
            .admin-nav {
                width: 100%;
                flex-direction: column;
            }
            
            .filters-row {
                grid-template-columns: 1fr;
            }
            
            .filter-actions {
                flex-direction: column;
            }
            
            table {
                font-size: 12px;
            }
            
            td, th {
                padding: 10px;
            }
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <div class="admin-header">
            <h1 class="admin-title">📋 Reservations Dashboard</h1>
            <div class="admin-nav">
                <div class="user-info">
                    👤 <strong><?php echo htmlspecialchars($user['username']); ?></strong>
                    <br><small>Session expires in <?php echo floor($session_expires / 60); ?> min</small>
                </div>
                <a href="/admin/products.php">Products/Menu</a>
                <a href="/admin/logout.php" class="btn-logout">Logout</a>
            </div>
        </div>
        
        <?php if (!empty($success)): ?>
            <div class="alert alert-success">
                <span>✓
                    <?php 
                        echo match($success) {
                            'confirmed' => 'Reservation confirmed successfully.',
                            'cancelled' => 'Reservation cancelled successfully.',
                            'deleted' => 'Reservation deleted successfully.',
                            'updated' => 'Reservation updated successfully.',
                            default => 'Action completed successfully.'
                        };
                    ?>
                </span>
                <span class="alert-close" onclick="this.parentElement.style.display='none';">×</span>
            </div>
        <?php endif; ?>
        
        <?php if (!empty($error)): ?>
            <div class="alert alert-error">
                <span>⚠
                    <?php 
                        echo match($error) {
                            'not_found' => 'Reservation not found.',
                            'update_failed' => 'Failed to update reservation.',
                            'delete_failed' => 'Failed to delete reservation.',
                            default => 'An error occurred. Please try again.'
                        };
                    ?>
                </span>
                <span class="alert-close" onclick="this.parentElement.style.display='none';">×</span>
            </div>
        <?php endif; ?>
        
        <section class="admin-dashboard" id="admin-reservations-region" data-ajax-region>
        <div class="controls-section">
            <!-- Status Filter Badges -->
            <div class="status-badges">
                <a href="?status=all&date=<?php echo htmlspecialchars($date_filter); ?>&search=<?php echo htmlspecialchars($search_query); ?>" 
                   class="status-badge all <?php echo $status_filter === 'all' ? 'active' : ''; ?>" data-ajax-link data-ajax-region="#admin-reservations-region">
                    All <span>(<?php echo $status_counts['all']; ?>)</span>
                </a>
                <a href="?status=new&date=<?php echo htmlspecialchars($date_filter); ?>&search=<?php echo htmlspecialchars($search_query); ?>" 
                   class="status-badge new <?php echo $status_filter === 'new' ? 'active' : ''; ?>" data-ajax-link data-ajax-region="#admin-reservations-region">
                    🆕 New <span>(<?php echo $status_counts['new']; ?>)</span>
                </a>
                <a href="?status=confirmed&date=<?php echo htmlspecialchars($date_filter); ?>&search=<?php echo htmlspecialchars($search_query); ?>" 
                   class="status-badge confirmed <?php echo $status_filter === 'confirmed' ? 'active' : ''; ?>" data-ajax-link data-ajax-region="#admin-reservations-region">
                    ✓ Confirmed <span>(<?php echo $status_counts['confirmed']; ?>)</span>
                </a>
                <a href="?status=cancelled&date=<?php echo htmlspecialchars($date_filter); ?>&search=<?php echo htmlspecialchars($search_query); ?>" 
                   class="status-badge cancelled <?php echo $status_filter === 'cancelled' ? 'active' : ''; ?>" data-ajax-link data-ajax-region="#admin-reservations-region">
                    ✗ Cancelled <span>(<?php echo $status_counts['cancelled']; ?>)</span>
                </a>
            </div>
            
            <!-- Filter Form -->
            <form method="GET" id="filterForm" data-ajax-form data-ajax-region="#admin-reservations-region">
                <div class="filters-row">
                    <div class="form-group">
                        <label>Status</label>
                        <select name="status" onchange="document.getElementById('filterForm').submit();">
                            <option value="all" <?php echo $status_filter === 'all' ? 'selected' : ''; ?>>All Status</option>
                            <option value="new" <?php echo $status_filter === 'new' ? 'selected' : ''; ?>>New Only</option>
                            <option value="confirmed" <?php echo $status_filter === 'confirmed' ? 'selected' : ''; ?>>Confirmed Only</option>
                            <option value="cancelled" <?php echo $status_filter === 'cancelled' ? 'selected' : ''; ?>>Cancelled Only</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label>Date Range</label>
                        <select name="date" onchange="document.getElementById('filterForm').submit();">
                            <option value="all" <?php echo $date_filter === 'all' ? 'selected' : ''; ?>>All Dates</option>
                            <option value="today" <?php echo $date_filter === 'today' ? 'selected' : ''; ?>>Today</option>
                            <option value="upcoming" <?php echo $date_filter === 'upcoming' ? 'selected' : ''; ?>>Upcoming</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label>Search</label>
                        <input 
                            type="text" 
                            name="search" 
                            placeholder="Name or phone..."
                            value="<?php echo htmlspecialchars($search_query); ?>"
                        >
                    </div>
                    
                    <div class="filter-actions">
                        <button type="submit" class="btn btn-primary">🔍 Search</button>
                        <a href="?" class="btn btn-secondary">Reset</a>
                    </div>
                </div>
            </form>
            
            <!-- Export Form -->
            <form method="POST" action="/admin/actions.php" style="margin-top: 15px;">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="action" value="export">
                <input type="hidden" name="status_filter" value="<?php echo htmlspecialchars($status_filter); ?>">
                <input type="hidden" name="date_filter" value="<?php echo htmlspecialchars($date_filter); ?>">
                <input type="hidden" name="search_query" value="<?php echo htmlspecialchars($search_query); ?>">
                <button type="submit" class="btn btn-export" style="width: 100%;">📥 Export to CSV</button>
            </form>
        </div>
        
        <!-- Results -->
        <div class="results-header">
            <div class="results-count">
                Showing <strong><?php echo count($reservations); ?></strong> of <strong><?php echo count($all_reservations); ?></strong> reservations
            </div>
        </div>
        
        <!-- Table -->
        <?php if (count($reservations) > 0): ?>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>
                                <a href="?<?php echo http_build_query(array_merge($_GET, ['sort' => 'created_at', 'order' => $sort_by === 'created_at' && $sort_order === 'desc' ? 'asc' : 'desc'])); ?>">
                                    Created
                                    <?php if ($sort_by === 'created_at'): ?>
                                        <span class="sort-indicator"><?php echo $sort_order === 'desc' ? '▼' : '▲'; ?></span>
                                    <?php endif; ?>
                                </a>
                            </th>
                            <th>Name</th>
                            <th>Phone</th>
                            <th>Email</th>
                            <th>
                                <a href="?<?php echo http_build_query(array_merge($_GET, ['sort' => 'date', 'order' => $sort_by === 'date' && $sort_order === 'desc' ? 'asc' : 'desc'])); ?>">
                                    Date / Time
                                    <?php if ($sort_by === 'date'): ?>
                                        <span class="sort-indicator"><?php echo $sort_order === 'desc' ? '▼' : '▲'; ?></span>
                                    <?php endif; ?>
                                </a>
                            </th>
                            <th>
                                <a href="?<?php echo http_build_query(array_merge($_GET, ['sort' => 'guests', 'order' => $sort_by === 'guests' && $sort_order === 'desc' ? 'asc' : 'desc'])); ?>">
                                    Guests
                                    <?php if ($sort_by === 'guests'): ?>
                                        <span class="sort-indicator"><?php echo $sort_order === 'desc' ? '▼' : '▲'; ?></span>
                                    <?php endif; ?>
                                </a>
                            </th>
                            <th>Area</th>
                            <th>Notes</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($reservations as $res): 
                            $status = $res['status'] ?? 'new';
                        ?>
                            <tr>
                                <td><small><?php echo htmlspecialchars($res['created_at']); ?></small></td>
                                <td><strong><?php echo htmlspecialchars($res['name']); ?></strong></td>
                                <td><small><?php echo htmlspecialchars($res['phone']); ?></small></td>
                                <td><small><?php echo !empty($res['email']) ? htmlspecialchars($res['email']) : '—'; ?></small></td>
                                <td>
                                    <div><?php echo htmlspecialchars($res['date']); ?></div>
                                    <small style="color: #999;"><?php echo htmlspecialchars($res['time']); ?></small>
                                </td>
                                <td><?php echo htmlspecialchars($res['guests']); ?></td>
                                <td><small><?php echo htmlspecialchars(RESERVATION_AREAS[$res['area']] ?? $res['area']); ?></small></td>
                                <td><small><?php echo !empty($res['note']) ? htmlspecialchars(substr($res['note'], 0, 30)) . (strlen($res['note']) > 30 ? '...' : '') : '—'; ?></small></td>
                                <td>
                                    <span class="status-badge-inline <?php echo htmlspecialchars($status); ?>">
                                        <?php echo htmlspecialchars(RESERVATION_STATUSES[$status] ?? $status); ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="actions-cell">
                                        <a href="/admin/edit.php?id=<?php echo htmlspecialchars($res['id']); ?>" class="btn-sm">✎ Edit</a>
                                        
                                        <?php if ($status !== 'confirmed'): ?>
                                            <form method="POST" action="/admin/actions.php" style="display: inline;" data-ajax-form data-ajax-region="#admin-reservations-region">
                                                <?php echo csrf_field(); ?>
                                                <input type="hidden" name="action" value="confirm">
                                                <input type="hidden" name="id" value="<?php echo htmlspecialchars($res['id']); ?>">
                                                <button type="submit" class="btn-sm">✓ Confirm</button>
                                            </form>
                                        <?php endif; ?>
                                        
                                        <?php if ($status !== 'cancelled'): ?>
                                            <form method="POST" action="/admin/actions.php" style="display: inline;" data-ajax-form data-ajax-region="#admin-reservations-region">
                                                <?php echo csrf_field(); ?>
                                                <input type="hidden" name="action" value="cancel">
                                                <input type="hidden" name="id" value="<?php echo htmlspecialchars($res['id']); ?>">
                                                <button type="submit" class="btn-sm">✗ Cancel</button>
                                            </form>
                                        <?php endif; ?>
                                        
                                        <form method="POST" action="/admin/actions.php" style="display: inline;" data-ajax-form data-ajax-region="#admin-reservations-region">
                                            <?php echo csrf_field(); ?>
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="id" value="<?php echo htmlspecialchars($res['id']); ?>">
                                            <button type="submit" class="btn-sm danger" onclick="return confirm('Delete this reservation? This cannot be undone.');">🗑 Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="table-container">
                <div class="empty-state">
                    <div class="empty-state-icon">📭</div>
                    <p><strong>No reservations found</strong></p>
                    <p style="font-size: 12px; margin-top: 10px;">Try adjusting your filters or search criteria</p>
                </div>
            </div>
        <?php endif; ?>
        </section>
    </div>
    <script src="/js/ajax-form-handler.js" defer></script>
</body>
</html>
