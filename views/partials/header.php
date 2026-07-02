<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle . ' — ' : ''; ?>Gestion Stock &amp; Facturation</title>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/style.css">
</head>
<body>

<nav class="navbar">
    <div class="nav-brand">🔧 <?php echo defined('ENTREPRISE_NOM') ? htmlspecialchars(ENTREPRISE_NOM) : 'Gestion Stock & Facturation'; ?></div>
    <ul class="nav-links">
        <li><a href="<?php echo BASE_URL; ?>/index.php">Tableau de bord</a></li>
        <li><a href="<?php echo BASE_URL; ?>/views/categories/list.php">Catégories</a></li>
        <li><a href="<?php echo BASE_URL; ?>/views/produits/list.php">Produits</a></li>
        <li><a href="<?php echo BASE_URL; ?>/views/stock/list.php">Stock</a></li>
        <li><a href="<?php echo BASE_URL; ?>/views/clients/list.php">Clients</a></li>
        <li><a href="<?php echo BASE_URL; ?>/views/documents/list.php?type=proforma">Proformas</a></li>
        <li><a href="<?php echo BASE_URL; ?>/views/documents/list.php?type=facture">Factures</a></li>
    </ul>
</nav>

<div class="container">
