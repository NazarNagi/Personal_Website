<?php

class Post
{
    // Attributes mapped from `post` table
    private $post_id;
    private $blog_id;
    private $title;
    private $slug;
    private $content;
    private $publish_state;
    private $post_status;
    private $published_at;
    private $created_at;
    private $deleted_at;

    public function __construct(
        $blog_id,
        $title,
        $slug,
        $content,
        $publish_state = 'draft',
        $published_at = null,
        $post_id = null,
        $created_at = null,
        $deleted_at = null,
        $post_status = 1
    ) {
        $this->post_id = $post_id;
        $this->blog_id = $blog_id;
        $this->title = $title;
        $this->slug = $slug;
        $this->content = $content;
        $this->publish_state = $publish_state;
        $this->post_status = (int) $post_status;
        $this->published_at = $published_at;
        $this->created_at = $created_at ?? date('Y-m-d H:i:s');
        $this->deleted_at = $deleted_at;
    }

    public static function fromDatabase(
        $post_id,
        $blog_id,
        $title,
        $slug,
        $content,
        $publish_state,
        $post_status,
        $published_at,
        $created_at,
        $deleted_at
    ) {
        return new self(
            $blog_id,
            $title,
            $slug,
            $content,
            $publish_state,
            $published_at,
            $post_id,
            $created_at,
            $deleted_at,
            $post_status
        );
    }

    public function getPostId()
    {
        return $this->post_id;
    }

    public function getBlogId()
    {
        return $this->blog_id;
    }

    public function getTitle()
    {
        return $this->title;
    }

    public function getSlug()
    {
        return $this->slug;
    }

    public function getContent()
    {
        return $this->content;
    }

    public function getPublishState()
    {
        return $this->publish_state;
    }

    public function getPostStatus()
    {
        return $this->post_status;
    }

    public function getPublishedAt()
    {
        return $this->published_at;
    }

    public function getCreatedAt()
    {
        return $this->created_at;
    }

    public function getDeletedAt()
    {
        return $this->deleted_at;
    }

    public function setPostId($post_id)
    {
        $this->post_id = $post_id;
    }

    public function setBlogId($blog_id)
    {
        $this->blog_id = $blog_id;
    }

    public function setTitle($title)
    {
        $this->title = $title;
    }

    public function setSlug($slug)
    {
        $this->slug = $slug;
    }

    public function setContent($content)
    {
        $this->content = $content;
    }

    public function setPublishState($publish_state)
    {
        $this->publish_state = $publish_state;
    }

    public function setPostStatus($post_status)
    {
        $this->post_status = (int) $post_status;
    }

    public function setPublishedAt($published_at)
    {
        $this->published_at = $published_at;
    }

    public function setCreatedAt($created_at)
    {
        $this->created_at = $created_at;
    }

    private function setDeletedAt($deleted_at)
    {
        $this->deleted_at = $deleted_at;
    }

    public function publish()
    {
        $this->setPublishState('published');
        $this->setPublishedAt(date('Y-m-d H:i:s'));
    }

    public function draft()
    {
        $this->setPublishState('draft');
        $this->setPublishedAt(null);
    }

    public function softDelete()
    {
        $this->setPostStatus(0);
        $this->setDeletedAt(date('Y-m-d H:i:s'));
    }

    public function restore()
    {
        $this->setPostStatus(1);
        $this->setDeletedAt(null);
    }

    public function isDeleted()
    {
        return (int) $this->post_status === 0 || $this->deleted_at !== null;
    }

    public function isPublished()
    {
        return $this->publish_state === 'published';
    }
}
