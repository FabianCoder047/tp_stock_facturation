<?php

session_start();
require_once __DIR__ . '/../../config/helpers.php';
require_once __DIR__ . '/../../controllers/CategorieController.php';
require_once __DIR__ . '/../../controllers/ProduitController.php';

$pageTitle  = 'Catégories';
$categories = getAllCategories();

include '../partials/header.php';
include '../partials/flash.php';
?>

<div class="page-header">
    <h1>Catégories de pièces</h1>
</div>

<div class="form-card">
    <form action="../../process_categorie_create.php" method="POST" class="inline-form">
        <div class="form-group">
            <label for="nom">Nouvelle catégorie</label>
            <input type="text" id="nom" name="nom" required placeholder="Ex: Freinage">
        </div>
        <button type="submit" class="btn btn-primary">Ajouter</button>
    </form>
</div>

<?php if (empty($categories)): ?>
    <p class="empty-state-inline">Aucune catégorie enregistrée.</p>
<?php else: ?>
    <table class="data-table">
        <thead><tr><th>Nom</th><th>Nombre de produits</th><th>Actions</th></tr></thead>
        <tbody>
            <?php foreach ($categories as $cat):
                $nbProduits = count(getAllProduits('', $cat['id']));
            ?>
            <tr>
                <td><?php echo htmlspecialchars($cat['nom']); ?></td>
                <td><?php echo $nbProduits; ?></td>
                <td class="actions-cell">
                    <a href="edit.php?id=<?php echo $cat['id']; ?>" class="btn btn-sm btn-warning">Modifier</a>
                    <a href="delete.php?id=<?php echo $cat['id']; ?>" class="btn btn-sm btn-danger"
                       onclick="return confirm('Supprimer cette catégorie ?')">Supprimer</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

<?php include '../partials/footer.php'; ?>
