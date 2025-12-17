<head>
  <link rel="stylesheet" href="/Maper/componentes/cart/cart.css">
  <script src="/Maper/scripts/cart.js" defer></script>
</head>

<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL); ?>

<main class="cart-main">
  <h1>Carrinho de compras</h1>
  <div class="cart-container">
    <table class="cart-table" aria-label="Carrinho de compras">
      <thead>
        <tr>
          <th scope="col" style="padding-left: 21px">Produto</th>
          <th scope=" col">Quantidade</th>
          <th scope="col">Preço</th>
          <th scope="col"></th>
        </tr>
      </thead>
      <tbody></tbody>
    </table>

    <div class="cart-summary">
      <div class="summary-info">
        <h1>Resumo</h1>
        <div class="subtotal">
          <span class="label">Subtotal</span>
          <span class="value">0.00€</span>
        </div>
        <div class="transport">
          <span class="label">Envio e Transporte</span>
          <span class="value">Grátis</span>
        </div>
        <div class="taxes">
          <span class="label">IVA (23%)</span>
          <span class="value">0.00€</span>
        </div>
        <div class="coupon-discount">
          <span class="coupon">Desconto</span>
          <span class="value">0.00€</span>
        </div>
        <div class="divider"></div>
        <div class="total">
          <span class="total">Total</span>
          <span class="value">0.00€</span>
        </div>
        <div class="divider"></div>
        <div class="summary-actions">
          <a class="btn-primary" href="/Maper/checkout.php">Finalizar a compra
            <img src="/Maper/assets/icons/arrow-right.svg" alt="">
          </a>
          <a href="javascript:history.back()" class="btn">Continuar a compra</a>
        </div>
      </div>
      <div class="summary-coupon">
        <h1>Cupom de desconto</h1>
        <div class="coupon">
          <input type="text" name="coupon" placeholder="Código" aria-label="Código de cupão">
          <button class="apply-coupon-btn" id="coupon-btn">Ok</button>
        </div>
        <p>Use apenas um código por pedido</p>
      </div>
    </div>
  </div>
</main>

<script>
  document.addEventListener("DOMContentLoaded", () => {
    const cartTableBody = document.querySelector(".cart-table tbody");
    const subtotalEl = document.querySelector(".subtotal .value");
    const totalEl = document.querySelector(".total .value");
    const ivaEl = document.querySelector(".taxes .value");
    const couponEl = document.querySelector(".coupon-discount .value");
    const couponDiv = document.querySelector(".coupon-discount");
    const btnPrimary = document.querySelector(".btn-primary");
    const cartTableHead = document.querySelector(".cart-table thead");
    const couponInput = document.querySelector(".summary-coupon input[name='coupon']");
    const couponBtn = document.getElementById("coupon-btn");


    const couponMessage = document.createElement("p");
    couponMessage.classList.add("coupon-message");
    document.querySelector(".summary-coupon").appendChild(couponMessage);

    const coupons = {
      BEMVINDO25: {
        discountPercent: 10,
        message: "Cupão aplicado! Desconto de 10%."
      },
    };

    let appliedCoupon = localStorage.getItem("coupon") || "";

    if (appliedCoupon) {
      couponInput.value = appliedCoupon;
      couponBtn.textContent = "x";
      couponMessage.textContent = coupons[appliedCoupon]?.message || "";
      couponInput.disabled = true;
      couponMessage.style.color = "green";
      renderCart();
    }

    couponBtn.addEventListener("click", () => {
      const code = couponInput.value.trim().toUpperCase();

      if (appliedCoupon && couponBtn.textContent === "x") {
        localStorage.removeItem("coupon");
        appliedCoupon = "";
        couponInput.value = "";
        couponDiv.style.display = "none";
        couponMessage.textContent = "";
        couponInput.disabled = false;
        couponBtn.textContent = "Ok";
        renderCart();
        return;
      }

      if (coupons[code]) {
        localStorage.setItem("coupon", code);
        appliedCoupon = code;
        couponBtn.textContent = "x";
        couponInput.disabled = true;
        couponMessage.textContent = coupons[code].message;
        couponMessage.style.color = "green";
      } else {
        couponMessage.textContent = "Cupom inválido.";
        couponMessage.style.color = "red";
      }

      renderCart();
    });

    function renderCart() {
      const cart = getCart();
      cartTableBody.innerHTML = "";

      if (cart.length === 0) {
        btnPrimary.style.opacity = "60%";
        btnPrimary.style.cursor = "not-allowed";
        cartTableHead.style.display = "none";
        cartTableBody.innerHTML = `
        <tr><td colspan="4" style="text-align: center; padding: 20px;">O seu carrinho está vazio.</td></tr>
      `;
        updateSummary([]);
        return;
      }

      btnPrimary.style.opacity = "100%";
      btnPrimary.style.cursor = "pointer";
      cartTableHead.style.display = "table-header-group";



      cart.forEach((item, index) => {
        if (item.category === "Acessórios") {
          item.cat = "acessorios"
        } else if (item.category === "Labios") {
          item.cat = item.category
          item.category = "Lábios"
        } else {
          item.cat = item.category
        }
        const tr = document.createElement("tr");
        tr.classList.add("cart-item");
        tr.innerHTML = `
        <td class="product-cell">
          <div class="left">
            <a href="/Maper/product.php?id=${item.id}">
              <div class="item-image"><img src="/Maper/assets/products/${item.cat}/${item.image}" alt="${item.name}"></div>
              <div class="details">
                <h2>${item.name}</h2>
                <span class="category">${item.category}</span>
              </div>
            </a>
          </div>
        </td>
        <td class="quantity-cell">
          <div class="quantity-control">
            <button class="decrease-qty" data-index="${index}">
              <img src="/Maper/assets/icons/minus.svg" alt="Diminuir">
            </button>
            <span class="quantity">${item.quantity}</span>
            <button class="increase-qty" data-index="${index}">
              <img src="/Maper/assets/icons/plus.svg" alt="Aumentar">
            </button>
          </div>
        </td>
        <td class="price-cell">
          <span class="price">${(item.discount ?? item.price).toFixed(2)}€</span>
        </td>
        <td class="actions-cell">
          <button class="remove-btn" data-name="${item.name}">
            <img src="/Maper/assets/icons/trash.svg" alt="Remover">
          </button>
        </td>
      `;
        cartTableBody.appendChild(tr);
      });

      const clockRow = document.createElement("tr");
      clockRow.classList.add("clock");
      clockRow.innerHTML = `
  <td colspan="4" style="text-align: center; width:100%;">
    <img src="/Maper/assets/icons/clock.svg" alt="clock" style="width: 18px; vertical-align: middle; margin-right: 8px;">
    <span>Apenas alguns restantes. Aproveite agora!</span>
  </td>`;
      cartTableBody.appendChild(clockRow);

      addListeners();
      updateSummary(cart);
      getCartProductCount();
    }

    function addListeners() {
      document.querySelectorAll(".increase-qty").forEach(btn => {
        btn.addEventListener("click", e => changeQuantity(+e.currentTarget.dataset.index, 1));
      });

      document.querySelectorAll(".decrease-qty").forEach(btn => {
        btn.addEventListener("click", e => changeQuantity(+e.currentTarget.dataset.index, -1));
      });

      document.querySelectorAll(".remove-btn").forEach(btn => {
        btn.addEventListener("click", e => {
          removeFromCart(e.currentTarget.dataset.name);
          renderCart();
          getCartProductCount();
        });
      });
    }

    function changeQuantity(index, change) {
      const cart = getCart();
      cart[index].quantity = Math.max(1, cart[index].quantity + change);
      saveCart(cart);
      renderCart();
    }

    function updateSummary(cart) {
      let total = cart.reduce((acc, item) => acc + (item.discount ?? item.price) * item.quantity, 0);

      const subTotal = total / 1.23;
      const iva = total - subTotal;

      let discount = 0;
      if (appliedCoupon && coupons[appliedCoupon]) {
        discount = total * (coupons[appliedCoupon].discountPercent / 100);
        total -= discount;
        couponDiv.style.display = "flex";
        couponEl.textContent = `-${discount.toFixed(2)}€`;
        subtotalEl.textContent = subTotal.toFixed(2) + "€";
        ivaEl.textContent = iva.toFixed(2) + "€";
        totalEl.textContent = total.toFixed(2) + "€";
      } else {
        couponDiv.style.display = "none";
        couponEl.textContent = "0.00€";
      }

      subtotalEl.textContent = subTotal.toFixed(2) + "€";
      ivaEl.textContent = iva.toFixed(2) + "€";
      totalEl.textContent = total.toFixed(2) + "€";
    }

    renderCart();
  });
</script>