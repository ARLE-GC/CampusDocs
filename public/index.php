<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/app/bootstrap.php';
require_once dirname(__DIR__) . '/app/controllers/AuthController.php';
require_once dirname(__DIR__) . '/app/controllers/StudentController.php';
require_once dirname(__DIR__) . '/app/controllers/TeacherController.php';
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

    case 'publication-create':
        if ($method !== 'POST') {
            http_response_code(405);
            header('Allow: POST');
            exit('Méthode non autorisée.');
        }

        $user = requireAuth();
        TeacherController::createPublication($user);
        break;

    case 'publication-edit':
        if ($method !== 'GET') {
            http_response_code(405);
            header('Allow: GET');
            exit('Méthode non autorisée.');
        }

        $user = requireAuth();
        TeacherController::editPublication($user);
        break;

    case 'publication-update':
        if ($method !== 'POST') {
            http_response_code(405);
            header('Allow: POST');
            exit('Méthode non autorisée.');
        }

        $user = requireAuth();
        TeacherController::updatePublication($user);
        break;

    case 'publication-delete':
        if ($method !== 'POST') {
            http_response_code(405);
            header('Allow: POST');
            exit('Méthode non autorisée.');
        }

        $user = requireAuth();
        TeacherController::deletePublication($user);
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

        if (($user['role'] ?? '') === 'ENSEIGNANT') {
            TeacherController::dashboard($user);
            break;
        }

        if (($user['role'] ?? '') === 'ADMIN') {
            echo '<h1>Bienvenue dans CampusDocs</h1>';
            echo '<p>Connecté en tant que : '
                . e($user['first_name'] . ' ' . $user['last_name'])
                . '</p>';
            echo '<p>Rôle : ADMIN</p>';
            echo '<form method="POST" action="/?page=logout">';
            echo '<input type="hidden" name="csrf_token" value="'
                . e(csrfToken()) . '">';
            echo '<button type="submit">Déconnexion</button>';
            echo '</form>';
            break;
        }

        http_response_code(403);
        exit('Accès interdit.');

    default:
        http_response_code(404);
        echo 'Page introuvable.';
}
