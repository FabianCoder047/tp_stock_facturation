<?php

session_start();
require_once __DIR__ . '/config/helpers.php';
require_once __DIR__ . '/controllers/CategorieController.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('views/categories/list.php');
}

$nom = clean($_POST['nom'] ?? '');

if (empty($nom)) {
    setFlash('error', "Le nom de la catégorie est obligatoire.");
    redirect('views/categories/list.php');
}

$ok = insertCategorie($nom);

if ($ok) {
    setFlash('success', "Catégorie <strong>" . htmlspecialchars($nom) . "</strong> ajoutée avec succès !");
} else {
    setFlash('error', "Erreur lors de l'ajout. Cette catégorie existe peut-être déjà.");
}

redirect('views/categories/list.php');
