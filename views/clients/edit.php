<?php

session_start();
require_once __DIR__ . '/../../config/helpers.php';
require_once __DIR__ . '/../../controllers/ClientController.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    setFlash('error', "ID de client invalide.");
    redirect('list.php');
}

$id     = (int) $_GET['id'];
$client = getClientById($id);

if (!$client) {
    setFlash('error', "Client introuvable.");
    redirect('list.php');
}

$pageTitle = 'Modifier ' . $client['nom'];

include '../partials/header.php';
include '../partials/flash.php';
?>

<div class="page-header">
    <h1>Modifier le client</h1>
    <a href="show.php?id=<?php echo $id; ?>" class="btn btn-outline">Retour</a>
</div>

<div class="form-card">
    <form action="../../process_client_edit.php" method="POST">
        <input type="hidden" name="id" value="<?php echo $client['id']; ?>">

        <div class="form-group">
            <label for="nom">Nom / Raison sociale <span class="required">*</span></label>
            <input type="text" id="nom" name="nom" required value="<?php echo htmlspecialchars($client['nom']); ?>">
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="telephone">Téléphone</label>
                <input type="tel" id="telephone" name="telephone" value="<?php echo htmlspecialchars($client['telephone']); ?>">
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($client['email']); ?>">
            </div>
        </div>

        <div class="form-group">
            <label for="adresse">Adresse</label>
            <textarea id="adresse" name="adresse" rows="2"><?php echo htmlspecialchars($client['adresse']); ?></textarea>
        </div>

        <div class="form-group">
            <label for="nif">NIF / Identifiant fiscal</label>
            <input type="text" id="nif" name="nif" value="<?php echo htmlspecialchars($client['nif']); ?>">
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Enregistrer les modifications</button>
            <a href="show.php?id=<?php echo $id; ?>" class="btn btn-outline">Annuler</a>
        </div>
    </form>
</div>

<?php include '../partials/footer.php'; ?>
