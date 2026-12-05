<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/config/database.php';

class Publication
{
    public static function findForStudent(int $studentId, string $search = ''): array
    {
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
            INNER JOIN teachings t
                ON t.id = p.teaching_id
            INNER JOIN student_teachings st
                ON st.teaching_id = t.id
            INNER JOIN users u
                ON u.id = p.author_id
            WHERE st.student_id = :student_id
              AND t.is_active = 1
        ";

        $params = [
            'student_id' => $studentId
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
}
