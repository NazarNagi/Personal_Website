<?php

class Project
{
    // Attributes mapped from `project` table
    private $project_id;
    private $user_id;
    private $name;
    private $description;
    private $repository_url;
    private $live_url;
    private $start_date;
    private $end_date;
    private $project_status;
    private $created_at;
    private $deleted_at;

    public function __construct(
        $user_id,
        $name,
        $description = null,
        $repository_url = null,
        $live_url = null,
        $start_date = null,
        $end_date = null,
        $project_status = 1,
        $project_id = null,
        $created_at = null,
        $deleted_at = null
    ) {
        $this->project_id = $project_id;
        $this->user_id = $user_id;
        $this->name = $name;
        $this->description = $description;
        $this->repository_url = $repository_url;
        $this->live_url = $live_url;
        $this->start_date = $start_date;
        $this->end_date = $end_date;
        $this->project_status = (int) $project_status;
        $this->created_at = $created_at ?? date('Y-m-d H:i:s');
        $this->deleted_at = $deleted_at;
    }

    public static function fromDatabase(
        $project_id,
        $user_id,
        $name,
        $description,
        $repository_url,
        $live_url,
        $start_date,
        $end_date,
        $project_status,
        $created_at,
        $deleted_at
    ) {
        return new self(
            $user_id,
            $name,
            $description,
            $repository_url,
            $live_url,
            $start_date,
            $end_date,
            $project_status,
            $project_id,
            $created_at,
            $deleted_at
        );
    }

    public function getProjectId()
    {
        return $this->project_id;
    }

    public function getUserId()
    {
        return $this->user_id;
    }

    public function getName()
    {
        return $this->name;
    }

    public function getDescription()
    {
        return $this->description;
    }

    public function getRepositoryUrl()
    {
        return $this->repository_url;
    }

    public function getLiveUrl()
    {
        return $this->live_url;
    }

    public function getStartDate()
    {
        return $this->start_date;
    }

    public function getEndDate()
    {
        return $this->end_date;
    }

    public function getProjectStatus()
    {
        return $this->project_status;
    }

    public function getCreatedAt()
    {
        return $this->created_at;
    }

    public function getDeletedAt()
    {
        return $this->deleted_at;
    }

    public function setProjectId($project_id)
    {
        $this->project_id = $project_id;
    }
    public function setUserId($user_id)
    {
        $this->user_id = $user_id;
    }


    public function setName($name)
    {
        $this->name = $name;
    }

    public function setDescription($description)
    {
        $this->description = $description;
    }

    public function setRepositoryUrl($repository_url)
    {
        $this->repository_url = $repository_url;
    }

    public function setLiveUrl($live_url)
    {
        $this->live_url = $live_url;
    }

    public function setStartDate($start_date)
    {
        $this->start_date = $start_date;
    }

    public function setEndDate($end_date)
    {
        $this->end_date = $end_date;
    }

    public function setProjectStatus($project_status)
    {
        $this->project_status = (int) $project_status;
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
        $this->setProjectStatus(0);
        $this->setDeletedAt(date('Y-m-d H:i:s'));
    }

    public function restore()
    {
        $this->setProjectStatus(1);
        $this->setDeletedAt(null);
    }

    public function isDeleted()
    {
        return (int) $this->project_status === 0;
    }

    public function isActive()
    {
        return (int) $this->project_status === 1;
    }
}
