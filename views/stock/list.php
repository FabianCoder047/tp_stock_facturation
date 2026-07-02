<?php

session_start();
require_once __DIR__ . '/../../config/helpers.php';
require_once __DIR__ . '/../../controllers/ProduitController.php';

$pageTitle  = 'Mouvements de stock';
$mouvements = getMouvementsStock();

include '../partials/header.php';
include '../partials/flash.php';
?>

<div class="page-header">
    <h1>Mouvements de stock</h1>
    <a href="ajuster.php" class="btn btn-primary">Nouveau mouvement</a>
</div>

<?php if (empty($mouvements)): ?>
    <p class="empty-state-inline">Aucun mouvement enregistré.</p>
<?php else: ?>
    <table class="data-table">
        <thead>
            <tr><th>Date</th><th>Produit</th><th>Type</th><th>Quantité</th><th>Motif</th></tr>
        </thead>
        <tbody>
            <?php foreach ($mouvements as $m): ?>
            <tr>
                <td><?php echo date('d/m/Y H:i', strtotime($m['created_at'])); ?></td>
                <td><a href="../produits/show.php?id=<?php echo $m['produit_id']; ?>"><?php echo htmlspecialchars($m['reference'] . ' — ' . $m['designation']); ?></a></td>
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
