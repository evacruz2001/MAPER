<?php
require_once __DIR__ . '/produtos-data.php';

$products = [];
try {
  $products = getRandomProducts(7);
} catch (Exception $e) {
  error_log('Erro ao obter produtos: ' . $e->getMessage());
}
?>

<head>
  <link rel="stylesheet" href="componentes/produtos-destaque/produtos-destaque.css">
  <script src="/Maper/scripts/cart.js" defer></script>
</head>

<div class="product-highlights">
  <div class="container">
    <div class="top">
      <h1>Produtos em destaque</h1>
      <div class="buttons-swipper">
        <a class="see-all" href="/Maper/products.php"
          style="background-color: transparent; color:#e43259; margin-top:0;width: auto;">Ver
          todos</a>
        <button class="swiper-button-prev" aria-label="Anterior">
          <img src="/Maper/assets/icons/arrow-right-slider.svg" alt="Anterior">
        </button>
        <button class="swiper-button-next" aria-label="Próximo">
          <img src="/Maper/assets/icons/arrow-right-slider.svg" alt="Próximo">
        </button>
      </div>
    </div>
    <div class="swiper">
      <div class="card-products swiper-wrapper" id="carousel-container">
        <?php if (!empty($products)): ?>
        <?php foreach ($products as $product): ?>
        <div class="card-product swiper-slide">
          <div class="card-image" style="position: relative;">
            <?php
                $img = !empty($product['images']) ? './assets/products/' . $product['category'] . '/' . $product['images'][0] : './assets/products/default.png';
                $name = htmlspecialchars($product['name'] ?? 'Produto', ENT_QUOTES, 'UTF-8');
                ?>
            <a href="/Maper/product.php?id=<?php echo $product['id']; ?>">
              <img src=" <?php echo $img; ?>" alt="<?php echo $name; ?>" loading="lazy">
              <?php if ($product['stock'] == 0): ?>
              <div class="out-of-stock-overlay">
                <p>Indisponível</p>
              </div>
              <?php endif; ?>
            </a>
          </div>
          <div class="card-product-bottom">
            <p><?php echo $name; ?></p>
            <span
              class="category"><?php echo htmlspecialchars($product['category'] ?? '', ENT_QUOTES, 'UTF-8'); ?></span>
            <div class="price">
              <div class="price2">
                <?php if ($product['discount'] > 0): ?>
                <span
                  class="price"><?php echo isset($product['discount']) ? number_format((float)$product['discount'], 2, ',', '.') . '€' : ''; ?></span>
                <span
                  class="price-discount"><?php echo isset($product['price']) ? number_format((float)$product['price'], 2, ',', '.') . '€' : ''; ?></span>
                <?php else: ?>
                <span
                  class="price"><?php echo isset($product['price']) ? number_format((float)$product['price'], 2, ',', '.') . '€' : ''; ?></span>
                <?php endif; ?>
              </div>
              <?php if (isset($product['price'], $product['discount']) && $product['discount'] > 0 && $product['price'] > 0):
                    $discountPercent = (($product['price'] - $product['discount']) / $product['price']) * 100;
                  ?>
              <span class="price price-percent">
                -<?php echo number_format($discountPercent, 0); ?>%
              </span>
              <?php endif; ?>
            </div>
            <div class="add-cart" data-id="<?php echo htmlspecialchars($product['id']); ?>"
              data-name="<?php echo htmlspecialchars($product['name']); ?>"
              data-price="<?php echo htmlspecialchars($product['price']); ?>"
              data-discount="<?php echo htmlspecialchars($product['discount'] ?? ''); ?>"
              data-image="<?php echo htmlspecialchars($product['images'][0] ?? ''); ?>"
              data-category="<?php echo htmlspecialchars($product['category']); ?>">
              <?php if ($product['stock'] == 0): ?>
              <button class="btn-add-cart" disabled style="cursor: not-allowed;">
                <img src="/Maper/assets/icons/cart.svg" alt="Adicionar ao carrinho">
              </button>
              <?php else: ?>
              <span class="plus">+</span>
              <button class="btn-add-cart" id="btn-add-cart">
                <img src="/Maper/assets/icons/cart.svg" alt="Adicionar ao carrinho">
              </button>
              <?php endif; ?>
            </div>
          </div>
        </div>
        <?php endforeach; ?>
        <?php else: ?>
        <p>Nenhum produto em destaque encontrado.</p>
        <?php endif; ?>
      </div>
    </div>
    <a class="see-all mobile" href="/Maper/products.php">Ver todos</a>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {

  document.querySelectorAll('.btn-add-cart').forEach(button => {
    button.addEventListener('click', () => {
      const parent = button.closest('.add-cart');
      const product = {
        id: parent.dataset.id,
        name: parent.dataset.name,
        price: parseFloat(parent.dataset.price),
        discount: parseFloat(parent.dataset.discount) || null,
        image: parent.dataset.image,
        category: parent.dataset.category,
      };
      addToCart(product);
    });
  });


  function initializeCarousel() {
    const container = document.getElementById('carousel-container');
    const prevBtn = document.querySelector('.swiper-button-prev');
    const nextBtn = document.querySelector('.swiper-button-next');

    let currentIndex = 0;

    function getVisibleCount() {
      const containerWidth = container.parentElement.offsetWidth;
      const itemWidth = getItemWidth();

      if (containerWidth <= 600) return 1;
      if (containerWidth <= 900) return 2;
      if (containerWidth <= 1200) return 3;
      return 4;
    }

    function getItemWidth() {
      if (container.children.length === 0) return 0;

      const item = container.children[0];
      const style = window.getComputedStyle(item);
      const width = item.offsetWidth;
      const marginRight = parseFloat(style.marginRight) || 27;

      return width + marginRight;
    }

    function updateCarousel() {
      if (container.children.length === 0) return;

      const visible = getVisibleCount();
      const total = container.children.length;
      const itemWidth = getItemWidth();

      const maxIndex = Math.max(0, total - visible);
      if (currentIndex > maxIndex) currentIndex = maxIndex;

      const translateX = currentIndex * itemWidth;

      container.style.transition = 'transform 0.3s ease';
      container.style.transform = `translateX(-${translateX}px)`;

      prevBtn.style.opacity = currentIndex === 0 ? "0.25" : "1";
      prevBtn.disabled = currentIndex === 0;

      nextBtn.style.opacity = currentIndex >= maxIndex ? "0.25" : "1";
      nextBtn.disabled = currentIndex >= maxIndex;
    }

    function nextSlide() {
      const total = container.children.length;
      const visible = getVisibleCount();
      const maxIndex = Math.max(0, total - visible);

      if (currentIndex < maxIndex) {
        currentIndex++;
        updateCarousel();
      }
    }

    function prevSlide() {
      if (currentIndex > 0) {
        currentIndex--;
        updateCarousel();
      }
    }

    nextBtn.addEventListener('click', nextSlide);
    prevBtn.addEventListener('click', prevSlide);


    let resizeTimeout;
    window.addEventListener('resize', function() {
      clearTimeout(resizeTimeout);
      resizeTimeout = setTimeout(updateCarousel, 250);
    });

    setTimeout(updateCarousel, 100);
  }

  initializeCarousel();
});
</script>