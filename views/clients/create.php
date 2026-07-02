<?php

session_start();
require_once __DIR__ . '/../../config/helpers.php';

$pageTitle = 'Nouveau client';
$old       = $_SESSION['old'] ?? [];

include '../partials/header.php';
include '../partials/flash.php';
?>

<div class="page-header">
    <h1>Ajouter un client</h1>
    <a href="list.php" class="btn btn-outline">Retour</a>
</div>

<div class="form-card">
    <form action="../../process_client_create.php" method="POST">

        <div class="form-group">
            <label for="nom">Nom / Raison sociale <span class="required">*</span></label>
            <input type="text" id="nom" name="nom" required
                   placeholder="Ex: DXI"
                   value="<?php echo htmlspecialchars($old['nom'] ?? ''); ?>">
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="telephone">Téléphone</label>
                <input type="tel" id="telephone" name="telephone"
                       placeholder="Ex: +225 01 02 03 04 05"
                       value="<?php echo htmlspecialchars($old['telephone'] ?? ''); ?>">
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email"
                       value="<?php echo htmlspecialchars($old['email'] ?? ''); ?>">
            </div>
        </div>

        <div class="form-group">
            <label for="adresse">Adresse</label>
            <textarea id="adresse" name="adresse" rows="2"><?php echo htmlspecialchars($old['adresse'] ?? ''); ?></textarea>
        </div>

        <div class="form-group">
            <label for="nif">NIF / Identifiant fiscal</label>
            <input type="text" id="nif" name="nif" value="<?php echo htmlspecialchars($old['nif'] ?? ''); ?>">
        </div>

        <?php unset($_SESSION['old']); ?>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Enregistrer</button>
            <a href="list.php" class="btn btn-outline">Annuler</a>
        </div>
    </form>
</div>

<?php include '../partials/footer.php'; ?>
