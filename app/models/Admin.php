
<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/config/database.php';

class Admin
{
    /**
     * Statistiques générales du tableau de bord.
     */
    public static function getDashboardStats(): array
    {
        $pdo = db();

        $sql = "
            SELECT
                (SELECT COUNT(*) FROM users) AS total_users,
                (SELECT COUNT(*) FROM users WHERE is_active = 1) AS active_users,
                (SELECT COUNT(*) FROM users WHERE is_active = 0) AS inactive_users,
                (SELECT COUNT(*) FROM users WHERE role = 'ETUDIANT') AS total_students,
                (SELECT COUNT(*) FROM users WHERE role = 'ENSEIGNANT') AS total_teachers,
                (SELECT COUNT(*) FROM users WHERE role = 'ADMIN') AS total_admins,
                (SELECT COUNT(*) FROM teachings) AS total_teachings,
                (SELECT COUNT(*) FROM teachings WHERE is_active = 1) AS active_teachings,
                (SELECT COUNT(*) FROM teachings WHERE is_active = 0) AS inactive_teachings,
                (SELECT COUNT(*) FROM publications) AS total_publications
        ";

        return $pdo->query($sql)->fetch(PDO::FETCH_ASSOC) ?: [];
    }

    /**
     * Dernières publications.
     */
    public static function getRecentPublications(int $limit = 5): array
    {
        $limit = max(1, min($limit, 20));

        $sql = "
            SELECT
                p.id,
                p.title,
                p.created_at,
                t.code AS teaching_code,
                t.name AS teaching_name,
                u.first_name,
                u.last_name
            FROM publications p
            INNER JOIN teachings t ON t.id = p.teaching_id
            INNER JOIN users u ON u.id = p.author_id
            ORDER BY p.created_at DESC, p.id DESC
            LIMIT {$limit}
        ";

        return db()->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Derniers utilisateurs.
     */
    public static function getRecentUsers(int $limit = 5): array
    {
        $limit = max(1, min($limit, 20));

        $sql = "
            SELECT
                id,
                first_name,
                last_name,
                email,
                role,
                is_active,
                created_at
            FROM users
            ORDER BY created_at DESC, id DESC
            LIMIT {$limit}
        ";

        return db()->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Rechercher les utilisateurs.
     */
    public static function findUsers(string $search = ''): array
    {
        $sql = "
            SELECT
                id,
                first_name,
                last_name,
                email,
                role,
                is_active,
                created_at
            FROM users
            WHERE
                first_name LIKE :first_name
                OR last_name LIKE :last_name
                OR email LIKE :email
            ORDER BY created_at DESC, id DESC
        ";

        $term = '%' . trim($search) . '%';

        $stmt = db()->prepare($sql);
        $stmt->execute([
            'first_name' => $term,
            'last_name' => $term,
            'email' => $term,
        ]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Trouver un utilisateur par son identifiant.
     */
    public static function findUserById(int $id): ?array
    {
        $sql = "
            SELECT
                id,
                first_name,
                last_name,
                email,
                role,
                is_active,
                created_at
            FROM users
            WHERE id = :id
            LIMIT 1
        ";

        $stmt = db()->prepare($sql);
        $stmt->execute(['id' => $id]);

        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        return $user ?: null;
    }

    /**
     * Créer un utilisateur.
     */
    public static function createUser(array $data, int $actorId): int
    {
        $pdo = db();

        $passwordHash = password_hash(
            $data['password'],
            PASSWORD_DEFAULT
        );

        $pdo->beginTransaction();

        try {
            $sql = "
                INSERT INTO users (
                    first_name,
                    last_name,
                    email,
                    password_hash,
                    role,
                    is_active
                ) VALUES (
                    :first_name,
                    :last_name,
                    :email,
                    :password_hash,
                    :role,
                    1
                )
            ";

            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                'first_name' => $data['first_name'],
                'last_name' => $data['last_name'],
                'email' => strtolower(trim($data['email'])),
                'password_hash' => $passwordHash,
                'role' => $data['role'],
            ]);

            $userId = (int) $pdo->lastInsertId();

            self::writeAuditLog(
                $pdo,
                $actorId,
                'USER_CREATED',
                $userId,
                [
                    'email' => $data['email'],
                    'role' => $data['role'],
                ]
            );

            $pdo->commit();

            return $userId;

        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            throw $e;
        }
    }

    /**
     * Modifier les informations d'un utilisateur.
     */
    public static function updateUser(
        int $id,
        array $data,
        int $actorId
    ): bool {
        $pdo = db();

        $pdo->beginTransaction();

        try {
            $stmt = $pdo->prepare("
                SELECT id, role, is_active
                FROM users
                WHERE id = :id
                FOR UPDATE
            ");

            $stmt->execute(['id' => $id]);

            $currentUser = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$currentUser) {
                throw new RuntimeException(
                    'Utilisateur introuvable.'
                );
            }

            $newRole = $data['role'];

            // Empêcher un administrateur de modifier son propre rôle.
            if (
                $id === $actorId
                && $newRole !== $currentUser['role']
            ) {
                throw new RuntimeException(
                    'Vous ne pouvez pas modifier votre propre rôle.'
                );
            }

            // Empêcher la suppression du dernier administrateur actif.
            if (
                $currentUser['role'] === 'ADMIN'
                && (int) $currentUser['is_active'] === 1
                && $newRole !== 'ADMIN'
            ) {
                self::ensureAnotherActiveAdminExists($pdo);
            }

            $sql = "
                UPDATE users
                SET
                    first_name = :first_name,
                    last_name = :last_name,
                    email = :email,
                    role = :role
                WHERE id = :id
            ";

            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                'first_name' => $data['first_name'],
                'last_name' => $data['last_name'],
                'email' => strtolower(trim($data['email'])),
                'role' => $newRole,
                'id' => $id,
            ]);

            self::writeAuditLog(
                $pdo,
                $actorId,
                'USER_UPDATED',
                $id,
                [
                    'email' => $data['email'],
                    'role' => $newRole,
                ]
            );

            $pdo->commit();

            return true;

        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            throw $e;
        }
    }

    /**
     * Activer ou désactiver un compte.
     */
    public static function setUserActiveStatus(
        int $id,
        bool $active,
        int $actorId
    ): bool {
        $pdo = db();

        $pdo->beginTransaction();

        try {
            $stmt = $pdo->prepare("
                SELECT id, role, is_active
                FROM users
                WHERE id = :id
                FOR UPDATE
            ");

            $stmt->execute(['id' => $id]);

            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$user) {
                throw new RuntimeException(
                    'Utilisateur introuvable.'
                );
            }

            // Empêcher l'administrateur de désactiver son propre compte.
            if ($id === $actorId && !$active) {
                throw new RuntimeException(
                    'Vous ne pouvez pas désactiver votre propre compte.'
                );
            }

            // Vérifier qu'il restera un administrateur actif.
            if (
                !$active
                && $user['role'] === 'ADMIN'
                && (int) $user['is_active'] === 1
            ) {
                self::ensureAnotherActiveAdminExists($pdo);
            }

            $stmt = $pdo->prepare("
                UPDATE users
                SET is_active = :is_active
                WHERE id = :id
            ");

            $stmt->execute([
                'is_active' => $active ? 1 : 0,
                'id' => $id,
            ]);

            self::writeAuditLog(
                $pdo,
                $actorId,
                $active ? 'USER_ACTIVATED' : 'USER_DEACTIVATED',
                $id,
                [
                    'is_active' => $active,
                ]
            );

            $pdo->commit();

            return true;

        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            throw $e;
        }
    }

    /**
     * Vérifier qu'un autre administrateur actif existe.
     */
    private static function ensureAnotherActiveAdminExists(PDO $pdo): void
    {
        $stmt = $pdo->query("
            SELECT id
            FROM users
            WHERE role = 'ADMIN'
              AND is_active = 1
            FOR UPDATE
        ");

        $admins = $stmt->fetchAll(PDO::FETCH_COLUMN);

        if (count($admins) <= 1) {
            throw new RuntimeException(
                'Impossible : il doit rester au moins un administrateur actif.'
            );
        }
    }

    /**
     * Enregistrer une action dans les journaux d'audit.
     */
    private static function writeAuditLog(
        PDO $pdo,
        int $actorId,
        string $action,
        int $entityId,
        array $details
    ): void {
        $sql = "
            INSERT INTO audit_logs (
                actor_id,
                action,
                entity_type,
                entity_id,
                details,
                ip_address
            ) VALUES (
                :actor_id,
                :action,
                'USER',
                :entity_id,
                :details,
                :ip_address
            )
        ";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            'actor_id' => $actorId,
            'action' => $action,
            'entity_id' => $entityId,
            'details' => json_encode(
                $details,
                JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR
            ),
            'ip_address' => $_SERVER['REMOTE_ADDR'] ?? null,
        ]);
    }
}
