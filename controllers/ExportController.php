<?php

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/helpers.php';
require_once __DIR__ . '/../config/entreprise.php';
require_once __DIR__ . '/DocumentController.php';
require_once __DIR__ . '/ProduitController.php';
require_once __DIR__ . '/ClientController.php';

// Impression d'une proforma ou d'une facture 

function exportDocumentPDF($documentId) {
    $document = getDocumentById($documentId);

    if (!$document) {
        setFlash('error', 'Document introuvable.');
        redirect('views/documents/list.php');
    }

    $lignes = getLignesDocument($documentId);
    $titre  = $document['type'] === 'facture' ? 'FACTURE' : 'PROFORMA';

    header('Content-Type: text/html; charset=utf-8');
    ?>
    <!DOCTYPE html>
    <html lang="fr">
    <head>
        <meta charset="UTF-8">
        <title><?php echo $titre . ' N° ' . htmlspecialchars($document['numero']); ?></title>
        <style>
            * { margin: 0; padding: 0; box-sizing: border-box; }
            body { font-family: Arial, Helvetica, sans-serif; font-size: 13px; color: #222; padding: 30px; }
            .topbar { height: 6px; background: linear-gradient(90deg, #1a8f6a, #2c3e50); margin-bottom: 20px; }
            .entete { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 10px; }
            .entete h1 { font-size: 26px; color: #1a3d6d; letter-spacing: 1px; }
            .entete .slogan { font-size: 11px; color: #555; margin-top: 2px; }
            .date-doc { text-align: right; font-size: 12px; margin-top: 10px; }
            .titre-doc { text-align: center; margin: 25px auto; border: 2px double #333; padding: 10px 25px;
                         display: inline-block; font-weight: bold; font-size: 18px; }
            .titre-doc-wrap { text-align: center; }
            .client-block { margin: 20px 0; font-size: 14px; }
            table.lignes { width: 100%; border-collapse: collapse; margin-top: 10px; }
            table.lignes th { background: #1a3d6d; color: #fff; padding: 8px; font-size: 12px; text-align: center; border: 1px solid #1a3d6d; }
            table.lignes td { padding: 7px 8px; border: 1px solid #999; text-align: center; font-size: 12px; }
            table.lignes td.designation { text-align: left; }
            table.lignes tfoot td { font-weight: bold; background: #f2f2f2; }
            .montant-lettres { margin: 20px 0; font-size: 13px; line-height: 1.5; }
            .montant-lettres b { text-transform: uppercase; }
            .signature { margin-top: 60px; text-align: right; }
            .signature .role { text-decoration: underline; margin-bottom: 50px; }
            .signature .nom { font-weight: bold; }
            .statut-badge { display: inline-block; padding: 3px 10px; border-radius: 10px; font-size: 11px; color: #fff; margin-left: 10px; }
            .footer-entreprise { position: fixed; bottom: 20px; left: 0; right: 0; text-align: center; font-size: 10px; color: #333; border-top: 2px solid #1a8f6a; padding-top: 8px; }
            .print-btn { display: block; margin: 0 auto 25px; padding: 10px 30px; background: #1a3d6d; color: #fff; border: none; border-radius: 5px; font-size: 14px; cursor: pointer; }
            @media print {
                .print-btn { display: none; }
                @page { margin: 1.5cm; }
                .footer-entreprise { position: fixed; bottom: 0; }
            }
        </style>
    </head>
    <body>
        <button class="print-btn" onclick="window.print()">Imprimer / Enregistrer en PDF</button>

        <div class="entete">
            <div>
                <h1><?php echo htmlspecialchars(ENTREPRISE_NOM); ?></h1>
                <div class="slogan"><?php echo htmlspecialchars(ENTREPRISE_SLOGAN); ?></div>
            </div>
            <div class="date-doc">
                <?php echo htmlspecialchars(ENTREPRISE_VILLE); ?>, le
                <?php echo date('d / m / Y', strtotime($document['date_document'])); ?>
            </div>
        </div>

        <div class="titre-doc-wrap">
            <div class="titre-doc">
                <?php echo $titre; ?> N° <?php echo htmlspecialchars($document['numero']); ?>
            </div>
        </div>

        <div class="client-block">
            <u>CLIENT</u> : <b><?php echo htmlspecialchars($document['client_nom']); ?></b><br>
            <?php if ($document['client_telephone']): ?>Tél : <?php echo htmlspecialchars($document['client_telephone']); ?><br><?php endif; ?>
            <?php if ($document['client_adresse']): ?>Adresse : <?php echo htmlspecialchars($document['client_adresse']); ?><?php endif; ?>
        </div>

        <table class="lignes">
            <thead>
                <tr>
                    <th>DÉSIGNATION</th>
                    <th>QUANTITÉ</th>
                    <th>PRIX UNITAIRE</th>
                    <th>PRIX TOTAL</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($lignes as $ligne): ?>
                <tr>
                    <td class="designation"><?php echo htmlspecialchars($ligne['designation']); ?></td>
                    <td><?php echo $ligne['quantite']; ?></td>
                    <td><?php echo formatMontant($ligne['prix_unitaire']); ?></td>
                    <td><?php echo formatMontant($ligne['total_ligne']); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <?php if ($document['remise'] > 0): ?>
                <tr>
                    <td colspan="3">TOTAL HT</td>
                    <td><?php echo formatMontant($document['total_ht']); ?></td>
                </tr>
                <tr>
                    <td colspan="3">REMISE</td>
                    <td>- <?php echo formatMontant($document['remise']); ?></td>
                </tr>
                <?php endif; ?>
                <tr>
                    <td colspan="3">TOTAL</td>
                    <td><?php echo formatMontant($document['total_ttc']); ?> <?php echo ENTREPRISE_DEVISE; ?></td>
                </tr>
            </tfoot>
        </table>

        <div class="montant-lettres">
            ARRÊTE LE PRÉSENT <?php echo $titre; ?> A LA SOMME DE
            <b><?php echo nombreEnLettres($document['total_ttc']); ?> FRANCS CFA</b>.
        </div>

        <div class="signature">
            <div class="role">Le Directeur</div>
            <div class="nom"><?php echo htmlspecialchars(ENTREPRISE_DIRECTEUR); ?></div>
        </div>

        <div class="footer-entreprise">
            Siège social : <?php echo htmlspecialchars(ENTREPRISE_ADRESSE); ?><br>
            <?php echo htmlspecialchars(ENTREPRISE_TELEPHONE); ?> — E-mail : <?php echo htmlspecialchars(ENTREPRISE_EMAIL); ?><br>
            N°RCCM : <?php echo htmlspecialchars(ENTREPRISE_RCCM); ?>
        </div>
    </body>
    </html>
    <?php
    exit();
}

// Export Excel (.xls) de la liste des produits

function exportProduitsExcel() {
    $produits = getAllProduits();

    header('Content-Type: application/vnd.ms-excel; charset=utf-8');
    header('Content-Disposition: attachment; filename="produits_' . date('Ymd') . '.xls"');
    header('Pragma: no-cache');
    header('Expires: 0');

    echo "\xEF\xBB\xBF";

    echo '<table border="1">';
    echo '<thead><tr style="background-color:#1a3d6d;color:white;font-weight:bold;">';
    echo '<th>Référence</th><th>Désignation</th><th>Catégorie</th><th>Unité</th>';
    echo '<th>Prix achat</th><th>Prix vente</th><th>Stock</th><th>Seuil alerte</th>';
    echo '</tr></thead><tbody>';

    foreach ($produits as $p) {
        echo '<tr>';
        echo '<td>' . htmlspecialchars($p['reference'])   . '</td>';
        echo '<td>' . htmlspecialchars($p['designation']) . '</td>';
        echo '<td>' . htmlspecialchars($p['categorie_nom'] ?? '') . '</td>';
        echo '<td>' . htmlspecialchars($p['unite'])        . '</td>';
        echo '<td>' . $p['prix_achat']     . '</td>';
        echo '<td>' . $p['prix_vente']     . '</td>';
        echo '<td>' . $p['quantite_stock'] . '</td>';
        echo '<td>' . $p['seuil_alerte']   . '</td>';
        echo '</tr>';
    }

    echo '</tbody></table>';
    exit();
}

// Export Excel (.xls) de la liste des documents (proforma / facture)

function exportDocumentsExcel($type = '') {
    $documents = getAllDocuments($type);

    $nomFichier = $type === '' ? 'documents' : $type . 's';

    header('Content-Type: application/vnd.ms-excel; charset=utf-8');
    header('Content-Disposition: attachment; filename="' . $nomFichier . '_' . date('Ymd') . '.xls"');
    header('Pragma: no-cache');
    header('Expires: 0');

    echo "\xEF\xBB\xBF";

    echo '<table border="1">';
    echo '<thead><tr style="background-color:#1a3d6d;color:white;font-weight:bold;">';
    echo '<th>Type</th><th>Numéro</th><th>Client</th><th>Date</th><th>Statut</th><th>Total TTC</th>';
    echo '</tr></thead><tbody>';

    foreach ($documents as $d) {
        echo '<tr>';
        echo '<td>' . ucfirst($d['type'])              . '</td>';
        echo '<td>' . htmlspecialchars($d['numero'])   . '</td>';
        echo '<td>' . htmlspecialchars($d['client_nom']) . '</td>';
        echo '<td>' . date('d/m/Y', strtotime($d['date_document'])) . '</td>';
        echo '<td>' . libelleStatut($d['statut'])      . '</td>';
        echo '<td>' . $d['total_ttc']                  . '</td>';
        echo '</tr>';
    }

    echo '</tbody></table>';
    exit();
}
