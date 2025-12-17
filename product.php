<!DOCTYPE html>
<html lang="pt">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="icon" type="image/x-icon" href="/public/favicon.ico">
  <link rel="stylesheet" href="/Maper/global.css">
  <link rel="stylesheet" href="/Maper/style.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link
    href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=Nunito+Sans:ital,opsz,wght@0,6..12,200..1000;1,6..12,200..1000&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
    rel="stylesheet">
  <script src="/Maper/assets/js/cart.js" defer></script>
  <title>Ma.per detalhes do produto</title>
</head>

<body>
  <?php
  include("./componentes/information/information.php");
  include("./componentes/navbar/navbar.php");
  include("./componentes/product/product.php");
  ?>
  <div class="mt-50"></div>
  <?php
  include("./componentes/envio/envio.php");
  ?>
  <div class="mt-50"></div>
  <?php
  include("./componentes/produtos-like/produtos-like.php");
  include("./componentes/newsletter/newsletter.php");
  include("./componentes/footer/footer.php");
  ?>
</body>

</html>