<?php

session_start();
require_once __DIR__ . '/config/helpers.php';
require_once __DIR__ . '/controllers/CategorieController.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('views/categories/list.php');
}

$id   = (int) ($_POST['id'] ?? 0);
$nom  = clean($_POST['nom'] ?? '');

if ($id <= 0 || empty($nom)) {
    setFlash('error', "Données invalides.");
    redirect('views/categories/list.php');
}

$cat = getCategorieById($id);
if (!$cat) {
    setFlash('error', "Catégorie introuvable.");
    redirect('views/categories/list.php');
}

$ok = updateCategorie($id, $nom);

if ($ok) {
    setFlash('success', "Catégorie <strong>" . htmlspecialchars($nom) . "</strong> modifiée avec succès !");
} else {
    setFlash('error', "Erreur lors de la modification. Cette catégorie existe peut-être déjà.");
}

redirect('views/categories/list.php');