<?php

require_once __DIR__ . '/../includes/functions.php';

// Log before consuming any headers/output
logRequest();

// ─── CORS & response headers ──────────────────────────────────────────────────
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

// ─── Routing ──────────────────────────────────────────────────────────────────
$method = $_SERVER['REQUEST_METHOD'];
$id     = isset($_GET['id']) ? (int) $_GET['id'] : null;

try {
    match ($method) {
        'GET'    => handleGet($id),
        'POST'   => handlePost(),
        'PUT'    => handlePut($id),
        'DELETE' => handleDelete($id),
        default  => sendError(405, 'Method Not Allowed'),
    };
} catch (Exception $e) {
    sendError(500, $e->getMessage());
}

// ─── Handlers ─────────────────────────────────────────────────────────────────

function handleGet(?int $id): void
{
    if ($id !== null) {
        $product = findProduct($id);
        if ($product === null) {
            sendError(404, 'محصول یافت نشد');
        }
        sendResponse($product);
    }

    $products = getProducts();

    // Filter by category
    if (isset($_GET['category'])) {
        $category = $_GET['category'];
        $products = array_values(
            array_filter($products, fn($p) => $p['category'] === $category)
        );
    }

    // Search by name
    if (isset($_GET['search'])) {
        $search   = mb_strtolower($_GET['search']);
        $products = array_values(
            array_filter($products, function ($p) use ($search) {
                return mb_strpos(mb_strtolower($p['name']), $search) !== false;
            })
        );
    }

    // Sort — whitelist allowed fields to prevent unintended behaviour
    $sortableFields = ['id', 'name', 'price', 'stock', 'category', 'created_at'];
    if (isset($_GET['sort']) && in_array($_GET['sort'], $sortableFields, true)) {
        $field = $_GET['sort'];
        $dir   = (isset($_GET['order']) && strtolower($_GET['order']) === 'desc') ? 'desc' : 'asc';
        usort($products, function ($a, $b) use ($field, $dir) {
            $valA = $a[$field] ?? '';
            $valB = $b[$field] ?? '';
            $cmp  = $valA <=> $valB;
            return $dir === 'desc' ? -$cmp : $cmp;
        });
    }

    // Pagination
    $total  = count($products);
    $page   = isset($_GET['page'])  ? max(1, (int) $_GET['page'])            : 1;
    $limit  = isset($_GET['limit']) ? min(100, max(1, (int) $_GET['limit'])) : 10;
    $offset = ($page - 1) * $limit;

    $paged = array_slice($products, $offset, $limit);

    sendResponse([
        'pagination' => [
            'page'        => $page,
            'limit'       => $limit,
            'total'       => $total,
            'total_pages' => (int) ceil($total / max(1, $limit)),
        ],
        'count' => count($paged),
        'data'  => $paged,
    ]);
}

function handlePost(): void
{
    $data = json_decode(getRawBody(), true);

    if ($data === null) {
        sendError(400, 'JSON نامعتبر');
    }

    $errors = validateProductData($data);
    if (!empty($errors)) {
        sendError(400, 'خطای اعتبارسنجی', $errors);
    }

    $newProduct = addProduct($data);

    http_response_code(201);
    sendResponse(['message' => 'محصول ایجاد شد', 'data' => $newProduct]);
}

function handlePut(?int $id): void
{
    if ($id === null) {
        sendError(400, 'ID الزامی است');
    }
    if (findProduct($id) === null) {
        sendError(404, 'محصول یافت نشد');
    }

    $input = json_decode(getRawBody(), true);
    if ($input === null) {
        sendError(400, 'JSON نامعتبر');
    }

    // Only allow safe, known fields to be updated
    $allowedFields  = ['name', 'price', 'category', 'stock'];
    $filteredInput  = array_intersect_key($input, array_flip($allowedFields));

    $products = getProducts();
    foreach ($products as $key => $product) {
        if ($product['id'] === $id) {
            $products[$key] = array_merge($product, $filteredInput);
            saveProducts($products);
            sendResponse(['message' => 'محصول ویرایش شد', 'data' => $products[$key]]);
            return;
        }
    }

    sendError(500, 'خطا در ویرایش محصول');
}

function handleDelete(?int $id): void
{
    if ($id === null) {
        sendError(400, 'ID الزامی است');
    }
    if (!deleteProduct($id)) {
        sendError(404, 'محصول یافت نشد');
    }
    sendResponse(['message' => 'محصول حذف شد']);
}
