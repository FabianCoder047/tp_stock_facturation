<?php

session_start();
require_once __DIR__ . '/../../config/helpers.php';
require_once __DIR__ . '/../../controllers/ProduitController.php';

$pageTitle          = 'Mouvement de stock';
$produits            = getAllProduits();
$produitPreselectionne = isset($_GET['produit_id']) ? (int) $_GET['produit_id'] : 0;

include '../partials/header.php';
include '../partials/flash.php';
?>

<div class="page-header">
    <h1>Enregistrer un mouvement de stock</h1>
    <a href="list.php" class="btn btn-outline">Retour</a>
</div>

<div class="form-card">
    <form action="../../process_stock_ajustement.php" method="POST">

        <div class="form-group">
            <label for="produit_id">Produit <span class="required">*</span></label>
            <select id="produit_id" name="produit_id" required>
                <option value="">— Sélectionner un produit —</option>
                <?php foreach ($produits as $p): ?>
                    <option value="<?php echo $p['id']; ?>" <?php echo $produitPreselectionne === (int) $p['id'] ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($p['reference'] . ' — ' . $p['designation'] . ' (stock actuel : ' . $p['quantite_stock'] . ')'); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="type">Type de mouvement <span class="required">*</span></label>
                <select id="type" name="type" required>
                    <option value="entree">Entrée (réapprovisionnement)</option>
                    <option value="sortie">Sortie (perte, casse, retour...)</option>
                </select>
            </div>
            <div class="form-group">
                <label for="quantite">Quantité <span class="required">*</span></label>
                <input type="number" id="quantite" name="quantite" min="1" step="1" required>
            </div>
        </div>

        <div class="form-group">
            <label for="motif">Motif</label>
            <input type="text" id="motif" name="motif" placeholder="Ex: Réapprovisionnement fournisseur, casse, inventaire...">
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Enregistrer</button>
            <a href="list.php" class="btn btn-outline">Annuler</a>
        </div>
    </form>
</div>

<?php include '../partials/footer.php'; ?>
