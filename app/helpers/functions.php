<?php
declare(strict_types=1);

/**
 * Protège les données affichées dans le HTML.
 */
function e(?string $value): string
{
    return htmlspecialchars(
        $value ?? '',
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );
}

/**
 * Redirige vers une adresse interne.
 */
function redirect(string $path): never
{
    header('Location: ' . $path);
    exit;
}

/**
 * Récupère l'adresse IP du client.
 */
function clientIp(): string
{
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';

    return filter_var($ip, FILTER_VALIDATE_IP)
        ? $ip
        : 'unknown';
}
