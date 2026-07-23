<?php
/**
 * Authentification et gestion de session.
 */

require_once __DIR__ . '/db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function utilisateur_connecte(): ?array
{
    return $_SESSION['user'] ?? null;
}

function exiger_connexion(): void
{
    if (!utilisateur_connecte()) {
        header('Location: index.php');
        exit;
    }
}

function tenter_connexion(string $login, string $motdepasse): bool
{
    $stmt = db()->prepare('SELECT * FROM utilisateurs WHERE login = ? AND actif = 1 LIMIT 1');
    $stmt->execute([$login]);
    $user = $stmt->fetch();

    if ($user && password_verify($motdepasse, $user['mot_de_passe'])) {
        unset($user['mot_de_passe']);
        $_SESSION['user'] = $user;
        return true;
    }
    return false;
}

function deconnexion(): void
{
    $_SESSION = [];
    session_destroy();
}

/** Protection CSRF simple. */
function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_verifier(?string $token): bool
{
    return !empty($token) && hash_equals($_SESSION['csrf'] ?? '', $token);
}
