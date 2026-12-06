
<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/models/Admin.php';
require_once dirname(__DIR__) . '/models/Teaching.php';
require_once dirname(__DIR__) . '/helpers/functions.php';
require_once dirname(__DIR__) . '/helpers/csrf.php';

class AdminController
{
    /**
     * Vérifier que l'utilisateur connecté est administrateur.
     */
    private static function ensureAdmin(array $user): void
    {
        if (($user['role'] ?? '') !== 'ADMIN') {
            http_response_code(403);
            exit('Accès interdit.');
        }
    }

    /**
     * Vérifier la méthode POST et le jeton CSRF.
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
            exit('Jeton de sécurité invalide.');
        }
    }

    /**
     * Déterminer si une erreur PDO correspond à une violation
     * de contrainte SQL (SQLSTATE 23000).
     */
    private static function isIntegrityConstraintViolation(PDOException $e): bool
    {
        return isset($e->errorInfo[0])
            && $e->errorInfo[0] === '23000';
    }

    /**
     * Valider les données communes d'un utilisateur.
     */
    private static function validateUserData(): array
    {
        $firstName = trim((string) ($_POST['first_name'] ?? ''));
        $lastName = trim((string) ($_POST['last_name'] ?? ''));
        $email = strtolower(trim((string) ($_POST['email'] ?? '')));
        $role = trim((string) ($_POST['role'] ?? ''));

        if (
            $firstName === ''
            || $lastName === ''
            || $email === ''
            || $role === ''
        ) {
            throw new InvalidArgumentException(
                'Tous les champs obligatoires doivent être renseignés.'
            );
        }

        if (
            mb_strlen($firstName) > 100
            || mb_strlen($lastName) > 100
        ) {
            throw new InvalidArgumentException(
                'Le prénom et le nom ne doivent pas dépasser 100 caractères.'
            );
        }

        if (
            mb_strlen($email) > 190
            || !filter_var($email, FILTER_VALIDATE_EMAIL)
        ) {
            throw new InvalidArgumentException('Adresse e-mail invalide.');
        }

        $allowedRoles = ['ETUDIANT', 'ENSEIGNANT', 'ADMIN'];

        if (!in_array($role, $allowedRoles, true)) {
            throw new InvalidArgumentException(
                'Le rôle sélectionné est invalide.'
            );
        }

        return [
            'first_name' => $firstName,
            'last_name' => $lastName,
            'email' => $email,
            'role' => $role,
        ];
    }

    /**
     * Valider les données d'un enseignement.
     */
    private static function validateTeachingData(): array
    {
        $code = strtoupper(trim((string) ($_POST['code'] ?? '')));
        $name = trim((string) ($_POST['name'] ?? ''));
        $description = trim((string) ($_POST['description'] ?? ''));

        if ($code === '' || $name === '') {
            throw new InvalidArgumentException(
                'Le code et le nom de l’enseignement sont obligatoires.'
            );
        }

        if (strlen($code) > 50 || mb_strlen($name) > 150) {
            throw new InvalidArgumentException(
                'Le code ou le nom dépasse la longueur autorisée.'
            );
        }

        return [
            'code' => $code,
            'name' => $name,
            'description' => $description,
        ];
    }

    /**
     * Valider un identifiant positif transmis par GET ou POST.
     */
    private static function getPositiveId(string $source, string $key): ?int
    {
        $value = $source === 'POST'
            ? ($_POST[$key] ?? null)
            : ($_GET[$key] ?? null);

        $id = filter_var($value, FILTER_VALIDATE_INT);

        return $id !== false && $id !== null && $id > 0
            ? $id
            : null;
    }

    /**
     * Tableau de bord administrateur.
     */
    public static function dashboard(array $user): void
    {
        self::ensureAdmin($user);

        $stats = Admin::getDashboardStats();
        $recentPublications = Admin::getRecentPublications();
        $recentUsers = Admin::getRecentUsers();

        require dirname(__DIR__) . '/views/admin/dashboard.php';
    }

    /* =====================================================
       GESTION DES UTILISATEURS
       ===================================================== */

    /**
     * Afficher la liste des utilisateurs.
     */
    public static function users(array $user): void
    {
        self::ensureAdmin($user);

        $search = trim((string) ($_GET['search'] ?? ''));
        $users = Admin::findUsers($search);

        require dirname(__DIR__) . '/views/admin/users.php';
    }

    /**
     * Afficher le formulaire de création d'utilisateur.
     */
    public static function createUserForm(array $user): void
    {
        self::ensureAdmin($user);

        require dirname(__DIR__) . '/views/admin/user-create.php';
    }

    /**
     * Enregistrer un nouvel utilisateur.
     */
    public static function storeUser(array $user): void
    {
        self::ensureAdmin($user);
        self::verifyPostCsrf();

        try {
            $data = self::validateUserData();
            $password = (string) ($_POST['password'] ?? '');

            if (strlen($password) < 12) {
                throw new InvalidArgumentException(
                    'Le mot de passe doit contenir au moins 12 caractères.'
                );
            }

            $data['password'] = $password;

            Admin::createUser($data, (int) $user['id']);

            $_SESSION['flash_success'] =
                'Le compte utilisateur a été créé.';

            redirect('/?page=users');

        } catch (PDOException $e) {
            if (self::isIntegrityConstraintViolation($e)) {
                $_SESSION['flash_error'] =
                    'Cette adresse e-mail est déjà utilisée.';
            } else {
                error_log('Erreur création utilisateur : ' . $e->getMessage());
                $_SESSION['flash_error'] =
                    'Une erreur est survenue lors de la création du compte.';
            }

            redirect('/?page=user-create');

        } catch (InvalidArgumentException | RuntimeException $e) {
            $_SESSION['flash_error'] = $e->getMessage();
            redirect('/?page=user-create');
        }
    }

    /**
     * Afficher le formulaire de modification d'utilisateur.
     */
    public static function editUserForm(array $user): void
    {
        self::ensureAdmin($user);

        $id = self::getPositiveId('GET', 'id');

        if ($id === null) {
            $_SESSION['flash_error'] = 'Identifiant utilisateur invalide.';
            redirect('/?page=users');
        }

        $targetUser = Admin::findUserById($id);

        if ($targetUser === null) {
            $_SESSION['flash_error'] = 'Utilisateur introuvable.';
            redirect('/?page=users');
        }

        require dirname(__DIR__) . '/views/admin/user-edit.php';
    }

    /**
     * Enregistrer les modifications d'un utilisateur.
     */
    public static function updateUser(array $user): void
    {
        self::ensureAdmin($user);
        self::verifyPostCsrf();

        $id = self::getPositiveId('POST', 'id');

        if ($id === null) {
            $_SESSION['flash_error'] = 'Identifiant utilisateur invalide.';
            redirect('/?page=users');
        }

        try {
            $data = self::validateUserData();

            Admin::updateUser(
                $id,
                $data,
                (int) $user['id']
            );

            $_SESSION['flash_success'] =
                'Les informations de l’utilisateur ont été modifiées.';

            redirect('/?page=users');

        } catch (PDOException $e) {
            if (self::isIntegrityConstraintViolation($e)) {
                $_SESSION['flash_error'] =
                    'Cette adresse e-mail est déjà utilisée.';
            } else {
                error_log('Erreur modification utilisateur : ' . $e->getMessage());
                $_SESSION['flash_error'] =
                    'Une erreur est survenue lors de la modification.';
            }

            redirect('/?page=user-edit&id=' . $id);

        } catch (InvalidArgumentException | RuntimeException $e) {
            $_SESSION['flash_error'] = $e->getMessage();
            redirect('/?page=user-edit&id=' . $id);
        }
    }

    /**
     * Activer ou désactiver un compte utilisateur.
     */
    public static function toggleUserStatus(array $user): void
    {
        self::ensureAdmin($user);
        self::verifyPostCsrf();

        $id = self::getPositiveId('POST', 'id');
        $activeValue = $_POST['is_active'] ?? null;

        if (
            $id === null
            || !in_array($activeValue, ['0', '1', 0, 1], true)
        ) {
            $_SESSION['flash_error'] = 'Données de modification invalides.';
            redirect('/?page=users');
        }

        try {
            Admin::setUserActiveStatus(
                $id,
                (int) $activeValue === 1,
                (int) $user['id']
            );

            $_SESSION['flash_success'] =
                (int) $activeValue === 1
                ? 'Le compte utilisateur a été activé.'
                : 'Le compte utilisateur a été désactivé.';

        } catch (PDOException $e) {
            error_log('Erreur changement statut utilisateur : ' . $e->getMessage());
            $_SESSION['flash_error'] =
                'Une erreur est survenue lors du changement de statut.';

        } catch (RuntimeException $e) {
            $_SESSION['flash_error'] = $e->getMessage();
        }

        redirect('/?page=users');
    }

    /* =====================================================
       GESTION DES ENSEIGNEMENTS
       ===================================================== */

    /**
     * Afficher la liste des enseignements.
     */
    public static function teachings(array $user): void
    {
        self::ensureAdmin($user);

        $search = trim((string) ($_GET['search'] ?? ''));
        $teachings = Teaching::findAll($search);

        require dirname(__DIR__) . '/views/admin/teachings.php';
    }

    /**
     * Afficher le formulaire de création d'enseignement.
     */
    public static function createTeachingForm(array $user): void
    {
        self::ensureAdmin($user);

        require dirname(__DIR__) . '/views/admin/teaching-create.php';
    }

    /**
     * Enregistrer un nouvel enseignement.
     */
    public static function storeTeaching(array $user): void
    {
        self::ensureAdmin($user);
        self::verifyPostCsrf();

        try {
            $data = self::validateTeachingData();

            Teaching::createTeaching(
                $data,
                (int) $user['id']
            );

            $_SESSION['flash_success'] =
                'L’enseignement a été créé avec succès.';

            redirect('/?page=teachings');

        } catch (PDOException $e) {
            if (self::isIntegrityConstraintViolation($e)) {
                $_SESSION['flash_error'] =
                    'Ce code d’enseignement existe déjà.';
            } else {
                error_log('Erreur création enseignement : ' . $e->getMessage());
                $_SESSION['flash_error'] =
                    'Une erreur est survenue lors de la création.';
            }

            redirect('/?page=teaching-create');

        } catch (InvalidArgumentException | RuntimeException $e) {
            $_SESSION['flash_error'] = $e->getMessage();
            redirect('/?page=teaching-create');
        }
    }

    /**
     * Afficher le formulaire de modification.
     */
    public static function editTeachingForm(array $user): void
    {
        self::ensureAdmin($user);

        $id = self::getPositiveId('GET', 'id');

        if ($id === null) {
            $_SESSION['flash_error'] = 'Identifiant invalide.';
            redirect('/?page=teachings');
        }

        $teaching = Teaching::findById($id);

        if ($teaching === null) {
            $_SESSION['flash_error'] = 'Enseignement introuvable.';
            redirect('/?page=teachings');
        }

        require dirname(__DIR__) . '/views/admin/teaching-edit.php';
    }

    /**
     * Enregistrer les modifications d'un enseignement.
     */
    public static function updateTeaching(array $user): void
    {
        self::ensureAdmin($user);
        self::verifyPostCsrf();

        $id = self::getPositiveId('POST', 'id');

        if ($id === null) {
            $_SESSION['flash_error'] = 'Identifiant invalide.';
            redirect('/?page=teachings');
        }

        try {
            $data = self::validateTeachingData();

            Teaching::updateTeaching(
                $id,
                $data,
                (int) $user['id']
            );

            $_SESSION['flash_success'] =
                'L’enseignement a été modifié avec succès.';

        } catch (PDOException $e) {
            if (self::isIntegrityConstraintViolation($e)) {
                $_SESSION['flash_error'] =
                    'Ce code d’enseignement est déjà utilisé.';
            } else {
                error_log('Erreur modification enseignement : ' . $e->getMessage());
                $_SESSION['flash_error'] =
                    'Une erreur est survenue lors de la modification.';
            }

        } catch (InvalidArgumentException | RuntimeException $e) {
            $_SESSION['flash_error'] = $e->getMessage();
        }

        redirect('/?page=teaching-edit&id=' . $id);
    }

    /**
     * Activer ou désactiver un enseignement.
     */
    public static function toggleTeachingStatus(array $user): void
    {
        self::ensureAdmin($user);
        self::verifyPostCsrf();

        $id = self::getPositiveId('POST', 'id');
        $activeValue = $_POST['is_active'] ?? null;

        if (
            $id === null
            || !in_array($activeValue, ['0', '1', 0, 1], true)
        ) {
            $_SESSION['flash_error'] = 'Données de modification invalides.';
            redirect('/?page=teachings');
        }

        try {
            Teaching::setTeachingActiveStatus(
                $id,
                (int) $activeValue === 1,
                (int) $user['id']
            );

            $_SESSION['flash_success'] =
                (int) $activeValue === 1
                ? 'L’enseignement a été activé.'
                : 'L’enseignement a été désactivé.';

        } catch (PDOException $e) {
            error_log('Erreur statut enseignement : ' . $e->getMessage());
            $_SESSION['flash_error'] =
                'Une erreur est survenue lors du changement de statut.';

        } catch (RuntimeException $e) {
            $_SESSION['flash_error'] = $e->getMessage();
        }

        redirect('/?page=teachings');
    }

    /* =====================================================
       GESTION DES AFFECTATIONS
       ===================================================== */

    /**
     * Afficher les affectations d'un enseignement.
     */
    public static function teachingAssignments(array $user): void
    {
        self::ensureAdmin($user);

        $id = self::getPositiveId('GET', 'id');

        if ($id === null) {
            $_SESSION['flash_error'] = 'Identifiant invalide.';
            redirect('/?page=teachings');
        }

        $teaching = Teaching::findById($id);

        if ($teaching === null) {
            $_SESSION['flash_error'] = 'Enseignement introuvable.';
            redirect('/?page=teachings');
        }

        $assignments = Teaching::getAssignments($id);
        $users = Teaching::getAvailableUsers($id);

        require dirname(__DIR__) . '/views/admin/teaching-assignments.php';
    }

    /**
     * Affecter un étudiant ou un enseignant.
     */
    public static function assignUserToTeaching(array $user): void
    {
        self::ensureAdmin($user);
        self::verifyPostCsrf();

        $teachingId = self::getPositiveId('POST', 'teaching_id');
        $userId = self::getPositiveId('POST', 'user_id');
        $role = (string) ($_POST['role'] ?? '');

        if (
            $teachingId === null
            || $userId === null
            || !in_array($role, ['ETUDIANT', 'ENSEIGNANT'], true)
        ) {
            $_SESSION['flash_error'] = 'Données d’affectation invalides.';
            redirect('/?page=teachings');
        }

        try {
            $created = Teaching::assignUser(
                $teachingId,
                $userId,
                $role,
                (int) $user['id']
            );

            $_SESSION['flash_success'] = $created
                ? 'L’utilisateur a été affecté à l’enseignement.'
                : 'Cet utilisateur est déjà affecté à cet enseignement.';

        } catch (PDOException $e) {
            error_log('Erreur affectation : ' . $e->getMessage());
            $_SESSION['flash_error'] =
                'Une erreur est survenue lors de l’affectation.';

        } catch (InvalidArgumentException | RuntimeException $e) {
            $_SESSION['flash_error'] = $e->getMessage();
        }

        redirect('/?page=teaching-assignments&id=' . $teachingId);
    }

    /**
     * Retirer un étudiant ou un enseignant d'un enseignement.
     */
    public static function removeUserFromTeaching(array $user): void
    {
        self::ensureAdmin($user);
        self::verifyPostCsrf();

        $teachingId = self::getPositiveId('POST', 'teaching_id');
        $userId = self::getPositiveId('POST', 'user_id');
        $role = (string) ($_POST['role'] ?? '');

        if (
            $teachingId === null
            || $userId === null
            || !in_array($role, ['ETUDIANT', 'ENSEIGNANT'], true)
        ) {
            $_SESSION['flash_error'] = 'Données de retrait invalides.';
            redirect('/?page=teachings');
        }

        try {
            $removed = Teaching::removeUserAssignment(
                $teachingId,
                $userId,
                $role,
                (int) $user['id']
            );

            $_SESSION['flash_success'] = $removed
                ? 'L’affectation a été supprimée.'
                : 'Aucune affectation correspondante n’a été trouvée.';

        } catch (PDOException $e) {
            error_log('Erreur retrait affectation : ' . $e->getMessage());
            $_SESSION['flash_error'] =
                'Une erreur est survenue lors du retrait.';

        } catch (InvalidArgumentException | RuntimeException $e) {
            $_SESSION['flash_error'] = $e->getMessage();
        }

        redirect('/?page=teaching-assignments&id=' . $teachingId);
    }
}
