<?php
declare(strict_types=1);


require_once __DIR__ . '/config/env.php';
require_once __DIR__ . '/config/security.php';
require_once __DIR__. '/config/database.php';

configureSecurity();

if (session_status() === PHP_SESSION_ACTIVE) {
    session_start();
}