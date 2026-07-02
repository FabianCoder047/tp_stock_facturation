<?php

session_start();
require_once __DIR__ . '/config/helpers.php';
require_once __DIR__ . '/controllers/ExportController.php';

$type = isset($_GET['type']) ? clean($_GET['type']) : '';

switch ($type) {
    case 'document_pdf':
        $id = isset($_GET['id']) && is_numeric($_GET['id']) ? (int) $_GET['id'] : 0;
        exportDocumentPDF($id);
        break;

    case 'produits_excel':
        exportProduitsExcel();
        break;

    case 'documents_excel':
        $docType = isset($_GET['doc_type']) ? clean($_GET['doc_type']) : '';
        exportDocumentsExcel($docType);
        break;

    default:
        setFlash('error', "Type d'export non supporté.");
        redirect('views/dashboard/index.php');
}
