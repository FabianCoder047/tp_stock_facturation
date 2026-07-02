<?php

session_start();
require_once __DIR__ . '/../../config/helpers.php';
require_once __DIR__ . '/../../controllers/ClientController.php';
require_once __DIR__ . '/../../controllers/ProduitController.php';

$type = isset($_GET['type']) && $_GET['type'] === 'facture' ? 'facture' : 'proforma';
$clientPreselectionne = isset($_GET['client_id']) ? (int) $_GET['client_id'] : 0;

$pageTitle = 'Nouvelle ' . ($type === 'facture' ? 'facture' : 'proforma');
$clients   = getAllClients();
$produits  = getAllProduits();
$old       = $_SESSION['old'] ?? [];

include '../partials/header.php';
include '../partials/flash.php';
?>

<div class="page-header">
    <h1><?php echo $pageTitle; ?></h1>
    <a href="list.php?type=<?php echo $type; ?>" class="btn btn-outline">Retour</a>
</div>

<div class="form-card">
    <form action="../../process_document_create.php" method="POST" id="documentForm">
        <input type="hidden" name="type" value="<?php echo $type; ?>">

        <div class="form-row">
            <div class="form-group">
                <label for="client_id">Client <span class="required">*</span></label>
                <select id="client_id" name="client_id" required>
                    <option value="">— Sélectionner un client —</option>
                    <?php foreach ($clients as $c): ?>
                        <option value="<?php echo $c['id']; ?>" <?php echo $clientPreselectionne === (int) $c['id'] ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($c['nom']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <small class="form-hint"><a href="../clients/create.php">+ Ajouter un nouveau client</a></small>
            </div>
            <div class="form-group">
                <label for="date_document">Date <span class="required">*</span></label>
                <input type="date" id="date_document" name="date_document" required value="<?php echo date('Y-m-d'); ?>">
            </div>
        </div>

        <h3 class="section-title">Lignes du document</h3>

        <table class="lines-table" id="linesTable">
            <thead>
                <tr>
                    <th>Produit</th>
                    <th>Désignation</th>
                    <th>Quantité</th>
                    <th>Prix unitaire</th>
                    <th>Total ligne</th>
                    <th></th>
                </tr>
            </thead>
            <tbody id="linesBody">
                <!-- Les lignes sont ajoutées dynamiquement par JavaScript -->
            </tbody>
        </table>

        <button type="button" class="btn btn-outline" id="addLineBtn">+ Ajouter une ligne</button>

        <div class="totals-block">
            <div class="totals-row">
                <span>Total HT</span>
                <span id="totalHtDisplay">0</span>
            </div>
            <div class="totals-row">
                <label for="remise">Remise (FCFA)</label>
                <input type="number" id="remise" name="remise" min="0" step="1" value="<?php echo htmlspecialchars($old['remise'] ?? '0'); ?>">
            </div>
            <div class="totals-row totals-final">
                <span>TOTAL</span>
                <span id="totalTtcDisplay">0</span>
            </div>
        </div>

        <div class="form-group">
            <label for="notes">Notes (optionnel)</label>
            <textarea id="notes" name="notes" rows="2"><?php echo htmlspecialchars($old['notes'] ?? ''); ?></textarea>
        </div>

        <?php unset($_SESSION['old']); ?>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Enregistrer</button>
            <a href="list.php?type=<?php echo $type; ?>" class="btn btn-outline">Annuler</a>
        </div>
    </form>
</div>

<script>
    window.PRODUITS_DATA = <?php echo json_encode(array_map(function ($p) {
        return [
            'id'          => (int) $p['id'],
            'reference'   => $p['reference'],
            'designation' => $p['designation'],
            'prix_vente'  => (float) $p['prix_vente'],
        ];
    }, $produits)); ?>;
</script>

<?php include '../partials/footer.php'; ?>
