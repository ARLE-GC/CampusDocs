
<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/models/User.php';
require_once dirname(__DIR__) . '/helpers/functions.php';

/**
 * Vérifie la session et l'état actuel du compte en base.
 *
 * Les informations de rôle sont actualisées à chaque requête protégée.
 */
function requireAuth(): array
{
    if (
        !isset($_SESSION['user']) ||
        !is_array($_SESSION['user']) ||
        !isset($_SESSION['user']['id']) ||
        !is_numeric($_SESSION['user']['id'])
    ) {
        redirect('/?page=login');
    }

    $user = User::findActiveById((int) $_SESSION['user']['id']);

    // Compte supprimé ou désactivé : accès refusé.
    if ($user === null) {
        unset($_SESSION['user']);

        $_SESSION['flash_error'] =
            'Votre compte est désactivé ou n’est plus disponible.';

        redirect('/?page=login');
    }

    // Actualisation des informations et du rôle depuis la base.
    $_SESSION['user'] = [
        'id' => (int) $user['id'],
        'first_name' => $user['first_name'],
        'last_name' => $user['last_name'],
        'email' => $user['email'],
        'role' => $user['role'],
    ];

    return $_SESSION['user'];
}
