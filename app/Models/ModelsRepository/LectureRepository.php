<?php
require_once __DIR__ . '/../Lecture.php';
// findById(id)
// findByCourse(courseId)
// findByCourseAndOrder(courseId, orderIndex)
// createLecture(data)
// updateLecture(id, data)
// reorderLecture(id, newOrder)
// softDeleteLecture(id), restoreLecture(id)
// Important due to unique (course_id, order_index):

class LectureRepository
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    public function findById($id)
    {
        $sql = 'SELECT * FROM lecture 
                WHERE lecture_id = :lecture_id 
                AND deleted_at IS NULL
                LIMIT 1';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':lecture_id' => $id]);

        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$result) {
            return null;
        }

        return $this->mapRowToLecture($result);
    }

    public function findByCourse($courseId)
    {
        // Notice the ORDER BY order_index ASC so they load in the correct sequence!
        $sql = 'SELECT * FROM lecture 
                WHERE course_id = :course_id 
                AND lecture_status = 1 
                AND deleted_at IS NULL 
                ORDER BY order_index ASC';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':course_id' => $courseId]);

        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $lectures = [];
        foreach ($results as $row) {
            $lectures[] = $this->mapRowToLecture($row);
        }

        return $lectures;
    }

    public function findByCourseAndOrder($courseId, $orderIndex)
    {
        $sql = 'SELECT * FROM lecture 
                WHERE course_id = :course_id 
                AND order_index = :order_index 
                AND deleted_at IS NULL 
                LIMIT 1';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':course_id'   => $courseId,
            ':order_index' => $orderIndex
        ]);

        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$result) {
            return null;
        }

        return $this->mapRowToLecture($result);
    }

    // Added the JOIN method you correctly assumed we would need!
    public function findLecturesByUser($userId)
    {
        $sql = 'SELECT l.* FROM lecture l
                JOIN course c ON l.course_id = c.course_id
                WHERE c.user_id = :user_id 
                AND l.lecture_status = 1 
                AND l.deleted_at IS NULL
                ORDER BY c.course_id ASC, l.order_index ASC';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':user_id' => $userId]);

        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $lectures = [];
        foreach ($results as $row) {
            $lectures[] = $this->mapRowToLecture($row);
        }

        return $lectures;
    }

    public function createLecture(Lecture $lecture)
    {
        $sql = 'INSERT INTO lecture (course_id, title, content, order_index, lecture_status)
                VALUES (:course_id, :title, :content, :order_index, :lecture_status)';

        $stmt = $this->pdo->prepare($sql);

        $success = $stmt->execute([
            ':course_id'      => $lecture->getCourseId(),
            ':title'          => $lecture->getTitle(),
            ':content'        => $lecture->getContent(),
            ':order_index'    => $lecture->getOrderIndex(),
            ':lecture_status' => $lecture->getLectureStatus()
        ]);

        if ($success) {
            $lecture->setLectureId($this->pdo->lastInsertId());
        }

        return $success;
    }

    public function updateLecture($id, Lecture $lecture)
    {
        $sql = 'UPDATE lecture
                SET course_id = :course_id,
                    title = :title, 
                    content = :content, 
                    order_index = :order_index,
                    lecture_status = :status
                WHERE lecture_id = :lecture_id 
                AND deleted_at IS NULL 
                LIMIT 1';

        $stmt = $this->pdo->prepare($sql);

        $success = $stmt->execute([
            ':lecture_id'  => $id,
            ':course_id'   => $lecture->getCourseId(),
            ':title'       => $lecture->getTitle(),
            ':content'     => $lecture->getContent(),
            ':order_index' => $lecture->getOrderIndex(),
            ':status'      => $lecture->getLectureStatus()
        ]);

        return $success;
    }

    //Review
    public function reorderLecture($lectureId, $newOrderIndex)
    {
        $lecture = $this->findById($lectureId);
        if (!$lecture) return false;

        $oldOrderIndex = $lecture->getOrderIndex();
        $courseId = $lecture->getCourseId();

        if ($oldOrderIndex == $newOrderIndex) return true; // Nothing to do ==>Exit

        try {
            // Start Transaction
            $this->pdo->beginTransaction();

            // 1. Move target lecture to a safe negative index to avoid UNIQUE constraint collision
            $safeTempIndex = -$lectureId;
            $stmt1 = $this->pdo->prepare('UPDATE lecture 
                                        SET order_index = :temp 
                                        WHERE lecture_id = :id');
            $stmt1->execute([':temp' => $safeTempIndex, ':id' => $lectureId]);

            // 2. Shift the other lectures up or down to make room
            if ($newOrderIndex > $oldOrderIndex) {
                // Moving down the list: shift items up
                $stmt2 = $this->pdo->prepare('UPDATE lecture 
                                            SET order_index = order_index - 1 
                                            WHERE course_id = :cid 
                                            AND order_index > :old 
                                            AND order_index <= :new');
                $stmt2->execute([':cid' => $courseId, ':old' => $oldOrderIndex, ':new' => $newOrderIndex]);
            } else {
                // Moving up the list: shift items down
                $stmt2 = $this->pdo->prepare('UPDATE lecture 
                                            SET order_index = order_index + 1 
                                            WHERE course_id = :cid 
                                            AND order_index >= :new 
                                            AND order_index < :old');
                $stmt2->execute([':cid' => $courseId, ':old' => $oldOrderIndex, ':new' => $newOrderIndex]);
            }

            // 3. Drop the target lecture into its new final slot
            $stmt3 = $this->pdo->prepare('UPDATE lecture 
                                        SET order_index = :new 
                                        WHERE lecture_id = :id');
            $stmt3->execute([':new' => $newOrderIndex, ':id' => $lectureId]);

            $this->pdo->commit();
            return true;
        } catch (Exception $e) {
            $this->pdo->rollBack();
            return false;
        }
    }

    public function softDeleteLecture($id)
    {
        $sql = 'UPDATE lecture
                SET lecture_status = 0, deleted_at = :deleted_at
                WHERE lecture_id = :lecture_id 
                AND deleted_at IS NULL 
                LIMIT 1';
        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            ':lecture_id' => $id,
            ':deleted_at' => date('Y-m-d H:i:s')
        ]);
    }

    public function restoreLecture($id)
    {
        $sql = 'UPDATE lecture
                SET lecture_status = 1, deleted_at = NULL
                WHERE lecture_id = :lecture_id 
                AND deleted_at IS NOT NULL 
                LIMIT 1';
        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([':lecture_id' => $id]);
    }

    private function mapRowToLecture(array $row)
    {
        return Lecture::fromDatabase(
            $row['lecture_id'],
            $row['course_id'],
            $row['title'],
            $row['content'],
            $row['order_index'],
            $row['lecture_status'],
            $row['created_at'],
            $row['deleted_at']
        );
    }
}
