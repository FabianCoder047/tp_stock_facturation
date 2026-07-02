<?php

session_start();
require_once __DIR__ . '/config/helpers.php';
require_once __DIR__ . '/controllers/DocumentController.php';

$id     = isset($_GET['id']) && is_numeric($_GET['id']) ? (int) $_GET['id'] : 0;
$action = clean($_GET['action'] ?? '');

if ($id <= 0) {
    setFlash('error', "ID de document invalide.");
    redirect('views/documents/list.php');
}

$document = getDocumentById($id);
if (!$document) {
    setFlash('error', "Document introuvable.");
    redirect('views/documents/list.php');
}

switch ($action) {
    case 'valider':
        $ok = validerDocument($id);
        $message = $ok
            ? "Document validé avec succès." . ($document['type'] === 'facture' ? ' Le stock a été mis à jour.' : '')
            : "Impossible de valider ce document.";
        break;

    case 'payer':
        $ok = marquerDocumentPayee($id);
        $message = $ok ? "Facture marquée comme payée." : "Impossible de marquer cette facture comme payée.";
        break;

    case 'annuler':
        $ok = annulerDocument($id);
        $message = $ok
            ? "Document annulé." . ($document['type'] === 'facture' ? ' Le stock a été réintégré si nécessaire.' : '')
            : "Impossible d'annuler ce document.";
        break;

    case 'convertir':
        $factureId = convertirProformaEnFacture($id);
        if ($factureId) {
            setFlash('success', "Facture générée avec succès à partir de la proforma.");
            redirect('views/documents/show.php?id=' . $factureId);
        } else {
            setFlash('error', "Impossible de convertir cette proforma en facture.");
            redirect('views/documents/show.php?id=' . $id);
        }
        break;

    default:
        setFlash('error', "Action non reconnue.");
        redirect('views/documents/show.php?id=' . $id);
}

setFlash($ok ? 'success' : 'error', $message);
redirect('views/documents/show.php?id=' . $id);
