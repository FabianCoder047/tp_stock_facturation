<?php
// Fonctions utilitaires partagées dans tout le projet

// Détermine dynamiquement la base URL du projet
$scriptDir = dirname($_SERVER['SCRIPT_NAME']);
$baseUrl = preg_replace('#/(views|controllers|config|assets)(/.*)?$#', '', $scriptDir);
$baseUrl = rtrim($baseUrl, '/');
define('BASE_URL', $baseUrl);

// Nettoie une valeur reçue du formulaire
function clean($value) {
    return htmlspecialchars(strip_tags(trim($value)));
}

// Redirige vers une URL
function redirect($url) {
    header("Location: $url");
    exit();
}

// Stocke un message flash en session
function setFlash($type, $message) {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

// Retourne et supprime le message flash
function getFlash() {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

// Formate un montant en FCFA avec séparateur de milliers (ex: 1.300.000)
function formatMontant($montant) {
    return number_format((float) $montant, 0, ',', '.');
}

// Traduit un libellé de statut en badge lisible
function libelleStatut($statut) {
    $labels = [
        'brouillon' => 'Brouillon',
        'validee'   => 'Validée',
        'payee'     => 'Payée',
        'annulee'   => 'Annulée',
    ];
    return $labels[$statut] ?? ucfirst($statut);
}

// Convertit un entier en toutes lettres françaises (utilisé pour
// "Arrêté le présent document à la somme de ... francs CFA")
function nombreEnLettres($nombre) {
    $nombre = (int) $nombre;
    if ($nombre === 0) {
        return 'zéro';
    }

    $unites = ['', 'un', 'deux', 'trois', 'quatre', 'cinq', 'six', 'sept', 'huit', 'neuf',
               'dix', 'onze', 'douze', 'treize', 'quatorze', 'quinze', 'seize',
               'dix-sept', 'dix-huit', 'dix-neuf'];
    $dizaines = ['', '', 'vingt', 'trente', 'quarante', 'cinquante', 'soixante', 'soixante-dix', 'quatre-vingt', 'quatre-vingt-dix'];

    $convertirTrois = function ($n, $pluraliserCent = true) use ($unites, $dizaines) {
        $texte = '';
        $centaines = intdiv($n, 100);
        $reste = $n % 100;

        if ($centaines > 0) {
            $texte .= ($centaines > 1 ? $unites[$centaines] . ' cent' : 'cent');
            if ($centaines > 1 && $reste === 0 && $pluraliserCent) {
                $texte .= 's';
            }
            if ($reste > 0) {
                $texte .= ' ';
            }
        }

        if ($reste > 0) {
            if ($reste < 20) {
                $texte .= $unites[$reste];
            } else {
                $d = intdiv($reste, 10);
                $u = $reste % 10;

                if ($d === 7 || $d === 9) {
                    $d -= 1;
                    $u += 10;
                }

                $texte .= $dizaines[$d];

                if ($u > 0) {
                    if ($d === 8 && $u !== 1) {
                        $texte .= '-' . $unites[$u];
                    } elseif ($u === 1 && $d !== 8) {
                        $texte .= ' et un';
                    } else {
                        $texte .= '-' . $unites[$u];
                    }
                } elseif ($d === 8) {
                    $texte .= 's';
                }
            }
        }

        return $texte;
    };

    $tranches = [
        ['diviseur' => 1000000000, 'nom' => 'milliard'],
        ['diviseur' => 1000000,    'nom' => 'million'],
        ['diviseur' => 1000,       'nom' => 'mille'],
        ['diviseur' => 1,          'nom' => ''],
    ];

    $parties = [];
    $reste = $nombre;

    foreach ($tranches as $tranche) {
        $valeur = intdiv($reste, $tranche['diviseur']);
        $reste  = $reste % $tranche['diviseur'];

        if ($valeur > 0) {
            if ($tranche['nom'] === '') {
                $parties[] = $convertirTrois($valeur);
            } elseif ($tranche['nom'] === 'mille') {
                $parties[] = ($valeur === 1 ? 'mille' : $convertirTrois($valeur, false) . ' mille');
            } else {
                $mot = $convertirTrois($valeur) . ' ' . $tranche['nom'] . ($valeur > 1 ? 's' : '');
                $parties[] = $mot;
            }
        }
    }

    return implode(' ', $parties);
}
