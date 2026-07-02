<?php

session_start();
require_once __DIR__ . '/../../config/helpers.php';
require_once __DIR__ . '/../../config/entreprise.php';
require_once __DIR__ . '/../../controllers/ProduitController.php';
require_once __DIR__ . '/../../controllers/ClientController.php';
require_once __DIR__ . '/../../controllers/DocumentController.php';

$pageTitle = 'Tableau de bord';

$totalProduits    = countProduits();
$stockFaible      = countProduitsStockFaible();
$totalClients     = countClients();
$totalProformas    = countDocuments('proforma');
$totalFactures      = countDocuments('facture');
$facturesImpayees   = countDocuments('facture', 'validee');
$caDuMois            = chiffreAffairesDuMois();
$documentsRecents    = getDocumentsRecents(6);
$produitsAlerte      = getAllProduits('', 0, true);

include '../partials/header.php';
include '../partials/flash.php';
?>

<div class="page-header">
    <h1>Tableau de bord</h1>
    <div class="quick-actions">
        <a href="../documents/create.php?type=proforma" class="btn btn-outline">+ Proforma</a>
        <a href="../documents/create.php?type=facture" class="btn btn-primary">+ Facture</a>
    </div>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-value"><?php echo $totalProduits; ?></div>
        <div class="stat-label">Produits en catalogue</div>
    </div>
    <div class="stat-card <?php echo $stockFaible > 0 ? 'stat-alert' : ''; ?>">
        <div class="stat-value"><?php echo $stockFaible; ?></div>
        <div class="stat-label">Produits en alerte de stock</div>
    </div>
    <div class="stat-card">
        <div class="stat-value"><?php echo $totalClients; ?></div>
        <div class="stat-label">Clients enregistrés</div>
    </div>
    <div class="stat-card">
        <div class="stat-value"><?php echo $totalProformas; ?></div>
        <div class="stat-label">Proformas émises</div>
    </div>
    <div class="stat-card">
        <div class="stat-value"><?php echo $totalFactures; ?></div>
        <div class="stat-label">Factures émises</div>
    </div>
    <div class="stat-card <?php echo $facturesImpayees > 0 ? 'stat-alert' : ''; ?>">
        <div class="stat-value"><?php echo $facturesImpayees; ?></div>
        <div class="stat-label">Factures en attente de paiement</div>
    </div>
    <div class="stat-card stat-highlight">
        <div class="stat-value"><?php echo formatMontant($caDuMois); ?> <span class="unit"><?php echo ENTREPRISE_DEVISE; ?></span></div>
        <div class="stat-label">Chiffre d'affaires du mois (factures payées)</div>
    </div>
</div>

<div class="dashboard-columns">
    <div class="dashboard-block">
        <h2>Alertes de stock</h2>
        <?php if (empty($produitsAlerte)): ?>
            <p class="empty-state-inline">Aucune alerte : tous les stocks sont au-dessus du seuil.</p>
        <?php else: ?>
            <table class="data-table">
                <thead>
                    <tr><th>Référence</th><th>Désignation</th><th>Stock</th><th>Seuil</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($produitsAlerte as $p): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($p['reference']); ?></td>
                        <td><a href="../produits/show.php?id=<?php echo $p['id']; ?>"><?php echo htmlspecialchars($p['designation']); ?></a></td>
                        <td><span class="badge badge-danger"><?php echo $p['quantite_stock']; ?></span></td>
                        <td><?php echo $p['seuil_alerte']; ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>

    <div class="dashboard-block">
        <h2>Documents récents</h2>
        <?php if (empty($documentsRecents)): ?>
            <p class="empty-state-inline">Aucun document pour le moment.</p>
        <?php else: ?>
            <table class="data-table">
                <thead>
                    <tr><th>Type</th><th>Numéro</th><th>Client</th><th>Statut</th><th>Total</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($documentsRecents as $d): ?>
                    <tr>
                        <td><?php echo $d['type'] === 'facture' ? 'Facture' : 'Proforma'; ?></td>
                        <td><a href="../documents/show.php?id=<?php echo $d['id']; ?>"><?php echo htmlspecialchars($d['numero']); ?></a></td>
                        <td><?php echo htmlspecialchars($d['client_nom']); ?></td>
                        <td><span class="badge badge-statut-<?php echo $d['statut']; ?>"><?php echo libelleStatut($d['statut']); ?></span></td>
                        <td><?php echo formatMontant($d['total_ttc']); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</div>

<?php include '../partials/footer.php'; ?>
