<?php
declare(strict_types=1);

/**
 * Génère ou récupère le jeton CSRF de la session.
 */
function csrfToken(): string
{
    if (
        !isset($_SESSION['csrf_token']) ||
        !is_string($_SESSION['csrf_token'])
    ) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

/**
 * Vérifie le jeton CSRF reçu.
 */
function verifyCsrfToken(?string $token): bool
{
    if (
        !isset($_SESSION['csrf_token']) ||
        !is_string($_SESSION['csrf_token']) ||
        $token === null
    ) {
        return false;
    }

    return hash_equals($_SESSION['csrf_token'], $token);
}
