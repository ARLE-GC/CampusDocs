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
        $sql = "
            SELECT
                t.id,
                t.code,
                t.name,
                t.description,
                st.assigned_at
            FROM student_teachings st
            INNER JOIN teachings t
                ON t.id = st.teaching_id
            WHERE st.student_id = :student_id
              AND t.is_active = 1
            ORDER BY t.name ASC
        ";

        $stmt = db()->prepare($sql);
        $stmt->execute([
            'student_id' => $studentId
        ]);

        return $stmt->fetchAll();
    }

    /**
     * Récupérer les enseignements actifs d'un enseignant.
     */
    public static function findActiveForTeacher(int $teacherId): array
    {
        $sql = "
            SELECT
                t.id,
                t.code,
                t.name,
                t.description,
                tt.assigned_at
            FROM teacher_teachings tt
            INNER JOIN teachings t
                ON t.id = tt.teaching_id
            WHERE tt.teacher_id = :teacher_id
              AND t.is_active = 1
            ORDER BY t.name ASC
        ";

        $stmt = db()->prepare($sql);
        $stmt->execute([
            'teacher_id' => $teacherId
        ]);

        return $stmt->fetchAll();
    }
}
