<?php
// Product data helper and JSON endpoint
require_once __DIR__ . '/../../config/database.php';

/**
 * Fetch a single product by id (string)
 * @param string $id
 * @return array|null
 */
function getProductById(string $id): ?array
{
  $mysqli = connectMysqli();

  $sql = "SELECT p.id, p.name, p.composition, p.description, p.price, p.discount, p.colors, p.images, p.stock, p.categoryId, c.name AS categoryName
            FROM Products p
            LEFT JOIN Categories c ON p.categoryId = c.id
            WHERE p.id = ?
            LIMIT 1";

  $stmt = $mysqli->prepare($sql);
  if (!$stmt) {
    error_log('prepare failed: ' . $mysqli->error);
    return null;
  }
  $stmt->bind_param('s', $id);
  if (!$stmt->execute()) {
    error_log('execute failed: ' . $stmt->error);
    $stmt->close();
    return null;
  }
  $res = $stmt->get_result();
  $row = $res->fetch_assoc();
  $stmt->close();

  if (!$row) return null;

  // parse images into array
  $allImages = [];
  if (!empty($row['images'])) {
    $raw = trim($row['images']);
    $decoded = json_decode($raw, true);
    if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
      $allImages = array_slice(array_values($decoded), 0, 3);
    } else {
      $allImages = array_slice(array_filter(preg_split('/\s*,\s*/', $raw)), 0, 3);
    }
  }

  // build product array
  $product = [
    'id' => $row['id'],
    'name' => $row['name'],
    'composition' => $row['composition'] ?? null,
    'description' => $row['description'] ?? null,
    'price' => isset($row['price']) ? (float)$row['price'] : null,
    'discount' => isset($row['discount']) ? (float)$row['discount'] : null,
    'colors' => $row['colors'] ?? null,
    'stock' => isset($row['stock']) ? (int)$row['stock'] : null,
    'categoryId' => $row['categoryId'] ?? null,
    'categoryName' => $row['categoryName'] ?? null,
    'images_raw' => $row['images'] ?? null,
    'all_images' => array_values($allImages),
  ];

  return $product;
}

if (php_sapi_name() !== 'cli' && basename(__FILE__) === basename($_SERVER['SCRIPT_FILENAME'])) {
  $id = $_GET['id'] ?? null;
  if (!$id) {
    $pathInfo = $_SERVER['PATH_INFO'] ?? '';
    $id = trim($pathInfo, "/ ");
  }

  header('Content-Type: application/json; charset=utf-8');
  if (!$id) {
    http_response_code(400);
    echo json_encode(['error' => 'Missing product id']);
    exit;
  }

  $product = getProductById($id);
  if (!$product) {
    http_response_code(404);
    echo json_encode(['error' => 'Product not found']);
    exit;
  }

  echo json_encode($product, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
  exit;
}
