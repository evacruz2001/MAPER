<?php
if (session_status() === PHP_SESSION_NONE) session_start();
if (empty($_SESSION['user_id'])) {
  header('Location: /Maper/login.php');
  exit;
}

$user = $_SESSION['user_id'];
$userName = $_SESSION['user_name'];
$userEmail = $_SESSION['user_email'];

$parts = explode(' ', trim($userName));
$firstName = $parts[0] ?? '';
$surName = $parts[1] ?? '';
?>


<head>
  <link rel="stylesheet" href="/Maper/componentes/profile/profile.css">
</head>


<main>
  <div class="breadcrumbs">
    <a href="/Maper/">Início</a>
    <img src="/Maper/assets/icons/arrow.svg" alt="">
    <span>Perfil</span>
  </div>

  <div class="row">
    <menu>
      <h1>Olá, <?php echo $userName ?>!</h1>
      <div class="sub-menu">
        <a href="/Maper/profile.php" class="active">A minha contas</a>
        <a href="/Maper/orders.php">Encomendas</a>
        <a href="#">Favoritos</a>
        <a href="#">Definições de conta</a>
        <a href="#">Alterar palavra-passe</a>
        <a class="logout" href="/Maper/componentes/login/logout.php">Terminar Sessão</a>
      </div>
    </menu>

    <div class="form">
      <h1>A minha conta</h1>
      <hr>

      <div class="identification">
        <h2>Identificação</h2>
        <div class="group-identification">
          <div>
            <div class="input-container">
              <label for="name">Nome*</label>
              <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($firstName); ?>" disabled>
            </div>

            <div class="input-container">
              <label for="surname">Sobrenome*</label>
              <input type="text" id="surname" name="surname" value="<?php echo htmlspecialchars($surName); ?>" disabled>
            </div>
          </div>

          <div class="input-container w-full">
            <label for="email">E-mail*</label>
            <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($userEmail); ?>" disabled>
          </div>

          <div>
            <div class="input-container">
              <label for="phone">Telefone*</label>
              <input type="text" id="phone" name="phone" value="999 999 999" disabled>
            </div>

            <div class="input-container">
              <label for="nif">Nif*</label>
              <input type="text" id="nif" name="nif" value="299999999" disabled>
            </div>
          </div>
        </div>
        <div class="center">
          <button type="submit" class="update">
            Atualizar
          </button>
        </div>
      </div>

      <div class="identification" style="margin-top: 25px;">
        <h2>Endereço</h2>
        <div class="group-identification">
          <div class="input-container w-full">
            <label for="country">País</label>
            <select name="country" required disabled>
              <option value="portugal">Portugal</option>
              <option value="portugal">Espanha</option>
              <option value="portugal">França</option>
            </select>
          </div>
          <div class="input-container w-full">
            <label for="company">Empresa</label>
            <input type="text" id="company" name="company" placeholder="Nome da empresa" required disabled>
          </div>
          <div class="input-container w-full">
            <label for="address">Morada</label>
            <input type="text" id="address" name="address" placeholder="Rua, Número, Código Postal" required disabled>
          </div>

          <div class="input-container w-full">
            <label for="floor">Andar</label>
            <input type="tel" id="floor" name="floor" maxlength="9" placeholder="999 999 999" required disabled>
          </div>
          <div class="block-3">
            <div class="input-container">
              <label for="postal_code">Código postal</label>
              <input type="text" id="postal_code" name="postal_code" placeholder="0000-000" required disabled>
            </div>
            <div class="input-container">
              <label for="city">Cidade</label>
              <input type="text" id="city" name="city" placeholder="Nome da cidade" required disabled>
            </div>
            <div class="input-container">
              <label for="region">Região</label>
              <input type="text" id="region" name="region" placeholder="Nome da região" required disabled>
            </div>
          </div>
        </div>
        <div class="center">
          <button type="submit" class="update">
            Atualizar
          </button>
        </div>
      </div>
    </div>
  </div>
</main>