<!-- 
Pivot represents your join/link tables, not a standalone business entity.

In your schema, it covers many-to-many or association records such as:

    certification_media (cert ↔ media)
    course_media (course ↔ media)
    lecture_media (lecture ↔ media)
    post_media (post ↔ media)
    post_project_mention (post ↔ project)
So Pivot is a shared model for relationship rows that connect two main entities and may include extra metadata like:

    is_thumbnail
    is_featured_image
    media_role
    mention_context
    attached_at
    mentioned_at
    Why use it:

You avoid creating 5 tiny almost-identical classes.
You keep one place for common relation behavior and hydration.
Tradeoff:

    It is less strict than separate classes, because many fields are nullable depending on relation type.
    If you want stronger type safety later, split it into dedicated models (CourseMedia, PostMedia, etc.). 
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

    public static function fromCertificationMedia($cert_id, $media_id, $attached_at)
    {
        return new self($cert_id, null, null, null, null, $media_id, 0, 0, null, null, $attached_at, null);
    }

    public static function fromCourseMedia($course_id, $media_id, $is_thumbnail, $attached_at)
    {
        return new self(null, $course_id, null, null, null, $media_id, $is_thumbnail, 0, null, null, $attached_at, null);
    }

    public static function fromLectureMedia($lecture_id, $media_id, $media_role, $attached_at)
    {
        return new self(null, null, $lecture_id, null, null, $media_id, 0, 0, $media_role, null, $attached_at, null);
    }

    public static function fromPostMedia($post_id, $media_id, $is_featured_image, $attached_at)
    {
        return new self(null, null, null, $post_id, null, $media_id, 0, $is_featured_image, null, null, $attached_at, null);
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
