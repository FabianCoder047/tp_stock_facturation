<?php

session_start();
require_once __DIR__ . '/../../config/helpers.php';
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
    setFlash('error', "Seul un document en brouillon peut être supprimé. Utilisez plutôt l'annulation.");
    redirect('show.php?id=' . $id);
}

$ok = supprimerDocument($id);

if ($ok) {
    setFlash('success', ucfirst($document['type']) . " n°<strong>" . htmlspecialchars($document['numero']) . "</strong> supprimé(e) avec succès.");
} else {
    setFlash('error', "Erreur lors de la suppression.");
}

redirect('list.php?type=' . $document['type']);
