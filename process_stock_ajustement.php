<?php

session_start();
require_once __DIR__ . '/config/helpers.php';
require_once __DIR__ . '/controllers/ProduitController.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('views/stock/list.php');
}

$produitId = isset($_POST['produit_id']) && is_numeric($_POST['produit_id']) ? (int) $_POST['produit_id'] : 0;
$type      = ($_POST['type'] ?? '') === 'sortie' ? 'sortie' : 'entree';
$quantite  = isset($_POST['quantite']) ? (int) $_POST['quantite'] : 0;
$motif     = clean($_POST['motif'] ?? '');

$errors = [];

$produit = $produitId > 0 ? getProduitById($produitId) : null;

if (!$produit) {
    $errors[] = "Veuillez sélectionner un produit valide.";
}
if ($quantite <= 0) {
    $errors[] = "La quantité doit être un nombre positif.";
}
if ($produit && $type === 'sortie' && $quantite > $produit['quantite_stock']) {
    $errors[] = "La quantité en sortie ne peut pas dépasser le stock actuel (" . $produit['quantite_stock'] . ").";
}

if (!empty($errors)) {
    setFlash('error', implode('<br>', $errors));
    redirect('views/stock/ajuster.php' . ($produitId ? '?produit_id=' . $produitId : ''));
}

$motifFinal = $motif !== '' ? $motif : ($type === 'entree' ? 'Réapprovisionnement manuel' : 'Sortie manuelle');

$ok = enregistrerMouvementStock($produitId, $type, $quantite, $motifFinal);

if ($ok) {
    setFlash('success', "Mouvement de stock enregistré avec succès pour <strong>" . htmlspecialchars($produit['designation']) . "</strong>.");
    redirect('views/produits/show.php?id=' . $produitId);
} else {
    setFlash('error', "Erreur lors de l'enregistrement du mouvement.");
    redirect('views/stock/ajuster.php?produit_id=' . $produitId);
}
