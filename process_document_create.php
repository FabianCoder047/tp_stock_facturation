<?php

session_start();
require_once __DIR__ . '/config/helpers.php';
require_once __DIR__ . '/controllers/DocumentController.php';
require_once __DIR__ . '/controllers/ClientController.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('views/documents/list.php');
}

$type = ($_POST['type'] ?? '') === 'facture' ? 'facture' : 'proforma';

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

// Reconstruction des lignes envoyées par le formulaire
$lignes = [];
$produitIds     = $_POST['produit_id']    ?? [];
$designations   = $_POST['designation']   ?? [];
$quantites      = $_POST['quantite']      ?? [];
$prixUnitaires  = $_POST['prix_unitaire'] ?? [];

for ($i = 0; $i < count($designations); $i++) {
    $designation = clean($designations[$i]);
    $quantite    = (int) ($quantites[$i] ?? 0);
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
    $_SESSION['old'] = $data;
    redirect('views/documents/create.php?type=' . $type);
}

$documentId = creerDocument($type, $data, $lignes);

if ($documentId) {
    setFlash('success', ucfirst($type) . " créée avec succès !");
    redirect('views/documents/show.php?id=' . $documentId);
} else {
    setFlash('error', "Erreur lors de la création du document.");
    $_SESSION['old'] = $data;
    redirect('views/documents/create.php?type=' . $type);
}
