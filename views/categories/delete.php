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

$ok = deleteCategorie($id);

if ($ok) {
    setFlash('success', "Catégorie <strong>" . htmlspecialchars($cat['nom']) . "</strong> supprimée avec succès.");
} else {
    setFlash('error', "Erreur lors de la suppression.");
}

redirect('list.php');
