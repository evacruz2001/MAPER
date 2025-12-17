<head>
  <link rel="stylesheet" href="/Maper/componentes/newsletter/newsletter.css">
</head>

<div class="newsletter">
  <div class="left">
    <img src="/Maper/assets/publicidade/MaskImg.png" alt="">
  </div>

  <div class="right">
    <h1>Ganhe 10% de desconto</h1>
    <p>Registe-se e receba um cupom para a sua primeira compra.</p>

    <form onsubmit="newsletter(event)">
      <input type="text" name="name" id="name" placeholder="Digite o seu nome completo" required>

      <div class="submit">
        <input type="email" name="email" id="email" placeholder="Digite o seu e-mail" required>
        <button type="submit">
          <img src="/Maper/assets/icons/arrow-left.svg" alt="enviar">
        </button>
      </div>

      <div class="checkbox">
        <input type="checkbox" id="terms" required>
        <label for="terms">
          Utilizamos cookies para personalizar o conteúdo e melhorar a sua experiência no site de forma segura. Ao
          continuar a navegar, estará a concordar com a nossa Política de Privacidade.
        </label>
      </div>
    </form>
  </div>
</div>

<script>
  function newsletter(event) {
    event.preventDefault();

    const name = document.getElementById("name").value.trim();
    const email = document.getElementById("email").value.trim();
    const modal = document.getElementById("modal-newsletter");
    const modalText = document.getElementsByClassName("modal-newsletter-text");

    if (!name || !email) {
      modal.style.display = "flex";
      modalText[0].innerText = "Por favor, preencha todos os campos corretamente.";
      return;
    }

    modal.style.display = "flex";
    modalText[0].innerText = `Obrigado por subscrever na nossa newsletter, ${name}!`;

    document.getElementById("name").value = "";
    document.getElementById("email").value = "";
    document.getElementById("terms").checked = false;
  }
</script>