<?php

session_start();
require_once __DIR__ . '/config/helpers.php';
require_once __DIR__ . '/controllers/ClientController.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('views/clients/list.php');
}

$data = [
    'nom'       => clean($_POST['nom']       ?? ''),
    'telephone' => clean($_POST['telephone'] ?? ''),
    'email'     => clean($_POST['email']     ?? ''),
    'adresse'   => clean($_POST['adresse']   ?? ''),
    'nif'       => clean($_POST['nif']       ?? ''),
];

$errors = [];

if (empty($data['nom'])) {
    $errors[] = "Le nom / la raison sociale est obligatoire.";
}
if (!empty($data['email']) && !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
    $errors[] = "L'adresse email n'est pas valide.";
}

if (!empty($errors)) {
    setFlash('error', implode('<br>', $errors));
    $_SESSION['old'] = $data;
    redirect('views/clients/create.php');
}

$ok = insertClient($data);

if ($ok) {
    setFlash('success', "Client <strong>" . htmlspecialchars($data['nom']) . "</strong> ajouté avec succès !");
    redirect('views/clients/list.php');
} else {
    setFlash('error', "Erreur lors de l'ajout du client.");
    $_SESSION['old'] = $data;
    redirect('views/clients/create.php');
}
