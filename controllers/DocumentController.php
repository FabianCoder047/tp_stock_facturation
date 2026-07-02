<?php

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/helpers.php';
require_once __DIR__ . '/ProduitController.php';

// Génère le numéro de document suivant au format NNNN/AA (ex: 0109/26)
// La numérotation est indépendante pour chaque type (proforma / facture)

function genererNumeroDocument($type) {
    $conn = getConnection();
    $type = mysqli_real_escape_string($conn, $type);
    $annee = date('y');

    $sql = "SELECT numero FROM documents
            WHERE type = '$type' AND numero LIKE '%/$annee'
            ORDER BY id DESC LIMIT 1";

    $result  = mysqli_query($conn, $sql);
    $dernier = mysqli_fetch_assoc($result);
    mysqli_close($conn);

    $prochain = 1;
    if ($dernier) {
        $parts    = explode('/', $dernier['numero']);
        $prochain = ((int) $parts[0]) + 1;
    }

    return str_pad($prochain, 4, '0', STR_PAD_LEFT) . '/' . $annee;
}

// Liste des documents avec filtres optionnels (type, recherche, statut)

function getAllDocuments($type = '', $search = '', $statut = '') {
    $conn = getConnection();

    $where = [];

    if ($type !== '') {
        $type = mysqli_real_escape_string($conn, $type);
        $where[] = "d.type = '$type'";
    }

    if ($statut !== '') {
        $statut = mysqli_real_escape_string($conn, $statut);
        $where[] = "d.statut = '$statut'";
    }

    if ($search !== '') {
        $search = mysqli_real_escape_string($conn, $search);
        $where[] = "(d.numero LIKE '%$search%' OR c.nom LIKE '%$search%')";
    }

    $sql = "SELECT d.*, c.nom AS client_nom
            FROM documents d
            JOIN clients c ON c.id = d.client_id";

    if (!empty($where)) {
        $sql .= " WHERE " . implode(' AND ', $where);
    }

    $sql .= " ORDER BY d.date_document DESC, d.id DESC";

    $result    = mysqli_query($conn, $sql);
    $documents = [];

    while ($row = mysqli_fetch_assoc($result)) {
        $documents[] = $row;
    }

    mysqli_close($conn);
    return $documents;
}

// Récupère un document (proforma ou facture) avec les informations du client

function getDocumentById($id) {
    $conn = getConnection();
    $id   = (int) $id;

    $sql = "SELECT d.*, c.nom AS client_nom, c.telephone AS client_telephone,
                   c.email AS client_email, c.adresse AS client_adresse, c.nif AS client_nif
            FROM documents d
            JOIN clients c ON c.id = d.client_id
            WHERE d.id = $id";

    $result   = mysqli_query($conn, $sql);
    $document = mysqli_fetch_assoc($result);

    mysqli_close($conn);
    return $document;
}

// Récupère les lignes d'un document

function getLignesDocument($documentId) {
    $conn = getConnection();
    $documentId = (int) $documentId;

    $sql = "SELECT * FROM document_lignes WHERE document_id = $documentId ORDER BY id ASC";
    $result = mysqli_query($conn, $sql);

    $lignes = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $lignes[] = $row;
    }

    mysqli_close($conn);
    return $lignes;
}

// Crée un nouveau document (proforma ou facture) avec ses lignes.
// $lignes est un tableau de ['produit_id', 'designation', 'quantite', 'prix_unitaire']

function creerDocument($type, $data, $lignes) {
    $conn = getConnection();

    $numero        = mysqli_real_escape_string($conn, genererNumeroDocument($type));
    $type          = mysqli_real_escape_string($conn, $type);
    $clientId      = (int) $data['client_id'];
    $dateDocument  = mysqli_real_escape_string($conn, $data['date_document']);
    $remise        = (float) $data['remise'];
    $notes         = mysqli_real_escape_string($conn, $data['notes']);

    $totalHt = 0;
    foreach ($lignes as $ligne) {
        $totalHt += ((float) $ligne['quantite']) * ((float) $ligne['prix_unitaire']);
    }
    $totalTtc = max(0, $totalHt - $remise);

    $sql = "INSERT INTO documents (type, numero, client_id, date_document, statut, remise, total_ht, total_ttc, notes)
            VALUES ('$type', '$numero', $clientId, '$dateDocument', 'brouillon', $remise, $totalHt, $totalTtc, '$notes')";

    $ok = mysqli_query($conn, $sql);

    if (!$ok) {
        mysqli_close($conn);
        return false;
    }

    $documentId = mysqli_insert_id($conn);

    foreach ($lignes as $ligne) {
        $produitId    = $ligne['produit_id'] ? (int) $ligne['produit_id'] : 'NULL';
        $designation  = mysqli_real_escape_string($conn, $ligne['designation']);
        $quantite     = (int) $ligne['quantite'];
        $prixUnitaire = (float) $ligne['prix_unitaire'];
        $totalLigne   = $quantite * $prixUnitaire;

        $sqlLigne = "INSERT INTO document_lignes (document_id, produit_id, designation, quantite, prix_unitaire, total_ligne)
                     VALUES ($documentId, $produitId, '$designation', $quantite, $prixUnitaire, $totalLigne)";
        mysqli_query($conn, $sqlLigne);
    }

    mysqli_close($conn);
    return $documentId;
}

// Met à jour un document (uniquement possible s'il est encore en brouillon) : remplace toutes ses lignes

function modifierDocument($id, $data, $lignes) {
    $conn = getConnection();
    $id   = (int) $id;

    $clientId     = (int) $data['client_id'];
    $dateDocument = mysqli_real_escape_string($conn, $data['date_document']);
    $remise       = (float) $data['remise'];
    $notes        = mysqli_real_escape_string($conn, $data['notes']);

    $totalHt = 0;
    foreach ($lignes as $ligne) {
        $totalHt += ((float) $ligne['quantite']) * ((float) $ligne['prix_unitaire']);
    }
    $totalTtc = max(0, $totalHt - $remise);

    $sql = "UPDATE documents
            SET client_id = $clientId, date_document = '$dateDocument',
                remise = $remise, total_ht = $totalHt, total_ttc = $totalTtc, notes = '$notes'
            WHERE id = $id";
    $ok = mysqli_query($conn, $sql);

    // On repart d'une liste de lignes propre
    mysqli_query($conn, "DELETE FROM document_lignes WHERE document_id = $id");

    foreach ($lignes as $ligne) {
        $produitId    = $ligne['produit_id'] ? (int) $ligne['produit_id'] : 'NULL';
        $designation  = mysqli_real_escape_string($conn, $ligne['designation']);
        $quantite     = (int) $ligne['quantite'];
        $prixUnitaire = (float) $ligne['prix_unitaire'];
        $totalLigne   = $quantite * $prixUnitaire;

        $sqlLigne = "INSERT INTO document_lignes (document_id, produit_id, designation, quantite, prix_unitaire, total_ligne)
                     VALUES ($id, $produitId, '$designation', $quantite, $prixUnitaire, $totalLigne)";
        mysqli_query($conn, $sqlLigne);
    }

    mysqli_close($conn);
    return $ok;
}

// Supprime un document (uniquement s'il est encore en brouillon)

function supprimerDocument($id) {
    $conn = getConnection();
    $id   = (int) $id;

    $sql = "DELETE FROM documents WHERE id = $id";
    $ok  = mysqli_query($conn, $sql);

    mysqli_close($conn);
    return $ok;
}

// Valide un document. Pour une facture, la validation entraîne la sortie
// définitive du stock pour chaque ligne (avec journalisation).

function validerDocument($id) {
    $document = getDocumentById($id);
    if (!$document || $document['statut'] !== 'brouillon') {
        return false;
    }

    if ($document['type'] === 'facture') {
        $lignes = getLignesDocument($id);
        foreach ($lignes as $ligne) {
            if ($ligne['produit_id']) {
                enregistrerMouvementStock(
                    $ligne['produit_id'],
                    'sortie',
                    $ligne['quantite'],
                    'Vente - Facture n°' . $document['numero'],
                    $id
                );
            }
        }
    }

    return changerStatutDocument($id, 'validee');
}

// Marque une facture validée comme payée

function marquerDocumentPayee($id) {
    $document = getDocumentById($id);
    if (!$document || $document['type'] !== 'facture' || $document['statut'] !== 'validee') {
        return false;
    }
    return changerStatutDocument($id, 'payee');
}

// Annule un document. Si une facture avait déjà été validée (stock sorti),
// le stock est réintégré automatiquement.

function annulerDocument($id) {
    $document = getDocumentById($id);
    if (!$document || $document['statut'] === 'annulee') {
        return false;
    }

    if ($document['type'] === 'facture' && in_array($document['statut'], ['validee', 'payee'])) {
        $lignes = getLignesDocument($id);
        foreach ($lignes as $ligne) {
            if ($ligne['produit_id']) {
                enregistrerMouvementStock(
                    $ligne['produit_id'],
                    'entree',
                    $ligne['quantite'],
                    'Annulation - Facture n°' . $document['numero'],
                    $id
                );
            }
        }
    }

    return changerStatutDocument($id, 'annulee');
}

function changerStatutDocument($id, $statut) {
    $conn   = getConnection();
    $id     = (int) $id;
    $statut = mysqli_real_escape_string($conn, $statut);

    $sql = "UPDATE documents SET statut = '$statut' WHERE id = $id";
    $ok  = mysqli_query($conn, $sql);

    mysqli_close($conn);
    return $ok;
}

// Transforme une proforma validée en facture (nouvelle numérotation, mêmes lignes)

function convertirProformaEnFacture($proformaId) {
    $proforma = getDocumentById($proformaId);
    if (!$proforma || $proforma['type'] !== 'proforma') {
        return false;
    }

    $lignes = getLignesDocument($proformaId);
    $lignesData = array_map(function ($l) {
        return [
            'produit_id'    => $l['produit_id'],
            'designation'   => $l['designation'],
            'quantite'      => $l['quantite'],
            'prix_unitaire' => $l['prix_unitaire'],
        ];
    }, $lignes);

    $data = [
        'client_id'     => $proforma['client_id'],
        'date_document' => date('Y-m-d'),
        'remise'        => $proforma['remise'],
        'notes'         => 'Générée depuis la proforma n°' . $proforma['numero'],
    ];

    $factureId = creerDocument('facture', $data, $lignesData);

    if ($factureId) {
        $conn = getConnection();
        $factureId = (int) $factureId;
        $proformaId = (int) $proformaId;
        mysqli_query($conn, "UPDATE documents SET document_origine_id = $proformaId WHERE id = $factureId");
        mysqli_close($conn);
    }

    return $factureId;
}

// Compte les documents par type / statut

function countDocuments($type = '', $statut = '') {
    $conn = getConnection();

    $where = [];
    if ($type !== '') {
        $type = mysqli_real_escape_string($conn, $type);
        $where[] = "type = '$type'";
    }
    if ($statut !== '') {
        $statut = mysqli_real_escape_string($conn, $statut);
        $where[] = "statut = '$statut'";
    }

    $sql = "SELECT COUNT(*) AS total FROM documents";
    if (!empty($where)) {
        $sql .= " WHERE " . implode(' AND ', $where);
    }

    $result = mysqli_query($conn, $sql);
    $row    = mysqli_fetch_assoc($result);
    mysqli_close($conn);
    return $row['total'];
}

// Chiffre d'affaires du mois en cours (factures payées)

function chiffreAffairesDuMois() {
    $conn = getConnection();
    $sql = "SELECT COALESCE(SUM(total_ttc), 0) AS total
            FROM documents
            WHERE type = 'facture' AND statut = 'payee'
            AND MONTH(date_document) = MONTH(CURDATE())
            AND YEAR(date_document) = YEAR(CURDATE())";

    $result = mysqli_query($conn, $sql);
    $row    = mysqli_fetch_assoc($result);
    mysqli_close($conn);
    return $row['total'];
}

// Documents les plus récents (pour le tableau de bord)

function getDocumentsRecents($limite = 5) {
    $conn = getConnection();
    $limite = (int) $limite;

    $sql = "SELECT d.*, c.nom AS client_nom
            FROM documents d
            JOIN clients c ON c.id = d.client_id
            ORDER BY d.created_at DESC
            LIMIT $limite";

    $result = mysqli_query($conn, $sql);
    $documents = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $documents[] = $row;
    }

    mysqli_close($conn);
    return $documents;
}
