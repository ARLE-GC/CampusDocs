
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
     * Traiter la création d'une publication.
     */
    public static function createPublication(array $user): void
    {
        self::ensureTeacher($user);

        $token = $_POST['csrf_token'] ?? null;

        if (!is_string($token) || !verifyCsrfToken($token)) {
            http_response_code(403);
            exit('Jeton de sécurité invalide. Rechargez la page.');
        }

        $title = $_POST['title'] ?? '';
        $description = $_POST['description'] ?? '';
        $resourceUrl = $_POST['resource_url'] ?? '';
        $teachingValue = $_POST['teaching_id'] ?? '';

        if (
            !is_string($title) ||
            !is_string($description) ||
            !is_string($resourceUrl) ||
            !is_string($teachingValue)
        ) {
            http_response_code(400);
            exit('Données de formulaire invalides.');
        }

        $title = trim($title);
        $description = trim($description);
        $resourceUrl = trim($resourceUrl);

        $teachingId = filter_var(
            $teachingValue,
            FILTER_VALIDATE_INT
        );

        // Validation des champs.
        if ($title === '' || strlen($title) > 255) {
            $_SESSION['flash_message'] =
                'Le titre est obligatoire et ne doit pas dépasser 255 caractères.';
            redirect('/?page=dashboard');
        }

        if ($description === '' || strlen($description) > 10000) {
            $_SESSION['flash_message'] =
                'La description est obligatoire et ne doit pas dépasser 10 000 caractères.';
            redirect('/?page=dashboard');
        }

        if (
            $resourceUrl === '' ||
            strlen($resourceUrl) > 2048 ||
            filter_var($resourceUrl, FILTER_VALIDATE_URL) === false
        ) {
            $_SESSION['flash_message'] =
                'Veuillez saisir une URL valide.';
            redirect('/?page=dashboard');
        }

        $scheme = strtolower(
            (string) parse_url($resourceUrl, PHP_URL_SCHEME)
        );

        if (!in_array($scheme, ['http', 'https'], true)) {
            $_SESSION['flash_message'] =
                'Seules les adresses HTTP et HTTPS sont autorisées.';
            redirect('/?page=dashboard');
        }

        if ($teachingId === false || $teachingId <= 0) {
            $_SESSION['flash_message'] =
                'Veuillez sélectionner un enseignement valide.';
            redirect('/?page=dashboard');
        }

        $teacherId = (int) $user['id'];

        // Vérification de l'affectation de l'enseignant.
        if (!Publication::teacherCanPublish($teacherId, $teachingId)) {
            http_response_code(403);
            exit('Vous ne pouvez pas publier dans cet enseignement.');
        }

        try {
            Publication::createForTeacher(
                $teacherId,
                $teachingId,
                $title,
                $description,
                $resourceUrl
            );

            $_SESSION['flash_message'] =
                'Votre publication a été ajoutée avec succès.';

            redirect('/?page=dashboard');
        } catch (Throwable $exception) {
            error_log(
                'CampusDocs - Erreur de création de publication : '
                . $exception->getMessage()
            );

            $_SESSION['flash_message'] =
                'Une erreur est survenue lors de la création. Veuillez réessayer.';

            redirect('/?page=dashboard');
        }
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
