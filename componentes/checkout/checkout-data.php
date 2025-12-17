<?php

use BcMath\Number;

require_once __DIR__ . '/../../config/database.php';

session_start();

if (!isset($_SESSION['user_email'])) {
  echo "<script>alert('É necessário iniciar sessão para finalizar a compra.'); window.location.href='/Maper/login.php';</script>";
  exit;
}

$mysqli = connectMysqli();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = trim($_POST['name'] ?? '');
  $surname = trim($_POST['surname'] ?? '');
  $email = trim($_POST['email'] ?? '');
  $emailSession = $_SESSION['user_email'];
  $phone = trim($_POST['phone'] ?? 0);
  $nif = trim($_POST['nif'] ?? '');
  $company = trim($_POST['company'] ?? '');
  $address = trim($_POST['address'] ?? '');
  $floor = trim($_POST['floor'] ?? '');
  $postal_code = trim($_POST['postal_code'] ?? '');
  $city = trim($_POST['city'] ?? '');
  $region = trim($_POST['region'] ?? '');
  $country = trim($_POST['country'] ?? '');
  $paymentMethod = trim($_POST['payment_method'] ?? 'card');
  $discountCoupon = trim($_POST['discount-coupon'] ?? 0);

  $cart = json_decode($_POST['cart'] ?? '[]', true);
  if (empty($cart)) {
    die('Carrinho vazio.');
  }

  $total = 0;
  foreach ($cart as $item) {
    $price = isset($item['discount']) && $item['discount'] > 0 ? $item['discount'] : $item['price'];
    $total += isset($discountCoupon) ? $price * $item['quantity'] - $discountCoupon : $price * $item['quantity'];
  }

  $userId = null;
  $checkUser = $mysqli->prepare("SELECT id FROM Users WHERE email = ?");
  $checkUser->bind_param("s", $emailSession);
  $checkUser->execute();
  $checkUser->bind_result($existingId);
  if ($checkUser->fetch()) {
    $userId = $existingId;
  }
  $checkUser->close();


  if (!$userId) {
    echo "<script>alert('Utilizador não encontrado. Por favor, inicie sessão novamente.'); window.location.href='/Maper/login.php';</script>";
    exit;
  }

  $insertOrder = $mysqli->prepare("
    INSERT INTO Orders (userId, paymentMethod, amountPaid, status, createdAt, updatedAt)
    VALUES (?, ?, ?, 'pending', NOW(), NOW())
  ");
  $insertOrder->bind_param("ssd", $userId, $paymentMethod, $total);

  $insertOrder->execute();

  // Buscar o UUID recém-criado
  $getOrderId = $mysqli->prepare("SELECT id FROM Orders WHERE userId = ? ORDER BY createdAt DESC LIMIT 1");
  $getOrderId->bind_param("s", $userId);
  $getOrderId->execute();
  $getOrderId->bind_result($orderId);
  $getOrderId->fetch();
  $getOrderId->close();

  echo ("Order ID: " . $orderId);

  $insertAddress = $mysqli->prepare("
    INSERT INTO OrdersAddress (orderId, name, email, address, phone, zipCode, createdAt, updatedAt)
    VALUES (?, ?, ?, ?, ?, ?, NOW(), NOW())
  ");
  $fullName = "$name $surname";
  $insertAddress->bind_param("ssssss", $orderId, $fullName, $email, $address, $phone, $postal_code);
  $insertAddress->execute();

  $insertItem = $mysqli->prepare("
    INSERT INTO OrderItems (orderId, productId, quantity, price)
    VALUES (?, ?, ?, ?)
  ");
  foreach ($cart as $item) {
    $productId = $item['id'];
    $quantity = $item['quantity'];
    $price = isset($item['discount']) && $item['discount'] > 0
      ? $item['price'] - $item['discount']
      : $item['price'];

    $insertItem->bind_param("ssid", $orderId, $productId, $quantity, $price);
    $insertItem->execute();

    $updateStock = $mysqli->prepare("UPDATE Products SET stock = stock - ? WHERE id = ?");
    $updateStock->bind_param("is", $quantity, $productId);
    $updateStock->execute();
  }

  echo ("<script>
  localStorage.removeItem('cart');
  localStorage.removeItem('coupon');
  window.location.href='/Maper/index.php?success=true';
  </script>");
  exit;
}
