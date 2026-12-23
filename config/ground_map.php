<?php

return [
    /*
    | Ground map at /live-map. The map is owned by varlecon.com, which also feeds
    | the visitor (wayfinder) apps. SAMS keeps a copy of the published map and
    | refreshes it at most once per sync_seconds.
    */
    'api_url' => rtrim((string) env('VARLECON_API_URL', 'https://varlecon.com/api'), '/'),
    'venue' => env('VARLECON_VENUE', 'saba-saba'),
    'sync_seconds' => 300,

    /*
    | Secret, needed only for editing (the server's ADMIN_API_KEY on varlecon.com).
    | Never sent to the browser. Empty = the map is view only for everybody.
    */
    'admin_key' => env('VARLECON_ADMIN_KEY'),

    // Who may unlock editing: Super Admin and admin.
    'edit_roles' => [20, 21],

    // Editing locks again after this long without a change.
    'edit_minutes' => 30,
];
