<?php

session_start();
require_once __DIR__ . '/../../config/helpers.php';
require_once __DIR__ . '/../../controllers/ClientController.php';

$pageTitle = 'Clients';
$search    = isset($_GET['search']) ? clean($_GET['search']) : '';
$clients   = getAllClients($search);
$total     = countClients();

include '../partials/header.php';
include '../partials/flash.php';
?>

<div class="page-header">
    <h1>Clients <span class="badge"><?php echo $total; ?></span></h1>
    <a href="create.php" class="btn btn-primary">Nouveau client</a>
</div>

<form method="GET" action="" class="search-form">
    <input type="text" name="search" placeholder="Rechercher par nom, téléphone ou email..."
           value="<?php echo htmlspecialchars($search); ?>" class="search-input">
    <button type="submit" class="btn btn-secondary">Rechercher</button>
    <?php if ($search): ?>
        <a href="list.php" class="btn btn-outline">Réinitialiser</a>
    <?php endif; ?>
</form>

<?php if (empty($clients)): ?>
    <div class="empty-state">
        <p>Aucun client trouvé.</p>
        <a href="create.php" class="btn btn-primary">Ajouter le premier client</a>
    </div>
<?php else: ?>
    <table class="data-table">
        <thead>
            <tr><th>Nom</th><th>Téléphone</th><th>Email</th><th>Actions</th></tr>
        </thead>
        <tbody>
            <?php foreach ($clients as $c): ?>
            <tr>
                <td><?php echo htmlspecialchars($c['nom']); ?></td>
                <td><?php echo htmlspecialchars($c['telephone'] ?: '—'); ?></td>
                <td><?php echo htmlspecialchars($c['email'] ?: '—'); ?></td>
                <td class="actions-cell">
                    <a href="show.php?id=<?php echo $c['id']; ?>" class="btn btn-sm btn-info">Voir</a>
                    <a href="edit.php?id=<?php echo $c['id']; ?>" class="btn btn-sm btn-warning">Modifier</a>
                    <a href="delete.php?id=<?php echo $c['id']; ?>" class="btn btn-sm btn-danger"
                       onclick="return confirm('Supprimer ce client ?')">Supprimer</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

<?php include '../partials/footer.php'; ?>
