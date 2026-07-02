<?php

session_start();
require_once __DIR__ . '/config/helpers.php';
require_once __DIR__ . '/controllers/ProduitController.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('views/produits/list.php');
}

$data = [
    'reference'      => clean($_POST['reference']      ?? ''),
    'designation'    => clean($_POST['designation']    ?? ''),
    'categorie_id'   => clean($_POST['categorie_id']   ?? ''),
    'unite'          => clean($_POST['unite']          ?? 'unité'),
    'prix_achat'     => clean($_POST['prix_achat']     ?? '0'),
    'prix_vente'     => clean($_POST['prix_vente']     ?? '0'),
    'quantite_stock' => clean($_POST['quantite_stock'] ?? '0'),
    'seuil_alerte'   => clean($_POST['seuil_alerte']   ?? '5'),
];

$errors = [];

if (empty($data['reference'])) {
    $errors[] = "La référence est obligatoire.";
} elseif (referenceExiste($data['reference'])) {
    $errors[] = "Cette référence est déjà utilisée par un autre produit.";
}
if (empty($data['designation'])) {
    $errors[] = "La désignation est obligatoire.";
}
if ($data['prix_vente'] === '' || (float) $data['prix_vente'] < 0) {
    $errors[] = "Le prix de vente doit être un nombre positif.";
}

if (!empty($errors)) {
    setFlash('error', implode('<br>', $errors));
    $_SESSION['old'] = $data;
    redirect('views/produits/create.php');
}

$ok = insertProduit($data);

if ($ok) {
    setFlash('success', "Produit <strong>" . htmlspecialchars($data['designation']) . "</strong> ajouté avec succès !");
    redirect('views/produits/list.php');
} else {
    setFlash('error', "Erreur lors de l'ajout du produit.");
    $_SESSION['old'] = $data;
    redirect('views/produits/create.php');
}
