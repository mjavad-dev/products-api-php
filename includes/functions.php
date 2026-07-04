<?php

define('DATA_FILE', __DIR__ . '/../data/products.json');

// ─── Body Cache ───────────────────────────────────────────────────────────────

/**
 * Read php://input once and cache it so both the logger and
 * the POST/PUT handlers can access the same body.
 */
function getRawBody(): string
{
    static $body = null;
    if ($body === null) {
        $body = file_get_contents('php://input');
    }
    return $body;
}

// ─── Storage ──────────────────────────────────────────────────────────────────

function getProducts(): array
{
    if (!file_exists(DATA_FILE)) {
        return [];
    }
    $json = file_get_contents(DATA_FILE);
    return json_decode($json, true) ?? [];
}

function saveProducts(array $products): bool
{
    $json = json_encode($products, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    return file_put_contents(DATA_FILE, $json, LOCK_EX) !== false;
}

function generateId(): int
{
    $products = getProducts();
    if (empty($products)) {
        return 1;
    }
    return max(array_column($products, 'id')) + 1;
}

// ─── CRUD ─────────────────────────────────────────────────────────────────────

function findProduct(int $id): ?array
{
    foreach (getProducts() as $product) {
        if ($product['id'] === $id) {
            return $product;
        }
    }
    return null;
}

function addProduct(array $data): array
{
    $products   = getProducts();
    $newProduct = [
        'id'         => generateId(),
        'name'       => trim($data['name']),
        'price'      => (int) $data['price'],
        'category'   => $data['category'] ?? 'general',
        'stock'      => (int) ($data['stock'] ?? 0),
        'created_at' => date('Y-m-d H:i:s'),
    ];
    $products[] = $newProduct;
    saveProducts($products);
    return $newProduct;
}

function deleteProduct(int $id): bool
{
    $products = getProducts();
    $filtered = array_filter($products, fn($p) => $p['id'] !== $id);
    if (count($filtered) === count($products)) {
        return false;
    }
    return saveProducts(array_values($filtered));
}

// ─── Logging ─────────────────────────────────────────────────────────────────

function logRequest(): void
{
    $logDir  = __DIR__ . '/../logs';
    $logFile = $logDir . '/api.log';

    if (!is_dir($logDir)) {
        mkdir($logDir, 0755, true);
    }

    $log = [
        'timestamp' => date('Y-m-d H:i:s'),
        'method'    => $_SERVER['REQUEST_METHOD'],
        'uri'       => $_SERVER['REQUEST_URI'],
        'ip'        => $_SERVER['REMOTE_ADDR'],
    ];

    if (in_array($log['method'], ['POST', 'PUT'])) {
        $log['body'] = getRawBody();
    }

    $logLine = json_encode($log, JSON_UNESCAPED_UNICODE) . "\n";
    file_put_contents($logFile, $logLine, FILE_APPEND | LOCK_EX);
}

// ─── Validation ───────────────────────────────────────────────────────────────

function validateProductData(array $data): array
{
    $errors = [];
    if (empty($data['name'])) {
        $errors['name'] = 'نام الزامی است';
    }
    if (!isset($data['price']) || !is_numeric($data['price'])) {
        $errors['price'] = 'قیمت باید عدد باشد';
    }
    return $errors;
}

// ─── Response ─────────────────────────────────────────────────────────────────

function sendResponse($data, int $statusCode = 200): void
{
    http_response_code($statusCode);
    echo json_encode(['success' => true, 'data' => $data], JSON_UNESCAPED_UNICODE);
    exit;
}

function sendError(int $statusCode, string $message, array $errors = []): void
{
    http_response_code($statusCode);
    $response = [
        'success' => false,
        'error'   => ['code' => $statusCode, 'message' => $message],
    ];
    if (!empty($errors)) {
        $response['error']['details'] = $errors;
    }
    echo json_encode($response, JSON_UNESCAPED_UNICODE);
    exit;
}
