<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/config/database.php';

class User
{
    /**
     * Recherche un utilisateur à partir de son adresse email.
     */
    public static function findByEmail(string $email): ?array
    {
        $sql = "
            SELECT
                id,
                first_name,
                last_name,
                email,
                password_hash,
                role,
                is_active
            FROM users
            WHERE email = :email
            LIMIT 1
        ";

        $statement = db()->prepare($sql);
        $statement->execute(['email' => $email]);

        $user = $statement->fetch();

        return $user ?: null;
    }

    /**
     * Recherche un utilisateur actif par son identifiant.
     */
    public static function findActiveById(int $id): ?array
    {
        $sql = "
            SELECT
                id,
                first_name,
                last_name,
                email,
                role,
                is_active
            FROM users
            WHERE id = :id
              AND is_active = 1
            LIMIT 1
        ";

        $statement = db()->prepare($sql);
        $statement->execute(['id' => $id]);

        $user = $statement->fetch();

        return $user ?: null;
    }

    /**
     * Compte les tentatives échouées des 15 dernières minutes.
     */
    public static function countRecentFailedAttempts(
        string $email,
        string $ipAddress
    ): int {
        $sql = "
            SELECT COUNT(*)
            FROM login_attempts
            WHERE was_successful = 0
              AND attempted_at >= DATE_SUB(NOW(), INTERVAL 15 MINUTE)
              AND (
                  email = :email
                  OR ip_address = :ip_address
              )
        ";

        $statement = db()->prepare($sql);

        $statement->execute([
            'email' => $email,
            'ip_address' => $ipAddress,
        ]);

        return (int) $statement->fetchColumn();
    }

    /**
     * Enregistre une tentative de connexion.
     */
    public static function recordLoginAttempt(
        string $email,
        string $ipAddress,
        bool $successful
    ): void {
        $sql = "
            INSERT INTO login_attempts (
                email,
                ip_address,
                was_successful
            )
            VALUES (
                :email,
                :ip_address,
                :was_successful
            )
        ";

        $statement = db()->prepare($sql);

        $statement->execute([
            'email' => $email,
            'ip_address' => $ipAddress,
            'was_successful' => $successful ? 1 : 0,
        ]);
    }
}
