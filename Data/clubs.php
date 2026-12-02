<?php
/* Clubs de Ligue 1 (saison 2026/2027) : nom court, ville, logo
   (les logos peuvent être remplacés dans l'admin : admin/logos.php, voir Data/logos.php) */
$R = 'ressources/logo/'; $L = 'https://lfp.dz/clubs-logos/';
$CLUBS_LIST = [
    'CSC'  => ['fr' => 'CSC',  'ar' => 'ش.قسنطينة', 'nom_fr' => 'CS Constantine',  'ville_fr' => 'Constantine',   'ville_ar' => 'قسنطينة',    'logo' => $R . 'logo_min_csc.png?v=3'],
    'USMA' => ['fr' => 'USMA', 'ar' => 'إ.الجزائر', 'nom_fr' => 'USM Alger',       'ville_fr' => 'Alger',         'ville_ar' => 'الجزائر',    'logo' => $R . 'logo_usma_t2.png'],
    'CRB'  => ['fr' => 'CRB',  'ar' => 'ش.بلوزداد', 'nom_fr' => 'CR Belouizdad',   'ville_fr' => 'Alger',         'ville_ar' => 'الجزائر',    'logo' => $R . 'logo_crb_t2.png'],
    'MCO'  => ['fr' => 'MCO',  'ar' => 'م.وهران',   'nom_fr' => 'MC Oran',         'ville_fr' => 'Oran',          'ville_ar' => 'وهران',      'logo' => $R . 'logo_mco_t2.png'],
    'ESBA' => ['fr' => 'ESBA', 'ar' => 'ن.بن عكنون', 'nom_fr' => 'ES Ben Aknoun',  'ville_fr' => 'Alger',         'ville_ar' => 'الجزائر',    'logo' => $R . 'logo_esba_t2.png'],
    'CRT'  => ['fr' => 'CRT',  'ar' => 'ش.تموشنت',  'nom_fr' => 'CR Témouchent',   'ville_fr' => 'Aïn Témouchent','ville_ar' => 'عين تموشنت', 'logo' => $L . '754-1663163636.png'],
    'MCA'  => ['fr' => 'MCA',  'ar' => 'م.الجزائر', 'nom_fr' => 'MC Alger',        'ville_fr' => 'Alger',         'ville_ar' => 'الجزائر',    'logo' => $R . 'logo_mca_t2.png'],
    'JSK'  => ['fr' => 'JSK',  'ar' => 'ش.القبائل', 'nom_fr' => 'JS Kabylie',      'ville_fr' => 'Tizi Ouzou',    'ville_ar' => 'تيزي وزو',   'logo' => $R . 'logo_jsk_t2.png'],
    'MBR'  => ['fr' => 'MBR',  'ar' => 'م.الرويسات', 'nom_fr' => 'MB Rouissat',    'ville_fr' => 'Rouissat',      'ville_ar' => 'الرويسات',   'logo' => $L . '409-1755174810.png'],
    'OA'   => ['fr' => 'OA',   'ar' => 'أ.أقبو',    'nom_fr' => 'Olympique Akbou', 'ville_fr' => 'Akbou',         'ville_ar' => 'أقبو',       'logo' => $R . 'logo_oakbou_t2.png'],
    'ESS'  => ['fr' => 'ESS',  'ar' => 'و.سطيف',    'nom_fr' => 'ES Sétif',        'ville_fr' => 'Sétif',         'ville_ar' => 'سطيف',       'logo' => $R . 'logo_ess_t2.png'],
    'JSEB' => ['fr' => 'JSEB', 'ar' => 'ش.الأبيار', 'nom_fr' => 'JS El Biar',      'ville_fr' => 'El Biar',       'ville_ar' => 'الأبيار',    'logo' => $R . 'logo_jseb_t2.png'],
    'USMK' => ['fr' => 'USMK', 'ar' => 'إ.خنشلة',   'nom_fr' => 'USM Khenchela',   'ville_fr' => 'Khenchela',     'ville_ar' => 'خنشلة',      'logo' => $R . 'logo_usmk_t2.png'],
    'USB'  => ['fr' => 'USB',  'ar' => 'إ.بسكرة',   'nom_fr' => 'US Biskra',       'ville_fr' => 'Biskra',        'ville_ar' => 'بسكرة',      'logo' => $R . 'logo_usb_t2.png'],
    'ASO'  => ['fr' => 'ASO',  'ar' => 'ج.الشلف',   'nom_fr' => 'ASO Chlef',       'ville_fr' => 'Chlef',         'ville_ar' => 'الشلف',      'logo' => $R . 'logo_asoc_t2.png'],
    'JSS'  => ['fr' => 'JSS',  'ar' => 'ش.الساورة', 'nom_fr' => 'JS Saoura',       'ville_fr' => 'Béchar',        'ville_ar' => 'بشار',       'logo' => $R . 'logo_jss_t2.png'],
];
require_once __DIR__ . '/logos.php';
return csc_club_logos_apply($CLUBS_LIST);
