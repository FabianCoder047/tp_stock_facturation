<?php

session_start();
require_once __DIR__ . '/../../config/helpers.php';
require_once __DIR__ . '/../../controllers/ProduitController.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    setFlash('error', "ID de produit invalide.");
    redirect('list.php');
}

$id      = (int) $_GET['id'];
$produit = getProduitById($id);

if (!$produit) {
    setFlash('error', "Produit introuvable.");
    redirect('list.php');
}

$ok = deleteProduit($id);

if ($ok) {
    setFlash('success', "Produit <strong>" . htmlspecialchars($produit['designation']) . "</strong> supprimé avec succès.");
} else {
    setFlash('error', "Erreur lors de la suppression. Ce produit est peut-être référencé dans des documents existants.");
}

redirect('list.php');
