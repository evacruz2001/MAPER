<head>
  <link rel="stylesheet" href="/Maper/componentes/login/login.css">
</head>

<div class="login-wrapper">
  <form class="login-card" method="post" action="/Maper/componentes/login/login-user.php">
    <h2>Iniciar Sessão</h2>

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
    if (isset($_SESSION['login_error'])) {
      echo '<div class="error-message">' . $_SESSION['login_error'] . '</div>';
      unset($_SESSION['login_error']);
    } ?>

    <div class="forgot"><a href="#">Esqueceu-se da sua senha?</a></div>

    <button class="btn-primary" type="submit">Entrar</button>
    <div class="register">Não tem conta? <a href="/Maper/register.php">Registe-se</a></div>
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