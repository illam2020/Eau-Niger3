<?php
/**
 * Configuration de l'application — MODÈLE.
 * Copier ce fichier en config/config.php et adapter les valeurs.
 */

return [
    'db' => [
        'host'    => '127.0.0.1',
        'name'    => 'eau_niger3',
        'user'    => 'root',
        'pass'    => '',
        'charset' => 'utf8mb4',
    ],
    'app' => [
        'name'     => 'Eau-Niger3',
        'devise'   => 'FCFA',
        'timezone' => 'Africa/Niamey',
        'debug'    => true,
    ],
];
