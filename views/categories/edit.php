<?php

session_start();
require_once __DIR__ . '/../../config/helpers.php';
require_once __DIR__ . '/../../controllers/CategorieController.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    setFlash('error', "ID de catégorie invalide.");
    redirect('list.php');
}

$id  = (int) $_GET['id'];
$cat = getCategorieById($id);

if (!$cat) {
    setFlash('error', "Catégorie introuvable.");
    redirect('list.php');
}

$pageTitle = 'Modifier ' . $cat['nom'];

include '../partials/header.php';
include '../partials/flash.php';
?>

<div class="page-header">
    <h1>Modifier la catégorie</h1>
    <a href="list.php" class="btn btn-outline">Retour</a>
</div>

<div class="form-card">
    <form action="../../process_categorie_edit.php" method="POST">
        <input type="hidden" name="id" value="<?php echo $cat['id']; ?>">

        <div class="form-group">
            <label for="nom">Nom de la catégorie <span class="required">*</span></label>
            <input type="text" id="nom" name="nom" required
                   value="<?php echo htmlspecialchars($cat['nom']); ?>">
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Enregistrer</button>
            <a href="list.php" class="btn btn-outline">Annuler</a>
        </div>
    </form>
</div>

<?php include '../partials/footer.php'; ?>