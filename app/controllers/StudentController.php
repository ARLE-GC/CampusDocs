<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/models/Teaching.php';
require_once dirname(__DIR__) . '/models/Publication.php';
require_once dirname(__DIR__) . '/helpers/functions.php';
require_once dirname(__DIR__) . '/helpers/csrf.php';

class StudentController
{
    public static function dashboard(array $user): void
    {
        // Vérifier le rôle de l'utilisateur.
        if (($user['role'] ?? '') !== 'ETUDIANT') {
            http_response_code(403);
            exit('Accès interdit.');
        }

        // Récupérer le terme de recherche.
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

        // Récupérer les données de l'étudiant connecté.
        $studentId = (int) $user['id'];

        $teachings = Teaching::findActiveForStudent($studentId);

        $publications = Publication::findForStudent(
            $studentId,
            $search
        );

        // Afficher le tableau de bord.
        require dirname(__DIR__) . '/views/student/dashboard.php';
    }
}
