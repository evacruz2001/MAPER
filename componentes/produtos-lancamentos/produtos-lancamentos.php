<?php
require_once __DIR__ . '/produtos-data.php';

$products = [];
try {
  $products = getLastProducts(7);
} catch (Exception $e) {
  error_log('Erro ao obter produtos: ' . $e->getMessage());
}
?>

<head>
  <link rel="stylesheet" href="componentes/produtos-lancamentos/produtos-lancamentos.css">
  <script src="/Maper/scripts/cart.js" defer></script>
</head>

<div class="product-highlights">
  <div class="container">
    <div class="top">
      <h1>Lançamentos</h1>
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
      <div class="card-products swiper-wrapper carousel-container">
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
                    <button class="btn-add-cart">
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
  document.addEventListener('DOMContentLoaded', () => {

    document.querySelectorAll('.product-highlights').forEach(section => {

      const container = section.querySelector('.card-products');
      const prevBtn = section.querySelector('.swiper-button-prev');
      const nextBtn = section.querySelector('.swiper-button-next');

      if (!container || !prevBtn || !nextBtn) return;

      let currentIndex = 0;

      function getVisibleCount() {
        const width = section.offsetWidth;
        if (width <= 600) return 1;
        if (width <= 900) return 2;
        if (width <= 1200) return 3;
        return 4;
      }

      function getItemWidth() {
        if (!container.children.length) return 0;
        const item = container.children[0];
        const style = getComputedStyle(item);
        return item.offsetWidth + (parseFloat(style.marginRight) || 27);
      }

      function update() {
        const visible = getVisibleCount();
        const total = container.children.length;
        const maxIndex = Math.max(0, total - visible);

        // garantir limites
        currentIndex = Math.max(0, Math.min(currentIndex, maxIndex));

        // mover carrossel
        container.style.transform = `translateX(-${currentIndex * getItemWidth()}px)`;
        container.style.transition = 'transform 0.3s ease';

        // estados dos botões
        const isAtStart = currentIndex === 0;
        const isAtEnd = currentIndex >= maxIndex;

        prevBtn.disabled = isAtStart;
        nextBtn.disabled = isAtEnd;

        prevBtn.style.opacity = isAtStart ? '0.25' : '1';
        nextBtn.style.opacity = isAtEnd ? '0.25' : '1';
      }

      nextBtn.addEventListener('click', () => {
        currentIndex++;
        update();
      });

      prevBtn.addEventListener('click', () => {
        currentIndex--;
        update();
      });

      window.addEventListener('resize', update);

      update(); // estado inicial ✔
    });

  });
</script>