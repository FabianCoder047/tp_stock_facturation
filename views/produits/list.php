<?php

session_start();
require_once __DIR__ . '/../../config/helpers.php';
require_once __DIR__ . '/../../controllers/ProduitController.php';
require_once __DIR__ . '/../../controllers/CategorieController.php';

$pageTitle   = 'Produits';
$search      = isset($_GET['search']) ? clean($_GET['search']) : '';
$categorieId = isset($_GET['categorie']) ? (int) $_GET['categorie'] : 0;
$stockFaible = isset($_GET['stock_faible']) && $_GET['stock_faible'] === '1';

$produits   = getAllProduits($search, $categorieId, $stockFaible);
$categories = getAllCategories();
$total      = countProduits();

include '../partials/header.php';
include '../partials/flash.php';
?>

<div class="page-header">
    <h1>Produits <span class="badge"><?php echo $total; ?></span></h1>
    <a href="create.php" class="btn btn-primary">Nouveau produit</a>
</div>

<form method="GET" action="" class="search-form">
    <input type="text" name="search" placeholder="Rechercher par référence ou désignation..."
           value="<?php echo htmlspecialchars($search); ?>" class="search-input">

    <select name="categorie" class="search-select">
        <option value="0">Toutes catégories</option>
        <?php foreach ($categories as $cat): ?>
            <option value="<?php echo $cat['id']; ?>" <?php echo $categorieId === (int) $cat['id'] ? 'selected' : ''; ?>>
                <?php echo htmlspecialchars($cat['nom']); ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label class="checkbox-inline">
        <input type="checkbox" name="stock_faible" value="1" <?php echo $stockFaible ? 'checked' : ''; ?>>
        Stock faible uniquement
    </label>

    <button type="submit" class="btn btn-secondary">Filtrer</button>
    <?php if ($search || $categorieId || $stockFaible): ?>
        <a href="list.php" class="btn btn-outline">Réinitialiser</a>
    <?php endif; ?>
    <a href="../../export.php?type=produits_excel" class="btn btn-outline">Export Excel</a>
</form>

<?php if (empty($produits)): ?>
    <div class="empty-state">
        <p>Aucun produit trouvé.</p>
        <a href="create.php" class="btn btn-primary">Ajouter le premier produit</a>
    </div>
<?php else: ?>
    <table class="data-table">
        <thead>
            <tr>
                <th>Référence</th>
                <th>Désignation</th>
                <th>Catégorie</th>
                <th>Prix vente</th>
                <th>Stock</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($produits as $p): ?>
            <tr>
                <td><?php echo htmlspecialchars($p['reference']); ?></td>
                <td><?php echo htmlspecialchars($p['designation']); ?></td>
                <td><?php echo htmlspecialchars($p['categorie_nom'] ?? '—'); ?></td>
                <td><?php echo formatMontant($p['prix_vente']); ?></td>
                <td>
                    <span class="badge <?php echo $p['quantite_stock'] <= $p['seuil_alerte'] ? 'badge-danger' : 'badge-success'; ?>">
                        <?php echo $p['quantite_stock']; ?> <?php echo htmlspecialchars($p['unite']); ?>
                    </span>
                </td>
                <td class="actions-cell">
                    <a href="show.php?id=<?php echo $p['id']; ?>" class="btn btn-sm btn-info">Voir</a>
                    <a href="edit.php?id=<?php echo $p['id']; ?>" class="btn btn-sm btn-warning">Modifier</a>
                    <a href="../stock/ajuster.php?produit_id=<?php echo $p['id']; ?>" class="btn btn-sm btn-secondary">Stock</a>
                    <a href="delete.php?id=<?php echo $p['id']; ?>" class="btn btn-sm btn-danger"
                       onclick="return confirm('Supprimer ce produit ?')">Supprimer</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

<?php include '../partials/footer.php'; ?>
