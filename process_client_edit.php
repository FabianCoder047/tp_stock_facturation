<?php

session_start();
require_once __DIR__ . '/config/helpers.php';
require_once __DIR__ . '/controllers/ClientController.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('views/clients/list.php');
}

$id = isset($_POST['id']) && is_numeric($_POST['id']) ? (int) $_POST['id'] : 0;

if ($id <= 0) {
    setFlash('error', "ID de client invalide.");
    redirect('views/clients/list.php');
}

$client = getClientById($id);
if (!$client) {
    setFlash('error', "Client introuvable.");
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
    redirect("views/clients/edit.php?id=$id");
}

$ok = updateClient($id, $data);

if ($ok) {
    setFlash('success', "Client <strong>" . htmlspecialchars($data['nom']) . "</strong> mis à jour avec succès !");
    redirect("views/clients/show.php?id=$id");
} else {
    setFlash('error', "Erreur lors de la mise à jour.");
    redirect("views/clients/edit.php?id=$id");
}
