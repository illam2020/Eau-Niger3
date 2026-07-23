<?php
require_once __DIR__ . '/../includes/auth.php';
exiger_connexion();

// Indicateurs synthétiques (tolérants à une base non initialisée).
function compter(string $sql): int
{
    try {
        return (int) db()->query($sql)->fetchColumn();
    } catch (Throwable $e) {
        return 0;
    }
}

$nbAbonnes    = compter('SELECT COUNT(*) FROM abonnes WHERE actif = 1');
$nbCompteurs  = compter('SELECT COUNT(*) FROM compteurs WHERE actif = 1');
$nbImpayees   = compter("SELECT COUNT(*) FROM factures WHERE statut = 'impayee'");
$montantDu    = compter("SELECT COALESCE(SUM(montant),0) FROM factures WHERE statut = 'impayee'");

require __DIR__ . '/../includes/header.php';
?>
<h1>Tableau de bord</h1>

<section class="cards">
    <div class="card">
        <span class="card-value"><?= number_format($nbAbonnes, 0, ',', ' ') ?></span>
        <span class="card-label">Abonnés actifs</span>
    </div>
    <div class="card">
        <span class="card-value"><?= number_format($nbCompteurs, 0, ',', ' ') ?></span>
        <span class="card-label">Compteurs</span>
    </div>
    <div class="card">
        <span class="card-value"><?= number_format($nbImpayees, 0, ',', ' ') ?></span>
        <span class="card-label">Factures impayées</span>
    </div>
    <div class="card card-accent">
        <span class="card-value"><?= fcfa($montantDu) ?></span>
        <span class="card-label">Montant à recouvrer</span>
    </div>
</section>

<p class="hint">
    Squelette de démarrage. Les écrans Abonnés / Relevés / Factures restent à
    développer selon votre cahier des charges.
</p>

<?php require __DIR__ . '/../includes/footer.php'; ?>
