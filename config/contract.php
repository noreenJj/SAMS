<?php

return [
    /*
    | Exhibitors with a booth must sign (exhibitor and witness) before adding
    | badges, car stickers or extra services. The contract is DITF's: set to
    | false while another fair is the active event.
    */
    'required_for_extras' => env('CONTRACT_REQUIRED_FOR_EXTRAS', true),

    /*
    | From this date (YYYY-MM-DD), page 5 of the DITF contract shows the
    | current Director General from board_signing instead of the original
    | scan (Dr. Latifa Mohamed Khamis). Decided by the day the exhibitor
    | signs, so contracts signed earlier never change. The TanTrade witness
    | (Mwadawa Ally Msongo) stays as scanned. Empty = original page for all.
    */
    'organiser_from' => env('CONTRACT_ORGANISER_FROM'),

    /*
    | Title printed under the DG's name on page 5. Not taken from board_signing,
    | where the DG's title is the board's ("Secretary"). Set to "Acting Director
    | General" while an acting DG signs. Kept with each signed contract.
    */
    'organiser_title' => env('CONTRACT_ORGANISER_TITLE', 'Director General'),

    // board_signing, which holds the DG's name and saved signature (the newest
    // active Board Secretary).
    'board_signing' => [
        'url' => rtrim((string) env('BOARD_SIGNING_URL', ''), '/'),
        'token' => env('BOARD_SIGNING_INTEGRATION_TOKEN'),
        'timeout' => 8,
    ],
];
