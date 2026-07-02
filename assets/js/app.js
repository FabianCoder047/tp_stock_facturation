/* ============================================================
   assets/js/app.js
   Comportements dynamiques du site — Gestion de stock &
   facturation de pièces détachées automobiles.

   Utilisé principalement par les formulaires de création /
   modification de proforma & facture (views/documents/create.php
   et views/documents/edit.php), via les variables globales
   injectées par PHP : window.PRODUITS_DATA et
   window.LIGNES_INITIALES.
   ============================================================ */

(function () {
    'use strict';

    var linesBody = document.getElementById('linesBody');
    if (!linesBody) {
        // On n'est pas sur une page de document : rien à faire.
        return;
    }

    var addLineBtn       = document.getElementById('addLineBtn');
    var remiseInput       = document.getElementById('remise');
    var totalHtDisplay     = document.getElementById('totalHtDisplay');
    var totalTtcDisplay    = document.getElementById('totalTtcDisplay');
    var produits            = window.PRODUITS_DATA || [];
    var lignesInitiales      = window.LIGNES_INITIALES || [];

    function formatMontant(valeur) {
        var n = Math.round(Number(valeur) || 0);
        return n.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    }

    function escapeHtml(str) {
        var div = document.createElement('div');
        div.textContent = String(str);
        return div.innerHTML;
    }

    function buildProduitOptions(selectedId) {
        var html = '<option value="">— Produit libre —</option>';
        produits.forEach(function (p) {
            var selected = (selectedId && Number(selectedId) === p.id) ? ' selected' : '';
            html += '<option value="' + p.id + '" data-prix="' + p.prix_vente + '" data-designation="' +
                escapeHtml(p.designation) + '"' + selected + '>' +
                escapeHtml(p.reference + ' — ' + p.designation) + '</option>';
        });
        return html;
    }

    function ajouterLigne(ligne) {
        ligne = ligne || {};

        var tr = document.createElement('tr');
        tr.className = 'line-row';

        tr.innerHTML =
            '<td>' +
                '<select name="produit_id[]" class="produit-select">' +
                    buildProduitOptions(ligne.produit_id) +
                '</select>' +
            '</td>' +
            '<td>' +
                '<input type="text" name="designation[]" class="designation-input" placeholder="Désignation" required ' +
                'value="' + escapeHtml(ligne.designation || '') + '">' +
            '</td>' +
            '<td>' +
                '<input type="number" name="quantite[]" class="quantite-input" min="1" step="1" ' +
                'value="' + (ligne.quantite || 1) + '">' +
            '</td>' +
            '<td>' +
                '<input type="number" name="prix_unitaire[]" class="prix-input" min="0" step="1" ' +
                'value="' + (ligne.prix_unitaire || 0) + '">' +
            '</td>' +
            '<td class="line-total">0</td>' +
            '<td><button type="button" class="remove-line-btn" title="Supprimer la ligne">&times;</button></td>';

        linesBody.appendChild(tr);
        attacherEvenements(tr);
        recalculerLigne(tr);
        recalculerTotaux();
    }

    function attacherEvenements(tr) {
        var produitSelect     = tr.querySelector('.produit-select');
        var designationInput  = tr.querySelector('.designation-input');
        var quantiteInput     = tr.querySelector('.quantite-input');
        var prixInput         = tr.querySelector('.prix-input');
        var removeBtn         = tr.querySelector('.remove-line-btn');

        produitSelect.addEventListener('change', function () {
            var option      = produitSelect.options[produitSelect.selectedIndex];
            var prix         = option.getAttribute('data-prix');
            var designation  = option.getAttribute('data-designation');

            if (prix !== null && designation) {
                prixInput.value = Math.round(Number(prix));
                designationInput.value = designation;
            }
            recalculerLigne(tr);
            recalculerTotaux();
        });

        [quantiteInput, prixInput].forEach(function (input) {
            input.addEventListener('input', function () {
                recalculerLigne(tr);
                recalculerTotaux();
            });
        });

        removeBtn.addEventListener('click', function () {
            tr.remove();
            recalculerTotaux();
        });
    }

    function recalculerLigne(tr) {
        var quantite = Number(tr.querySelector('.quantite-input').value) || 0;
        var prix     = Number(tr.querySelector('.prix-input').value) || 0;
        var total    = quantite * prix;
        tr.querySelector('.line-total').textContent = formatMontant(total) + ' FCFA';
        tr.dataset.total = total;
    }

    function recalculerTotaux() {
        var totalHt = 0;
        linesBody.querySelectorAll('.line-row').forEach(function (tr) {
            totalHt += Number(tr.dataset.total) || 0;
        });

        var remise = Number(remiseInput ? remiseInput.value : 0) || 0;
        if (remise > totalHt) {
            remise = totalHt;
            if (remiseInput) remiseInput.value = remise;
        }

        var totalTtc = Math.max(0, totalHt - remise);

        if (totalHtDisplay)  totalHtDisplay.textContent  = formatMontant(totalHt) + ' FCFA';
        if (totalTtcDisplay) totalTtcDisplay.textContent = formatMontant(totalTtc) + ' FCFA';
    }

    // Initialisation : lignes existantes (mode édition) ou une ligne vide par défaut
    if (lignesInitiales.length > 0) {
        lignesInitiales.forEach(function (l) { ajouterLigne(l); });
    } else {
        ajouterLigne();
    }

    if (addLineBtn) {
        addLineBtn.addEventListener('click', function () {
            ajouterLigne();
        });
    }

    if (remiseInput) {
        remiseInput.addEventListener('input', recalculerTotaux);
    }

    // Empêche l'envoi du formulaire si aucune ligne valide n'est présente
    var documentForm = document.getElementById('documentForm');
    if (documentForm) {
        documentForm.addEventListener('submit', function (e) {
            var lignesValides = 0;
            linesBody.querySelectorAll('.line-row').forEach(function (tr) {
                var designation = tr.querySelector('.designation-input').value.trim();
                var quantite    = Number(tr.querySelector('.quantite-input').value) || 0;
                if (designation !== '' && quantite > 0) {
                    lignesValides++;
                }
            });

            if (lignesValides === 0) {
                e.preventDefault();
                alert('Veuillez ajouter au moins une ligne valide (désignation et quantité).');
            }
        });
    }
})();
