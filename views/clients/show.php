<?php

session_start();
require_once __DIR__ . '/../../config/helpers.php';
require_once __DIR__ . '/../../controllers/ClientController.php';
require_once __DIR__ . '/../../controllers/DocumentController.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    setFlash('error', "ID de client invalide.");
    redirect('list.php');
}

$id     = (int) $_GET['id'];
$client = getClientById($id);

if (!$client) {
    setFlash('error', "Client introuvable.");
    redirect('list.php');
}

$pageTitle = $client['nom'];
$documents = array_filter(getAllDocuments(), function ($d) use ($id) {
    return (int) $d['client_id'] === $id;
});

include '../partials/header.php';
include '../partials/flash.php';
?>

<div class="page-header">
    <h1><?php echo htmlspecialchars($client['nom']); ?></h1>
    <div>
        <a href="edit.php?id=<?php echo $id; ?>" class="btn btn-warning">Modifier</a>
        <a href="list.php" class="btn btn-outline">Retour</a>
    </div>
</div>

<div class="detail-card">
    <div class="detail-grid">
        <div><span class="detail-label">Téléphone</span><span class="detail-value"><?php echo htmlspecialchars($client['telephone'] ?: '—'); ?></span></div>
        <div><span class="detail-label">Email</span><span class="detail-value"><?php echo htmlspecialchars($client['email'] ?: '—'); ?></span></div>
        <div><span class="detail-label">Adresse</span><span class="detail-value"><?php echo htmlspecialchars($client['adresse'] ?: '—'); ?></span></div>
        <div><span class="detail-label">NIF</span><span class="detail-value"><?php echo htmlspecialchars($client['nif'] ?: '—'); ?></span></div>
    </div>
</div>

<div class="page-header">
    <h2 class="section-title">Historique des documents</h2>
    <a href="../documents/create.php?client_id=<?php echo $id; ?>" class="btn btn-primary btn-sm">Nouveau document</a>
</div>

<?php if (empty($documents)): ?>
    <p class="empty-state-inline">Aucun document pour ce client.</p>
<?php else: ?>
    <table class="data-table">
        <thead><tr><th>Type</th><th>Numéro</th><th>Date</th><th>Statut</th><th>Total</th><th>Actions</th></tr></thead>
        <tbody>
            <?php foreach ($documents as $d): ?>
            <tr>
                <td><?php echo $d['type'] === 'facture' ? 'Facture' : 'Proforma'; ?></td>
                <td><?php echo htmlspecialchars($d['numero']); ?></td>
                <td><?php echo date('d/m/Y', strtotime($d['date_document'])); ?></td>
                <td><span class="badge badge-statut-<?php echo $d['statut']; ?>"><?php echo libelleStatut($d['statut']); ?></span></td>
                <td><?php echo formatMontant($d['total_ttc']); ?></td>
                <td><a href="../documents/show.php?id=<?php echo $d['id']; ?>" class="btn btn-sm btn-info">Voir</a></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

<?php include '../partials/footer.php'; ?>
