<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/models/Teaching.php';
require_once dirname(__DIR__) . '/models/Publication.php';
require_once dirname(__DIR__) . '/helpers/functions.php';
require_once dirname(__DIR__) . '/helpers/csrf.php';

class TeacherController
{
    /**
     * Afficher le tableau de bord de l'enseignant.
     */
    public static function dashboard(array $user): void
    {
        self::ensureTeacher($user);

        $search = $_GET['q'] ?? '';

        if (!is_string($search)) {
            http_response_code(400);
            exit('Recherche invalide.');
        }

        $search = trim($search);

        if (strlen($search) > 100) {
            http_response_code(400);
            exit('La recherche ne doit pas dépasser 100 caractères.');
        }

        $teacherId = (int) $user['id'];

        $teachings = Teaching::findActiveForTeacher($teacherId);

        $publications = Publication::findForTeacher(
            $teacherId,
            $search
        );

        $message = $_SESSION['flash_message'] ?? null;
        unset($_SESSION['flash_message']);

        require dirname(__DIR__) . '/views/teacher/dashboard.php';
    }

    /**
     * Vérifier le rôle de l'utilisateur.
     */
    private static function ensureTeacher(array $user): void
    {
        if (($user['role'] ?? '') !== 'ENSEIGNANT') {
            http_response_code(403);
            exit('Accès interdit.');
        }
    }
}
