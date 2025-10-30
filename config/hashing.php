<?php

return [

    // Default hash driver used by the application
    'driver' => env('HASHING_DRIVER', 'bcrypt'),

    // Bcrypt configuration
    'bcrypt' => [
        'rounds' => env('BCRYPT_ROUNDS', 12),
        // Do not strictly verify algorithm to avoid exceptions on legacy hashes
        'verify' => env('BCRYPT_VERIFY_ALGORITHM', false),
        // Optional max length of value to hash (null = no limit)
        'limit' => null,
    ],

    // Argon configuration (kept for completeness)
    'argon' => [
        'memory' => 65536,
        'threads' => 1,
        'time' => 4,
    ],
];


