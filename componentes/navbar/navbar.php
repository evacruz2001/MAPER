<?php
ob_start();
session_start();
?>

<head>
  <link rel="stylesheet" href="/Maper/componentes/navbar/navbar.css">
  <script src="/Maper/scripts/cart.js"></script>
</head>

<script>
  getCartProductCount();
</script>

<div class="navbar">
  <div class="navbar-top">
    <div class="left">
      <a class="menu-burger" href="#">
        <img src="/Maper/assets/icons/menu.svg" alt="menu icon" class="icon">
      </a>
      <a class="user-avatar"
        href="<?php echo isset($_SESSION['user_id']) ? '/Maper/profile.php' : '/Maper/login.php'; ?>">
        <img src="/Maper/assets/icons/user.png" alt="user icon" class="icon">
      </a>
    </div>
    <a href="/Maper/">
      <img src="/Maper/assets/logo.png" alt="logo MA.PER" class="logo">
    </a>

    <div class="right">
      <a class="user-avatar-mobile"
        href="<?php echo isset($_SESSION['user_id']) ? '/Maper/profile.php' : '/Maper/login.php'; ?>">
        <img src="/Maper/assets/icons/user.png" alt="user icon" class="icon">
      </a>
      <button onclick="toggleSearch()" id="search-icon"><img src="/Maper/assets/icons/search.svg" alt="search icon"
          class="icon icon-search">
      </button>
      <div class="search">
        <input type="text" id="search-input" class="search-input" placeholder="O que estás à procura?"
          onkeyup="searchProducts(this.value)">
        <button onclick="toggleSearch()"><img src="/Maper/assets/icons/search.svg" alt="search icon"
            class="icon icon-search">
        </button>
      </div>
      <div class="modal-search">
        <div class="search-results" id="search-results">
        </div>
      </div>
      <span></span>

      <a href="/Maper/cart.php" class="cart-link">
        <img src="/Maper/assets/icons/cart.svg" alt="cart icon" class="icon icon-cart">
        <span class="cart-count">0</span>
      </a>
    </div>
  </div>
  <div class="navbar-bottom">
    <ul class="list-left-menu">
      <a href="/Maper/products.php/Olhos">
        <li>Olhos</li>
      </a>
      <a href="/Maper/products.php/Labios">
        <li>Lábios</li>
      </a>
      <a href="/Maper/products.php/Rosto">
        <li>Rosto</li>
      </a>
      <a href="/Maper/products.php/Acessorios">
        <li>Acessórios</li>
      </a>
    </ul>
    <ul class="list-right-menu">
      <li>Sobre a Ma.per</li>
      <a href="/Maper/contact.php">
        <li>Contactos</li>
      </a>
    </ul>

    <div class="search">
      <input type="text" id="search-input" class="search-input" placeholder="O que estás à procura?"
        onkeyup="searchProducts(this.value)">
      <button onclick="toggleSearch()"><img src="/Maper/assets/icons/search.svg" alt="search icon"
          class="icon icon-search">
      </button>
    </div>
  </div>
</div>

<script>
  function searchProducts(query) {
    const resultsContainer = document.getElementById('search-results');
    const modalSearch = document.querySelector('.modal-search');
    if (query.trim() === '') {
      resultsContainer.innerHTML = '';
      modalSearch.style.display = 'none';
      return;
    }



    fetch(`/Maper/componentes/navbar/search.php?q=${encodeURIComponent(query)}`)
      .then(response => response.text())
      .then(data => {
        resultsContainer.innerHTML = data;
        modalSearch.style.display = 'flex';
      })
      .catch(error => {
        console.error('Erro na pesquisa:', error);
      });
  }

  function toggleSearch() {
    const searchInput = document.getElementById('search-input');
    const searchContainer = document.getElementsByClassName('search');
    const searchIcon = document.getElementById('search-icon');

    if (searchInput) {
      if (searchInput.style.display === 'block') {
        searchInput.style.display = 'none';
        searchContainer[0].style.display = 'none';
      } else {
        searchInput.style.display = 'block';
        searchContainer[0].style.display = 'flex';
        searchInput.focus();
      }
    }
  }
</script>