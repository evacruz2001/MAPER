<?php
require_once __DIR__ . '/product-data.php';

$id = $_GET['id'] ?? null;
if (!$id) {
  $pathInfo = $_SERVER['PATH_INFO'] ?? '';
  $id = trim($pathInfo, "/ ");
}

$product = null;
if ($id) {
  $product = getProductById($id);
}

if ($product['categoryName'] === 'Olhos') {
  $categoryNameBreadcrumbs = 'Olhos';
} elseif ($product['categoryName'] === 'Labios') {
  $categoryNameBreadcrumbs = 'Lábios';
} elseif ($product['categoryName'] === 'Rosto') {
  $categoryNameBreadcrumbs = 'Rosto';
} elseif ($product['categoryName'] === 'Acessorios') {
  $categoryNameBreadcrumbs = 'Acessórios';
}
?>

<!doctype html>
<html lang="pt">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link rel="stylesheet" href="/Maper/componentes/product/product.css">
  <script src="/Maper/scripts/cart.js" defer></script>
  <title><?php echo $product ? htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') : 'Produto'; ?></title>
</head>

<body>
  <main class="product-page">
    <div class="breadcrumbs">
      <a href="/Maper/">Início</a>
      <span class="arrow">></span>
      <a
        href="/Maper/products.php/<?php echo $product['categoryName']; ?>"><?= htmlspecialchars($categoryNameBreadcrumbs); ?></a>
      <span class="arrow">></span>
      <strong><?= htmlspecialchars($product['name']); ?></strong>
    </div>
    <div class="container">
      <?php if (!$product): ?>
        <div class="not-found">Produto não encontrado.</div>
      <?php else: ?>
        <div class="product-grid">
          <div class="gallery">
            <div class="main-image">
              <?php
              $mainImg = '/Maper/assets/products/default.png';
              if (!empty($product['all_images'][0])) {
                $imgFile = ltrim($product['all_images'][0], " ./\\");
                $mainImg = '/Maper/assets/products/' . $product["categoryName"] . "/" . $imgFile;
              }
              ?>
              <img id="mainImg" src="<?php echo htmlspecialchars($mainImg, ENT_QUOTES, 'UTF-8'); ?>"
                alt="<?php echo htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8'); ?>">
            </div>
            <?php if (!empty($product['all_images'])): ?>
              <div class="thumbnails">
                <?php foreach ($product['all_images'] as $img):
                  $file = ltrim($img, " ./\\");
                  $src = '/Maper/assets/products/' . $product["categoryName"] . "/" . $file;
                ?>
                  <img class="thumb" src="<?php echo htmlspecialchars($src, ENT_QUOTES, 'UTF-8'); ?>" alt="">
                <?php endforeach; ?>
              </div>
            <?php endif; ?>
          </div>

          <div class="details">
            <h1><?php echo htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8'); ?></h1>
            <div class="meta">
              <div class="avaliacao">
                <img src="/Maper/assets/icons/Stars.svg" alt="" srcset="">
                <div class="avaliacao-texto">
                  <span>14</span>
                  <span> Avaliações</span>
                </div>
              </div>

              <div class="price">
                <?php if ($product['discount']): ?>
                  <div class="price2">
                    <span class="new"><?php echo number_format($product['discount'], 2, ',', '.'); ?>€</span>
                    <span class="old"><?php echo number_format($product['price'], 2, ',', '.'); ?>€</span>
                  </div>
                  <?php if (isset($product['price'], $product['discount']) && $product['price'] > 0):
                    $discountPercent = (($product['price'] - $product['discount']) / $product['price']) * 100;
                  ?>
                    <span class="price price-percent">
                      <?php echo number_format($discountPercent, 0); ?>%
                    </span>
                  <?php endif; ?>
                <?php else: ?>
                  <span class="new"><?php echo number_format($product['price'], 2, ',', '.'); ?>€</span>
                <?php endif; ?>
              </div>
            </div>
            <?php if ($product['stock'] == 0): ?>
              <a class="btn-indisponivel" disabled style="cursor: not-allowed; background-color: black;">
                <img src="/Maper/assets/icons/cartWhite.svg" alt="Adicionar ao carrinho"> Indisponível
              </a>
            <?php else: ?>
              <div class="actions">
                <div class="quantity-control">
                  <button class="decrease-qty" type="button">
                    <img src="/Maper/assets/icons/minus.svg" alt="Diminuir quantidade">
                  </button>
                  <span class="quantity">1</span>
                  <button class="increase-qty" type="button">
                    <img src="/Maper/assets/icons/plus.svg" alt="Aumentar quantidade">
                  </button>
                </div>


                <button class="btn-primary btn-add-cart" data-id="<?php echo htmlspecialchars($product['id']); ?>"
                  data-name="<?php echo htmlspecialchars($product['name']); ?>"
                  data-price="<?php echo htmlspecialchars($product['price']); ?>"
                  data-discount="<?php echo htmlspecialchars($product['discount'] ?? ''); ?>"
                  data-image="<?php echo htmlspecialchars($product['all_images'][0] ?? ''); ?>"
                  data-category="<?php echo htmlspecialchars($categoryNameBreadcrumbs); ?>">
                  <img src="/Maper/assets/icons/cartWhite.svg" alt="Adicionar ao carrinho"> Adicionar ao carrinho
                </button>

              </div>
            <?php endif; ?>
            <?php if (!empty($product['description'])): ?>
              <div class="description">
                <h1>Descrição:</h1>
                <p><?php echo nl2br(htmlspecialchars($product['description'], ENT_QUOTES, 'UTF-8')); ?></p>
              </div>
            <?php endif; ?>

            <?php if (!empty($product['composition'])): ?>
              <button type="button" class="collapsible" aria-expanded="false">
                <span class="collapsible-icon" aria-hidden="true">+ Composição</span>


              </button>

              <div class="collapsible-content" aria-hidden="true">
                <div class="collapsible-body">
                  <p><?php echo nl2br(htmlspecialchars($product['composition'])); ?></p>
                </div>
              </div>
            <?php endif; ?>
            <div class="category">
              <span>Categoria: <?php echo htmlspecialchars($product['categoryName']); ?></span>
            </div>
          </div>
        </div>
      <?php endif; ?>
    </div>
  </main>

  <script>
    document.addEventListener('click', function(e) {
      if (e.target && e.target.classList.contains('thumb')) {
        var src = e.target.getAttribute('src');
        var main = document.getElementById('mainImg');
        if (main && src) main.src = src;
      }
    });

    (function() {
      const collButtons = document.querySelectorAll('.collapsible');
      collButtons.forEach(btn => {
        btn.addEventListener('click', function() {
          const expanded = this.getAttribute('aria-expanded') === 'true';
          this.setAttribute('aria-expanded', expanded ? 'false' : 'true');
          const content = this.nextElementSibling;

          if (!content) return;
          if (content.classList.contains('open')) {
            content.classList.remove('open');
            const icon = this.querySelector('.collapsible-icon');
            icon.textContent = '+ Composição';
            this.style.borderBottom = "1px solid #ccc";
            this.style.paddingBottom = "25px";
            content.style.maxHeight = null;
            content.style.overflow = "hidden";
            content.setAttribute('aria-hidden', 'true');
          } else {
            content.classList.add('open');
            const icon = this.querySelector('.collapsible-icon');
            icon.textContent = '- Composição';
            this.style.borderBottom = "0px solid #ccc";
            this.style.paddingBottom = "0px";

            content.style.maxHeight = content.scrollHeight + "px";
            content.style.overflow = "visible";
            content.setAttribute('aria-hidden', 'false');
          }
        });
      });
    })();


    let currentQuantity = 1;
    const quantityElement = document.querySelector('.quantity');
    const decreaseBtn = document.querySelector('.decrease-qty');
    const increaseBtn = document.querySelector('.increase-qty');

    if (quantityElement && decreaseBtn && increaseBtn) {
      const updateQuantity = () => {
        quantityElement.textContent = currentQuantity;
      };

      decreaseBtn.addEventListener('click', () => {
        if (currentQuantity > 1) {
          currentQuantity--;
          updateQuantity();
        }
      });

      increaseBtn.addEventListener('click', () => {
        currentQuantity++;
        updateQuantity();
      });

      updateQuantity();
    }

    let buttonAddCart = document.getElementById('btn-add-cart');

    document.querySelector('.btn-add-cart')?.addEventListener('click', (e) => {
      const product = {
        id: e.currentTarget.dataset.id.trim(),
        name: e.currentTarget.dataset.name,
        price: parseFloat(e.currentTarget.dataset.price),
        discount: e.currentTarget.dataset.discount ? parseFloat(e.currentTarget.dataset.discount) : null,
        image: e.currentTarget.dataset.image,
        category: e.currentTarget.dataset.category,
        quantity: currentQuantity ? currentQuantity : 1,
      };
      addToCart(product);
    });
  </script>
</body>

</html>