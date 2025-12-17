<?php
if (!isset($_SESSION['user_id']) || empty($_SESSION['user_id'])) {
  header('Location: /Maper/login.php');
  exit();
}
?>

<head>
  <link rel="stylesheet" href="/Maper/componentes/checkout/checkout.css">
  <link rel="stylesheet" href="/Maper/componentes/cart/cart.css">
</head>

<main class="checkout">
  <h1>Finalizar a Compra</h1>
  <form action="/Maper/componentes/checkout/checkout-data.php" method="POST">
    <div class="checkout-container">
      <div class="checkout-form">
        <div class="indentification">
          <h2>Identificação</h2>
          <div>
            <div>
              <div class="input-container">
                <label for="name">Nome</label>
                <input type="text" id="name" name="name" placeholder="Nome próprio" required>
              </div>
              <div class="input-container">
                <label for="surname">Sobrenome</label>
                <input type="text" id="surname" name="surname" placeholder="Último nome" required>
              </div>
            </div>
            <div class="input-container w-full">
              <label for="email">E-mail</label>
              <input type="email" id="email" name="email" placeholder="exemplo@gmail.com" required>
            </div>
            <div>
              <div class="input-container">
                <label for="phone">Telefone</label>
                <input type="number" id="phone" name="phone" maxlength="9" placeholder="999 999 999" required>
              </div>
              <div class="input-container">
                <label for="nif">Nif</label>
                <input type="text" id="nif" name="nif" placeholder="000000000" required>
              </div>
            </div>
          </div>
        </div>
        <div class="indentification" style="height: 498px">
          <h2>Endereço</h2>
          <div>
            <div class="input-container w-full">
              <label for="country">País</label>
              <select name="country" required>
                <option value="portugal">Portugal</option>
                <option value="portugal">Espanha</option>
                <option value="portugal">França</option>
              </select>
            </div>
            <div class="input-container w-full">
              <label for="company">Empresa</label>
              <input type="text" id="company" name="company" placeholder="Nome da empresa">
            </div>
            <div class="input-container w-full">
              <label for="address">Morada</label>
              <input type="text" id="address" name="address" placeholder="Rua, Número, Código Postal" required>
            </div>

            <div class="input-container w-full">
              <label for="floor">Andar</label>
              <input type="tel" id="floor" name="floor" maxlength="9" placeholder="999 999 999" required>
            </div>
            <div class="block-3">
              <div class="input-container">
                <label for="postal_code">Código postal</label>
                <input type="text" id="postal_code" name="postal_code" placeholder="0000-000" required>
              </div>
              <div class="input-container">
                <label for="city">Cidade</label>
                <input type="text" id="city" name="city" placeholder="Nome da cidade" required>
              </div>
              <div class="input-container">
                <label for="region">Região</label>
                <input type="text" id="region" name="region" placeholder="Nome da região" required>
              </div>
            </div>
          </div>
        </div>

        <div class="payment-section">
          <div>
            <h2>Pagamento</h2>
            <p>Todas as transações são seguras e encriptadas.</p>

          </div>
          <div class="payment-form">
            <div class="payment-option">
              <label>
                <input type="radio" name="payment_method" value="credit-card-visa" checked>
                <span>Cartão de Crédito</span>
                <img src="/Maper/assets/icons/cards/visa.svg" alt="VISA" class="payment-logo"
                  style="width: 37.49px; height: 12.11;">
              </label>

              <div class="credit-card-fields">
                <input type="text" id="card_number" name="card_number" placeholder="Número do cartão" maxlength="19">

                <div class="card-row">
                  <input type="text" id="card_expiry" name="card_expiry" placeholder="Data de expiração (MM/AA)"
                    maxlength="5">
                  <input type="text" id="card_cvc" name="card_cvc" placeholder="Código de Segurança (XXX)"
                    maxlength="3">
                </div>

                <input type="text" id="card_name" name="card_name" placeholder="Nome no Cartão">
              </div>
            </div>

            <div class="payment-option">
              <label>
                <input type="radio" name="payment_method" value="multibanco">
                <span>Multibanco</span>
                <img src="/Maper/assets/icons/cards/mb.svg" alt="Multibanco" class="payment-logo"
                  style="width: 23.28px; height: auto">
              </label>
            </div>

            <div class="payment-option">
              <label>
                <input type="radio" name="payment_method" value="apple-pay">
                <span>Apple Pay</span>
                <img src="/Maper/assets/icons/cards/apple-pay.svg" alt="Apple Pay" class="payment-logo"
                  style="width: 40px; height: auto">
              </label>
            </div>

            <div class="payment-option">
              <label>
                <input type="radio" name="payment_method" value="mbway">
                <span>MB WAY</span>
                <img src="/Maper/assets/icons/cards/mb-way.svg" alt="MB WAY" class="payment-logo"
                  style="width: 22.84px; height: auto">
              </label>
            </div>

            <div class="payment-option">
              <label>
                <input type="radio" name="payment_method" value="google-pay">
                <span>Google Pay</span>
                <img src="/Maper/assets/icons/cards/g-pay.svg" alt="Google Pay" class="payment-logo"
                  style="width: 40px; height: auto">
              </label>
            </div>
          </div>
        </div>

        <div class="lembrete-section">
          <h1>Lembrar-me</h1>
          <div class="input-button">
            <input type="checkbox" name="" id="">
            <p>Guardar as meus dados para uma futura compra, para uma finalização mais rápida!</p>
          </div>
        </div>
      </div>
    </div>
    <div class="right">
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
            <button type="submit" class="btn-primary">Finalizar a compra
              <img src="/Maper/assets/icons/arrow-right.svg" alt="">
            </button>
            <a href="javascript:history.back()" class="btn">Voltar para o carrinho</a>
          </div>
        </div>
        <div class="summary-coupon">
          <h1>Cupom de desconto</h1>
          <div class="coupon">
            <input type="text" name="coupon" placeholder="Código" aria-label="Código de cupão">
            <button type="button" class="apply-coupon-btn" id="coupon-btn">Ok</button>
          </div>
          <p>Use apenas um código por pedido</p>
        </div>
      </div>
    </div>
  </form>
</main>
<script>
  const paymentRadios = document.querySelectorAll('input[name="payment_method"]');
  const creditFields = document.querySelector('.credit-card-fields');

  function updatePaymentFields() {
    const selected = document.querySelector('input[name="payment_method"]:checked');

    document.querySelectorAll('.payment-option').forEach(option => {
      option.classList.remove('active');
    });

    if (selected) {
      const parentOption = selected.closest('.payment-option');
      parentOption.classList.add('active');

      if (selected.value === 'credit-card-visa') {
        creditFields.style.display = 'flex';
      } else {
        creditFields.style.display = 'none';
      }
    }
  }


  paymentRadios.forEach((radio) => {
    radio.addEventListener('change', updatePaymentFields);
  });

  updatePaymentFields();

  document.addEventListener("DOMContentLoaded", () => {
    const subtotalEl = document.querySelector(".subtotal .value");
    const totalEl = document.querySelector(".total .value");
    const ivaEl = document.querySelector(".taxes .value");
    const couponEl = document.querySelector(".coupon-discount .value");
    const couponDiv = document.querySelector(".coupon-discount");
    const couponInput = document.querySelector(".summary-coupon input[name='coupon']");
    const couponBtn = document.getElementById("coupon-btn");

    const couponMessage = document.createElement("p");
    couponMessage.classList.add("coupon-message");
    document.querySelector(".summary-coupon").appendChild(couponMessage);
    const form = document.querySelector("form");

    let cart = JSON.parse(localStorage.getItem("cart") || "[]");

    const coupons = {
      BEMVINDO25: {
        discountPercent: 10,
        message: "Cupom aplicado! 10% de desconto."
      },
    };

    let appliedCoupon = localStorage.getItem("coupon") || "";

    form.addEventListener("submit", (e) => {
      const cartData = localStorage.getItem("cart");

      if (!cartData || cartData === "[]") {
        e.preventDefault();
        alert("O carrinho está vazio.");
        return;
      }

      const cart = JSON.parse(cartData);

      let input = form.querySelector("input[name='cart']");
      if (!input) {
        input = document.createElement("input");
        input.type = "hidden";
        input.name = "cart";
        form.appendChild(input);
      }
      input.value = cartData;

      // Recalcula o total com base no carrinho
      let total = cart.reduce((acc, item) => acc + (item.discount ?? item.price) * item.quantity, 0);

      // Verifica se há cupom aplicado e cria o input de desconto
      if (appliedCoupon && coupons[appliedCoupon]) {
        let discountInput = form.querySelector("input[name='discount-coupon']");
        if (!discountInput) {
          discountInput = document.createElement("input");
          discountInput.type = "hidden";
          discountInput.name = "discount-coupon";
          form.appendChild(discountInput);
        }

        const discountValue = total * (coupons[appliedCoupon].discountPercent / 100);
        discountInput.value = discountValue.toFixed(2);
      }
    });



    if (appliedCoupon) {
      couponInput.value = appliedCoupon;
      couponBtn.textContent = "x";
      couponInput.disabled = true;
      updateSummary(cart);
      couponMessage.textContent = coupons[appliedCoupon]?.message || "";
      couponMessage.style.color = "green";
    }

    couponBtn.addEventListener("click", () => {
      const code = couponInput.value;

      if (appliedCoupon && couponBtn.textContent === "x") {
        localStorage.removeItem("coupon");
        appliedCoupon = "";
        couponInput.value = "";
        couponInput.disabled = false;
        couponDiv.style.display = "none";
        couponBtn.textContent = "Ok";
        couponMessage.textContent = "";
        renderCart();
        return;
      }

      if (coupons[code]) {
        localStorage.setItem("coupon", code);
        appliedCoupon = code;
        couponBtn.textContent = "x";
        couponInput.disabled = true;
        updateSummary(cart);
        couponMessage.textContent = coupons[code].message;
        couponMessage.style.color = "green";
      } else {
        couponMessage.textContent = "Cupom inválido.";
        couponMessage.style.color = "red";
      }
    });

    updateSummary(cart)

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
        subtotalEl.textContent = subTotal.toFixed(2) + "€";
        ivaEl.textContent = iva.toFixed(2) + "€";
        totalEl.textContent = total.toFixed(2) + "€";
      }
    }
  });
</script>