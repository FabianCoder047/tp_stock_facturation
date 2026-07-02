<?php

session_start();
require_once __DIR__ . '/../../config/helpers.php';
require_once __DIR__ . '/../../controllers/ProduitController.php';
require_once __DIR__ . '/../../controllers/CategorieController.php';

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

$pageTitle  = 'Modifier ' . $produit['designation'];
$categories = getAllCategories();

include '../partials/header.php';
include '../partials/flash.php';
?>

<div class="page-header">
    <h1>Modifier le produit</h1>
    <a href="show.php?id=<?php echo $id; ?>" class="btn btn-outline">Retour</a>
</div>

<div class="form-card">
    <form action="../../process_produit_edit.php" method="POST">
        <input type="hidden" name="id" value="<?php echo $produit['id']; ?>">

        <div class="form-row">
            <div class="form-group">
                <label for="reference">Référence <span class="required">*</span></label>
                <input type="text" id="reference" name="reference" required
                       value="<?php echo htmlspecialchars($produit['reference']); ?>">
            </div>

            <div class="form-group">
                <label for="categorie_id">Catégorie</label>
                <select id="categorie_id" name="categorie_id">
                    <option value="">— Aucune —</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?php echo $cat['id']; ?>"
                            <?php echo ((int) $produit['categorie_id'] === (int) $cat['id']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($cat['nom']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div class="form-group">
            <label for="designation">Désignation <span class="required">*</span></label>
            <input type="text" id="designation" name="designation" required
                   value="<?php echo htmlspecialchars($produit['designation']); ?>">
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="unite">Unité</label>
                <input type="text" id="unite" name="unite" value="<?php echo htmlspecialchars($produit['unite']); ?>">
            </div>
            <div class="form-group">
                <label for="prix_achat">Prix d'achat (FCFA)</label>
                <input type="number" id="prix_achat" name="prix_achat" min="0" step="1"
                       value="<?php echo htmlspecialchars($produit['prix_achat']); ?>">
            </div>
            <div class="form-group">
                <label for="prix_vente">Prix de vente (FCFA) <span class="required">*</span></label>
                <input type="number" id="prix_vente" name="prix_vente" min="0" step="1" required
                       value="<?php echo htmlspecialchars($produit['prix_vente']); ?>">
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label>Stock actuel</label>
                <input type="text" value="<?php echo $produit['quantite_stock'] . ' ' . htmlspecialchars($produit['unite']); ?>" disabled>
                <small class="form-hint">Pour ajuster le stock, utilisez <a href="../stock/ajuster.php?produit_id=<?php echo $produit['id']; ?>">Mouvement de stock</a>.</small>
            </div>
            <div class="form-group">
                <label for="seuil_alerte">Seuil d'alerte</label>
                <input type="number" id="seuil_alerte" name="seuil_alerte" min="0" step="1"
                       value="<?php echo htmlspecialchars($produit['seuil_alerte']); ?>">
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Enregistrer les modifications</button>
            <a href="show.php?id=<?php echo $id; ?>" class="btn btn-outline">Annuler</a>
        </div>
    </form>
</div>

<?php include '../partials/footer.php'; ?>
