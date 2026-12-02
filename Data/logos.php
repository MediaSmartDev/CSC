<?php
/* =====================================================================
 * LOGOS : logo du CSC (en-tête, pied de page, écusson, icône d'onglet)
 * et logos des équipes adverses, modifiables dans l'espace admin
 * (admin/logos.php). Enregistrés dans la table `reglages` (clé 'logos').
 * Sans réglage (ou sans base), le site garde les fichiers d'origine.
 * ===================================================================== */
require_once __DIR__ . '/medias.php';   // csc_reglage(), csc_pdo()

/** Logos d'origine du site (fichiers du dépôt) */
const CSC_LOGO_DEFAULTS = [
    'header'  => 'images/logo-dark.png?v=3',    // en-tête (fond clair)
    'footer'  => 'images/logo-light.png?v=3',   // pied de page (fond sombre)
    'crest'   => 'images/logo-csc.png',         // écusson seul (admin, palmarès)
    'favicon' => 'images/fav.png',              // icône de l'onglet du navigateur
];

/** Réglage 'logos' : ['header' => 'uploads/logos/x.png', ..., 'clubs' => ['MCA' => '...']] (lu une fois par page) */
function csc_logos_saved() {
    static $saved = null;
    if ($saved === null) $saved = csc_reglage('logos') ?? [];
    return $saved;
}

/** Fichier envoyé depuis l'admin, encore présent sur le disque ? */
function csc_logo_ok($p) {
    return is_string($p) && preg_match('#^uploads/logos/[A-Za-z0-9-]+\.(png|jpg|webp)$#', $p) && is_file(__DIR__ . '/../' . $p);
}

/** Chemin du logo du CSC pour un emplacement : header, footer, crest, favicon */
function csc_logo($slot) {
    $p = csc_logos_saved()[$slot] ?? '';
    if (csc_logo_ok($p)) return $p . '?v=' . filemtime(__DIR__ . '/../' . $p);
    return CSC_LOGO_DEFAULTS[$slot] ?? CSC_LOGO_DEFAULTS['crest'];
}

/** Même chose, échappé pour un attribut HTML */
function csc_logo_attr($slot) { return htmlspecialchars(csc_logo($slot), ENT_QUOTES, 'UTF-8'); }

/** Clubs de Data/clubs.php + clubs ajoutés dans l'admin, avec les logos envoyés depuis l'admin */
function csc_club_logos_apply(array $clubs) {
    // Équipes ajoutées depuis l'admin (réglage 'logos' > 'added')
    $added = csc_logos_saved()['added'] ?? [];
    if (is_array($added)) foreach ($added as $code => $c) {
        if (isset($clubs[$code]) || !is_array($c) || !preg_match('/^[A-Z0-9]{2,10}$/', (string)$code)) continue;
        $logo = (string)($c['logo'] ?? '');
        $clubs[$code] = ['fr' => (string)$code, 'ar' => (string)(($c['ar'] ?? '') !== '' ? $c['ar'] : $code),
                         'nom_fr' => (string)($c['nom_fr'] ?? $code), 'ville_fr' => (string)($c['ville_fr'] ?? ''),
                         'ville_ar' => (string)($c['ville_ar'] ?? ''), 'added' => true,
                         'logo' => csc_logo_ok($logo) ? $logo . '?v=' . filemtime(__DIR__ . '/../' . $logo) : 'images/logo-dark.png'];
    }
    $saved = csc_logos_saved()['clubs'] ?? [];
    if (!is_array($saved)) $saved = [];
    // L'écusson du CSC sert aussi dans les matchs et le classement
    if (empty($saved['CSC']) && csc_logo_ok(csc_logos_saved()['crest'] ?? '')) $saved['CSC'] = csc_logos_saved()['crest'];
    foreach ($saved as $code => $p) {
        if (isset($clubs[$code]) && csc_logo_ok($p)) $clubs[$code]['logo'] = $p . '?v=' . filemtime(__DIR__ . '/../' . $p);
    }
    return $clubs;
}
