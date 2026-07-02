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

if (countDocumentsClient($id) > 0) {
    setFlash('error', "Impossible de supprimer ce client : des documents (proforma/facture) lui sont associés.");
    redirect('list.php');
}

$ok = deleteClient($id);

if ($ok) {
    setFlash('success', "Client <strong>" . htmlspecialchars($client['nom']) . "</strong> supprimé avec succès.");
} else {
    setFlash('error', "Erreur lors de la suppression.");
}

redirect('list.php');
