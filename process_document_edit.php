<?php

session_start();
require_once __DIR__ . '/config/helpers.php';
require_once __DIR__ . '/controllers/DocumentController.php';
require_once __DIR__ . '/controllers/ClientController.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('views/documents/list.php');
}

$id = isset($_POST['id']) && is_numeric($_POST['id']) ? (int) $_POST['id'] : 0;

if ($id <= 0) {
    setFlash('error', "ID de document invalide.");
    redirect('views/documents/list.php');
}

$document = getDocumentById($id);
if (!$document) {
    setFlash('error', "Document introuvable.");
    redirect('views/documents/list.php');
}

if ($document['statut'] !== 'brouillon') {
    setFlash('error', "Seul un document en brouillon peut être modifié.");
    redirect('views/documents/show.php?id=' . $id);
}

$data = [
    'client_id'     => clean($_POST['client_id']     ?? ''),
    'date_document' => clean($_POST['date_document'] ?? ''),
    'remise'        => clean($_POST['remise']        ?? '0'),
    'notes'         => clean($_POST['notes']         ?? ''),
];

$errors = [];

if (empty($data['client_id']) || !getClientById((int) $data['client_id'])) {
    $errors[] = "Veuillez sélectionner un client valide.";
}
if (empty($data['date_document'])) {
    $errors[] = "La date est obligatoire.";
}

$lignes = [];
$produitIds     = $_POST['produit_id']    ?? [];
$designations   = $_POST['designation']   ?? [];
$quantites      = $_POST['quantite']      ?? [];
$prixUnitaires  = $_POST['prix_unitaire'] ?? [];

for ($i = 0; $i < count($designations); $i++) {
    $designation  = clean($designations[$i]);
    $quantite     = (int) ($quantites[$i] ?? 0);
    $prixUnitaire = (float) ($prixUnitaires[$i] ?? 0);

    if ($designation === '' || $quantite <= 0) {
        continue;
    }

    $lignes[] = [
        'produit_id'    => !empty($produitIds[$i]) ? (int) $produitIds[$i] : null,
        'designation'   => $designation,
        'quantite'      => $quantite,
        'prix_unitaire' => $prixUnitaire,
    ];
}

if (empty($lignes)) {
    $errors[] = "Veuillez ajouter au moins une ligne valide (désignation et quantité).";
}

if (!empty($errors)) {
    setFlash('error', implode('<br>', $errors));
    redirect('views/documents/edit.php?id=' . $id);
}

$ok = modifierDocument($id, $data, $lignes);

if ($ok) {
    setFlash('success', "Document mis à jour avec succès !");
    redirect('views/documents/show.php?id=' . $id);
} else {
    setFlash('error', "Erreur lors de la mise à jour.");
    redirect('views/documents/edit.php?id=' . $id);
}
