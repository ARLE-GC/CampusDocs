<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/app/bootstrap.php';
require_once dirname(__DIR__) . '/app/controllers/AuthController.php';
require_once dirname(__DIR__) . '/app/controllers/StudentController.php';
require_once dirname(__DIR__) . '/app/middleware/auth.php';

$page = $_GET['page'] ?? 'login';

if (!is_string($page)) {
    http_response_code(400);
    exit('Requête invalide.');
}

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

switch ($page) {
    case 'login':
        if ($method === 'GET') {
            AuthController::showLogin();
            break;
        }

        if ($method === 'POST') {
            AuthController::login();
            break;
        }

        http_response_code(405);
        header('Allow: GET, POST');
        exit('Méthode non autorisée.');

    case 'logout':
        if ($method !== 'POST') {
            http_response_code(405);
            header('Allow: POST');
            exit('Méthode non autorisée.');
        }

        AuthController::logout();
        break;

    case 'dashboard':
        if ($method !== 'GET') {
            http_response_code(405);
            header('Allow: GET');
            exit('Méthode non autorisée.');
        }

        $user = requireAuth();

        if (($user['role'] ?? '') === 'ETUDIANT') {
            StudentController::dashboard($user);
            break;
        }

        // Tableau provisoire pour les autres rôles.
        ?>
        <!DOCTYPE html>
        <html lang="fr">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>CampusDocs - Tableau de bord</title>
        </head>
        <body>
            <h1>Bienvenue sur CampusDocs</h1>

            <p>
                Bonjour
                <?= e($user['first_name'] . ' ' . $user['last_name']) ?>.
            </p>

            <p>Adresse e-mail : <?= e($user['email']) ?></p>
            <p>Rôle : <?= e($user['role']) ?></p>

            <form method="POST" action="/?page=logout">
                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= e(csrfToken()) ?>"
                >
                <button type="submit">Se déconnecter</button>
            </form>
        </body>
        </html>
        <?php
        break;

    default:
        http_response_code(404);
        echo 'Page introuvable.';
}
