<?php
require_once __DIR__ . '/../Pivot.php';

class PivotRepository
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }


    // All pivot operations now target the unified entity_media table.
    // Use entity_type to distinguish between entity kinds.

    // attachMediaToPost(postId, mediaId, isFeatured = 0)
    // isFeatured: pass 1 for featured_image, 0 for inline_image
    public function attachMediaToPost($postId, $mediaId, $isFeatured = 0)
    {
        $role = $isFeatured ? 'featured_image' : 'inline_image';
        $sql = 'INSERT INTO entity_media (entity_id, entity_type, media_id, role)
                    VALUES (:entityId, :entityType, :mediaId, :role)';
        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            ':entityId'   => $postId,
            ':entityType' => 'post',
            ':mediaId'    => $mediaId,
            ':role'       => $role,
        ]);
    }

    // detachMediaFromPost(postId, mediaId)
    public function detachMediaFromPost($postId, $mediaId)
    {
        $sql = 'DELETE FROM entity_media
                WHERE entity_id = :entityId
                AND entity_type = :entityType
                AND media_id = :mediaId';
        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            ':entityId'   => $postId,
            ':entityType' => 'post',
            ':mediaId'    => $mediaId,
        ]);
    }

    // listPostMedia(postId)
    public function listPostMedia($postId)
    {
        $sql = 'SELECT * FROM entity_media
                WHERE entity_id = :entityId
                AND entity_type = :entityType';

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':entityId'   => $postId,
            ':entityType' => 'post',
        ]);

        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $pivots = [];

        foreach ($results as $row) {
            $pivots[] = Pivot::fromPostMedia(
                $row['entity_id'],
                $row['media_id'],
                $row['role'],
                $row['attached_at']
            );
        }
        return $pivots;
    }

    // attachMediaToCourse(courseId, mediaId, isThumbnail = 0)
    // isThumbnail: pass 1 to store as role='thumbnail'
    public function attachMediaToCourse($courseId, $mediaId, $isThumbnail = 0)
    {
        $role = $isThumbnail ? 'thumbnail' : 'course_media';
        $sql = 'INSERT INTO entity_media (entity_id, entity_type, media_id, role)
                    VALUES (:entityId, :entityType, :mediaId, :role)';
        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            ':entityId'   => $courseId,
            ':entityType' => 'course',
            ':mediaId'    => $mediaId,
            ':role'       => $role,
        ]);
    }

    // detachMediaFromCourse(courseId, mediaId)
    public function detachMediaFromCourse($courseId, $mediaId)
    {
        $sql = 'DELETE FROM entity_media
                WHERE entity_id = :entityId
                AND entity_type = :entityType
                AND media_id = :mediaId';
        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            ':entityId'   => $courseId,
            ':entityType' => 'course',
            ':mediaId'    => $mediaId,
        ]);
    }
    // listCourseMedia(courseId)
    public function listCourseMedia($courseId)
    {
        $sql = 'SELECT * FROM entity_media
                WHERE entity_id = :entityId
                AND entity_type = :entityType';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':entityId'   => $courseId,
            ':entityType' => 'course',
        ]);

        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $pivots = [];

        foreach ($results as $row) {
            $pivots[] = Pivot::fromCourseMedia(
                $row['entity_id'],
                $row['media_id'],
                $row['role'],
                $row['attached_at']
            );
        }
        return $pivots;
    }

    // attachMediaToLecture(lectureId, mediaId, mediaRole = null)
    public function attachMediaToLecture($lectureId, $mediaId, $mediaRole = null)
    {
        $sql = 'INSERT INTO entity_media (entity_id, entity_type, media_id, role)
                    VALUES (:entityId, :entityType, :mediaId, :role)';
        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            ':entityId'   => $lectureId,
            ':entityType' => 'lecture',
            ':mediaId'    => $mediaId,
            ':role'       => $mediaRole,
        ]);
    }

    // detachMediaFromLecture(lectureId, mediaId)
    public function detachMediaFromLecture($lectureId, $mediaId)
    {
        $sql = 'DELETE FROM entity_media
                WHERE entity_id = :entityId
                AND entity_type = :entityType
                AND media_id = :mediaId';
        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            ':entityId'   => $lectureId,
            ':entityType' => 'lecture',
            ':mediaId'    => $mediaId,
        ]);
    }

    // listLectureMedia(lectureId)
    public function listLectureMedia($lectureId)
    {
        $sql = 'SELECT * FROM entity_media
                WHERE entity_id = :entityId
                AND entity_type = :entityType';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':entityId'   => $lectureId,
            ':entityType' => 'lecture',
        ]);

        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $pivots = [];

        foreach ($results as $row) {
            $pivots[] = Pivot::fromLectureMedia(
                $row['entity_id'],
                $row['media_id'],
                $row['role'],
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

    // attachMediaToCertification(certId, mediaId, role = 'certificate_file')
    public function attachMediaToCertification($certId, $mediaId, $role = 'certificate_file')
    {
        $sql = 'INSERT INTO entity_media (entity_id, entity_type, media_id, role)
                    VALUES (:entityId, :entityType, :mediaId, :role)';
        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            ':entityId'   => $certId,
            ':entityType' => 'certification',
            ':mediaId'    => $mediaId,
            ':role'       => $role,
        ]);
    }

    // detachMediaFromCertification(certId, mediaId)
    public function detachMediaFromCertification($certId, $mediaId)
    {
        $sql = 'DELETE FROM entity_media
                WHERE entity_id = :entityId
                AND entity_type = :entityType
                AND media_id = :mediaId';
        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            ':entityId'   => $certId,
            ':entityType' => 'certification',
            ':mediaId'    => $mediaId,
        ]);
    }

    // listCertificationMedia(certId)
    public function listCertificationMedia($certId)
    {
        $sql = 'SELECT * FROM entity_media
                WHERE entity_id = :entityId
                AND entity_type = :entityType';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':entityId'   => $certId,
            ':entityType' => 'certification',
        ]);

        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $pivots = [];

        foreach ($results as $row) {
            $pivots[] = Pivot::fromCertificationMedia(
                $row['entity_id'],
                $row['media_id'],
                $row['role'],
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
