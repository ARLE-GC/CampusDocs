<?php
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit('Not found');
}

require_once dirname(__DIR__) . '/app/bootstrap.php';

try {
    $pdo = db();

    $result = $pdo->query(
        'SELECT VERSION() AS mysql_version, DATABASE() AS database_name'
    )->fetch();


    echo "Connexion MySQL réussie.\n";
    echo "Version MySQL : " . $result['mysql_version'] . "\n";
    echo "Base utilisée : " . $result['database_name'] . "\n";
} catch (Throwable $exception) {
    fwrite(STDERR, "Echec de la connexion à MySQL.\n");
    fwrite(STDERR, $exception->getMessage() . "\n");
    exit(1);
}