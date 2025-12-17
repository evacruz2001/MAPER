<?php

if (empty($_SESSION['user_id'])) {
  header('Location: /Maper/login.php');
  exit;
}

require_once __DIR__ . '/../../../config/database.php';
$mysqli = connectMysqli();

$userId = $_SESSION['user_id'];
$userName = $_SESSION['user_name'];
$userEmail = $_SESSION['user_email'];

$stmt = $mysqli->prepare("
  SELECT id, amountPaid, status, paymentMethod, createdAt
  FROM Orders
  WHERE userId = ?
  ORDER BY createdAt ASC
");
$stmt->bind_param("s", $userId);
$stmt->execute();
$orders = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

$orders = array_reverse($orders);
?>

<head>
  <link rel="stylesheet" href="/Maper/componentes/profile/orders/orders.css">
</head>


<main>
  <div class="breadcrumbs">
    <a href="/Maper/">Início</a>
    <img src="/Maper/assets/icons/arrow.svg" alt="">
    <span>Perfil</span>
  </div>

  <div class="row">
    <menu>
      <h1>Olá, <?php echo $userName ?>!</h1>
      <div class="sub-menu">
        <a href="/Maper/profile.php">A minha conta</a>
        <a href="/Maper/orders.php" class="active">Encomendas</a>
        <a href="#">Favoritos</a>
        <a href="#">Definições de conta</a>
        <a href="#">Alterar palavra-passe</a>
        <a href="/Maper/help.php">Precisas de ajuda?</a>
        <a class="logout" href="/Maper/componentes/login/logout.php">Terminar Sessão</a>
      </div>
    </menu>

    <div class="orders-content">
      <h1>Encomendas</h1>
      <hr>

      <?php foreach ($orders as $index => $order):
        $orderId = $order['id'];
        $displayId = count($orders) - $index;
        $total = number_format($order['amountPaid'], 2, ',', '.');
        $date = date('d/m/Y H:i', strtotime($order['createdAt']));
        $status = $order['status'];

        $stmtAddr = $mysqli->prepare("
      SELECT name, email, address, phone, zipCode
      FROM OrdersAddress
      WHERE orderId = ?
      LIMIT 1
    ");
        $stmtAddr->bind_param("s", $orderId);
        $stmtAddr->execute();
        $address = $stmtAddr->get_result()->fetch_assoc();

        $stmtItems = $mysqli->prepare("
      SELECT 
        oi.quantity,
        oi.price,
        p.name AS productName,
        p.images AS productImages,
        c.name AS category
      FROM OrderItems oi
      INNER JOIN Products p ON oi.productId = p.id
      LEFT JOIN Categories c ON p.categoryId = c.id
      WHERE oi.orderId = ?
    ");
        $stmtItems->bind_param("s", $orderId);
        $stmtItems->execute();
        $items = $stmtItems->get_result()->fetch_all(MYSQLI_ASSOC);
      ?>

        <div class="identification">
          <div class="info">
            <div class="left">
              <span class="position">#<?= $displayId ?></span>
              <span class="date"><?= $date ?></span>
              <span class="">Compra Online</span>
            </div>
            <div class="center">
              <span class="total-price"><?= $total ?>€</span>
            </div>
            <div class="right">
              <button type="button" class="see-less" onclick="toggleOrder(<?= $index ?>)">
                Ver mais
              </button>
            </div>
          </div>

          <hr id="hr-<?= $index ?>" class="hidden">

          <div class="info-order hidden" id="order-<?= $index ?>">

            <div class="top">
              <div class="address">
                <span class="endereco">Endereço</span>
                <span>
                  <?= $address['address'] ?><br>
                  <?= $address['zipCode'] ?><br>
                </span>
              </div>

              <span>Rastreador de encomendas</span>
            </div>

            <div class="order-details">
              <h1>Detalhes do Pedido</h1>

              <div class="products">
                <?php foreach ($items as $item):
                  $imgList = explode(',', $item['productImages']);
                  $productImg = "/Maper/assets/products/" . $item['category'] . "/" . $imgList[0];
                ?>
                  <div class="product">
                    <div class="left">
                      <img src="<?= $productImg ?>" alt="">
                      <div class="info-product">
                        <span class="product-name"><?= $item['productName'] ?></span>
                        <span class="product-category"><?= $item['category'] ?></span>
                        <span class="product-quantity">Quantidade: <?= $item['quantity'] ?></span>
                      </div>
                    </div>
                    <span class="product-price">
                      <?= number_format($item['price'], 2, ',', '.') ?>€
                    </span>
                  </div>
                <?php endforeach; ?>
              </div>

            </div>
          </div>
        </div>

      <?php endforeach; ?>
    </div>
  </div>
</main>

<script>
  function toggleOrder(id) {
    const info = document.getElementById("order-" + id);
    const hr = document.getElementById("hr-" + id);
    const btn = document.querySelectorAll(".see-less")[id];

    const isHidden = info.classList.contains("hidden");

    if (isHidden) {
      info.classList.remove("hidden");
      hr.classList.remove("hidden");
      btn.textContent = "Ver menos";
    } else {
      info.classList.add("hidden");
      hr.classList.add("hidden");
      btn.textContent = "Ver mais";
    }
  }
</script>