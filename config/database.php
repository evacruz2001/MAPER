<?php

define('DB_HOST', 'localhost');
define('DB_NAME', 'ma_per');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_PORT', 3306);

function connectMysqli()
{
  static $mysqli = null;

  if ($mysqli === null) {
    $mysqli = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME, (int)DB_PORT);
    if ($mysqli->connect_error) {
      die('Falha na ligação à base de dados: (' . $mysqli->connect_errno . ') ' . $mysqli->connect_error);
    }
    $mysqli->set_charset('utf8mb4');
  }

  return $mysqli;
}
