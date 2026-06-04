<?php
// findById(id)
// findPublished(limit, offset)
// findDraftsByUser(userId)
// createCourse(data)
// updateCourse(id, data)
// publishCourse(id)
// unpublishCourse(id)
// softDeleteCourse(id), restoreCourse(id)


require_once __DIR__ . '/../Course.php';

class CourseRepository
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    public function findById($id)
    {
        $sql = 'SELECT * FROM course 
                WHERE course_id = :course_id 
                AND deleted_at IS NULL
                LIMIT 1';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':course_id' => $id]);

        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$result) {
            return null;
        }

        return $this->mapRowToCourse($result);
    }

    public function findPublished($limit, $offset, $userId)
    {
        $sql = 'SELECT * FROM course 
                WHERE status = "published" 
                AND user_id = :user_id
                AND deleted_at IS NULL 
                ORDER BY created_at DESC
                LIMIT :limit OFFSET :offset';
        $stmt = $this->pdo->prepare($sql);

        $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
        $stmt->bindValue(':user_id', (int)$userId, PDO::PARAM_INT);
        $stmt->execute();

        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $courses = [];
        foreach ($results as $row) {
            $courses[] = $this->mapRowToCourse($row);
        }

        return $courses;
    }

    // A helper method for pagination
    public function countPublished()
    {
        $sql = 'SELECT COUNT(*) FROM course 
                WHERE status = "published" 
                AND deleted_at IS NULL';
        $stmt = $this->pdo->query($sql);
        return (int) $stmt->fetchColumn();
    }

    public function findDraftsByUser($userId)
    {
        // No JOIN needed because course has a user_id column!
        $sql = 'SELECT * FROM course 
                WHERE user_id = :user_id 
                AND status = "draft" 
                AND deleted_at IS NULL 
                ORDER BY created_at DESC';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':user_id' => $userId]);

        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $courses = [];
        foreach ($results as $row) {
            $courses[] = $this->mapRowToCourse($row);
        }

        return $courses;
    }

    // Added this because an instructor will likely want to see ALL their courses (Draft + Published)
    public function findAllByUser($userId)
    {
        $sql = 'SELECT * FROM course 
                WHERE user_id = :user_id 
                AND deleted_at IS NULL 
                ORDER BY created_at DESC';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':user_id' => $userId]);

        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $courses = [];
        foreach ($results as $row) {
            $courses[] = $this->mapRowToCourse($row);
        }

        return $courses;
    }

    public function createCourse(Course $course)
    {
        // DB handles course_id, created_at, and deleted_at
        $sql = 'INSERT INTO course (user_id, title, description, status)
                VALUES (:user_id, :title, :description, :status)';

        $stmt = $this->pdo->prepare($sql);

        $success = $stmt->execute([
            ':user_id'     => $course->getUserId(),
            ':title'       => $course->getTitle(),
            ':description' => $course->getDescription(),
            ':status'      => $course->getStatus()
        ]);

        if ($success) {
            $course->setCourseId($this->pdo->lastInsertId());
        }

        return $success;
    }

    public function updateCourse($id, Course $course)
    {
        $sql = 'UPDATE course
                SET title = :title, 
                    description = :description, 
                    status = :status
                WHERE course_id = :course_id 
                AND deleted_at IS NULL 
                LIMIT 1';

        $stmt = $this->pdo->prepare($sql);

        $success = $stmt->execute([
            ':course_id'   => $id,
            ':title'       => $course->getTitle(),
            ':description' => $course->getDescription(),
            ':status'      => $course->getStatus()
        ]);

        return $success;
    }

    public function publishCourse($id)
    {
        $sql = 'UPDATE course
                SET status = "published"
                WHERE course_id = :course_id 
                AND deleted_at IS NULL 
                LIMIT 1';
        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([':course_id' => $id]);
    }

    public function unpublishCourse($id)
    {
        $sql = 'UPDATE course
                SET status = "draft"
                WHERE course_id = :course_id 
                AND deleted_at IS NULL 
                LIMIT 1';
        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([':course_id' => $id]);
    }

    public function softDeleteCourse($id)
    {
        // Only relies on deleted_at since there is no course_status tinyint
        $sql = 'UPDATE course
                SET deleted_at = :deleted_at
                WHERE course_id = :course_id 
                AND deleted_at IS NULL 
                LIMIT 1';
        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            ':course_id'  => $id,
            ':deleted_at' => date('Y-m-d H:i:s')
        ]);
    }

    public function restoreCourse($id)
    {
        // Notice we don't automatically publish it upon restore, we just remove the deleted_at flag
        $sql = 'UPDATE course
                SET deleted_at = NULL
                WHERE course_id = :course_id 
                AND deleted_at IS NOT NULL 
                LIMIT 1';
        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([':course_id' => $id]);
    }

    // Helper method to map Database row to Course Model
    private function mapRowToCourse(array $row)
    {
        return Course::fromDatabase(
            $row['course_id'],
            $row['user_id'],
            $row['title'],
            $row['description'],
            $row['status'],
            $row['created_at'],
            $row['deleted_at']
        );
    }
}
