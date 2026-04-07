<?php

$host = $_ENV['DB_HOST'] ?? 'sql.infinityfree.com';
$port = (int)($_ENV['DB_PORT'] ?? 3306);
$db   = $_ENV['DB_NAME'] ?? '';
$user = $_ENV['DB_USER'] ?? '';
$pass = $_ENV['DB_PASS'] ?? '';

$mysqli = mysqli_connect($host, $user, $pass, $db, $port);

if (!$mysqli) {
    die("Erro na conexão: " . mysqli_connect_error());
}

return $mysqli;