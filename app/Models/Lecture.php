<?php

class Lecture
{
    // Attributes mapped from `lecture` table
    private $lecture_id;
    private $course_id;
    private $title;
    private $content;
    private $order_index;
    private $lecture_status;
    private $created_at;
    private $deleted_at;

    public function __construct($course_id, $title, $content = null, $order_index = 0, $lecture_id = null, $created_at = null, $deleted_at = null, $lecture_status = 1)
    {
        $this->lecture_id = $lecture_id;
        $this->course_id = $course_id;
        $this->title = $title;
        $this->content = $content;
        $this->order_index = $order_index;
        $this->lecture_status = (int) $lecture_status;
        $this->created_at = $created_at ?? date('Y-m-d H:i:s');
        $this->deleted_at = $deleted_at;
    }

    public static function fromDatabase($lecture_id, $course_id, $title, $content, $order_index, $lecture_status, $created_at, $deleted_at)
    {
        return new self($course_id, $title, $content, $order_index, $lecture_id, $created_at, $deleted_at, $lecture_status);
    }

    public function getLectureId()
    {
        return $this->lecture_id;
    }

    public function getCourseId()
    {
        return $this->course_id;
    }

    public function getTitle()
    {
        return $this->title;
    }

    public function getContent()
    {
        return $this->content;
    }

    public function getOrderIndex()
    {
        return $this->order_index;
    }

    public function getLectureStatus()
    {
        return $this->lecture_status;
    }

    public function getCreatedAt()
    {
        return $this->created_at;
    }

    public function getDeletedAt()
    {
        return $this->deleted_at;
    }

    public function setLectureId($lecture_id)
    {
        $this->lecture_id = $lecture_id;
    }

    public function setCourseId($course_id)
    {
        $this->course_id = $course_id;
    }

    public function setTitle($title)
    {
        $this->title = $title;
    }

    public function setContent($content)
    {
        $this->content = $content;
    }

    public function setOrderIndex($order_index)
    {
        $this->order_index = (int) $order_index;
    }

    public function setLectureStatus($lecture_status)
    {
        $this->lecture_status = (int) $lecture_status;
    }

    public function setCreatedAt($created_at)
    {
        $this->created_at = $created_at;
    }

    private function setDeletedAt($deleted_at)
    {
        $this->deleted_at = $deleted_at;
    }

    public function softDelete()
    {
        $this->setLectureStatus(0);
        $this->setDeletedAt(date('Y-m-d H:i:s'));
    }

    public function restore()
    {
        $this->setLectureStatus(1);
        $this->setDeletedAt(null);
    }

    public function isDeleted()
    {
        return (int) $this->lecture_status === 0 || $this->deleted_at !== null;
    }
}
