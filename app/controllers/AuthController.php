<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/models/User.php';
require_once dirname(__DIR__) . '/helpers/functions.php';
require_once dirname(__DIR__) . '/helpers/csrf.php';

class AuthController
{
    /**
     * Affiche le formulaire de connexion.
     */
    public static function showLogin(): void
    {
        $error = $_SESSION['flash_error'] ?? null;
        unset($_SESSION['flash_error']);

        require dirname(__DIR__) . '/views/auth/login.php';
    }

    /**
     * Traite le formulaire de connexion.
     */
    public static function login(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Méthode non autorisée.');
        }

        // Vérification du jeton CSRF.
        $token = $_POST['csrf_token'] ?? null;

        if (!is_string($token) || !verifyCsrfToken($token)) {
            http_response_code(403);
            exit('Requête invalide. Veuillez actualiser la page.');
        }

        // Récupération et normalisation des données.
        $email = strtolower(trim((string) ($_POST['email'] ?? '')));
        $password = (string) ($_POST['password'] ?? '');
        $ipAddress = clientIp();

        if (
            $email === '' ||
            strlen($email) > 190 ||
            !filter_var($email, FILTER_VALIDATE_EMAIL) ||
            $password === '' ||
            strlen($password) > 4096
        ) {
            $_SESSION['flash_error'] = 'Adresse e-mail ou mot de passe incorrect.';
            redirect('/?page=login');
        }

        // Limitation des tentatives : 5 échecs sur 15 minutes.
        if (User::countRecentFailedAttempts($email, $ipAddress) >= 5) {
            $_SESSION['flash_error'] =
                'Trop de tentatives. Réessayez dans quelques minutes.';

            redirect('/?page=login');
        }

        // Recherche du compte.
        $user = User::findByEmail($email);

        // Même message pour un compte inconnu, désactivé ou un mauvais mot de passe.
        if (
            $user === null ||
            (int) $user['is_active'] !== 1 ||
            !password_verify($password, $user['password_hash'])
        ) {
            User::recordLoginAttempt($email, $ipAddress, false);

            $_SESSION['flash_error'] =
                'Adresse e-mail ou mot de passe incorrect.';

            redirect('/?page=login');
        }

        // Enregistrement de la tentative réussie.
        User::recordLoginAttempt($email, $ipAddress, true);

        // Renouvellement de l'identifiant de session.
        session_regenerate_id(true);

        // Le jeton CSRF précédent ne doit plus être réutilisé.
        unset($_SESSION['csrf_token']);

        // Stockage des informations utiles, sans le mot de passe.
        $_SESSION['user'] = [
            'id' => (int) $user['id'],
            'first_name' => $user['first_name'],
            'last_name' => $user['last_name'],
            'email' => $user['email'],
            'role' => $user['role'],
        ];

        redirect('/?page=dashboard');
    }

    /**
     * Déconnecte l'utilisateur.
     */
    public static function logout(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Méthode non autorisée.');
        }

        $token = $_POST['csrf_token'] ?? null;

        if (!is_string($token) || !verifyCsrfToken($token)) {
            http_response_code(403);
            exit('Requête invalide.');
        }

        // Suppression des données de session.
        $_SESSION = [];

        // Suppression du cookie de session.
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();

            setcookie(
                session_name(),
                '',
                [
                    'expires' => time() - 42000,
                    'path' => $params['path'],
                    'domain' => $params['domain'],
                    'secure' => $params['secure'],
                    'httponly' => $params['httponly'],
                    'samesite' => $params['samesite'] ?? 'Lax',
                ]
            );
        }

        session_destroy();

        redirect('/?page=login');
    }
}
