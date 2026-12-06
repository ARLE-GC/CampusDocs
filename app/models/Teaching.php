<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/config/database.php';

class Teaching
{
    /**
     * Récupérer les enseignements actifs d'un étudiant.
     */
    public static function findActiveForStudent(int $studentId): array
    {
        $stmt = db()->prepare("
            SELECT
                t.id,
                t.code,
                t.name,
                t.description,
                st.assigned_at
            FROM student_teachings st
            INNER JOIN teachings t ON t.id = st.teaching_id
            WHERE st.student_id = :student_id
              AND t.is_active = 1
            ORDER BY t.name ASC
        ");

        $stmt->execute(['student_id' => $studentId]);

        return $stmt->fetchAll();
    }

    /**
     * Récupérer les enseignements actifs d'un enseignant.
     */
    public static function findActiveForTeacher(int $teacherId): array
    {
        $stmt = db()->prepare("
            SELECT
                t.id,
                t.code,
                t.name,
                t.description,
                tt.assigned_at
            FROM teacher_teachings tt
            INNER JOIN teachings t ON t.id = tt.teaching_id
            WHERE tt.teacher_id = :teacher_id
              AND t.is_active = 1
            ORDER BY t.name ASC
        ");

        $stmt->execute(['teacher_id' => $teacherId]);

        return $stmt->fetchAll();
    }

    /**
     * Rechercher tous les enseignements.
     */
    public static function findAll(string $search = ''): array
    {
        $sql = "
            SELECT
                t.id,
                t.code,
                t.name,
                t.description,
                t.is_active,
                t.created_at,
                (
                    SELECT COUNT(*)
                    FROM teacher_teachings tt
                    WHERE tt.teaching_id = t.id
                ) AS teacher_count,
                (
                    SELECT COUNT(*)
                    FROM student_teachings st
                    WHERE st.teaching_id = t.id
                ) AS student_count,
                (
                    SELECT COUNT(*)
                    FROM publications p
                    WHERE p.teaching_id = t.id
                ) AS publication_count
            FROM teachings t
        ";

        $params = [];

        if (trim($search) !== '') {
            $sql .= "
                WHERE t.code LIKE :search_code
                   OR t.name LIKE :search_name
            ";

            $term = '%' . trim($search) . '%';

            $params = [
                'search_code' => $term,
                'search_name' => $term
            ];
        }

        $sql .= " ORDER BY t.name ASC";

        $stmt = db()->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll();
    }

    /**
     * Récupérer un enseignement par son identifiant.
     */
    public static function findById(int $id): ?array
    {
        $stmt = db()->prepare("
            SELECT id, code, name, description, is_active, created_at
            FROM teachings
            WHERE id = :id
            LIMIT 1
        ");

        $stmt->execute(['id' => $id]);

        $teaching = $stmt->fetch();

        return $teaching ?: null;
    }

    /**
     * Créer un enseignement.
     */
    public static function createTeaching(array $data, int $actorId): int
    {
        $code = strtoupper(trim((string) ($data['code'] ?? '')));
        $name = trim((string) ($data['name'] ?? ''));
        $description = trim((string) ($data['description'] ?? ''));

        self::validateTeachingData($code, $name);

        $pdo = db();
        $pdo->beginTransaction();

        try {
            $stmt = $pdo->prepare("
                INSERT INTO teachings (code, name, description)
                VALUES (:code, :name, :description)
            ");

            $stmt->execute([
                'code' => $code,
                'name' => $name,
                'description' => $description !== '' ? $description : null
            ]);

            $teachingId = (int) $pdo->lastInsertId();

            self::writeAuditLog(
                $pdo,
                $actorId,
                'TEACHING_CREATED',
                'teaching',
                $teachingId,
                ['code' => $code, 'name' => $name]
            );

            $pdo->commit();

            return $teachingId;
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            throw $e;
        }
    }

    /**
     * Modifier un enseignement.
     */
    public static function updateTeaching(
        int $id,
        array $data,
        int $actorId
    ): bool {
        $code = strtoupper(trim((string) ($data['code'] ?? '')));
        $name = trim((string) ($data['name'] ?? ''));
        $description = trim((string) ($data['description'] ?? ''));

        self::validateTeachingData($code, $name);

        $pdo = db();
        $pdo->beginTransaction();

        try {
            $stmt = $pdo->prepare("
                SELECT id
                FROM teachings
                WHERE id = :id
                FOR UPDATE
            ");

            $stmt->execute(['id' => $id]);

            if (!$stmt->fetch()) {
                throw new RuntimeException('Enseignement introuvable.');
            }

            $stmt = $pdo->prepare("
                UPDATE teachings
                SET code = :code,
                    name = :name,
                    description = :description
                WHERE id = :id
            ");

            $stmt->execute([
                'code' => $code,
                'name' => $name,
                'description' => $description !== '' ? $description : null,
                'id' => $id
            ]);

            self::writeAuditLog(
                $pdo,
                $actorId,
                'TEACHING_UPDATED',
                'teaching',
                $id,
                ['code' => $code, 'name' => $name]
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
     * Activer ou désactiver un enseignement.
     */
    public static function setTeachingActiveStatus(
        int $id,
        bool $active,
        int $actorId
    ): bool {
        $pdo = db();
        $pdo->beginTransaction();

        try {
            $stmt = $pdo->prepare("
                SELECT id
                FROM teachings
                WHERE id = :id
                FOR UPDATE
            ");

            $stmt->execute(['id' => $id]);

            if (!$stmt->fetch()) {
                throw new RuntimeException('Enseignement introuvable.');
            }

            $stmt = $pdo->prepare("
                UPDATE teachings
                SET is_active = :is_active
                WHERE id = :id
            ");

            $stmt->execute([
                'is_active' => $active ? 1 : 0,
                'id' => $id
            ]);

            self::writeAuditLog(
                $pdo,
                $actorId,
                $active ? 'TEACHING_ACTIVATED' : 'TEACHING_DEACTIVATED',
                'teaching',
                $id,
                ['is_active' => $active]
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
     * Récupérer les affectations d'un enseignement.
     *
     * Retourne une liste unique contenant les étudiants
     * et les enseignants avec leur rôle.
     */
    public static function getAssignments(int $teachingId): array
    {
        $stmt = db()->prepare("
            SELECT
                u.id,
                u.first_name,
                u.last_name,
                u.email,
                u.is_active,
                'ENSEIGNANT' AS role,
                tt.assigned_at
            FROM teacher_teachings tt
            INNER JOIN users u ON u.id = tt.teacher_id
            WHERE tt.teaching_id = :teacher_teaching_id

            UNION ALL

            SELECT
                u.id,
                u.first_name,
                u.last_name,
                u.email,
                u.is_active,
                'ETUDIANT' AS role,
                st.assigned_at
            FROM student_teachings st
            INNER JOIN users u ON u.id = st.student_id
            WHERE st.teaching_id = :student_teaching_id

            ORDER BY last_name ASC, first_name ASC
        ");

        $stmt->execute([
            'teacher_teaching_id' => $teachingId,
            'student_teaching_id' => $teachingId
        ]);

        return $stmt->fetchAll();
    }

    /**
     * Récupérer les utilisateurs actifs non encore affectés.
     */
    public static function getAvailableUsers(int $teachingId): array
    {
        $stmt = db()->prepare("
            SELECT
                u.id,
                u.first_name,
                u.last_name,
                u.email,
                u.role,
                u.is_active
            FROM users u
            WHERE u.is_active = 1
              AND u.role IN ('ETUDIANT', 'ENSEIGNANT')
              AND (
                  (
                      u.role = 'ENSEIGNANT'
                      AND NOT EXISTS (
                          SELECT 1
                          FROM teacher_teachings tt
                          WHERE tt.teacher_id = u.id
                            AND tt.teaching_id = :teacher_teaching_id
                      )
                  )
                  OR
                  (
                      u.role = 'ETUDIANT'
                      AND NOT EXISTS (
                          SELECT 1
                          FROM student_teachings st
                          WHERE st.student_id = u.id
                            AND st.teaching_id = :student_teaching_id
                      )
                  )
              )
            ORDER BY u.last_name ASC, u.first_name ASC
        ");

        $stmt->execute([
            'teacher_teaching_id' => $teachingId,
            'student_teaching_id' => $teachingId
        ]);

        return $stmt->fetchAll();
    }

    /**
     * Affecter un enseignant ou un étudiant.
     */
    public static function assignUser(
        int $teachingId,
        int $userId,
        string $role,
        int $actorId
    ): bool {
        if (!in_array($role, ['ENSEIGNANT', 'ETUDIANT'], true)) {
            throw new InvalidArgumentException(
                "Rôle d'affectation invalide."
            );
        }

        $pdo = db();
        $pdo->beginTransaction();

        try {
            $stmt = $pdo->prepare("
                SELECT id
                FROM teachings
                WHERE id = :id
                  AND is_active = 1
                FOR UPDATE
            ");

            $stmt->execute(['id' => $teachingId]);

            if (!$stmt->fetch()) {
                throw new RuntimeException(
                    'Enseignement introuvable ou désactivé.'
                );
            }

            $stmt = $pdo->prepare("
                SELECT id
                FROM users
                WHERE id = :id
                  AND role = :role
                  AND is_active = 1
                FOR UPDATE
            ");

            $stmt->execute([
                'id' => $userId,
                'role' => $role
            ]);

            if (!$stmt->fetch()) {
                throw new RuntimeException(
                    'Utilisateur introuvable, inactif ou avec un rôle incorrect.'
                );
            }

            if ($role === 'ENSEIGNANT') {
                $stmt = $pdo->prepare("
                    INSERT IGNORE INTO teacher_teachings
                        (teacher_id, teaching_id)
                    VALUES (:user_id, :teaching_id)
                ");
            } else {
                $stmt = $pdo->prepare("
                    INSERT IGNORE INTO student_teachings
                        (student_id, teaching_id)
                    VALUES (:user_id, :teaching_id)
                ");
            }

            $stmt->execute([
                'user_id' => $userId,
                'teaching_id' => $teachingId
            ]);

            $created = $stmt->rowCount() > 0;

            if ($created) {
                self::writeAuditLog(
                    $pdo,
                    $actorId,
                    'USER_ASSIGNED_TO_TEACHING',
                    'teaching',
                    $teachingId,
                    [
                        'user_id' => $userId,
                        'role' => $role
                    ]
                );
            }

            $pdo->commit();

            return $created;
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            throw $e;
        }
    }

    
/**
 * Retirer un enseignant ou un étudiant d'un enseignement.
 */
public static function removeUserAssignment(
    int $teachingId,
    int $userId,
    string $role,
    int $actorId
): bool {
    if (!in_array($role, ['ENSEIGNANT', 'ETUDIANT'], true)) {
        throw new InvalidArgumentException(
            "Rôle d'affectation invalide."
        );
    }

    $pdo = db();
    $pdo->beginTransaction();

    try {
        // Vérifier que l'enseignement existe.
        $stmt = $pdo->prepare("
            SELECT id
            FROM teachings
            WHERE id = :id
            FOR UPDATE
        ");

        $stmt->execute(['id' => $teachingId]);

        if (!$stmt->fetch()) {
            throw new RuntimeException('Enseignement introuvable.');
        }

        // Vérifier que l'utilisateur existe et possède le bon rôle.
        $stmt = $pdo->prepare("
            SELECT id
            FROM users
            WHERE id = :id
              AND role = :role
            FOR UPDATE
        ");

        $stmt->execute([
            'id' => $userId,
            'role' => $role
        ]);

        if (!$stmt->fetch()) {
            throw new RuntimeException(
                'Utilisateur introuvable ou rôle incorrect.'
            );
        }

        // Supprimer l'affectation correspondante.
        if ($role === 'ENSEIGNANT') {
            $stmt = $pdo->prepare("
                DELETE FROM teacher_teachings
                WHERE teacher_id = :user_id
                  AND teaching_id = :teaching_id
            ");
        } else {
            $stmt = $pdo->prepare("
                DELETE FROM student_teachings
                WHERE student_id = :user_id
                  AND teaching_id = :teaching_id
            ");
        }

        $stmt->execute([
            'user_id' => $userId,
            'teaching_id' => $teachingId
        ]);

        $removed = $stmt->rowCount() > 0;

        if ($removed) {
            self::writeAuditLog(
                $pdo,
                $actorId,
                'USER_REMOVED_FROM_TEACHING',
                'teaching',
                $teachingId,
                [
                    'user_id' => $userId,
                    'role' => $role
                ]
            );
        }

        $pdo->commit();

        return $removed;

    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        throw $e;
    }
}

    /**
     * Valider les données d'un enseignement.
     */
    private static function validateTeachingData(
        string $code,
        string $name
    ): void {
        if ($code === '' || strlen($code) > 50) {
            throw new InvalidArgumentException(
                'Le code est obligatoire et ne doit pas dépasser 50 caractères.'
            );
        }

        if ($name === '' || mb_strlen($name) > 150) {
            throw new InvalidArgumentException(
                'Le nom est obligatoire et ne doit pas dépasser 150 caractères.'
            );
        }
    }

    /**
     * Enregistrer une action dans le journal d'audit.
     */
    private static function writeAuditLog(
        PDO $pdo,
        int $actorId,
        string $action,
        string $entityType,
        ?int $entityId,
        array $details = []
    ): void {
        $stmt = $pdo->prepare("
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
                :entity_type,
                :entity_id,
                :details,
                :ip_address
            )
        ");

        $stmt->execute([
            'actor_id' => $actorId,
            'action' => $action,
            'entity_type' => $entityType,
            'entity_id' => $entityId,
            'details' => json_encode(
                $details,
                JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR
            ),
            'ip_address' => $_SERVER['REMOTE_ADDR'] ?? null
        ]);
    }
}
