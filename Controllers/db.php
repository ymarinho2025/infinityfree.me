<?php

// $host = $_ENV['DB_HOST'] ?? 'localhost';
// $port = (int)($_ENV['DB_PORT'] ?? 3306);
// $db   = $_ENV['DB_NAME'] ?? 'edson';
// $user = $_ENV['DB_USER'] ?? 'root';
// $pass = $_ENV['DB_PASS'] ?? 'wasd';

$host = $_ENV['DB_HOST'] ?? 'sql309.infinityfree.com';
$port = (int)($_ENV['DB_PORT'] ?? 3306);
$db   = $_ENV['DB_NAME'] ?? 'if0_41596700_database';
$user = $_ENV['DB_USER'] ?? 'if0_41596700';
$pass = $_ENV['DB_PASS'] ?? 't2S3h2mnwL';

$mysqli = mysqli_connect($host, $user, $pass, $db, $port);

if (!$mysqli) {
    die("Erro na conexão: " . mysqli_connect_error());
}

return $mysqli;