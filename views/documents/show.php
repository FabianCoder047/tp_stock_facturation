<?php

session_start();
require_once __DIR__ . '/../../config/helpers.php';
require_once __DIR__ . '/../../controllers/DocumentController.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    setFlash('error', "ID de document invalide.");
    redirect('list.php');
}

$id       = (int) $_GET['id'];
$document = getDocumentById($id);

if (!$document) {
    setFlash('error', "Document introuvable.");
    redirect('list.php');
}

$pageTitle = ucfirst($document['type']) . ' n°' . $document['numero'];
$lignes    = getLignesDocument($id);

include '../partials/header.php';
include '../partials/flash.php';
?>

<div class="page-header">
    <h1>
        <?php echo $document['type'] === 'facture' ? 'Facture' : 'Proforma'; ?>
        n° <?php echo htmlspecialchars($document['numero']); ?>
        <span class="badge badge-statut-<?php echo $document['statut']; ?>"><?php echo libelleStatut($document['statut']); ?></span>
    </h1>
    <a href="list.php?type=<?php echo $document['type']; ?>" class="btn btn-outline">Retour</a>
</div>

<div class="document-actions">
    <a href="../../export.php?type=document_pdf&id=<?php echo $id; ?>" target="_blank" class="btn btn-secondary">Imprimer / PDF</a>

    <?php if ($document['statut'] === 'brouillon'): ?>
        <a href="edit.php?id=<?php echo $id; ?>" class="btn btn-warning">Modifier</a>
        <a href="../../process_document_statut.php?id=<?php echo $id; ?>&action=valider"
           class="btn btn-primary" onclick="return confirm('Valider ce document ?<?php echo $document['type'] === 'facture' ? ' Le stock sera mis à jour définitivement.' : ''; ?>')">Valider</a>
        <a href="delete.php?id=<?php echo $id; ?>" class="btn btn-danger"
           onclick="return confirm('Supprimer ce document ?')">Supprimer</a>
    <?php endif; ?>

    <?php if ($document['type'] === 'facture' && $document['statut'] === 'validee'): ?>
        <a href="../../process_document_statut.php?id=<?php echo $id; ?>&action=payer"
           class="btn btn-success" onclick="return confirm('Marquer cette facture comme payée ?')">Marquer payée</a>
    <?php endif; ?>

    <?php if ($document['type'] === 'proforma' && $document['statut'] === 'validee'): ?>
        <a href="../../process_document_statut.php?id=<?php echo $id; ?>&action=convertir"
           class="btn btn-primary" onclick="return confirm('Convertir cette proforma en facture ?')">Convertir en facture</a>
    <?php endif; ?>

    <?php if (in_array($document['statut'], ['validee', 'payee'])): ?>
        <a href="../../process_document_statut.php?id=<?php echo $id; ?>&action=annuler"
           class="btn btn-danger" onclick="return confirm('Annuler ce document ?<?php echo $document['type'] === 'facture' ? ' Le stock sera réintégré.' : ''; ?>')">Annuler</a>
    <?php endif; ?>
</div>

<div class="detail-card">
    <div class="detail-grid">
        <div><span class="detail-label">Client</span><span class="detail-value"><a href="../clients/show.php?id=<?php echo $document['client_id']; ?>"><?php echo htmlspecialchars($document['client_nom']); ?></a></span></div>
        <div><span class="detail-label">Date</span><span class="detail-value"><?php echo date('d/m/Y', strtotime($document['date_document'])); ?></span></div>
        <?php if ($document['document_origine_id']): ?>
        <div><span class="detail-label">Généré depuis</span>
            <span class="detail-value"><a href="show.php?id=<?php echo $document['document_origine_id']; ?>">Voir la proforma d'origine</a></span>
        </div>
        <?php endif; ?>
        <?php if ($document['notes']): ?>
        <div><span class="detail-label">Notes</span><span class="detail-value"><?php echo nl2br(htmlspecialchars($document['notes'])); ?></span></div>
        <?php endif; ?>
    </div>
</div>

<table class="data-table">
    <thead>
        <tr><th>Désignation</th><th>Quantité</th><th>Prix unitaire</th><th>Total</th></tr>
    </thead>
    <tbody>
        <?php foreach ($lignes as $l): ?>
        <tr>
            <td><?php echo htmlspecialchars($l['designation']); ?></td>
            <td><?php echo $l['quantite']; ?></td>
            <td><?php echo formatMontant($l['prix_unitaire']); ?></td>
            <td><?php echo formatMontant($l['total_ligne']); ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
    <tfoot>
        <?php if ($document['remise'] > 0): ?>
        <tr><td colspan="3">Total HT</td><td><?php echo formatMontant($document['total_ht']); ?></td></tr>
        <tr><td colspan="3">Remise</td><td>- <?php echo formatMontant($document['remise']); ?></td></tr>
        <?php endif; ?>
        <tr class="totals-final-row"><td colspan="3">TOTAL</td><td><?php echo formatMontant($document['total_ttc']); ?> FCFA</td></tr>
    </tfoot>
</table>

<?php include '../partials/footer.php'; ?>
