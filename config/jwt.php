<?php

return [
    /*
    |--------------------------------------------------------------------------
    | JWT Secret
    |--------------------------------------------------------------------------
    |
    | Clé utilisée pour signer les tokens JWT.
    | Par défaut, on utilise APP_KEY si JWT_SECRET n'est pas défini.
    |
    */

    'secret' => env('JWT_SECRET'),

    /*
    |--------------------------------------------------------------------------
    | JWT TTL (minutes)
    |--------------------------------------------------------------------------
    |
    | Durée de vie des tokens JWT en minutes.
    |
    */

    'ttl' => env('JWT_TTL', 60),
];

