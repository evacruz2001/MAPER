<head>
  <link rel="stylesheet" href="/Maper/componentes/register/register.css">
</head>

<div class="register-wrapper">
  <form class="register-card" method="post" action="/Maper/componentes/register/register-user.php">
    <h2>Criar Conta</h2>

    <label for="name">Nome</label>
    <input style="margin-bottom: 30px" id="name" name="name" type="text" placeholder="Insira o seu nome" required>

    <label for="surname">Sobrenome</label>
    <input style="margin-bottom: 30px" id="surname" name="surname" type="text" placeholder="Insira o seu sobrenome"
      required>

    <label for="email">Email</label>
    <input style="margin-bottom: 30px" id="email" name="email" type="email" placeholder="exemplo@gmail.com" required>

    <label for="password">Palavra-Passe</label>
    <div class="password-field">
      <input id="password" name="password" type="password" placeholder="Insira a sua palavra-passe" required>
      <button type="button" onclick="togglePassword()" class="toggle-eye" aria-label="Mostrar senha">
        <img src="/Maper/assets/icons/eye.svg" alt="Toggle password visibility">
      </button>
    </div>

    <?php
    if (isset($_SESSION['register_error'])) {
      echo '<div class="error-message">' . $_SESSION['register_error'] . '</div>';
      unset($_SESSION['register_error']);
    } ?>


    <button class="btn-primary" type="submit">Criar</button>
    <div class="register">Já tens conta? <a href="/Maper/login.php/">Iniciar Sessão</a></div>
  </form>
</div>

<script>
  function togglePassword() {
    var input = document.getElementById('password');
    if (input.type === 'password') {
      input.type = 'text';
    } else {
      input.type = 'password';
    }
  }
</script>