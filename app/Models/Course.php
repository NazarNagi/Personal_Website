<?php

class Course
{
    // Attributes mapped from `course` table
    private $course_id;
    private $user_id;
    private $title;
    private $description;
    private $status;
    private $created_at;
    private $deleted_at;

    public function __construct($user_id, $title, $description = null, $status = 'draft', $course_id = null, $created_at = null, $deleted_at = null)
    {
        $this->course_id = $course_id;
        $this->user_id = $user_id;
        $this->title = $title;
        $this->description = $description;
        $this->status = $status;
        $this->created_at = $created_at ?? date('Y-m-d H:i:s');
        $this->deleted_at = $deleted_at;
    }

    public static function fromDatabase($course_id, $user_id, $title, $description, $status, $created_at, $deleted_at)
    {
        return new self($user_id, $title, $description, $status, $course_id, $created_at, $deleted_at);
    }

    public function getCourseId()
    {
        return $this->course_id;
    }

    public function getUserId()
    {
        return $this->user_id;
    }

    public function getTitle()
    {
        return $this->title;
    }

    public function getDescription()
    {
        return $this->description;
    }

    public function getStatus()
    {
        return $this->status;
    }

    public function getCreatedAt()
    {
        return $this->created_at;
    }

    public function getDeletedAt()
    {
        return $this->deleted_at;
    }

    public function setCourseId($course_id)
    {
        $this->course_id = $course_id;
    }

    public function setUserId($user_id)
    {
        $this->user_id = $user_id;
    }

    public function setTitle($title)
    {
        $this->title = $title;
    }

    public function setDescription($description)
    {
        $this->description = $description;
    }

    public function setStatus($status)
    {
        $this->status = $status;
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
        $this->setStatus('published');
    }

    public function draft()
    {
        $this->setStatus('draft');
    }

    public function softDelete()
    {
        $this->setDeletedAt(date('Y-m-d H:i:s'));
    }

    public function restore()
    {
        $this->setDeletedAt(null);
    }

    public function isDeleted()
    {
        return $this->deleted_at !== null;
    }

    public function isPublished()
    {
        return $this->status === 'published';
    }
}
