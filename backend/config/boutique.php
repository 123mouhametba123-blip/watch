<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Frais de livraison par ville
    |--------------------------------------------------------------------------
    | Les montants sont en FCFA. Toute ville absente utilise le tarif par
    | défaut. La livraison est offerte au-delà du seuil indiqué.
    */
    'frais_livraison' => [
        'Dakar' => 0,
        'Rufisque' => 1500,
        'Thiès' => 2000,
        'Mbour' => 2500,
        'Touba' => 3000,
        'Saint-Louis' => 3500,
        'Kaolack' => 3000,
        'Ziguinchor' => 4000,
    ],

    'frais_livraison_defaut' => 3000,

    'livraison_offerte_seuil' => 150000,

    'whatsapp' => env('BOUTIQUE_WHATSAPP', '221770000000'),

    'telephone' => env('BOUTIQUE_TELEPHONE', '+221 77 000 00 00'),

    'email' => env('BOUTIQUE_EMAIL', 'contact@maison-aurum.sn'),
];
