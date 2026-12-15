<?php
/*
 * Database settings come from includes/config.local.php, which is not committed.
 * Copy includes/config.local.example.php to includes/config.local.php and fill it in.
 * Without that file the local XAMPP defaults below are used.
 */
function getDbConfig() {
    $config = [
        'host'     => 'localhost',
        'dbname'   => 'project_ofWeb',
        'username' => 'root',
        'password' => '',
    ];
    $localFile = __DIR__ . '/config.local.php';
    if (is_file($localFile)) {
        $local = require $localFile;
        if (is_array($local)) {
            $config = array_merge($config, $local);
        }
    }
    return $config;
}

function getPDOConnection() {
    $c = getDbConfig();
    try {
        $pdo = new PDO(
            "mysql:host={$c['host']};dbname={$c['dbname']};charset=utf8",
            $c['username'],
            $c['password']
        );
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $pdo;
    } catch (PDOException $e) {
        // Keep the details in the server log, not on the page.
        error_log('Database connection failed: ' . $e->getMessage());
        http_response_code(500);
        die('The site cannot reach its database right now. Please try again later.');
    }
}
?>
