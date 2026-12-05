<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/config/database.php';

class Teaching
{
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
}