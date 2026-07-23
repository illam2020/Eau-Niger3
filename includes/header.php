<?php require_once __DIR__ . '/auth.php'; ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars(config('app.name')) ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<?php if (utilisateur_connecte()): ?>
<header class="topbar">
    <span class="brand">💧 <?= htmlspecialchars(config('app.name')) ?></span>
    <nav>
        <a href="dashboard.php">Tableau de bord</a>
        <a href="abonnes.php">Abonnés</a>
        <a href="releves.php">Relevés</a>
        <a href="factures.php">Factures</a>
    </nav>
    <span class="user">
        <?= htmlspecialchars(utilisateur_connecte()['nom']) ?>
        · <a href="logout.php">Déconnexion</a>
    </span>
</header>
<?php endif; ?>
<main class="container">
