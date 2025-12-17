<?php
// Data access for products component
require_once __DIR__ . '/../../config/database.php';

/**
 * Obtém produtos, opcionalmente filtrados por categoria (case-insensitive)
 * @param string|null $categoryName
 * @return array
 */
function getProducts(?string $categoryName = null): array
{
  $mysqli = connectMysqli();

  $sql = "
    SELECT 
      p.id, 
      p.name, 
      p.stock,
      p.price, 
      p.discount, 
      p.images, 
      p.colors,
      c.name AS categoryName
    FROM Products p
    LEFT JOIN Categories c ON p.categoryId = c.id
  ";

  if ($categoryName) {
    $sql .= " WHERE LOWER(c.name) = LOWER(?)";
  }

  $sql .= " ORDER BY p.name";

  $stmt = $mysqli->prepare($sql);
  if (!$stmt) {
    error_log('Erro ao preparar SQL: ' . $mysqli->error);
    return [];
  }

  if ($categoryName) {
    $stmt->bind_param('s', $categoryName);
  }

  $stmt->execute();
  $result = $stmt->get_result();
  if (!$result) {
    error_log('Erro ao executar SQL: ' . $mysqli->error);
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
        $images = array_filter(preg_split('/\s*,\s*/', trim($r['images'])));
      }
    }

    $colors = [];
    if (!empty($r['colors'])) {
      $decodedColors = json_decode($r['colors'], true);

      if (json_last_error() === JSON_ERROR_NONE && is_array($decodedColors)) {
        // Se for JSON válido
        $colors = array_map('trim', $decodedColors);
      } else {
        // Se for apenas texto (ex: "#000000" ou "#000,#FFF")
        $colors = array_map('trim', explode(',', str_replace(['[', ']', '"', "'"], '', $r['colors'])));
      }
    }

    $products[] = [
      'id'        => $r['id'],
      'name'      => $r['name'],
      'stock'     => (int) $r['stock'],
      'price'     => (float) $r['price'],
      'discount'  => $r['discount'] !== null ? (float) $r['discount'] : null,
      'images'    => $images,
      'colors'    => $colors,
      'categoryName'  => $r['categoryName'] ?? 'Sem categoria',
    ];
  }

  $stmt->close();
  $mysqli->close();

  return $products;
}