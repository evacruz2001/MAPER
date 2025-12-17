<?php
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);
require_once __DIR__ . '/../../config/database.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  header('Location: register.php');
  exit;
}



$name = trim($_POST['name'] ?? '');
$surname = trim($_POST['surname'] ?? '');
$email = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);
$password = $_POST['password'] ?? '';

$fullName = trim($name . ' ' . $surname);

// Basic validation
if ($fullName === '' || !$email || $password === '') {
  $_SESSION['register_error'] = 'Por favor preencha todos os campos corretamente.';
  header('Location: /Maper/register.php');
  exit;
}

if (strlen($password) < 6) {
  $_SESSION['register_error'] = 'A palavra-passe deve ter pelo menos 6 caracteres.';
  header('Location: /Maper/register.php/');
  exit;
}

$mysqli = connectMysqli();

// Check if email already exists
$check = $mysqli->prepare('SELECT id FROM Users WHERE email = ? LIMIT 1');
if (!$check) {
  $_SESSION['register_error'] = 'Erro interno (prepare).';
  header('Location: /Maper/register.php/');
  exit;
}
$check->bind_param('s', $email);
$check->execute();
$res = $check->get_result();
if ($res && $res->fetch_assoc()) {
  $_SESSION['register_error'] = 'Este email já está registado.';
  $check->close();
  header('Location: /Maper/register.php/');
  exit;
}
$check->close();

// Insert new user
$hash = password_hash($password, PASSWORD_DEFAULT);
$now = date('Y-m-d H:i:s');

$stmt = $mysqli->prepare('INSERT INTO Users (name, email, password, createdAt, updatedAt) VALUES (?, ?, ?, ?, ?)');
if (!$stmt) {
  $_SESSION['register_error'] = 'Erro interno (prepare insert).';
  header('Location:/Maper/register.php/');
  exit;
}
$stmt->bind_param('sssss', $fullName, $email, $hash, $now, $now);
if (!$stmt->execute()) {
  $_SESSION['register_error'] = 'Erro ao criar utilizador: ' . $stmt->error;
  $stmt->close();
  header('Location:/Maper/register.php/');
  exit;
}
$stmt->close();

$_SESSION['register_success'] = 'Conta criada com sucesso. Já pode iniciar sessão.';
header('Location: /Maper/login.php');
exit;