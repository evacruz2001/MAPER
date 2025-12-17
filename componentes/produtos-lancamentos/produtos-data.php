<?php
require_once __DIR__ . '/../../config/database.php';

function getLastProducts($limit = 4)
{
  $mysqli = connectMysqli();

  $limit = (int)$limit > 0 ? (int)$limit : 4;


  $sql = "SELECT p.id, p.name, p.stock, p.price, p.discount, p.images, c.name AS categoryName
        FROM Products p
        LEFT JOIN Categories c ON p.categoryId = c.id
        WHERE p.stock > 0
          ORDER BY p.id DESC
        LIMIT $limit";

  $result = $mysqli->query($sql);
  if (!$result) {
    error_log('Query error: ' . $mysqli->error);
    return [];
  }

  $products = [];
  while ($r = $result->fetch_assoc()) {
    $images = [];
    if (!empty($r['images'])) {
      $decoded = json_decode($r['images'], true);
      if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
        $images = $decoded;
      } else {
        $images = preg_split('/\s*,\s*/', trim($r['images']));
      }
    }

    $products[] = [
      'id' => $r['id'],
      'name' => $r['name'],
      'stock' => $r['stock'],
      'price' => $r['price'],
      'discount' => $r['discount'] ?? null,
      'images' => $images,
      'category' => $r['categoryName'] ?? null,
    ];
  }

  $result->free();
  return $products;
}