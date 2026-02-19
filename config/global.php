<?php
return[
    'DATA_LIMIT'=>10,
    'SEARCH_LIMIT'=>5,
    'RESTRICTED_ACCESS'=>'RESTRICTED ACCESS',
    '100'=>'Server Error',
    '101'=>'Validation Error',
    '102'=>'Authentication Error',
    '105'=>'OK',
    'ALLOWED_NETWORKS'=>[
        env('ALLOWED_NETWORK_1'),
        env('ALLOWED_NETWORK_2',),
    ],
    'INVOICE_DUE_DAYS'=>env('INVOICE_DUE_DAYS',7)
];
#
