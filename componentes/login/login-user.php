<?php
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

require_once __DIR__ . '/../../config/database.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  header('Location: /Maper/login.php');
  exit;
}

$email = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);
$password = $_POST['password'] ?? '';

if (!$email || $password === '') {
  $_SESSION['login_error'] = 'Por favor, preencha o email e a palavra-passe.';
  header('Location: /Maper/login.php');
  exit;
}

$mysqli = connectMysqli();

// Verificar se o utilizador existe
$stmt = $mysqli->prepare('SELECT id, name, email, password FROM Users WHERE email = ? LIMIT 1');
if (!$stmt) {
  $_SESSION['login_error'] = 'Erro interno (prepare).';
  header('Location: /Maper/login.php');
  exit;
}

$stmt->bind_param('s', $email);
$stmt->execute();
$result = $stmt->get_result();

if (!$result || $result->num_rows === 0) {
  $_SESSION['login_error'] = 'Email ou palavra-passe inválidos.';
  $stmt->close();
  header('Location: /Maper/login.php');
  exit;
}

$user = $result->fetch_assoc();

$stmt->close();

if (!password_verify($password, $user['password'])) {
  $_SESSION['login_error'] = 'Email ou palavra-passe inválidos.';
  header('Location: /Maper/login.php');
  exit;
}

$_SESSION['user_id'] = $user['id'];
$_SESSION['user_name'] = $user['name'];
$_SESSION['user_email'] = $user['email'];


header('Location: /Maper/');
exit;