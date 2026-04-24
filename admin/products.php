<?php
/**
 * Admin Products Page - list, search/filter, delete
 */

require_once __DIR__ . '/../helpers/admin-auth.php';
require_once __DIR__ . '/../helpers/csrf.php';
require_once __DIR__ . '/../helpers/products-handler.php';

require_auth();

// Handle delete action via POST + CSRF + PRG
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validate_csrf_token()) {
        header('Location: /admin/products.php?error=csrf', true, 302);
        exit;
    }

    $action = trim($_POST['action'] ?? '');
    $id = trim($_POST['id'] ?? '');

    if ($action === 'delete' && $id !== '') {
        if (delete_product($id)) {
            header('Location: /admin/products.php?success=deleted', true, 302);
            exit;
        }

        header('Location: /admin/products.php?error=delete_failed', true, 302);
        exit;
    }

    header('Location: /admin/products.php?error=invalid_action', true, 302);
    exit;
}

$search = trim($_GET['search'] ?? '');
$category = trim($_GET['category'] ?? '');
$active = $_GET['active'] ?? 'all';
$success = trim($_GET['success'] ?? '');
$error = trim($_GET['error'] ?? '');

$filters = [];
if ($search !== '') {
    $filters['search'] = $search;
}
if ($category !== '') {
    $filters['category'] = $category;
}
if (in_array($active, ['all', '1', '0'], true)) {
    $filters['active'] = $active;
} else {
    $filters['active'] = 'all';
    $active = 'all';
}

$products = get_filtered_products($filters);
$allProducts = read_products();

$categories = [];
foreach ($allProducts as $product) {
    $cat = trim((string)($product['category'] ?? ''));
    if ($cat !== '') {
        $categories[$cat] = true;
    }
}
$categories = array_keys($categories);
sort($categories, SORT_NATURAL | SORT_FLAG_CASE);

$user = get_admin_user();

$successMessages = [
    'deleted' => 'Product deleted successfully.',
    'saved' => 'Product saved successfully.'
];

$errorMessages = [
    'csrf' => 'Security token invalid. Please try again.',
    'delete_failed' => 'Could not delete product.',
    'invalid_action' => 'Invalid action.',
    'not_found' => 'Product not found.'
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Products</title>
    <link rel="stylesheet" href="/css/style.css">
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; background: #f5f5f5; color: #1f2937; }
        .admin-container { max-width: 1320px; margin: 0 auto; padding: 22px; }
        .admin-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
            padding-bottom: 18px;
            border-bottom: 2px solid #d6b16a;
        }
        .admin-title { margin: 0; color: #2c1810; font-size: 32px; letter-spacing: 0.2px; }
        .admin-nav { display: flex; gap: 10px; align-items: center; }
        .admin-nav .user-info {
            font-size: 13px;
            color: #666;
            text-align: right;
            padding-right: 12px;
            margin-right: 6px;
            border-right: 1px solid #ddd;
        }
        .btn-link {
            text-decoration: none;
            color: white;
            padding: 10px 15px;
            border-radius: 4px;
            font-size: 13px;
            font-weight: 700;
            display: inline-block;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.16);
        }
        .btn-link:hover {
            filter: brightness(1.03);
        }
        .btn-dashboard { background: #5e6a74; }
        .btn-add { background: linear-gradient(135deg, #2a9d8f 0%, #23867a 100%); }
        .btn-logout { background: linear-gradient(135deg, #e74c3c 0%, #c0392b 100%); }

        .controls {
            background: #fff;
            border-radius: 10px;
            padding: 22px;
            margin-bottom: 18px;
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.08);
        }
        .filters {
            display: grid;
            grid-template-columns: 1.5fr 1fr 1fr auto;
            gap: 10px;
            align-items: end;
        }
        .form-group label {
            display: block;
            margin-bottom: 6px;
            font-size: 13px;
            font-weight: 600;
            color: #333;
        }
        .form-group input,
        .form-group select {
            width: 100%;
            padding: 11px;
            border: 1px solid #d1d5db;
            border-radius: 4px;
            font-size: 14px;
        }
        .form-group input:focus,
        .form-group select:focus {
            outline: none;
            border-color: #b89453;
            box-shadow: 0 0 0 3px rgba(214, 177, 106, 0.2);
        }
        .filter-actions { display: flex; gap: 8px; }
        .btn {
            border: none;
            border-radius: 4px;
            font-size: 13px;
            font-weight: 700;
            padding: 11px 15px;
            cursor: pointer;
        }
        .btn-primary { background: linear-gradient(135deg, #d6b16a 0%, #c49a52 100%); color: #fff; }
        .btn-secondary { background: #ececec; color: #333; text-decoration: none; display: inline-block; }

        .alert {
            padding: 12px 14px;
            border-radius: 4px;
            margin-bottom: 16px;
            font-size: 13px;
        }
        .alert-success { background: #e8f5e9; color: #2e7d32; border: 1px solid #c8e6c9; }
        .alert-error { background: #fbe9e7; color: #c62828; border: 1px solid #ffccbc; }

        .table-wrap {
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.08);
            overflow: hidden;
        }
        table { width: 100%; border-collapse: collapse; font-size: 14px; }
        th, td {
            padding: 13px 11px;
            border-bottom: 1px solid #eee;
            text-align: left;
            vertical-align: middle;
        }
        th { background: #f8f8f8; color: #374151; }
        tbody tr:hover { background: #fafafa; }
        .thumb {
            width: 52px;
            height: 52px;
            border-radius: 4px;
            overflow: hidden;
            background: #f3f3f3;
        }
        .thumb img { width: 100%; height: 100%; object-fit: cover; display: block; }
        .badge {
            display: inline-block;
            font-size: 11px;
            padding: 5px 9px;
            border-radius: 999px;
            font-weight: 700;
        }
        .badge-active { background: #e8f5e9; color: #2e7d32; }
        .badge-inactive { background: #fbe9e7; color: #c62828; }
        .actions { display: flex; gap: 8px; align-items: center; }
        .action-link {
            text-decoration: none;
            color: #1b5e88;
            font-weight: 700;
            padding: 7px 10px;
            border: 1px solid #c8d8e5;
            border-radius: 4px;
            background: #f7fbff;
        }
        .action-link:hover { background: #edf6ff; }
        .btn-danger {
            background: #d74c3f;
            color: #fff;
            border: none;
            padding: 8px 11px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 12px;
            font-weight: 700;
        }
        .muted { color: #888; }

        @media (max-width: 900px) {
            .filters { grid-template-columns: 1fr; }
            .filter-actions { width: 100%; }
            .filter-actions .btn,
            .filter-actions .btn-secondary { width: 100%; text-align: center; }
            .actions { flex-direction: column; align-items: flex-start; }
            table { font-size: 12px; }
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <header class="admin-header">
            <h1 class="admin-title">Products / Menu</h1>
            <nav class="admin-nav">
                <div class="user-info">
                    Signed in as <strong><?php echo htmlspecialchars($user['username'] ?? 'admin'); ?></strong>
                </div>
                <a class="btn-link btn-dashboard" href="/admin/">Reservations</a>
                <a class="btn-link btn-add" href="/admin/product_form.php">Add Product</a>
                <a class="btn-link btn-logout" href="/admin/logout.php">Logout</a>
            </nav>
        </header>

        <?php if (isset($successMessages[$success])): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($successMessages[$success]); ?></div>
        <?php endif; ?>

        <?php if (isset($errorMessages[$error])): ?>
            <div class="alert alert-error"><?php echo htmlspecialchars($errorMessages[$error]); ?></div>
        <?php endif; ?>

        <section class="products-dashboard" id="admin-products-region" data-ajax-region>
        <section class="controls">
            <form method="GET" data-ajax-form data-ajax-region="#admin-products-region">
                <div class="filters">
                    <div class="form-group">
                        <label for="search">Search</label>
                        <input type="text" id="search" name="search" value="<?php echo htmlspecialchars($search); ?>" placeholder="Name, category, description...">
                    </div>
                    <div class="form-group">
                        <label for="category">Category</label>
                        <select id="category" name="category">
                            <option value="">All categories</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?php echo htmlspecialchars($cat); ?>" <?php echo ($category === $cat) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($cat); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="active">Status</label>
                        <select id="active" name="active">
                            <option value="all" <?php echo ($active === 'all') ? 'selected' : ''; ?>>All</option>
                            <option value="1" <?php echo ($active === '1') ? 'selected' : ''; ?>>Active</option>
                            <option value="0" <?php echo ($active === '0') ? 'selected' : ''; ?>>Inactive</option>
                        </select>
                    </div>
                    <div class="filter-actions">
                        <button class="btn btn-primary" type="submit">Apply</button>
                        <a class="btn-secondary" href="/admin/products.php" data-ajax-link data-ajax-region="#admin-products-region">Reset</a>
                    </div>
                </div>
            </form>
        </section>

        <section class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Name</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Sort</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($products)): ?>
                        <tr>
                            <td colspan="7" class="muted">No products found.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($products as $product): ?>
                            <tr>
                                <td>
                                    <div class="thumb">
                                        <?php if (!empty($product['image'])): ?>
                                            <img src="<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['name'] ?? 'Product image'); ?>">
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td>
                                    <strong><?php echo htmlspecialchars($product['name'] ?? ''); ?></strong>
                                    <?php if (!empty($product['description'])): ?>
                                        <div class="muted"><?php echo htmlspecialchars(strlen((string)$product['description']) > 70 ? substr((string)$product['description'], 0, 67) . '...' : (string)$product['description']); ?></div>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo htmlspecialchars($product['category'] ?? ''); ?></td>
                                <td>$<?php echo htmlspecialchars(number_format((float)($product['price'] ?? 0), 2)); ?></td>
                                <td><?php echo (int)($product['sort_order'] ?? 0); ?></td>
                                <td>
                                    <?php if (!empty($product['active'])): ?>
                                        <span class="badge badge-active">Active</span>
                                    <?php else: ?>
                                        <span class="badge badge-inactive">Inactive</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="actions">
                                        <a class="action-link" href="/admin/product_form.php?id=<?php echo urlencode($product['id'] ?? ''); ?>">Edit</a>
                                        <form method="POST" onsubmit="return confirm('Delete this product?');" style="display:inline;" data-ajax-form data-ajax-region="#admin-products-region">
                                            <?php echo csrf_field(); ?>
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="id" value="<?php echo htmlspecialchars($product['id'] ?? ''); ?>">
                                            <button class="btn-danger" type="submit">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </section>
        </section>
    </div>
    <script src="/js/ajax-form-handler.js" defer></script>
</body>
</html>
