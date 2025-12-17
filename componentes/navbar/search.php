<?php
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);
require_once __DIR__ . '/../../config/database.php';

$mysqli = connectMysqli();

$q = trim($_GET['q'] ?? '');

if ($q === '') {
  exit('');
}

$stmt = $mysqli->prepare("
  SELECT 
    p.id, 
    p.name, 
    p.images AS image, 
    c.name AS category
  FROM Products p
  INNER JOIN Categories c ON p.categoryId = c.id
  WHERE p.name LIKE CONCAT('%', ?, '%')
  LIMIT 10
");
$stmt->bind_param('s', $q);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
  echo "<ul>";

  while ($row = $result->fetch_assoc()) {
    $id = $row['id'];
    $name = $row['name'];
    $category = $row['category'];
    $imageRaw = trim($row['image']);

    $images = json_decode($imageRaw, true);
    if (json_last_error() !== JSON_ERROR_NONE) {
      $images = array_map('trim', explode(',', $imageRaw));
    }
    $imageFile = (!empty($images) && isset($images[0]) && $images[0] !== '')
      ? $images[0]
      : 'default.png';

    $imagePath = "/Maper/assets/products/{$category}/{$imageFile}";

    echo "
      <li>
        <a href='/Maper/product.php?id={$id}'>
          <img src='{$imagePath}' alt='{$name}'>
          <span>{$name}</span>
        </a>
      </li>
    ";
  }

  echo "</ul>";
} else {
  echo "<p>Nenhum produto encontrado.</p>";
}