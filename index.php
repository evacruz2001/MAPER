<?php

ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL); ?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="icon" type="image/x-icon" href="/public/favicon.ico">
  <link rel="stylesheet" href="global.css">
  <link rel="stylesheet" href="./componentes/navbar/navbar.css">
  <link rel="stylesheet" href="style.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <script src="./scripts/cart.js" defer></script>
  <link
    href="https://fonts.googleapis.com/css2?family=Nunito+Sans:ital,opsz,wght@0,6..12,200..1000;1,6..12,200..1000&display=swap"
    rel="stylesheet">

  <title>Ma.per</title>
</head>

<script>
document.addEventListener("DOMContentLoaded", () => {
  const params = new URLSearchParams(window.location.search);
  if (params.get("success") === "true") {
    const modal = document.getElementById("checkout-success-modal");
    if (modal) {
      modal.classList.add("active");
      modal.style.display = "flex";
    }
  }
});
</script>

<body>
  <div id="checkout-success-modal" class="modal">
    <div class="modal-content">
      <h2>Compra realizada com sucesso!</h2>
      <p>Obrigado pela sua compra 💖</p>
      <button id="close-modal">Fechar</button>
    </div>
  </div>

  <style>
  .modal {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.5);
    justify-content: center;
    align-items: center;
    z-index: 9999;
  }

  .modal-content {
    background: white;
    padding: 30px;
    border-radius: 8px;
    text-align: center;
  }

  .modal.active {
    display: flex;
  }

  button#close-modal {
    margin-top: 20px;
    padding: 10px 20px;
    background-color: #e43259;
    color: white;
    border: none;
    border-radius: 4px;
    cursor: pointer;
  }
  </style>

  <script>
  document.getElementById("close-modal").addEventListener("click", () => {
    document.getElementById("checkout-success-modal").style.display = "none";
    window.history.replaceState({}, document.title, "/Maper/");
  });
  </script>

  <div class="modal-newsletter" id="modal-newsletter">
    <div class="modal-newsletter-content">
      <span class="close-button" id="close-button">&times;</span>
      <h2>Bem-vindo à MA.PER!</h2>
      <p class="modal-newsletter-text">Obrigado por subrescrever na nossa newsletter.</p>
    </div>
  </div>
  <script>
  const modal = document.getElementById("modal-newsletter");
  const closeButton = document.getElementById("close-button");

  closeButton.addEventListener("click", () => {
    modal.style.display = "none";
  });

  window.addEventListener("click", (event) => {
    if (event.target === modal) {
      modal.style.display = "none";
    }
  });
  </script>
  <?php


  include("./componentes/information/information.php");
  include("./componentes/navbar/navbar.php");
  ?>

  <div class="banner">
    <a href="/Maper/product.php?id=3239f7fa-d06e-11f0-a633-d45d64b85fcc">
      <img class="banner2" src="./assets/banners/BannerMain.svg" alt="">

      <img class="banner3" src="./assets/banners/Banner3.svg" alt="">
    </a>
  </div>
  <div class="mt-50"></div>

  <?php
  include("./componentes/produtos-destaque/produtos-destaque.php");
  ?>

  <hr />

  <div class="slogan-center">
    <h1>Por que sermos uma se podemos ser várias?</h1>
    <h2>A sua beleza é única e você sempre pode realça-la</h2>
  </div>

  <?php
  include("./componentes/categorias/categorias.php");
  ?>
  <hr class="mobile" />
  <div class="mt-50"></div>
  <?php
  include("./componentes/produtos-lancamentos/produtos-lancamentos.php");
  ?>
  <div class="mt-50"></div>
  <div class="banner">
    <img class="banner2" src="./assets/banners/Banner2.svg" alt="">
    <img class="banner4" src="./assets/banners/Banner4.svg" alt="">
  </div>
  <?php
  include("./componentes/valores/valores.php");
  include("./componentes/newsletter/newsletter.php");
  include("./componentes/footer/footer.php");
  ?>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>