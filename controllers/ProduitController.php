<?php

require_once __DIR__ . '/../config/database.php';

// Récupère tous les produits (avec recherche et filtre catégorie optionnels)

function getAllProduits($search = '', $categorieId = 0, $stockFaibleSeulement = false) {
    $conn = getConnection();

    $where = [];

    if ($search !== '') {
        $search = mysqli_real_escape_string($conn, $search);
        $where[] = "(p.reference LIKE '%$search%' OR p.designation LIKE '%$search%')";
    }

    if ($categorieId > 0) {
        $categorieId = (int) $categorieId;
        $where[] = "p.categorie_id = $categorieId";
    }

    if ($stockFaibleSeulement) {
        $where[] = "p.quantite_stock <= p.seuil_alerte";
    }

    $sql = "SELECT p.*, c.nom AS categorie_nom
            FROM produits p
            LEFT JOIN categories c ON c.id = p.categorie_id";

    if (!empty($where)) {
        $sql .= " WHERE " . implode(' AND ', $where);
    }

    $sql .= " ORDER BY p.designation ASC";

    $result   = mysqli_query($conn, $sql);
    $produits = [];

    while ($row = mysqli_fetch_assoc($result)) {
        $produits[] = $row;
    }

    mysqli_close($conn);
    return $produits;
}

// Récupérer un produit par son ID

function getProduitById($id) {
    $conn = getConnection();
    $id   = (int) $id;

    $sql = "SELECT p.*, c.nom AS categorie_nom
            FROM produits p
            LEFT JOIN categories c ON c.id = p.categorie_id
            WHERE p.id = $id";

    $result  = mysqli_query($conn, $sql);
    $produit = mysqli_fetch_assoc($result);

    mysqli_close($conn);
    return $produit;
}

// Vérifie si une référence existe déjà (pour la validation d'unicité)

function referenceExiste($reference, $excludeId = 0) {
    $conn = getConnection();
    $reference = mysqli_real_escape_string($conn, $reference);
    $excludeId = (int) $excludeId;

    $sql = "SELECT id FROM produits WHERE reference = '$reference' AND id != $excludeId";
    $result = mysqli_query($conn, $sql);
    $exists = mysqli_num_rows($result) > 0;

    mysqli_close($conn);
    return $exists;
}

// Insérer un nouveau produit

function insertProduit($data) {
    $conn = getConnection();

    $reference      = mysqli_real_escape_string($conn, $data['reference']);
    $designation    = mysqli_real_escape_string($conn, $data['designation']);
    $categorieId    = $data['categorie_id'] ? (int) $data['categorie_id'] : 'NULL';
    $unite          = mysqli_real_escape_string($conn, $data['unite']);
    $prixAchat      = (float) $data['prix_achat'];
    $prixVente      = (float) $data['prix_vente'];
    $quantiteStock  = (int) $data['quantite_stock'];
    $seuilAlerte    = (int) $data['seuil_alerte'];

    $sql = "INSERT INTO produits (reference, designation, categorie_id, unite, prix_achat, prix_vente, quantite_stock, seuil_alerte)
            VALUES ('$reference', '$designation', $categorieId, '$unite', $prixAchat, $prixVente, $quantiteStock, $seuilAlerte)";

    $ok = mysqli_query($conn, $sql);
    $newId = mysqli_insert_id($conn);

    mysqli_close($conn);

    // Si un stock initial est fourni, on l'enregistre comme mouvement d'entrée
    if ($ok && $quantiteStock > 0) {
        enregistrerMouvementStock($newId, 'entree', $quantiteStock, 'Stock initial');
    }

    return $ok;
}

// Mettre à jour un produit existant (hors quantité en stock, gérée par les mouvements)

function updateProduit($id, $data) {
    $conn = getConnection();
    $id   = (int) $id;

    $reference   = mysqli_real_escape_string($conn, $data['reference']);
    $designation = mysqli_real_escape_string($conn, $data['designation']);
    $categorieId = $data['categorie_id'] ? (int) $data['categorie_id'] : 'NULL';
    $unite       = mysqli_real_escape_string($conn, $data['unite']);
    $prixAchat   = (float) $data['prix_achat'];
    $prixVente   = (float) $data['prix_vente'];
    $seuilAlerte = (int) $data['seuil_alerte'];

    $sql = "UPDATE produits
            SET reference = '$reference',
                designation = '$designation',
                categorie_id = $categorieId,
                unite = '$unite',
                prix_achat = $prixAchat,
                prix_vente = $prixVente,
                seuil_alerte = $seuilAlerte
            WHERE id = $id";

    $ok = mysqli_query($conn, $sql);
    mysqli_close($conn);
    return $ok;
}

// Supprimer un produit

function deleteProduit($id) {
    $conn = getConnection();
    $id   = (int) $id;

    $sql = "DELETE FROM produits WHERE id = $id";
    $ok  = mysqli_query($conn, $sql);

    mysqli_close($conn);
    return $ok;
}

// Compter le nombre total de produits

function countProduits() {
    $conn   = getConnection();
    $result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM produits");
    $row    = mysqli_fetch_assoc($result);
    mysqli_close($conn);
    return $row['total'];
}

// Compter les produits en alerte de stock (quantité <= seuil)

function countProduitsStockFaible() {
    $conn   = getConnection();
    $result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM produits WHERE quantite_stock <= seuil_alerte");
    $row    = mysqli_fetch_assoc($result);
    mysqli_close($conn);
    return $row['total'];
}

// Ajuste le stock d'un produit d'une certaine quantité (positive = ajout, négative = retrait)
// et journalise le mouvement correspondant

function ajusterStock($produitId, $quantiteDelta) {
    $conn       = getConnection();
    $produitId  = (int) $produitId;
    $quantiteDelta = (int) $quantiteDelta;

    $sql = "UPDATE produits SET quantite_stock = quantite_stock + ($quantiteDelta) WHERE id = $produitId";
    $ok  = mysqli_query($conn, $sql);

    mysqli_close($conn);
    return $ok;
}

// Enregistre un mouvement de stock (entrée ou sortie) dans l'historique et met à jour le stock

function enregistrerMouvementStock($produitId, $type, $quantite, $motif = '', $documentId = null) {
    $conn       = getConnection();
    $produitId  = (int) $produitId;
    $quantite   = abs((int) $quantite);
    $type       = ($type === 'sortie') ? 'sortie' : 'entree';
    $motif      = mysqli_real_escape_string($conn, $motif);
    $documentIdVal = $documentId ? (int) $documentId : 'NULL';

    $sql = "INSERT INTO mouvements_stock (produit_id, type, quantite, motif, document_id)
            VALUES ($produitId, '$type', $quantite, '$motif', $documentIdVal)";
    $ok = mysqli_query($conn, $sql);

    mysqli_close($conn);

    if ($ok) {
        $delta = ($type === 'sortie') ? -$quantite : $quantite;
        ajusterStock($produitId, $delta);
    }

    return $ok;
}

// Historique des mouvements de stock d'un produit (ou de tous les produits si aucun ID fourni)

function getMouvementsStock($produitId = 0) {
    $conn = getConnection();

    $sql = "SELECT m.*, p.reference, p.designation
            FROM mouvements_stock m
            JOIN produits p ON p.id = m.produit_id";

    if ($produitId > 0) {
        $produitId = (int) $produitId;
        $sql .= " WHERE m.produit_id = $produitId";
    }

    $sql .= " ORDER BY m.created_at DESC, m.id DESC";

    $result = mysqli_query($conn, $sql);
    $mouvements = [];

    while ($row = mysqli_fetch_assoc($result)) {
        $mouvements[] = $row;
    }

    mysqli_close($conn);
    return $mouvements;
}
