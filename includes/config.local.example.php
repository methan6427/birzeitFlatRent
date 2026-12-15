<?php
/*
 * Copy this file to includes/config.local.php and put the real values in it.
 * config.local.php is listed in .gitignore: it must never be committed.
 *
 * On InfinityFree all four values are in the client area, under
 * Accounts > (your account) > MySQL Databases / MySQL Details.
 */
return [
    'host'     => 'sqlXXX.infinityfree.com',   // "MySQL Hostname", not "localhost"
    'dbname'   => 'if0_00000000_flatrent',     // the full name, prefix included
    'username' => 'if0_00000000',              // "MySQL Username"
    'password' => 'your-hosting-account-password',
];
