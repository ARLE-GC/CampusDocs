<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/app/bootstrap.php';
require_once dirname(__DIR__) . '/app/controllers/AuthController.php';
require_once dirname(__DIR__) . '/app/controllers/StudentController.php';
require_once dirname(__DIR__) . '/app/controllers/TeacherController.php';
require_once dirname(__DIR__) . '/app/controllers/AdminController.php';
require_once dirname(__DIR__) . '/app/middleware/auth.php';

$page = $_GET['page'] ?? 'login';

if (!is_string($page)) {
    http_response_code(400);
    exit('Requête invalide.');
}

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

switch ($page) {

    /*
     * AUTHENTIFICATION
     */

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


    /*
     * PUBLICATIONS ENSEIGNANT
     */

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


    /*
     * GESTION DES UTILISATEURS ADMINISTRATEUR
     */

    case 'users':
        if ($method !== 'GET') {
            http_response_code(405);
            header('Allow: GET');
            exit('Méthode non autorisée.');
        }

        $user = requireAuth();
        AdminController::users($user);
        break;

    case 'user-create':
        $user = requireAuth();

        if ($method === 'GET') {
            AdminController::createUserForm($user);
            break;
        }

        if ($method === 'POST') {
            AdminController::storeUser($user);
            break;
        }

        http_response_code(405);
        header('Allow: GET, POST');
        exit('Méthode non autorisée.');

    case 'user-edit':
        if ($method !== 'GET') {
            http_response_code(405);
            header('Allow: GET');
            exit('Méthode non autorisée.');
        }

        $user = requireAuth();
        AdminController::editUserForm($user);
        break;

    case 'user-update':
        if ($method !== 'POST') {
            http_response_code(405);
            header('Allow: POST');
            exit('Méthode non autorisée.');
        }

        $user = requireAuth();
        AdminController::updateUser($user);
        break;

    case 'user-status':
        if ($method !== 'POST') {
            http_response_code(405);
            header('Allow: POST');
            exit('Méthode non autorisée.');
        }

        $user = requireAuth();
        AdminController::toggleUserStatus($user);
        break;


    /*
     * GESTION DES ENSEIGNEMENTS
     */

    case 'teachings':
        if ($method !== 'GET') {
            http_response_code(405);
            header('Allow: GET');
            exit('Méthode non autorisée.');
        }

        $user = requireAuth();
        AdminController::teachings($user);
        break;

    case 'teaching-create':
        $user = requireAuth();

        if ($method === 'GET') {
            AdminController::createTeachingForm($user);
            break;
        }

        if ($method === 'POST') {
            AdminController::storeTeaching($user);
            break;
        }

        http_response_code(405);
        header('Allow: GET, POST');
        exit('Méthode non autorisée.');

    case 'teaching-edit':
        if ($method !== 'GET') {
            http_response_code(405);
            header('Allow: GET');
            exit('Méthode non autorisée.');
        }

        $user = requireAuth();
        AdminController::editTeachingForm($user);
        break;

    case 'teaching-update':
        if ($method !== 'POST') {
            http_response_code(405);
            header('Allow: POST');
            exit('Méthode non autorisée.');
        }

        $user = requireAuth();
        AdminController::updateTeaching($user);
        break;

    case 'teaching-status':
        if ($method !== 'POST') {
            http_response_code(405);
            header('Allow: POST');
            exit('Méthode non autorisée.');
        }

        $user = requireAuth();
        AdminController::toggleTeachingStatus($user);
        break;


    /*
     * GESTION DES AFFECTATIONS
     */

    case 'teaching-assignments':
        if ($method !== 'GET') {
            http_response_code(405);
            header('Allow: GET');
            exit('Méthode non autorisée.');
        }

        $user = requireAuth();
        AdminController::teachingAssignments($user);
        break;

    case 'teaching-assign':
        if ($method !== 'POST') {
            http_response_code(405);
            header('Allow: POST');
            exit('Méthode non autorisée.');
        }

        $user = requireAuth();
        AdminController::assignUserToTeaching($user);
        break;

    case 'teaching-unassign':
        if ($method !== 'POST') {
            http_response_code(405);
            header('Allow: POST');
            exit('Méthode non autorisée.');
        }

        $user = requireAuth();
        AdminController::removeUserFromTeaching($user);
        break;


    /*
     * TABLEAUX DE BORD SELON LE RÔLE
     */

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
            AdminController::dashboard($user);
            break;
        }

        http_response_code(403);
        exit('Accès interdit.');


    /*
     * PAGE INEXISTANTE
     */

    default:
        http_response_code(404);
        echo 'Page introuvable.';
        break;
}
