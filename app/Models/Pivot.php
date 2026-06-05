<!--
Pivot represents association rows from the unified entity_media table
and the post_project_mention table.

All media associations (project, blog, profile, certification, course,
lecture, post) now use entity_media with entity_type + role columns.

Role conventions:
    project  : 'main_cover', 'gallery'
    blog     : 'blog_cover'
    profile  : 'profile_photo', 'navbar_logo'
    cert     : 'certificate_file'
    course   : 'thumbnail'
    lecture  : 'lecture_video', 'lecture_file'
    post     : 'featured_image', 'inline_image'

getIsThumbnail()     -> true when media_role === 'thumbnail'
getIsFeaturedImage() -> true when media_role === 'featured_image'
-->
<?php

class Pivot
{
    // Attributes covering link-table columns in the schema
    private $cert_id;
    private $course_id;
    private $lecture_id;
    private $post_id;
    private $project_id;
    private $profile_id;
    private $media_id;
    private $is_thumbnail;
    private $is_featured_image;
    private $media_role;
    private $mention_context;
    private $attached_at;
    private $mentioned_at;
    private $blog_id;

    public function __construct(
        $cert_id = null,
        $course_id = null,
        $lecture_id = null,
        $post_id = null,
        $project_id = null,
        $media_id = null,
        $is_thumbnail = 0,
        $is_featured_image = 0,
        $media_role = null,
        $mention_context = null,
        $attached_at = null,
        $mentioned_at = null,
        $blog_id = null,
        $profile_id = null
    ) {
        $this->cert_id = $cert_id;
        $this->course_id = $course_id;
        $this->lecture_id = $lecture_id;
        $this->post_id = $post_id;
        $this->project_id = $project_id;
        $this->profile_id = $profile_id;
        $this->media_id = $media_id;
        $this->is_thumbnail = (int) $is_thumbnail;
        $this->is_featured_image = (int) $is_featured_image;
        $this->media_role = $media_role;
        $this->mention_context = $mention_context;
        $this->attached_at = $attached_at ?? date('Y-m-d H:i:s');
        $this->mentioned_at = $mentioned_at ?? date('Y-m-d H:i:s');
        $this->blog_id = $blog_id;
    }

    /**
     * Build a Pivot from an entity_media row for a certification.
     * $entity_id corresponds to cert_id; $role is 'certificate_file'.
     */
    public static function fromCertificationMedia($entity_id, $media_id, $role, $attached_at)
    {
        return new self($entity_id, null, null, null, null, $media_id, 0, 0, $role, null, $attached_at, null);
    }

    /**
     * Build a Pivot from an entity_media row for a course.
     * $entity_id corresponds to course_id; $role is 'thumbnail'.
     */
    public static function fromCourseMedia($entity_id, $media_id, $role, $attached_at)
    {
        // is_thumbnail is derived from role so existing callers keep working
        $isThumbnail = ($role === 'thumbnail') ? 1 : 0;
        return new self(null, $entity_id, null, null, null, $media_id, $isThumbnail, 0, $role, null, $attached_at, null);
    }

    /**
     * Build a Pivot from an entity_media row for a lecture.
     * $entity_id corresponds to lecture_id; $role is 'lecture_video' or 'lecture_file'.
     */
    public static function fromLectureMedia($entity_id, $media_id, $role, $attached_at)
    {
        return new self(null, null, $entity_id, null, null, $media_id, 0, 0, $role, null, $attached_at, null);
    }

    /**
     * Build a Pivot from an entity_media row for a post.
     * $entity_id corresponds to post_id; $role is 'featured_image' or 'inline_image'.
     */
    public static function fromPostMedia($entity_id, $media_id, $role, $attached_at)
    {
        // is_featured_image is derived from role so existing callers keep working
        $isFeatured = ($role === 'featured_image') ? 1 : 0;
        return new self(null, null, null, $entity_id, null, $media_id, 0, $isFeatured, $role, null, $attached_at, null);
    }

    public static function fromProjectMedia($project_id, $media_id, $media_role, $attached_at)
    {
        return new self(null, null, null, null, $project_id, $media_id, 0, 0, $media_role, null, $attached_at, null);
    }

    public static function fromPostProjectMention($post_id, $project_id, $mention_context, $mentioned_at)
    {
        return new self(null, null, null, $post_id, $project_id, null, 0, 0, null, $mention_context, null, $mentioned_at);
    }

    public static function fromBlogMedia($blog_id, $media_id, $media_role, $attached_at)
    {
        return new self(null, null, null, null, null, $media_id, 0, 0, $media_role, null, $attached_at, null, $blog_id);
    }

    public static function fromProfileMedia($profile_id, $media_id, $media_role, $attached_at)
    {
        return new self(null, null, null, null, null, $media_id, 0, 0, $media_role, null, $attached_at, null, null, $profile_id);
    }

    //IDs
    public function getCertId()
    {
        return $this->cert_id;
    }

    public function getCourseId()
    {
        return $this->course_id;
    }

    public function getLectureId()
    {
        return $this->lecture_id;
    }

    public function getPostId()
    {
        return $this->post_id;
    }

    public function getProjectId()
    {
        return $this->project_id;
    }

    public function getMediaId()
    {
        return $this->media_id;
    }

    public function getBlogId()
    {
        return $this->blog_id;
    }

    public function getProfileId()
    {
        return $this->profile_id;
    }


    public function getIsThumbnail()
    {
        return $this->is_thumbnail;
    }

    public function getIsFeaturedImage()
    {
        return $this->is_featured_image;
    }

    public function getMediaRole()
    {
        return $this->media_role;
    }

    public function getMentionContext()
    {
        return $this->mention_context;
    }

    public function getAttachedAt()
    {
        return $this->attached_at;
    }

    public function getMentionedAt()
    {
        return $this->mentioned_at;
    }

    //Set IDs
    public function setCertId($cert_id)
    {
        $this->cert_id = $cert_id;
    }

    public function setCourseId($course_id)
    {
        $this->course_id = $course_id;
    }

    public function setLectureId($lecture_id)
    {
        $this->lecture_id = $lecture_id;
    }

    public function setPostId($post_id)
    {
        $this->post_id = $post_id;
    }

    public function setProjectId($project_id)
    {
        $this->project_id = $project_id;
    }

    public function setMediaId($media_id)
    {
        $this->media_id = $media_id;
    }

    public function setBlogId($blog_id)
    {
        $this->blog_id = $blog_id;
    }

    public function setProfileId($profile_id)
    {
        $this->profile_id = $profile_id;
    }

    
    public function setIsThumbnail($is_thumbnail)
    {
        $this->is_thumbnail = (int) $is_thumbnail;
    }

    public function setIsFeaturedImage($is_featured_image)
    {
        $this->is_featured_image = (int) $is_featured_image;
    }

    public function setMediaRole($media_role)
    {
        $this->media_role = $media_role;
    }

    public function setMentionContext($mention_context)
    {
        $this->mention_context = $mention_context;
    }

    public function setAttachedAt($attached_at)
    {
        $this->attached_at = $attached_at;
    }

    public function setMentionedAt($mentioned_at)
    {
        $this->mentioned_at = $mentioned_at;
    }
}
