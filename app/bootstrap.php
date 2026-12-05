<?php
declare(strict_types=1);

require_once __DIR__ . '/config/env.php';
require_once __DIR__ . '/config/security.php';
require_once __DIR__ . '/config/database.php';

// Configuration des protections HTTP et des sessions.
configureSecurity();

// Démarrage de la session si elle n'est pas déjà active.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
