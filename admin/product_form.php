<?php
/**
 * Admin Product Form - create/update products
 */

require_once __DIR__ . '/../helpers/admin-auth.php';
require_once __DIR__ . '/../helpers/csrf.php';
require_once __DIR__ . '/../helpers/products-handler.php';
require_once __DIR__ . '/../helpers/ajax.php';

require_auth();

$isAjaxRequest = is_ajax_request();

$id = trim($_GET['id'] ?? '');
$isEdit = $id !== '';
$errors = [];

$product = [
    'name' => '',
    'price' => '',
    'category' => '',
    'description' => '',
    'image' => '',
    'active' => 1,
    'sort_order' => 0
];

if ($isEdit) {
    $existing = get_product_by_id($id);
    if (!$existing) {
        header('Location: /admin/products.php?error=not_found', true, 302);
        exit;
    }

    $product = array_merge($product, $existing);
}

$allProducts = read_products();
$categoryMap = [];
foreach ($allProducts as $item) {
    $cat = trim((string)($item['category'] ?? ''));
    if ($cat !== '') {
        $categoryMap[$cat] = true;
    }
}

$categories = array_keys($categoryMap);
sort($categories, SORT_NATURAL | SORT_FLAG_CASE);

$selectedCategory = (string)($product['category'] ?? '');
$newCategoryValue = '';

if ($selectedCategory !== '' && !in_array($selectedCategory, $categories, true)) {
    $categories[] = $selectedCategory;
    sort($categories, SORT_NATURAL | SORT_FLAG_CASE);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validate_csrf_token()) {
        $errors['form'] = 'Security token invalid. Please refresh and try again.';
    } else {
        $removeImage = !empty($_POST['remove_image']);

        $selectedCategory = trim((string)($_POST['category_select'] ?? ''));
        $newCategoryValue = trim((string)($_POST['category_new'] ?? ''));
        $finalCategory = $selectedCategory === '__new__' ? $newCategoryValue : $selectedCategory;

        $formData = [
            'name' => trim($_POST['name'] ?? ''),
            'price' => trim($_POST['price'] ?? ''),
            'category' => $finalCategory,
            'description' => trim($_POST['description'] ?? ''),
            'active' => !empty($_POST['active']) ? 1 : 0,
            'sort_order' => trim($_POST['sort_order'] ?? '0'),
            'image' => $product['image'] ?? ''
        ];

        $errors = validate_product_data($formData);

        if (empty($errors)) {
            if ($removeImage && !empty($product['image'])) {
                delete_product_image($product['image']);
                $formData['image'] = '';
            }

            $uploadResult = upload_product_image($_FILES['image'] ?? [], $formData['image']);
            if (!empty($uploadResult['error'])) {
                $errors['image'] = $uploadResult['error'];
            } else {
                $formData['image'] = $uploadResult['path'];
            }
        }

        if (empty($errors)) {
            $saved = $isEdit ? update_product($id, $formData) : create_product($formData);
            if ($saved === false) {
                $errors['form'] = 'Unable to save product. Please try again.';
            } else {
                if ($isAjaxRequest) {
                    json_response([
                        'success' => true,
                        'message' => $isEdit ? 'Product updated successfully.' : 'Product created successfully.',
                    ]);
                }

                header('Location: /admin/products.php?success=saved', true, 302);
                exit;
            }
        }

        if ($isAjaxRequest && !empty($errors)) {
            json_response([
                'success' => false,
                'message' => $errors['form'] ?? 'Please fix the highlighted fields and try again.',
                'errors' => $errors,
            ], 422);
        }

        $product = array_merge($product, $formData);

        if ($selectedCategory !== '__new__') {
            $newCategoryValue = '';
        }
    }
}

if ($selectedCategory === '') {
    $selectedCategory = (string)($product['category'] ?? '');
}

$usingNewCategory = $selectedCategory === '__new__';

if (!$usingNewCategory && $selectedCategory !== '' && !in_array($selectedCategory, $categories, true)) {
    $usingNewCategory = true;
    $newCategoryValue = $selectedCategory;
    $selectedCategory = '__new__';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $isEdit ? 'Edit Product' : 'Add Product'; ?> - Admin</title>
    <link rel="stylesheet" href="/css/style.css">
    <style>
        body { margin: 0; background: #f5f5f5; color: #1f2937; }
        .admin-container { max-width: 900px; margin: 0 auto; padding: 20px; }
        .admin-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
            border-bottom: 2px solid #d6b16a;
            padding-bottom: 16px;
        }
        .admin-title { margin: 0; color: #2c1810; font-size: 30px; }
        .admin-nav a {
            text-decoration: none;
            color: #fff;
            margin-left: 12px;
            font-size: 13px;
            font-weight: 700;
            background: linear-gradient(135deg, #4c6778 0%, #375361 100%);
            padding: 9px 12px;
            border-radius: 4px;
            display: inline-block;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.15);
        }
        .admin-nav a:hover { filter: brightness(1.04); }

        .layout {
            display: grid;
            grid-template-columns: 1.25fr 0.75fr;
            gap: 16px;
            align-items: start;
        }

        .card {
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.08);
            padding: 24px;
        }

        .preview-card {
            position: sticky;
            top: 20px;
        }

        .preview-title {
            margin: 0 0 14px;
            color: #2c1810;
            font-size: 18px;
        }

        .preview-shell {
            border: 1px solid #ececec;
            border-radius: 10px;
            padding: 14px;
            background: #fcfcfc;
        }

        .preview-image {
            width: 100%;
            aspect-ratio: 4 / 3;
            border-radius: 8px;
            overflow: hidden;
            background: #f0f0f0;
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #6b7280;
            font-size: 12px;
            text-align: center;
        }

        .preview-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .preview-head {
            display: flex;
            justify-content: space-between;
            align-items: baseline;
            gap: 12px;
            margin-bottom: 8px;
        }

        .preview-name {
            margin: 0;
            font-size: 17px;
            color: #111827;
        }

        .preview-price {
            font-size: 16px;
            font-weight: 700;
            color: #8a6a2a;
            white-space: nowrap;
        }

        .preview-category {
            display: inline-block;
            margin-bottom: 8px;
            font-size: 12px;
            font-weight: 700;
            color: #374151;
            background: #eef2f7;
            border-radius: 999px;
            padding: 4px 10px;
        }

        .preview-desc {
            margin: 0;
            color: #4b5563;
            line-height: 1.45;
            font-size: 13px;
        }

        .preview-status {
            margin-top: 10px;
            font-size: 12px;
            font-weight: 700;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
        }

        .form-group { margin-bottom: 14px; }
        .form-group label {
            display: block;
            margin-bottom: 6px;
            font-size: 13px;
            font-weight: 600;
            color: #333;
        }
        .form-group input,
        .form-group textarea {
            width: 100%;
            border: 1px solid #d1d5db;
            border-radius: 4px;
            padding: 11px;
            font-size: 14px;
            font-family: inherit;
            box-sizing: border-box;
        }
        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #b89453;
            box-shadow: 0 0 0 3px rgba(214, 177, 106, 0.2);
        }

        .category-new-wrap[hidden] {
            display: none;
        }
        .form-group textarea {
            min-height: 110px;
            resize: vertical;
        }
        .help { font-size: 12px; color: #777; margin-top: 6px; }
        .error { color: #b71c1c; font-size: 12px; margin-top: 6px; }
        .alert {
            padding: 12px;
            border-radius: 4px;
            margin-bottom: 14px;
            font-size: 13px;
            background: #fbe9e7;
            color: #c62828;
            border: 1px solid #ffccbc;
        }

        .image-preview {
            width: 160px;
            height: 120px;
            border-radius: 6px;
            overflow: hidden;
            background: #f1f1f1;
            border: 1px solid #e8e8e8;
            margin-bottom: 10px;
        }
        .image-preview img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .checkbox-row {
            display: flex;
            gap: 22px;
            align-items: center;
            margin: 14px 0;
        }
        .checkbox-row label {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            font-size: 13px;
            font-weight: 600;
        }

        .actions {
            display: flex;
            gap: 10px;
            margin-top: 16px;
        }
        .btn {
            border: none;
            border-radius: 4px;
            padding: 12px 16px;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }
        .btn-primary {
            background: linear-gradient(135deg, #d6b16a 0%, #c49a52 100%);
            color: #fff;
        }
        .btn-secondary { background: #ececec; color: #333; }

        @media (max-width: 980px) {
            .layout {
                grid-template-columns: 1fr;
            }

            .preview-card {
                position: static;
            }
        }

        @media (max-width: 720px) {
            .form-row { grid-template-columns: 1fr; }
            .actions { flex-direction: column; }
            .actions .btn { text-align: center; width: 100%; }
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <header class="admin-header">
            <h1 class="admin-title"><?php echo $isEdit ? 'Edit Product' : 'Add Product'; ?></h1>
            <nav class="admin-nav">
                <a href="/admin/products.php">Products</a>
                <a href="/admin/">Reservations</a>
                <a href="/admin/logout.php">Logout</a>
            </nav>
        </header>

        <div class="layout">
        <section class="card">
            <div class="alert" data-form-message <?php echo !empty($errors['form']) ? '' : 'hidden'; ?>>
                <?php echo !empty($errors['form']) ? htmlspecialchars($errors['form']) : ''; ?>
            </div>

            <form method="POST" enctype="multipart/form-data" data-ajax-form>
                <?php echo csrf_field(); ?>

                <div class="form-row">
                    <div class="form-group">
                        <label for="name">Name *</label>
                        <input type="text" id="name" name="name" required maxlength="120" value="<?php echo htmlspecialchars((string)($product['name'] ?? '')); ?>">
                        <?php if (!empty($errors['name'])): ?><div class="error"><?php echo htmlspecialchars($errors['name']); ?></div><?php endif; ?>
                    </div>

                    <div class="form-group">
                        <label for="category_select">Category *</label>
                        <select id="category_select" name="category_select" required>
                            <option value="" <?php echo ($selectedCategory === '') ? 'selected' : ''; ?>>Choose category</option>
                            <?php foreach ($categories as $category): ?>
                                <option value="<?php echo htmlspecialchars($category); ?>" <?php echo ($selectedCategory === $category) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($category); ?>
                                </option>
                            <?php endforeach; ?>
                            <option value="__new__" <?php echo $usingNewCategory ? 'selected' : ''; ?>>+ New category</option>
                        </select>

                        <div id="category_new_wrap" class="category-new-wrap" <?php echo $usingNewCategory ? '' : 'hidden'; ?>>
                            <label for="category_new" style="margin-top:8px;">New category name *</label>
                            <input type="text" id="category_new" name="category_new" maxlength="80" value="<?php echo htmlspecialchars((string)$newCategoryValue); ?>" placeholder="Type new category">
                        </div>

                        <?php if (!empty($errors['category'])): ?><div class="error"><?php echo htmlspecialchars($errors['category']); ?></div><?php endif; ?>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="price">Price *</label>
                        <input type="number" id="price" name="price" step="0.01" min="0" required value="<?php echo htmlspecialchars((string)($product['price'] ?? '')); ?>">
                        <?php if (!empty($errors['price'])): ?><div class="error"><?php echo htmlspecialchars($errors['price']); ?></div><?php endif; ?>
                    </div>

                    <div class="form-group">
                        <label for="sort_order">Sort Order</label>
                        <input type="number" id="sort_order" name="sort_order" step="1" value="<?php echo htmlspecialchars((string)($product['sort_order'] ?? 0)); ?>">
                        <?php if (!empty($errors['sort_order'])): ?><div class="error"><?php echo htmlspecialchars($errors['sort_order']); ?></div><?php endif; ?>
                    </div>
                </div>

                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea id="description" name="description" maxlength="1200"><?php echo htmlspecialchars((string)($product['description'] ?? '')); ?></textarea>
                    <?php if (!empty($errors['description'])): ?><div class="error"><?php echo htmlspecialchars($errors['description']); ?></div><?php endif; ?>
                </div>

                <div class="form-group">
                    <label for="image">Image (jpg/png/webp, max 2MB)</label>
                    <?php if (!empty($product['image'])): ?>
                        <div class="image-preview">
                            <img src="<?php echo htmlspecialchars($product['image']); ?>" alt="Current image">
                        </div>
                    <?php endif; ?>
                    <input type="file" id="image" name="image" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">
                    <p class="help">Image upload is optional. If you upload a new image, it replaces the current one.</p>
                    <?php if (!empty($errors['image'])): ?><div class="error"><?php echo htmlspecialchars($errors['image']); ?></div><?php endif; ?>
                </div>

                <div class="checkbox-row">
                    <label>
                        <input type="checkbox" name="active" value="1" <?php echo !empty($product['active']) ? 'checked' : ''; ?>>
                        Active (visible on public menu)
                    </label>

                    <?php if (!empty($product['image'])): ?>
                        <label>
                            <input type="checkbox" name="remove_image" value="1">
                            Remove current image
                        </label>
                    <?php endif; ?>
                </div>

                <div class="actions">
                    <button class="btn btn-primary" type="submit"><?php echo $isEdit ? 'Save Changes' : 'Create Product'; ?></button>
                    <a class="btn btn-secondary" href="/admin/products.php">Cancel</a>
                </div>
            </form>
        </section>

        <aside class="card preview-card">
            <h2 class="preview-title">Live Preview</h2>
            <div class="preview-shell">
                <div class="preview-image" id="preview_image_wrap">
                    <img id="preview_image" src="<?php echo !empty($product['image']) ? htmlspecialchars((string)$product['image']) : ''; ?>" alt="Preview image" <?php echo !empty($product['image']) ? '' : 'hidden'; ?>>
                    <span id="preview_image_placeholder" <?php echo !empty($product['image']) ? 'hidden' : ''; ?>>No image selected</span>
                </div>

                <div class="preview-head">
                    <h3 class="preview-name" id="preview_name"><?php echo htmlspecialchars((string)($product['name'] ?: 'Product Name')); ?></h3>
                    <span class="preview-price" id="preview_price">$<?php echo htmlspecialchars(number_format((float)($product['price'] ?: 0), 2)); ?></span>
                </div>

                <span class="preview-category" id="preview_category"><?php echo htmlspecialchars((string)($product['category'] ?: 'Category')); ?></span>
                <p class="preview-desc" id="preview_desc"><?php echo htmlspecialchars((string)($product['description'] ?: 'Description will appear here as you type.')); ?></p>
                <div class="preview-status" id="preview_status" style="color: <?php echo !empty($product['active']) ? '#2e7d32' : '#b91c1c'; ?>;">
                    <?php echo !empty($product['active']) ? 'Visible on public menu' : 'Hidden from public menu'; ?>
                </div>
            </div>
        </aside>
        </div>
    </div>

    <script src="/js/ajax-form-handler.js" defer></script>
    <script>
        (function() {
            const nameInput = document.getElementById('name');
            const priceInput = document.getElementById('price');
            const descInput = document.getElementById('description');
            const activeInput = document.querySelector('input[name="active"]');
            const imageInput = document.getElementById('image');
            const categorySelect = document.getElementById('category_select');
            const categoryNewWrap = document.getElementById('category_new_wrap');
            const categoryNewInput = document.getElementById('category_new');

            const previewName = document.getElementById('preview_name');
            const previewPrice = document.getElementById('preview_price');
            const previewCategory = document.getElementById('preview_category');
            const previewDesc = document.getElementById('preview_desc');
            const previewStatus = document.getElementById('preview_status');
            const previewImage = document.getElementById('preview_image');
            const previewImagePlaceholder = document.getElementById('preview_image_placeholder');

            const getCategoryValue = () => {
                if (!categorySelect) {
                    return '';
                }

                if (categorySelect.value === '__new__') {
                    return categoryNewInput ? categoryNewInput.value.trim() : '';
                }

                return categorySelect.value.trim();
            };

            const toggleNewCategory = () => {
                if (!categorySelect || !categoryNewWrap) {
                    return;
                }

                const isNew = categorySelect.value === '__new__';
                categoryNewWrap.hidden = !isNew;

                if (categoryNewInput) {
                    categoryNewInput.required = isNew;
                }
            };

            const updatePreview = () => {
                if (previewName && nameInput) {
                    const value = nameInput.value.trim();
                    previewName.textContent = value || 'Product Name';
                }

                if (previewPrice && priceInput) {
                    const value = parseFloat(priceInput.value);
                    previewPrice.textContent = '$' + (isNaN(value) ? '0.00' : value.toFixed(2));
                }

                if (previewCategory) {
                    const value = getCategoryValue();
                    previewCategory.textContent = value || 'Category';
                }

                if (previewDesc && descInput) {
                    const value = descInput.value.trim();
                    previewDesc.textContent = value || 'Description will appear here as you type.';
                }

                if (previewStatus && activeInput) {
                    const isActive = activeInput.checked;
                    previewStatus.textContent = isActive ? 'Visible on public menu' : 'Hidden from public menu';
                    previewStatus.style.color = isActive ? '#2e7d32' : '#b91c1c';
                }
            };

            if (categorySelect) {
                categorySelect.addEventListener('change', function() {
                    toggleNewCategory();
                    updatePreview();
                });
            }

            if (categoryNewInput) {
                categoryNewInput.addEventListener('input', updatePreview);
            }

            [nameInput, priceInput, descInput].forEach(function(el) {
                if (el) {
                    el.addEventListener('input', updatePreview);
                }
            });

            if (activeInput) {
                activeInput.addEventListener('change', updatePreview);
            }

            if (imageInput) {
                imageInput.addEventListener('change', function(event) {
                    const file = event.target.files && event.target.files[0];
                    if (!file) {
                        return;
                    }

                    const reader = new FileReader();
                    reader.onload = function(e) {
                        if (!previewImage || !previewImagePlaceholder) {
                            return;
                        }

                        previewImage.src = e.target && e.target.result ? String(e.target.result) : '';
                        previewImage.hidden = false;
                        previewImagePlaceholder.hidden = true;
                    };
                    reader.readAsDataURL(file);
                });
            }

            toggleNewCategory();
            updatePreview();
        })();
    </script>
</body>
</html>
