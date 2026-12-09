<?php
/**
 * Logică pentru gestionarea produselor: CRUD, filtre și poze
 */

require_once __DIR__ . '/../config.php';

/**
 * Produsele de bază pe care le folosim ca să nu avem meniul gol la început
 */
function get_default_menu_products() {
    $now = date('c');

    return [
        [
            'id' => 'prd_noir_espresso',
            'name' => 'Noir Espresso',
            'price' => 4.50,
            'category' => 'Espresso Bar',
            'description' => 'Single-origin shot with dark cocoa and toasted almond finish.',
            'image' => 'images/menu/noir-espresso.webp',
            'active' => 1,
            'sort_order' => 10,
            'created_at' => $now,
            'updated_at' => $now
        ],
        // ... restul produselor rămân la fel ...
        [
            'id' => 'prd_smoked_salmon_croissant',
            'name' => 'Smoked Salmon Croissant',
            'price' => 13.20,
            'category' => 'Brunch / Breakfast',
            'description' => 'Buttery croissant, herb cream cheese, and cured salmon ribbons.',
            'image' => 'images/menu/smoked-salmon-croissant.webp',
            'active' => 1,
            'sort_order' => 430,
            'created_at' => $now,
            'updated_at' => $now
        ]
    ];
}

/**
 * Dacă fișierul e gol, îi bag produsele de test de mai sus
 */
function seed_default_products_if_empty() {
    $defaults = get_default_menu_products();
    write_products($defaults);
    return $defaults;
}

/**
 * Verific dacă am unde să salvez datele și pozele, dacă nu, fac folderele
 */
function ensure_products_storage() {
    if (!is_dir(DATA_DIR)) {
        mkdir(DATA_DIR, 0755, true);
    }

    if (!is_dir(PRODUCTS_UPLOAD_DIR)) {
        mkdir(PRODUCTS_UPLOAD_DIR, 0755, true);
    }

    if (!file_exists(PRODUCTS_FILE)) {
        file_put_contents(PRODUCTS_FILE, "[]\n");
    }
}

/**
 * Citesc produsele din JSON. Am pus și lock pe fișier să nu se bată scripturile pe el
 */
function read_products() {
    ensure_products_storage();

    $fileHandle = @fopen(PRODUCTS_FILE, 'r');
    if (!$fileHandle) {
        return [];
    }

    if (!flock($fileHandle, LOCK_SH)) {
        fclose($fileHandle);
        return [];
    }

    rewind($fileHandle);
    $raw = stream_get_contents($fileHandle);
    flock($fileHandle, LOCK_UN);
    fclose($fileHandle);

    if (empty($raw)) {
        return [];
    }

    $data = json_decode($raw, true);
    if (!is_array($data)) {
        return [];
    }

    // Dacă e prima dată când rulăm și n-avem nimic, băgăm defaults
    if (count($data) === 0) {
        return seed_default_products_if_empty();
    }

    return $data;
}

/**
 * Scriu lista de produse înapoi în JSON
 */
function write_products($products) {
    ensure_products_storage();

    $fileHandle = @fopen(PRODUCTS_FILE, 'c+');
    if (!$fileHandle) {
        return false;
    }

    if (!flock($fileHandle, LOCK_EX)) {
        fclose($fileHandle);
        return false;
    }

    try {
        rewind($fileHandle);
        ftruncate($fileHandle, 0);

        $encoded = json_encode(array_values($products), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        if ($encoded === false) {
            flock($fileHandle, LOCK_UN);
            fclose($fileHandle);
            return false;
        }

        $written = fwrite($fileHandle, $encoded . PHP_EOL);
        flock($fileHandle, LOCK_UN);
        fclose($fileHandle);

        return $written !== false;
    } catch (Exception $e) {
        flock($fileHandle, LOCK_UN);
        fclose($fileHandle);
        return false;
    }
}

/**
 * Caut un produs anume după ID
 */
function get_product_by_id($id) {
    $products = read_products();

    foreach ($products as $product) {
        if (($product['id'] ?? '') === $id) {
            return $product;
        }
    }

    return null;
}

/**
 * Verific dacă datele din formular sunt valide (nume, preț, etc)
 */
function validate_product_data($data) {
    $errors = [];

    $name = trim((string)($data['name'] ?? ''));
    $category = trim((string)($data['category'] ?? ''));
    $description = trim((string)($data['description'] ?? ''));
    $priceRaw = (string)($data['price'] ?? '');
    $sortOrderRaw = (string)($data['sort_order'] ?? '0');

    if ($name === '') {
        $errors['name'] = 'Numele e obligatoriu.';
    } elseif (strlen($name) > 120) {
        $errors['name'] = 'Numele e prea lung (max 120 caractere).';
    }

    if ($category === '') {
        $errors['category'] = 'Trebuie să alegi o categorie.';
    }

    if ($priceRaw === '' || !is_numeric($priceRaw)) {
        $errors['price'] = 'Prețul trebuie să fie un număr.';
    } else {
        $price = (float)$priceRaw;
        if ($price < 0) {
            $errors['price'] = 'Prețul nu poate fi negativ.';
        }
    }

    if (strlen($description) > 1200) {
        $errors['description'] = 'Descrierea e prea lungă.';
    }

    return $errors;
}

/**
 * Pregătesc datele pentru salvare (curăț spații, pun ID dacă e nou, fac rotunjiri)
 */
function normalize_product_data($data, $existing = null) {
    $name = trim((string)($data['name'] ?? ''));
    $category = trim((string)($data['category'] ?? ''));
    $description = trim((string)($data['description'] ?? ''));

    $price = (float)($data['price'] ?? 0);
    $sortOrder = (int)($data['sort_order'] ?? 0);
    $active = !empty($data['active']) ? 1 : 0;

    return [
        'id' => $existing['id'] ?? ('prd_' . bin2hex(random_bytes(8))),
        'name' => $name,
        'price' => round($price, 2),
        'category' => $category,
        'description' => $description,
        'image' => $data['image'] ?? ($existing['image'] ?? ''),
        'active' => $active,
        'sort_order' => $sortOrder,
        'created_at' => $existing['created_at'] ?? date('c'),
        'updated_at' => date('c')
    ];
}

/**
 * Adaug un produs nou în listă
 */
function create_product($data) {
    $products = read_products();
    $product = normalize_product_data($data);

    $products[] = $product;
    if (!write_products($products)) {
        return false;
    }

    return $product;
}

/**
 * Modific un produs existent
 */
function update_product($id, $data) {
    $products = read_products();

    foreach ($products as $index => $product) {
        if (($product['id'] ?? '') === $id) {
            $updated = normalize_product_data($data, $product);
            $updated['image'] = $data['image'] ?? ($product['image'] ?? '');
            $products[$index] = $updated;

            if (!write_products($products)) {
                return false;
            }

            return $updated;
        }
    }

    return false;
}

/**
 * Șterg poza unui produs de pe server
 */
function delete_product_image($imagePath) {
    if (empty($imagePath) || !is_string($imagePath)) {
        return;
    }

    // Verificăm dacă fișierul e chiar în folderul de upload-uri
    $prefix = PRODUCTS_UPLOAD_WEB_PATH . '/';
    if (strpos($imagePath, $prefix) !== 0) {
        return;
    }

    $filename = basename($imagePath);
    $absolutePath = PRODUCTS_UPLOAD_DIR . '/' . $filename;

    if (is_file($absolutePath)) {
        @unlink($absolutePath);
    }
}

/**
 * Șterg produsul din listă și îi curăț și poza
 */
function delete_product($id) {
    $products = read_products();
    $kept = [];
    $deletedImage = '';

    foreach ($products as $product) {
        if (($product['id'] ?? '') === $id) {
            $deletedImage = $product['image'] ?? '';
            continue;
        }

        $kept[] = $product;
    }

    if (count($kept) === count($products)) {
        return false;
    }

    if (!write_products($kept)) {
        return false;
    }

    delete_product_image($deletedImage);
    return true;
}

/**
 * Filtre pentru admin: caută după nume, categorie sau dacă e activ
 */
function get_filtered_products($filters = []) {
    $products = read_products();

    if (!empty($filters['search'])) {
        $q = strtolower(trim((string)$filters['search']));
        $products = array_filter($products, function($product) use ($q) {
            $name = strtolower((string)($product['name'] ?? ''));
            $category = strtolower((string)($product['category'] ?? ''));
            $description = strtolower((string)($product['description'] ?? ''));

            return strpos($name, $q) !== false || strpos($category, $q) !== false || strpos($description, $q) !== false;
        });
    }

    if (!empty($filters['category'])) {
        $targetCategory = (string)$filters['category'];
        $products = array_filter($products, function($product) use ($targetCategory) {
            return (string)($product['category'] ?? '') === $targetCategory;
        });
    }

    if (isset($filters['active']) && $filters['active'] !== 'all') {
        $activeFilter = $filters['active'] === '1' ? 1 : 0;
        $products = array_filter($products, function($product) use ($activeFilter) {
            return (int)($product['active'] ?? 0) === $activeFilter;
        });
    }

    // Sortăm la final după ordinea setată sau nume
    usort($products, function($a, $b) {
        $sortCmp = ((int)($a['sort_order'] ?? 0)) <=> ((int)($b['sort_order'] ?? 0));
        if ($sortCmp !== 0) {
            return $sortCmp;
        }

        return strcmp((string)($a['name'] ?? ''), (string)($b['name'] ?? ''));
    });

    return array_values($products);
}

/**
 * Grupez produsele pe categorii pentru meniul principal al cafenelei
 */
function get_active_products_grouped() {
    $products = get_filtered_products(['active' => '1']);
    $grouped = [];

    foreach ($products as $product) {
        $category = $product['category'] ?? 'Other';
        if (!isset($grouped[$category])) {
            $grouped[$category] = [];
        }
        $grouped[$category][] = $product;
    }

    // Ordinea în care vreau să apară categoriile pe site
    $ordered = [];
    $preferredOrder = [
        'Espresso Bar',
        'Signature Coffee',
        'Cold Collection',
        'Desserts',
        'Brunch / Breakfast'
    ];

    foreach ($preferredOrder as $category) {
        if (isset($grouped[$category])) {
            $ordered[$category] = $grouped[$category];
            unset($grouped[$category]);
        }
    }

    // Dacă mai rămân categorii extra, le punem la sfârșit
    if (!empty($grouped)) {
        ksort($grouped, SORT_NATURAL | SORT_FLAG_CASE);
        foreach ($grouped as $category => $categoryProducts) {
            $ordered[$category] = $categoryProducts;
        }
    }

    return $ordered;
}

/**
 * Gestionare upload: verific mărimea, extensia și MIME-ul ca să nu ne trezim cu malware
 */
function upload_product_image($file, $existingImage = '') {
    if (empty($file) || !isset($file['error']) || $file['error'] === UPLOAD_ERR_NO_FILE) {
        return ['path' => $existingImage, 'error' => ''];
    }

    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ['path' => $existingImage, 'error' => 'Upload-ul a eșuat.'];
    }

    // Max 2MB
    if (($file['size'] ?? 0) > PRODUCTS_MAX_IMAGE_SIZE) {
        return ['path' => $existingImage, 'error' => 'Imaginea e prea mare (max 2MB).'];
    }

    $extension = strtolower(pathinfo((string)$file['name'], PATHINFO_EXTENSION));
    if (!in_array($extension, PRODUCTS_ALLOWED_EXTENSIONS, true)) {
        return ['path' => $existingImage, 'error' => 'Doar JPG, PNG și WEBP sunt permise.'];
    }

    $tmpPath = (string)($file['tmp_name'] ?? '');
    
    // Verificăm dacă e poză pe bune, nu doar extensia pusă la mișto
    $detectedImageInfo = @getimagesize($tmpPath);
    if ($detectedImageInfo === false) {
        return ['path' => $existingImage, 'error' => 'Fișierul nu e o imagine validă.'];
    }

    ensure_products_storage();

    // Îi dăm un nume random ca să nu se bată cu altele
    $uniqueName = bin2hex(random_bytes(16)) . '.' . $extension;
    $destination = PRODUCTS_UPLOAD_DIR . '/' . $uniqueName;
    
    if (!move_uploaded_file($tmpPath, $destination)) {
        return ['path' => $existingImage, 'error' => 'N-am putut salva imaginea pe server.'];
    }

    $newPath = PRODUCTS_UPLOAD_WEB_PATH . '/' . $uniqueName;
    
    // Dacă am pus o poză nouă, o ștergem pe cea veche
    if (!empty($existingImage) && $existingImage !== $newPath) {
        delete_product_image($existingImage);
    }

    return ['path' => $newPath, 'error' => ''];
}