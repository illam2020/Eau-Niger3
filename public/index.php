<?php
require_once __DIR__ . '/../includes/auth.php';

if (utilisateur_connecte()) {
    header('Location: dashboard.php');
    exit;
}

$erreur = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_verifier($_POST['csrf'] ?? null)) {
        $erreur = 'Session expirée, veuillez réessayer.';
    } elseif (tenter_connexion(trim($_POST['login'] ?? ''), $_POST['motdepasse'] ?? '')) {
        header('Location: dashboard.php');
        exit;
    } else {
        $erreur = 'Identifiants incorrects.';
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Connexion — <?= htmlspecialchars(config('app.name')) ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="login-page">
    <form class="login-card" method="post">
        <h1>💧 <?= htmlspecialchars(config('app.name')) ?></h1>
        <p class="subtitle">Gestion et facturation de l'eau</p>
        <?php if ($erreur): ?>
            <div class="alert"><?= htmlspecialchars($erreur) ?></div>
        <?php endif; ?>
        <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
        <label>Identifiant
            <input type="text" name="login" required autofocus>
        </label>
        <label>Mot de passe
            <input type="password" name="motdepasse" required>
        </label>
        <button type="submit">Se connecter</button>
    </form>
</body>
</html>
