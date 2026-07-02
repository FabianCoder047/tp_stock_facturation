<?php

session_start();
require_once __DIR__ . '/../../config/helpers.php';
require_once __DIR__ . '/../../controllers/ClientController.php';
require_once __DIR__ . '/../../controllers/ProduitController.php';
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

if ($document['statut'] !== 'brouillon') {
    setFlash('error', "Seul un document en brouillon peut être modifié.");
    redirect('show.php?id=' . $id);
}

$pageTitle = 'Modifier ' . ucfirst($document['type']) . ' n°' . $document['numero'];
$clients   = getAllClients();
$produits  = getAllProduits();
$lignes    = getLignesDocument($id);

include '../partials/header.php';
include '../partials/flash.php';
?>

<div class="page-header">
    <h1><?php echo $pageTitle; ?></h1>
    <a href="show.php?id=<?php echo $id; ?>" class="btn btn-outline">Retour</a>
</div>

<div class="form-card">
    <form action="../../process_document_edit.php" method="POST" id="documentForm">
        <input type="hidden" name="id" value="<?php echo $id; ?>">
        <input type="hidden" name="type" value="<?php echo $document['type']; ?>">

        <div class="form-row">
            <div class="form-group">
                <label for="client_id">Client <span class="required">*</span></label>
                <select id="client_id" name="client_id" required>
                    <?php foreach ($clients as $c): ?>
                        <option value="<?php echo $c['id']; ?>" <?php echo (int) $document['client_id'] === (int) $c['id'] ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($c['nom']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label for="date_document">Date <span class="required">*</span></label>
                <input type="date" id="date_document" name="date_document" required value="<?php echo $document['date_document']; ?>">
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
            <tbody id="linesBody"></tbody>
        </table>

        <button type="button" class="btn btn-outline" id="addLineBtn">+ Ajouter une ligne</button>

        <div class="totals-block">
            <div class="totals-row">
                <span>Total HT</span>
                <span id="totalHtDisplay">0</span>
            </div>
            <div class="totals-row">
                <label for="remise">Remise (FCFA)</label>
                <input type="number" id="remise" name="remise" min="0" step="1" value="<?php echo (float) $document['remise']; ?>">
            </div>
            <div class="totals-row totals-final">
                <span>TOTAL</span>
                <span id="totalTtcDisplay">0</span>
            </div>
        </div>

        <div class="form-group">
            <label for="notes">Notes (optionnel)</label>
            <textarea id="notes" name="notes" rows="2"><?php echo htmlspecialchars($document['notes']); ?></textarea>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Enregistrer les modifications</button>
            <a href="show.php?id=<?php echo $id; ?>" class="btn btn-outline">Annuler</a>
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

    window.LIGNES_INITIALES = <?php echo json_encode(array_map(function ($l) {
        return [
            'produit_id'    => $l['produit_id'] ? (int) $l['produit_id'] : null,
            'designation'   => $l['designation'],
            'quantite'      => (int) $l['quantite'],
            'prix_unitaire' => (float) $l['prix_unitaire'],
        ];
    }, $lignes)); ?>;
</script>

<?php include '../partials/footer.php'; ?>
