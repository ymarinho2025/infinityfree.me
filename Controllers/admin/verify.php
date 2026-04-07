<?php
require_once '../Controllers/db.php';
require_once '../Controllers/login/key.php';
require_once '../Controllers/vendor/autoload.php';

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

function verificarSeContinuaAdmin(): void
{
    global $mysqli, $key;

    $token = $_COOKIE['auth_token'] ?? null;

    if (!$token) {
        header("Location: /login.php");
        exit();
    }

    try {
        $decoded = JWT::decode($token, new Key($key, 'HS256'));

        // Ajuste este campo conforme o nome salvo no seu token
        $userId = (int) ($decoded->id ?? 0);

        if ($userId <= 0) {
            setcookie("auth_token", "", time() - 3600, "/");
            header("Location: /login.php");
            exit();
        }

        $stmt = $mysqli->prepare("SELECT roles FROM users WHERE id = ?");
        if (!$stmt) {
            setcookie("auth_token", "", time() - 3600, "/");
            header("Location: /login.php");
            exit();
        }

        $stmt->bind_param("i", $userId);
        $stmt->execute();
        $result = $stmt->get_result();
        $usuario = $result->fetch_assoc();
        $stmt->close();

        if (!$usuario || (int)$usuario['roles'] !== 3) {
            setcookie("auth_token", "", time() - 3600, "/");
            header("Location: /login.php?msg=acesso_revogado");
            exit();
        }

    } catch (Exception $e) {
        setcookie("auth_token", "", time() - 3600, "/");
        header("Location: /login.php");
        exit();
    }
}
?>