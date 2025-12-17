<?php
require_once __DIR__ . '/products-data.php';

$pathInfo = $_SERVER['PATH_INFO'] ?? '';
$categorySlug = trim($pathInfo, "/ ");
$categoryName = null;

if ($categorySlug !== '') {
  $categoryName = str_replace('-', ' ', $categorySlug);
}

$products = getProducts($categoryName ?: null);

if ($categoryName === 'Olhos') {
  $categoryNameBreadcrumbs = 'Olhos';
} elseif ($categoryName === 'Labios') {
  $categoryNameBreadcrumbs = 'Lábios';
} elseif ($categoryName === 'Rosto') {
  $categoryNameBreadcrumbs = 'Rosto';
} elseif ($categoryName === 'Acessorios') {
  $categoryNameBreadcrumbs = 'Acessórios';
}

?>

<head>
  <link rel="stylesheet" href="/Maper/componentes/products/products.css">
  <script src="/Maper/scripts/cart.js" defer></script>
</head>


<main>
  <div class="center">
    <div class="breadcrumbs">
      <a href="/Maper/">Início</a>
      <?php if ($categoryName): ?>
        <span class="arrow">></span>
        <strong><?= htmlspecialchars($categoryNameBreadcrumbs); ?></strong>
      <?php else : ?>
        <span class="arrow">></span>
        <strong>Todos os Produtos</strong>
      <?php endif; ?>
    </div>

    <div class="all-products">
      <h1>
        <?php if (isset($categoryNameBreadcrumbs)) echo htmlspecialchars($categoryNameBreadcrumbs);
        else echo 'Todos os Produtos'; ?>
      </h1>
      <?php if (count($products) === 0): ?>
        <p>Não foram encontrados produtos nesta categoria.</p>
      <?php else: ?>
        <div class="filter-selected">
          <p><span><?php echo count($products); ?> produtos</span> encontrados</p>
          <div class="select">
            <img src="/Maper/assets/icons/filter.svg" alt="">
            <span>A - Z</span>
          </div>

        </div>
      <?php endif; ?>
    </div>

    <hr class="big">

    <div class="container">
      <div class="left">
        <h1>Filtrar</h1>
        <?php if ($categoryName): ?>
          <div class="category-filter">
            <div class="top">
              <p><?php echo htmlspecialchars($categoryNameBreadcrumbs); ?></p>
              <span></span>
            </div>
            <div class="option">
              <?php foreach ($products as $product): ?>
                <label>
                  <input class="filter-checkbox" type="checkbox" name="filter[]"
                    value="<?php echo htmlspecialchars($product['name'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                  <?php echo htmlspecialchars($product['name'] ?? '', ENT_QUOTES, 'UTF-8'); ?>
                </label>
              <?php endforeach; ?>
            </div>
          </div>
        <?php else: ?>
          <?php
          $categories = ['olhos', 'labios', 'rosto', 'acessorios'];
          foreach ($categories as $cat):
            $catProducts = array_filter($products, fn($p) => strtolower($p['categoryName'] ?? '') === strtolower($cat));
            if (count($catProducts) === 0) continue;
            if ($cat === 'olhos') {
              $cat1 = 'Olhos';
            } elseif ($cat === 'labios') {
              $cat1 = 'Lábios';
            } elseif ($cat === 'rosto') {
              $cat1 = 'Rosto';
            } elseif ($cat === 'acessorios') {
              $cat1 = 'Acessórios';
            }
          ?>

            <div class="category-filter">
              <div class="top">
                <p><?php echo htmlspecialchars($cat1); ?></p>
                <span></span>
              </div>
              <div class="option">
                <?php foreach ($catProducts as $product): ?>
                  <label>
                    <input class="filter-checkbox" type="checkbox" name="filter[]"
                      value="<?php echo htmlspecialchars($product['name'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                    <?php echo htmlspecialchars($product['name'] ?? '', ENT_QUOTES, 'UTF-8'); ?>
                  </label>
                <?php endforeach; ?>
              </div>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>

        <?php

        $allColors = [];

        foreach ($products as $p) {
          if (!empty($p['colors'])) {
            $productColors = is_array($p['colors'])
              ? $p['colors']
              : explode(',', $p['colors']);
            foreach ($productColors as $c) {
              $color = trim($c);
              if ($color !== '' && !str_starts_with($color, '#')) {
                $color = '#' . $color;
              }
              if (preg_match('/^#[0-9A-Fa-f]{3,6}$/', $color) && !in_array($color, $allColors)) {
                $allColors[] = strtoupper($color);
              }
            }
          }
        }
        ?>

        <?php if (count($allColors) > 0): ?>

          <div class="category-filter">
            <div class="top">
              <p>Cor</p>
              <span></span>
            </div>
            <div class="option color-grid">
              <?php foreach ($allColors as $color): ?>
                <div class="color-box" title="<?php echo htmlspecialchars($color); ?>"
                  style="background-color: <?php echo htmlspecialchars($color); ?>; border: 1px solid #ccc; display: inline-block;">
                </div>
              <?php endforeach; ?>
            </div>
          </div>
        <?php endif; ?>
      </div>
      <div class="right">
        <div class="card-products">
          <?php if (!empty($products)): ?>
            <?php foreach ($products as $product): ?>

              <div class="card-product"
                data-name="<?php echo htmlspecialchars($product['name'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                data-colors="<?php echo htmlspecialchars(is_array($product['colors']) ? implode(',', $product['colors']) : $product['colors']); ?>">
                <div class="card-image">
                  <?php
                  $img = !empty($product['images']) ? '/Maper/assets/products/' . $product['categoryName'] . '/' . $product['images'][0] : '/Maper/assets/products/default.png';
                  $name = htmlspecialchars($product['name'] ?? 'Produto', ENT_QUOTES, 'UTF-8');
                  ?>
                  <a href="/Maper/product.php?id=<?php echo $product['id']; ?>">
                    <img src="<?php echo $img; ?>" alt="<?php echo $name; ?>">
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
                    class="category"><?php echo htmlspecialchars($product['categoryName'] ?? '', ENT_QUOTES, 'UTF-8'); ?></span>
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
                    data-image="<?php echo htmlspecialchars($product['images'][0]); ?>"
                    data-category="<?php echo htmlspecialchars($product['categoryName']); ?>">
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
    </div>
  </div>
</main>

<script>
  document.querySelectorAll('.filter-checkbox').forEach(checkbox => {
    checkbox.addEventListener('change', () => {
      const checked = Array.from(document.querySelectorAll('.filter-checkbox:checked')).map(cb => cb.value);
      document.querySelectorAll('.card-product').forEach(card => {
        card.style.display = checked.length === 0 || checked.includes(card.dataset.name) ? '' : 'none';
      });
    });
  });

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


  document.querySelector('.btn-add-cart')?.addEventListener('click', (e) => {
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
</script>