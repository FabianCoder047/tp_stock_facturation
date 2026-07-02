<?php

session_start();
require_once __DIR__ . '/../../config/helpers.php';
require_once __DIR__ . '/../../controllers/DocumentController.php';

$type   = isset($_GET['type']) && in_array($_GET['type'], ['proforma', 'facture']) ? $_GET['type'] : '';
$search = isset($_GET['search']) ? clean($_GET['search']) : '';
$statut = isset($_GET['statut']) ? clean($_GET['statut']) : '';

$documents = getAllDocuments($type, $search, $statut);
$pageTitle = $type === 'facture' ? 'Factures' : ($type === 'proforma' ? 'Proformas' : 'Documents');

include '../partials/header.php';
include '../partials/flash.php';
?>

<div class="page-header">
    <h1><?php echo $pageTitle; ?> <span class="badge"><?php echo count($documents); ?></span></h1>
    <div>
        <a href="create.php?type=<?php echo $type === 'facture' ? 'facture' : 'proforma'; ?>" class="btn btn-primary">
            Nouveau <?php echo $type === 'facture' ? 'facture' : 'proforma'; ?>
        </a>
    </div>
</div>

<form method="GET" action="" class="search-form">
    <input type="hidden" name="type" value="<?php echo htmlspecialchars($type); ?>">
    <input type="text" name="search" placeholder="Rechercher par numéro ou client..."
           value="<?php echo htmlspecialchars($search); ?>" class="search-input">

    <select name="statut" class="search-select">
        <option value="">Tous statuts</option>
        <option value="brouillon" <?php echo $statut === 'brouillon' ? 'selected' : ''; ?>>Brouillon</option>
        <option value="validee" <?php echo $statut === 'validee' ? 'selected' : ''; ?>>Validée</option>
        <?php if ($type === 'facture'): ?>
        <option value="payee" <?php echo $statut === 'payee' ? 'selected' : ''; ?>>Payée</option>
        <?php endif; ?>
        <option value="annulee" <?php echo $statut === 'annulee' ? 'selected' : ''; ?>>Annulée</option>
    </select>

    <button type="submit" class="btn btn-secondary">Filtrer</button>
    <?php if ($search || $statut): ?>
        <a href="list.php?type=<?php echo htmlspecialchars($type); ?>" class="btn btn-outline">Réinitialiser</a>
    <?php endif; ?>
    <a href="../../export.php?type=documents_excel&doc_type=<?php echo htmlspecialchars($type); ?>" class="btn btn-outline">Export Excel</a>
</form>

<div class="tabs">
    <a href="list.php" class="tab <?php echo $type === '' ? 'active' : ''; ?>">Tous</a>
    <a href="list.php?type=proforma" class="tab <?php echo $type === 'proforma' ? 'active' : ''; ?>">Proformas</a>
    <a href="list.php?type=facture" class="tab <?php echo $type === 'facture' ? 'active' : ''; ?>">Factures</a>
</div>

<?php if (empty($documents)): ?>
    <div class="empty-state">
        <p>Aucun document trouvé.</p>
        <a href="create.php?type=<?php echo $type === 'facture' ? 'facture' : 'proforma'; ?>" class="btn btn-primary">Créer le premier document</a>
    </div>
<?php else: ?>
    <table class="data-table">
        <thead>
            <tr><th>Type</th><th>Numéro</th><th>Client</th><th>Date</th><th>Statut</th><th>Total</th><th>Actions</th></tr>
        </thead>
        <tbody>
            <?php foreach ($documents as $d): ?>
            <tr>
                <td><?php echo $d['type'] === 'facture' ? 'Facture' : 'Proforma'; ?></td>
                <td><?php echo htmlspecialchars($d['numero']); ?></td>
                <td><?php echo htmlspecialchars($d['client_nom']); ?></td>
                <td><?php echo date('d/m/Y', strtotime($d['date_document'])); ?></td>
                <td><span class="badge badge-statut-<?php echo $d['statut']; ?>"><?php echo libelleStatut($d['statut']); ?></span></td>
                <td><?php echo formatMontant($d['total_ttc']); ?></td>
                <td class="actions-cell">
                    <a href="show.php?id=<?php echo $d['id']; ?>" class="btn btn-sm btn-info">Voir</a>
                    <?php if ($d['statut'] === 'brouillon'): ?>
                        <a href="edit.php?id=<?php echo $d['id']; ?>" class="btn btn-sm btn-warning">Modifier</a>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

<?php include '../partials/footer.php'; ?>
