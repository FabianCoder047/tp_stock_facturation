<?php

session_start();
require_once __DIR__ . '/../../config/helpers.php';
require_once __DIR__ . '/../../controllers/CategorieController.php';

$pageTitle  = 'Nouveau produit';
$categories = getAllCategories();
$old        = $_SESSION['old'] ?? [];

include '../partials/header.php';
include '../partials/flash.php';
?>

<div class="page-header">
    <h1>Ajouter un produit</h1>
    <a href="list.php" class="btn btn-outline">Retour</a>
</div>

<div class="form-card">
    <form action="../../process_produit_create.php" method="POST">

        <div class="form-row">
            <div class="form-group">
                <label for="reference">Référence <span class="required">*</span></label>
                <input type="text" id="reference" name="reference" required
                       placeholder="Ex: CR0067"
                       value="<?php echo htmlspecialchars($old['reference'] ?? ''); ?>">
            </div>

            <div class="form-group">
                <label for="categorie_id">Catégorie</label>
                <select id="categorie_id" name="categorie_id">
                    <option value="">— Aucune —</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?php echo $cat['id']; ?>"
                            <?php echo (isset($old['categorie_id']) && $old['categorie_id'] == $cat['id']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($cat['nom']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div class="form-group">
            <label for="designation">Désignation <span class="required">*</span></label>
            <input type="text" id="designation" name="designation" required
                   placeholder="Ex: Disque de frein avant"
                   value="<?php echo htmlspecialchars($old['designation'] ?? ''); ?>">
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="unite">Unité</label>
                <input type="text" id="unite" name="unite" placeholder="unité, jeu, lot..."
                       value="<?php echo htmlspecialchars($old['unite'] ?? 'unité'); ?>">
            </div>
            <div class="form-group">
                <label for="prix_achat">Prix d'achat (FCFA)</label>
                <input type="number" id="prix_achat" name="prix_achat" min="0" step="1"
                       value="<?php echo htmlspecialchars($old['prix_achat'] ?? '0'); ?>">
            </div>
            <div class="form-group">
                <label for="prix_vente">Prix de vente (FCFA) <span class="required">*</span></label>
                <input type="number" id="prix_vente" name="prix_vente" min="0" step="1" required
                       value="<?php echo htmlspecialchars($old['prix_vente'] ?? ''); ?>">
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="quantite_stock">Stock initial</label>
                <input type="number" id="quantite_stock" name="quantite_stock" min="0" step="1"
                       value="<?php echo htmlspecialchars($old['quantite_stock'] ?? '0'); ?>">
            </div>
            <div class="form-group">
                <label for="seuil_alerte">Seuil d'alerte</label>
                <input type="number" id="seuil_alerte" name="seuil_alerte" min="0" step="1"
                       value="<?php echo htmlspecialchars($old['seuil_alerte'] ?? '5'); ?>">
            </div>
        </div>

        <?php unset($_SESSION['old']); ?>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Enregistrer</button>
            <a href="list.php" class="btn btn-outline">Annuler</a>
        </div>
    </form>
</div>

<?php include '../partials/footer.php'; ?>
