<head>
  <link rel="stylesheet" href="/Maper/componentes/faq/faq.css">
</head>

<main>
  <h1>Informação e ajuda ao Cliente</h1>
  <div class="row">

    <menu>
      <h1>Atendimento</h1>
      <div class="sub-menu">
        <a href="/Maper/terms-condictions.php">Termos e Condições</a>
        <a href="/Maper/return-policy.php">Políticas de Devolução</a>
        <a href="/Maper/privacy-policy.php">Políticas de Privacidade</a>
        <a href="/Maper/faq.php" class="active">Perguntas Frequentes</a>
        <a href="/Maper/contact.php">Contactos</a>
      </div>
    </menu>

    <div class="content">
      <h1>Perguntas Frequentes</h1>
      <hr>

      <div class="faq-item">
        <button class="faq-question">Como posso contactar o suporte?
          <img src="/Maper/assets/icons/arrow-down-select.svg" alt="" srcset="">
        </button>
        <div class="faq-answer">
          <p>Podes contactar-nos através do email suporte@maper.com ou via formulário na página de Contactos.</p>
        </div>
      </div>


      <div class="faq-item">
        <button class="faq-question">Onde posso encontrar produtos MA.PER?
          <img src="/Maper/assets/icons/arrow-down-select.svg" alt="" srcset="">
        </button>
        <div class="faq-answer">
          <p>Podes contactar-nos através do email suporte@maper.com ou via formulário na página de Contactos.</p>
        </div>
      </div>
      <div class="faq-item">
        <button class="faq-question">Como acompanho o minha encomenda?
          <img src="/Maper/assets/icons/arrow-down-select.svg" alt="" srcset="">
        </button>
        <div class="faq-answer">
          <p>Para acompanhar a sua encomenda, verifique o estado e o histórico do seu pedido acedendo ao seu perfil no
            website.
            Normalmente, o código para acompanhar dos CTT é enviado até ao dia útil seguinte ao pedido.
            Não se esqueça de verificar a pasta de SPAM do seu e-mail, caso não encontre a mensagem na caixa de entrada.
            Se tiver alguma dúvida, poderá entrar em contacto connosco através do Serviço de Apoio ao Cliente (SAC) pelo
            número (+351) 999 999 999 ou pelo e-mail sac@mapermakeup.com </p>
        </div>
      </div>
      <div class="faq-item">
        <button class="faq-question">Posso trocar o meu pedido?
          <img src="/Maper/assets/icons/arrow-down-select.svg" alt="" srcset="">
        </button>
        <div class="faq-answer">
          <p>Podes contactar-nos através do email suporte@maper.com ou via formulário na página de Contactos.</p>
        </div>
      </div>

      <div class="faq-item">
        <button class="faq-question">O produto veio com defeito. Como devo proceder?
          <img src="/Maper/assets/icons/arrow-down-select.svg" alt="" srcset="">
        </button>
        <div class="faq-answer">
          <p>Podes contactar-nos através do email suporte@maper.com ou via formulário na página de Contactos.</p>
        </div>
      </div>

      <div class="faq-item">
        <button class="faq-question">Vocês envia para outros países?
          <img src="/Maper/assets/icons/arrow-down-select.svg" alt="" srcset="">
        </button>
        <div class="faq-answer">
          <p>Podes contactar-nos através do email suporte@maper.com ou via formulário na página de Contactos.</p>
        </div>
      </div>

      <div class="faq-item">
        <button class="faq-question">Como faço para trocar ou cancelar a encomenda?
          <img src="/Maper/assets/icons/arrow-down-select.svg" alt="" srcset="">
        </button>
        <div class="faq-answer">
          <p>Podes contactar-nos através do email suporte@maper.com ou via formulário na página de Contactos.</p>
        </div>
      </div>

      <div class="faq-item">
        <button class="faq-question">Produtos esgotados
          <img src="/Maper/assets/icons/arrow-down-select.svg" alt="" srcset="">
        </button>
        <div class="faq-answer">
          <p>Podes contactar-nos através do email suporte@maper.com ou via formulário na página de Contactos.</p>
        </div>
      </div>

      <div class="faq-item">
        <button class="faq-question">Entregam em todo o Portugal?
          <img src="/Maper/assets/icons/arrow-down-select.svg" alt="" srcset="">
        </button>
        <div class="faq-answer">
          <p>Podes contactar-nos através do email suporte@maper.com ou via formulário na página de Contactos.</p>
        </div>
      </div>

      <div class="faq-item">
        <button class="faq-question">Recebi o produto errado. Como devo proceder?
          <img src="/Maper/assets/icons/arrow-down-select.svg" alt="" srcset="">
        </button>
        <div class="faq-answer">
          <p>Podes contactar-nos através do email suporte@maper.com ou via formulário na página de Contactos.</p>
        </div>
      </div>

      <div class="faq-item">
        <button class="faq-question">Qual o prazo de entrega?
          <img src="/Maper/assets/icons/arrow-down-select.svg" alt="" srcset="">
        </button>
        <div class="faq-answer">
          <p>Podes contactar-nos através do email suporte@maper.com ou via formulário na página de Contactos.</p>
        </div>
      </div>

      <div class="faq-item">
        <button class="faq-question">Quais as formas de Pagamento?
          <img src="/Maper/assets/icons/arrow-down-select.svg" alt="" srcset="">
        </button>
        <div class="faq-answer">
          <p>Podes contactar-nos através do email suporte@maper.com ou via formulário na página de Contactos.</p>
        </div>
      </div>

      <div class="faq-item">
        <button class="faq-question">
          Não encontra a sua dúvida?
          <img src="/Maper/assets/icons/arrow-down-select.svg" alt="" srcset="">
        </button>
        <div class="faq-answer">
          <p>Podes contactar-nos através do email suporte@maper.com ou via formulário na página de Contactos.</p>
        </div>
      </div>



    </div>
  </div>
</main>

<script>
const questions = document.querySelectorAll(".faq-question");
const questionImage = document.querySelectorAll(".faq-question img");


questions.forEach(q => {
  q.addEventListener("click", () => {
    const parent = q.parentElement;
    parent.classList.toggle("open");

    if (parent.classList.contains("open")) {
      q.style.borderBottom = "1px solid #D9D9D9";
      q.style.fontWeight = "bold";
    } else {
      q.style.fontWeight = "normal";
      q.style.border = "none";
      q.style.padding = "0px";
    }

    const img = q.querySelector("img");
    img.style.transform = parent.classList.contains("open") ? "rotate(180deg)" : "rotate(0deg)";
  });
});
</script>