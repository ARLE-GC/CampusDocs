<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/config/database.php';

class Publication
{
    /**
     * Récupérer les publications accessibles à un étudiant.
     */
    public static function findForStudent(
        int $studentId,
        string $search = ''
    ): array {
        $sql = "
            SELECT
                p.id,
                p.title,
                p.description,
                p.resource_url,
                p.created_at,
                t.id AS teaching_id,
                t.code AS teaching_code,
                t.name AS teaching_name,
                u.first_name AS author_first_name,
                u.last_name AS author_last_name
            FROM publications p
            INNER JOIN teachings t ON t.id = p.teaching_id
            INNER JOIN student_teachings st ON st.teaching_id = t.id
            INNER JOIN users u ON u.id = p.author_id
            WHERE st.student_id = :student_id
              AND t.is_active = 1
        ";

        $params = ['student_id' => $studentId];

        if ($search !== '') {
            $sql .= "
                AND (
                    p.title LIKE :title
                    OR p.description LIKE :description
                    OR t.name LIKE :teaching_name
                    OR t.code LIKE :teaching_code
                )
            ";

            $term = '%' . $search . '%';

            $params += [
                'title' => $term,
                'description' => $term,
                'teaching_name' => $term,
                'teaching_code' => $term
            ];
        }

        $sql .= " ORDER BY p.created_at DESC, p.id DESC";

        $stmt = db()->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll();
    }

    /**
     * Récupérer les publications propres à un enseignant
     * dans ses enseignements actifs.
     */
    public static function findForTeacher(
        int $teacherId,
        string $search = ''
    ): array {
        $sql = "
            SELECT
                p.id,
                p.title,
                p.description,
                p.resource_url,
                p.created_at,
                p.updated_at,
                t.id AS teaching_id,
                t.code AS teaching_code,
                t.name AS teaching_name
            FROM publications p
            INNER JOIN teachings t ON t.id = p.teaching_id
            INNER JOIN teacher_teachings tt
                ON tt.teaching_id = t.id
               AND tt.teacher_id = :teacher_id
            WHERE p.author_id = :author_id
              AND t.is_active = 1
        ";

        $params = [
            'teacher_id' => $teacherId,
            'author_id' => $teacherId
        ];

        if ($search !== '') {
            $sql .= "
                AND (
                    p.title LIKE :title
                    OR p.description LIKE :description
                    OR t.name LIKE :teaching_name
                    OR t.code LIKE :teaching_code
                )
            ";

            $term = '%' . $search . '%';

            $params += [
                'title' => $term,
                'description' => $term,
                'teaching_name' => $term,
                'teaching_code' => $term
            ];
        }

        $sql .= " ORDER BY p.created_at DESC, p.id DESC";

        $stmt = db()->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll();
    }

    /**
     * Vérifier qu'un enseignant est affecté à un enseignement actif.
     */
    public static function teacherCanPublish(
        int $teacherId,
        int $teachingId
    ): bool {
        $sql = "
            SELECT 1
            FROM teacher_teachings tt
            INNER JOIN teachings t ON t.id = tt.teaching_id
            WHERE tt.teacher_id = :teacher_id
              AND tt.teaching_id = :teaching_id
              AND t.is_active = 1
            LIMIT 1
        ";

        $stmt = db()->prepare($sql);
        $stmt->execute([
            'teacher_id' => $teacherId,
            'teaching_id' => $teachingId
        ]);

        return $stmt->fetchColumn() !== false;
    }

    /**
     * Récupérer l'enseignement d'une publication appartenant
     * à un enseignant donné.
     *
     * Retourne null si la publication n'existe pas
     * ou n'appartient pas à cet enseignant.
     */
    private static function findOwnedTeachingId(
        int $publicationId,
        int $teacherId
    ): ?int {
        $sql = "
            SELECT teaching_id
            FROM publications
            WHERE id = :publication_id
              AND author_id = :author_id
            LIMIT 1
        ";

        $stmt = db()->prepare($sql);
        $stmt->execute([
            'publication_id' => $publicationId,
            'author_id' => $teacherId
        ]);

        $teachingId = $stmt->fetchColumn();

        return $teachingId === false ? null : (int) $teachingId;
    }

    /**
     * Créer une publication après vérification de l'affectation.
     */
    public static function createForTeacher(
        int $teacherId,
        int $teachingId,
        string $title,
        string $description,
        string $resourceUrl
    ): int {
        if (!self::teacherCanPublish($teacherId, $teachingId)) {
            throw new RuntimeException(
                "Vous n'êtes pas autorisé à publier dans cet enseignement."
            );
        }

        $sql = "
            INSERT INTO publications (
                title,
                description,
                resource_url,
                teaching_id,
                author_id
            ) VALUES (
                :title,
                :description,
                :resource_url,
                :teaching_id,
                :author_id
            )
        ";

        $stmt = db()->prepare($sql);
        $stmt->execute([
            'title' => $title,
            'description' => $description,
            'resource_url' => $resourceUrl,
            'teaching_id' => $teachingId,
            'author_id' => $teacherId
        ]);

        return (int) db()->lastInsertId();
    }

    /**
     * Modifier une publication uniquement si :
     * - elle appartient à l'enseignant ;
     * - l'enseignant est toujours affecté à son enseignement actuel ;
     * - l'enseignant est affecté au nouvel enseignement choisi.
     */
    public static function updateForTeacher(
        int $publicationId,
        int $teacherId,
        int $teachingId,
        string $title,
        string $description,
        string $resourceUrl
    ): bool {
        $currentTeachingId = self::findOwnedTeachingId(
            $publicationId,
            $teacherId
        );

        if ($currentTeachingId === null) {
            return false;
        }

        if (
            !self::teacherCanPublish($teacherId, $currentTeachingId)
            || !self::teacherCanPublish($teacherId, $teachingId)
        ) {
            throw new RuntimeException(
                "Vous n'êtes pas autorisé à modifier cette publication."
            );
        }

        $sql = "
            UPDATE publications
            SET
                title = :title,
                description = :description,
                resource_url = :resource_url,
                teaching_id = :teaching_id
            WHERE id = :publication_id
              AND author_id = :author_id
        ";

        $stmt = db()->prepare($sql);
        $stmt->execute([
            'title' => $title,
            'description' => $description,
            'resource_url' => $resourceUrl,
            'teaching_id' => $teachingId,
            'publication_id' => $publicationId,
            'author_id' => $teacherId
        ]);

        // true signifie que la publication appartenait bien
        // à l'enseignant et que la demande de modification a été traitée.
        // Cela reste vrai même si les valeurs étaient identiques.
        return true;
    }

    /**
     * Supprimer une publication uniquement si :
     * - elle appartient à l'enseignant ;
     * - celui-ci est toujours affecté à son enseignement.
     */
    public static function deleteForTeacher(
        int $publicationId,
        int $teacherId
    ): bool {
        $teachingId = self::findOwnedTeachingId(
            $publicationId,
            $teacherId
        );

        if ($teachingId === null) {
            return false;
        }

        if (!self::teacherCanPublish($teacherId, $teachingId)) {
            throw new RuntimeException(
                "Vous n'êtes pas autorisé à supprimer cette publication."
            );
        }

        $sql = "
            DELETE FROM publications
            WHERE id = :publication_id
              AND author_id = :author_id
        ";

        $stmt = db()->prepare($sql);
        $stmt->execute([
            'publication_id' => $publicationId,
            'author_id' => $teacherId
        ]);

        return $stmt->rowCount() > 0;
    }
}
