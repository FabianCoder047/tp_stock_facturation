<?php

session_start();
require_once __DIR__ . '/../../config/helpers.php';
require_once __DIR__ . '/../../controllers/ProduitController.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    setFlash('error', "ID de produit invalide.");
    redirect('list.php');
}

$id      = (int) $_GET['id'];
$produit = getProduitById($id);

if (!$produit) {
    setFlash('error', "Produit introuvable.");
    redirect('list.php');
}

$pageTitle  = $produit['designation'];
$mouvements = getMouvementsStock($id);

include '../partials/header.php';
include '../partials/flash.php';
?>

<div class="page-header">
    <h1><?php echo htmlspecialchars($produit['designation']); ?></h1>
    <div>
        <a href="edit.php?id=<?php echo $id; ?>" class="btn btn-warning">Modifier</a>
        <a href="list.php" class="btn btn-outline">Retour</a>
    </div>
</div>

<div class="detail-card">
    <div class="detail-grid">
        <div><span class="detail-label">Référence</span><span class="detail-value"><?php echo htmlspecialchars($produit['reference']); ?></span></div>
        <div><span class="detail-label">Catégorie</span><span class="detail-value"><?php echo htmlspecialchars($produit['categorie_nom'] ?? '—'); ?></span></div>
        <div><span class="detail-label">Unité</span><span class="detail-value"><?php echo htmlspecialchars($produit['unite']); ?></span></div>
        <div><span class="detail-label">Prix d'achat</span><span class="detail-value"><?php echo formatMontant($produit['prix_achat']); ?> FCFA</span></div>
        <div><span class="detail-label">Prix de vente</span><span class="detail-value"><?php echo formatMontant($produit['prix_vente']); ?> FCFA</span></div>
        <div>
            <span class="detail-label">Stock actuel</span>
            <span class="detail-value">
                <span class="badge <?php echo $produit['quantite_stock'] <= $produit['seuil_alerte'] ? 'badge-danger' : 'badge-success'; ?>">
                    <?php echo $produit['quantite_stock']; ?> <?php echo htmlspecialchars($produit['unite']); ?>
                </span>
                (seuil : <?php echo $produit['seuil_alerte']; ?>)
            </span>
        </div>
    </div>
    <div class="form-actions">
        <a href="../stock/ajuster.php?produit_id=<?php echo $id; ?>" class="btn btn-secondary">Enregistrer un mouvement de stock</a>
    </div>
</div>

<h2 class="section-title">Historique des mouvements</h2>
<?php if (empty($mouvements)): ?>
    <p class="empty-state-inline">Aucun mouvement enregistré pour ce produit.</p>
<?php else: ?>
    <table class="data-table">
        <thead>
            <tr><th>Date</th><th>Type</th><th>Quantité</th><th>Motif</th></tr>
        </thead>
        <tbody>
            <?php foreach ($mouvements as $m): ?>
            <tr>
                <td><?php echo date('d/m/Y H:i', strtotime($m['created_at'])); ?></td>
                <td>
                    <span class="badge <?php echo $m['type'] === 'entree' ? 'badge-success' : 'badge-danger'; ?>">
                        <?php echo $m['type'] === 'entree' ? 'Entrée' : 'Sortie'; ?>
                    </span>
                </td>
                <td><?php echo ($m['type'] === 'entree' ? '+' : '-') . $m['quantite']; ?></td>
                <td><?php echo htmlspecialchars($m['motif']); ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

<?php include '../partials/footer.php'; ?>
