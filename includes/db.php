<?php
/**
 * Connexion à la base de données (PDO, singleton).
 */

function config(string $key = null)
{
    static $config = null;
    if ($config === null) {
        $path = __DIR__ . '/../config/config.php';
        if (!file_exists($path)) {
            die('Configuration manquante : copiez config/config.example.php en config/config.php');
        }
        $config = require $path;
        date_default_timezone_set($config['app']['timezone'] ?? 'UTC');
    }
    if ($key === null) {
        return $config;
    }
    // Accès par notation pointée : config('app.devise')
    $value = $config;
    foreach (explode('.', $key) as $part) {
        $value = $value[$part] ?? null;
    }
    return $value;
}

function db(): PDO
{
    static $pdo = null;
    if ($pdo === null) {
        $db  = config('db');
        $dsn = "mysql:host={$db['host']};dbname={$db['name']};charset={$db['charset']}";
        $pdo = new PDO($dsn, $db['user'], $db['pass'], [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]);
    }
    return $pdo;
}

/** Formate un montant en devise de l'application (FCFA). */
function fcfa($montant): string
{
    return number_format((float) $montant, 0, ',', ' ') . ' ' . config('app.devise');
}
