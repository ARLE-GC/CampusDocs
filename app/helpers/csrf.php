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
 * Génère le champ HTML caché contenant le jeton CSRF.
 */
function csrfField(): string
{
    $token = htmlspecialchars(
        csrfToken(),
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );

    return '<input type="hidden" name="csrf_token" value="' . $token . '">';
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
