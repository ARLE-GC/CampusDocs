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
        self::verifyPostCsrf();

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

        $error = self::validatePublicationData(
            $title,
            $description,
            $resourceUrl,
            $teachingId
        );

        if ($error !== null) {
            $_SESSION['flash_message'] = $error;
            redirect('/?page=dashboard');
        }

        $teacherId = (int) $user['id'];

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

        } catch (Throwable $exception) {
            error_log(
                'CampusDocs - Erreur de création de publication : '
                . $exception->getMessage()
            );

            $_SESSION['flash_message'] =
                'Une erreur est survenue lors de la création. Veuillez réessayer.';
        }

        redirect('/?page=dashboard');
    }

    /**
     * Afficher le formulaire de modification.
     * Cette méthode accepte uniquement GET.
     */
    public static function editPublication(array $user): void
    {
        self::ensureTeacher($user);

        if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
            http_response_code(405);
            header('Allow: GET');
            exit('Méthode non autorisée.');
        }

        $publicationId = filter_var(
            $_GET['id'] ?? null,
            FILTER_VALIDATE_INT
        );

        if ($publicationId === false || $publicationId <= 0) {
            http_response_code(400);
            exit('Identifiant de publication invalide.');
        }

        $teacherId = (int) $user['id'];

        // Seules les publications de cet enseignant
        // dans ses enseignements actifs sont accessibles.
        $publications = Publication::findForTeacher($teacherId);

        $publication = null;

        foreach ($publications as $item) {
            if ((int) $item['id'] === $publicationId) {
                $publication = $item;
                break;
            }
        }

        if ($publication === null) {
            http_response_code(404);
            exit('Publication introuvable ou accès interdit.');
        }

        $teachings = Teaching::findActiveForTeacher($teacherId);

        $message = $_SESSION['flash_message'] ?? null;
        unset($_SESSION['flash_message']);

        require dirname(__DIR__) . '/views/teacher/edit-publication.php';
    }

    /**
     * Enregistrer les modifications d'une publication.
     * Cette méthode accepte uniquement POST.
     */
    public static function updatePublication(array $user): void
    {
        self::ensureTeacher($user);
        self::verifyPostCsrf();

        $publicationId = filter_var(
            $_POST['publication_id'] ?? null,
            FILTER_VALIDATE_INT
        );

        if ($publicationId === false || $publicationId <= 0) {
            http_response_code(400);
            exit('Identifiant de publication invalide.');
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

        $error = self::validatePublicationData(
            $title,
            $description,
            $resourceUrl,
            $teachingId
        );

        if ($error !== null) {
            $_SESSION['flash_message'] = $error;

            redirect(
                '/?page=publication-edit&id=' . $publicationId
            );
        }

        $teacherId = (int) $user['id'];

        try {
            $updated = Publication::updateForTeacher(
                $publicationId,
                $teacherId,
                $teachingId,
                $title,
                $description,
                $resourceUrl
            );

            if (!$updated) {
                http_response_code(404);
                exit('Publication introuvable ou accès interdit.');
            }

            $_SESSION['flash_message'] =
                'Votre publication a été modifiée avec succès.';

        } catch (Throwable $exception) {
            error_log(
                'CampusDocs - Erreur de modification de publication : '
                . $exception->getMessage()
            );

            $_SESSION['flash_message'] =
                'Modification impossible. Vérifiez vos droits et réessayez.';
        }

        redirect('/?page=dashboard');
    }

    /**
     * Supprimer une publication.
     * Cette méthode accepte uniquement POST.
     */
    public static function deletePublication(array $user): void
    {
        self::ensureTeacher($user);
        self::verifyPostCsrf();

        $publicationId = filter_var(
            $_POST['publication_id'] ?? null,
            FILTER_VALIDATE_INT
        );

        if ($publicationId === false || $publicationId <= 0) {
            http_response_code(400);
            exit('Identifiant de publication invalide.');
        }

        $teacherId = (int) $user['id'];

        try {
            $deleted = Publication::deleteForTeacher(
                $publicationId,
                $teacherId
            );

            if (!$deleted) {
                $_SESSION['flash_message'] =
                    'Publication introuvable ou suppression non effectuée.';
            } else {
                $_SESSION['flash_message'] =
                    'Votre publication a été supprimée avec succès.';
            }

        } catch (Throwable $exception) {
            error_log(
                'CampusDocs - Erreur de suppression de publication : '
                . $exception->getMessage()
            );

            $_SESSION['flash_message'] =
                'Suppression impossible. Vérifiez vos droits et réessayez.';
        }

        redirect('/?page=dashboard');
    }

    /**
     * Vérifier les champs d'une publication.
     */
    private static function validatePublicationData(
        string $title,
        string $description,
        string $resourceUrl,
        mixed $teachingId
    ): ?string {
        if ($title === '' || strlen($title) > 255) {
            return 'Le titre est obligatoire et ne doit pas dépasser 255 caractères.';
        }

        if ($description === '' || strlen($description) > 10000) {
            return 'La description est obligatoire et ne doit pas dépasser 10 000 caractères.';
        }

        if (
            $resourceUrl === '' ||
            strlen($resourceUrl) > 2048 ||
            filter_var($resourceUrl, FILTER_VALIDATE_URL) === false
        ) {
            return 'Veuillez saisir une URL valide.';
        }

        $scheme = strtolower(
            (string) parse_url($resourceUrl, PHP_URL_SCHEME)
        );

        if (!in_array($scheme, ['http', 'https'], true)) {
            return 'Seules les adresses HTTP et HTTPS sont autorisées.';
        }

        if (
            !is_int($teachingId) ||
            $teachingId <= 0
        ) {
            return 'Veuillez sélectionner un enseignement valide.';
        }

        return null;
    }

    /**
     * Vérifier la présence et la validité du jeton CSRF.
     */
    private static function verifyPostCsrf(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            header('Allow: POST');
            exit('Méthode non autorisée.');
        }

        $token = $_POST['csrf_token'] ?? null;

        if (!is_string($token) || !verifyCsrfToken($token)) {
            http_response_code(403);
            exit('Jeton de sécurité invalide. Rechargez la page.');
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
