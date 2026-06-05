<?php
require_once __DIR__ . '/../Pivot.php';

class PivotRepository
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }


    // You can keep one PivotRepository with clear methods per table.

    // attachMediaToPost(postId, mediaId, isFeatured = 0)
    public function attachMediaToPost($postId, $mediaId, $isFeatured = 0)
    {
        $sql = 'INSERT INTO post_media(post_id,media_id,is_featured_image) 
                    VALUES(:postId,:mediaId,:isFeatured)';
        $stmt = $this->pdo->prepare($sql);

        $success = $stmt->execute([
            ':postId' => $postId,
            ':mediaId' => $mediaId,
            ':isFeatured' => (int) $isFeatured
        ]);

        return $success;
    }

    // detachMediaFromPost(postId, mediaId)
    public function detachMediaFromPost($postId, $mediaId)
    {
        $sql = 'DELETE FROM post_media
                WHERE post_id = :postId
                AND media_id = :mediaId';
        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            ':postId'  => $postId,
            ':mediaId' => $mediaId
        ]);
    }

    // listPostMedia(postId)
    public function listPostMedia($postId)
    {
        $sql = 'SELECT * 
                FROM post_media
                WHERE post_id = :postId';

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':postId' => $postId]);

        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $pivots = [];

        foreach ($results as $row) {
            $pivots[] = Pivot::fromPostMedia(
                $row['post_id'],
                $row['media_id'],
                $row['is_featured_image'],
                $row['attached_at']
            );
        }
        return $pivots;
    }

    // attachMediaToCourse(courseId, mediaId, isThumbnail = 0)
    public function attachMediaToCourse($courseId, $mediaId, $isThumbnail = 0)
    {
        $sql = 'INSERT INTO course_media(course_id,media_id,is_thumbnail) 
                    VALUES(:courseId,:mediaId,:isThumbnail)';
        $stmt = $this->pdo->prepare($sql);

        $success = $stmt->execute([
            ':courseId' => $courseId,
            ':mediaId' => $mediaId,
            ':isThumbnail' => (int) $isThumbnail
        ]);

        return $success;
    }

    // detachMediaFromCourse(courseId, mediaId)
    public function detachMediaFromCourse($courseId, $mediaId)
    {
        $sql = 'DELETE FROM course_media WHERE course_id = :courseId AND media_id = :mediaId';
        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            ':courseId' => $courseId,
            ':mediaId'  => $mediaId
        ]);
    }
    // listCourseMedia(courseId)
    public function listCourseMedia($courseId)
    {
        $sql = 'SELECT * FROM course_media WHERE course_id = :course_id';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':course_id' => $courseId]);

        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $pivots = [];

        foreach ($results as $row) {
            $pivots[] = Pivot::fromCourseMedia(
                $row['course_id'],
                $row['media_id'],
                $row['is_thumbnail'],
                $row['attached_at']
            );
        }
        return $pivots;
    }

    // attachMediaToLecture(lectureId, mediaId, mediaRole = null)
    public function attachMediaToLecture($lectureId, $mediaId, $mediaRole = null)
    {
        $sql = 'INSERT INTO lecture_media(lecture_id,media_id,media_role) 
                    VALUES(:lectureId,:mediaId,:mediaRole)';
        $stmt = $this->pdo->prepare($sql);

        $success = $stmt->execute([
            ':lectureId' => $lectureId,
            ':mediaId' => $mediaId,
            ':mediaRole' => $mediaRole
        ]);

        return $success;
    }

    // detachMediaFromLecture(lectureId, mediaId)
    public function detachMediaFromLecture($lectureId, $mediaId)
    {
        $sql = 'DELETE FROM lecture_media WHERE lecture_id = :lecture_id AND media_id = :media_id';
        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            ':lecture_id' => $lectureId,
            ':media_id'   => $mediaId
        ]);
    }

    // listLectureMedia(lectureId)
    public function listLectureMedia($lectureId)
    {
        $sql = 'SELECT * FROM lecture_media WHERE lecture_id = :lecture_id';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':lecture_id' => $lectureId]);

        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $pivots = [];

        foreach ($results as $row) {
            $pivots[] = Pivot::fromLectureMedia(
                $row['lecture_id'],
                $row['media_id'],
                $row['media_role'],
                $row['attached_at']
            );
        }
        return $pivots;
    }
    // attachMediaToProject(projectId, mediaId, mediaRole = 'gallery')
    public function attachMediaToProject($projectId, $mediaId, $mediaRole = 'gallery')
    {
        $sql = 'INSERT INTO entity_media(entity_id, entity_type, media_id, role) VALUES(:entityId, :entityType, :mediaId, :role)';
        $stmt = $this->pdo->prepare($sql);

        $success = $stmt->execute([
            ':entityId' => $projectId,
            ':entityType' => 'project',
            ':mediaId' => $mediaId,
            ':role' => $mediaRole
        ]);

        return $success;
    }

    // detachMediaFromProject(projectId, mediaId)
    public function detachMediaFromProject($projectId, $mediaId)
    {
        $sql = 'DELETE FROM entity_media WHERE entity_id = :entityId AND entity_type = :entityType AND media_id = :mediaId';
        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            ':entityId' => $projectId,
            ':entityType' => 'project',
            ':mediaId' => $mediaId
        ]);
    }

    // listProjectMedia(projectId)
    public function listProjectMedia($projectId)
    {
        $sql = 'SELECT * FROM entity_media WHERE entity_id = :entityId AND entity_type = :entityType';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':entityId' => $projectId,
            ':entityType' => 'project'
        ]);

        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $pivots = [];

        foreach ($results as $row) {
            $pivots[] = Pivot::fromProjectMedia(
                $row['entity_id'],
                $row['media_id'],
                $row['role'],
                $row['attached_at']
            );
        }
        return $pivots;
    }

    // attachMediaToBlog(blogId, mediaId, mediaRole = 'cover')
    public function attachMediaToBlog($blogId, $mediaId, $mediaRole = 'cover')
    {
        $sql = 'INSERT INTO entity_media(entity_id, entity_type, media_id, role) VALUES(:entityId, :entityType, :mediaId, :role)';
        $stmt = $this->pdo->prepare($sql);

        $success = $stmt->execute([
            ':entityId' => $blogId,
            ':entityType' => 'blog',
            ':mediaId' => $mediaId,
            ':role' => $mediaRole
        ]);

        return $success;
    }

    // detachMediaFromBlog(blogId, mediaId)
    public function detachMediaFromBlog($blogId, $mediaId)
    {
        $sql = 'DELETE FROM entity_media WHERE entity_id = :entityId AND entity_type = :entityType AND media_id = :mediaId';
        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            ':entityId' => $blogId,
            ':entityType' => 'blog',
            ':mediaId' => $mediaId
        ]);
    }

    // listBlogMedia(blogId)
    public function listBlogMedia($blogId)
    {
        $sql = 'SELECT * FROM entity_media WHERE entity_id = :entityId AND entity_type = :entityType';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':entityId' => $blogId,
            ':entityType' => 'blog'
        ]);

        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $pivots = [];

        foreach ($results as $row) {
            $pivots[] = Pivot::fromBlogMedia(
                $row['entity_id'],
                $row['media_id'],
                $row['role'],
                $row['attached_at']
            );
        }
        return $pivots;
    }

    // attachMediaToCertification(certId, mediaId)
    public function attachMediaToCertification($certId, $mediaId)
    {
        $sql = 'INSERT INTO certification_media(cert_id,media_id) 
                    VALUES(:certId,:mediaId)';
        $stmt = $this->pdo->prepare($sql);

        $success = $stmt->execute([
            ':certId' => $certId,
            ':mediaId' => $mediaId
        ]);

        return $success;
    }

    // detachMediaFromCertification(certId, mediaId)
    public function detachMediaFromCertification($certId, $mediaId)
    {
        $sql = 'DELETE FROM certification_media WHERE cert_id = :certId AND media_id = :mediaId';
        $stmt = $this->pdo->prepare($sql);

        $success = $stmt->execute([
            ':certId' => $certId,
            ':mediaId' => $mediaId
        ]);

        return $success;
    }

    // listCertificationMedia(certId)
    public function listCertificationMedia($certId)
    {
        $sql = 'SELECT * FROM certification_media WHERE cert_id = :cert_id';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':cert_id' => $certId]);

        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $pivots = [];

        foreach ($results as $row) {
            $pivots[] = Pivot::fromCertificationMedia(
                $row['cert_id'],
                $row['media_id'],
                $row['attached_at']
            );
        }
        return $pivots;
    }
    // mentionProjectInPost(postId, projectId, mentionContext = null)
    public function mentionProjectInPost($postId, $projectId, $mentionContext = null)
    {
        $sql = 'INSERT INTO post_project_mention (post_id, project_id, mention_context) 
                VALUES (:postId, :projectId, :mentionContext)';
        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            ':postId'         => $postId,
            ':projectId'      => $projectId,
            ':mentionContext' => $mentionContext
        ]);
    }

    // unmentionProjectInPost(postId, projectId)
    public function unmentionProjectInPost($postId, $projectId)
    {
        $sql = 'DELETE FROM post_project_mention WHERE post_id = :postId AND project_id = :projectId';
        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            ':postId'    => $postId,
            ':projectId' => $projectId
        ]);
    }

    // unmentionAllProjectsFromPost(postId)
    public function unmentionAllProjectsFromPost($postId)
    {
        $sql = 'DELETE FROM post_project_mention WHERE post_id = :postId';
        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([':postId' => $postId]);
    }
    // listMentionedProjects(postId)
    public function listMentionedProjects($postId)
    {
        $sql = 'SELECT * FROM post_project_mention WHERE post_id = :postId';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':postId' => $postId]);

        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $pivots = [];

        foreach ($results as $row) {
            $pivots[] = Pivot::fromPostProjectMention(
                $row['post_id'],
                $row['project_id'],
                $row['mention_context'],
                $row['mentioned_at']
            );
        }
        return $pivots;
    }

    // attachMediaToProfile(profileId, mediaId, mediaRole = 'profile_photo')
    public function attachMediaToProfile($profileId, $mediaId, $mediaRole = 'profile_photo')
    {
        $sql = 'INSERT INTO entity_media(entity_id, entity_type, media_id, role) VALUES(:entityId, :entityType, :mediaId, :role)';
        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            ':entityId'   => $profileId,
            ':entityType' => 'profile',
            ':mediaId'    => $mediaId,
            ':role'       => $mediaRole
        ]);
    }

    // detachMediaFromProfile(profileId, mediaId)
    public function detachMediaFromProfile($profileId, $mediaId)
    {
        $sql = 'DELETE FROM entity_media WHERE entity_id = :entityId AND entity_type = :entityType AND media_id = :mediaId';
        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            ':entityId'   => $profileId,
            ':entityType' => 'profile',
            ':mediaId'    => $mediaId
        ]);
    }

    // detachAllMediaFromProfile(profileId) — clears all existing photos before upload
    public function detachAllMediaFromProfile($profileId)
    {
        $sql = 'DELETE FROM entity_media WHERE entity_id = :entityId AND entity_type = :entityType';
        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            ':entityId'   => $profileId,
            ':entityType' => 'profile'
        ]);
    }

    public function detachMediaFromProfileByRole($profileId, $mediaRole)
    {
        $sql = 'DELETE FROM entity_media WHERE entity_id = :entityId AND entity_type = :entityType AND role = :role';
        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            ':entityId'   => $profileId,
            ':entityType' => 'profile',
            ':role'       => $mediaRole
        ]);
    }

    // listProfileMedia(profileId)
    public function listProfileMedia($profileId)
    {
        $sql = 'SELECT * FROM entity_media WHERE entity_id = :entityId AND entity_type = :entityType';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':entityId'   => $profileId,
            ':entityType' => 'profile'
        ]);

        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $pivots = [];

        foreach ($results as $row) {
            $pivots[] = Pivot::fromProfileMedia(
                $row['entity_id'],
                $row['media_id'],
                $row['role'],
                $row['attached_at']
            );
        }
        return $pivots;
    }
}
