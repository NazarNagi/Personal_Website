<?php

class Blog
{
	// Attributes mapped from `blog` table
	private $blog_id;
	private $user_id;
	private $title;
	private $description;
	private $blog_status;
	private $created_at;
	private $deleted_at;

	public function __construct($user_id, $title, $description = null, $blog_id = null, $created_at = null, $deleted_at = null, $blog_status = 0)
	{
		$this->blog_id = $blog_id;
		$this->user_id = $user_id;
		$this->title = $title;
		$this->description = $description;
		$this->blog_status = (int) $blog_status;
		$this->created_at = $created_at ?? date('Y-m-d H:i:s');
		$this->deleted_at = $deleted_at;
	}

	public static function fromDatabase($blog_id, $user_id, $title, $description, $blog_status, $created_at, $deleted_at)
	{
		return new self($user_id, $title, $description, $blog_id, $created_at, $deleted_at, $blog_status);
	}

	public function getBlogId()
	{
		return $this->blog_id;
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

	public function getCreatedAt()
	{
		return $this->created_at;
	}

	public function getBlogStatus()
	{
		return $this->blog_status;
	}

	public function getDeletedAt()
	{
		return $this->deleted_at;
	}

	public function setBlogId($blog_id)
	{
		$this->blog_id = $blog_id;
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

	public function setCreatedAt($created_at)
	{
		$this->created_at = $created_at;
	}

	public function setBlogStatus($blog_status)
	{
		$this->blog_status = (int) $blog_status;
	}

	private function setDeletedAt($deleted_at)
	{
		$this->deleted_at = $deleted_at;
	}

	public function softDelete()
	{
		$this->setBlogStatus(1);
		$this->setDeletedAt(date('Y-m-d H:i:s'));
	}

	public function restore()
	{
		$this->setBlogStatus(0);
		$this->setDeletedAt(null);
	}

	public function isDeleted()
	{
		return (int) $this->blog_status === 1 || $this->deleted_at !== null;
	}
}

