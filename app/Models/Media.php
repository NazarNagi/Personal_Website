<?php

class Media
{
    // Attributes mapped from `media` table
    private $media_id;
    private $uploaded_by;
    private $file_url;
    private $file_name;
    private $media_type;
    private $file_size_bytes;
    private $media_status;
    private $uploaded_at;
    private $deleted_at;

    public function __construct($file_url, $file_name, $media_type, $file_size_bytes, $media_id = null, $uploaded_at = null, $deleted_at = null, $media_status = 1, $uploaded_by = null)
    {
        $this->media_id      = $media_id;
        $this->uploaded_by   = $uploaded_by ? (int) $uploaded_by : null;
        $this->file_url      = $file_url;
        $this->file_name     = $file_name;
        $this->media_type    = $media_type;
        $this->file_size_bytes = $file_size_bytes;
        $this->media_status  = (int) $media_status;
        $this->uploaded_at   = $uploaded_at ?? date('Y-m-d H:i:s');
        $this->deleted_at    = $deleted_at;
    }

    public static function fromDatabase($media_id, $file_url, $file_name, $media_type, $file_size_bytes, $media_status, $uploaded_at, $deleted_at, $uploaded_by = null)
    {
        return new self($file_url, $file_name, $media_type, $file_size_bytes, $media_id, $uploaded_at, $deleted_at, $media_status, $uploaded_by);
    }

    public function getMediaId()
    {
        return $this->media_id;
    }

    public function getUploadedBy()
    {
        return $this->uploaded_by;
    }

    public function getFileUrl()
    {
        return $this->file_url;
    }

    public function getFileName()
    {
        return $this->file_name;
    }

    public function getMediaType()
    {
        return $this->media_type;
    }

    public function getFileSizeBytes()
    {
        return $this->file_size_bytes;
    }

    public function getMediaStatus()
    {
        return $this->media_status;
    }

    public function getUploadedAt()
    {
        return $this->uploaded_at;
    }

    public function getDeletedAt()
    {
        return $this->deleted_at;
    }

    public function setMediaId($media_id)
    {
        $this->media_id = $media_id;
    }

    public function setUploadedBy($uploaded_by)
    {
        $this->uploaded_by = $uploaded_by ? (int) $uploaded_by : null;
    }

    public function setFileUrl($file_url)
    {
        $this->file_url = $file_url;
    }

    public function setFileName($file_name)
    {
        $this->file_name = $file_name;
    }

    public function setMediaType($media_type)
    {
        $this->media_type = $media_type;
    }

    public function setFileSizeBytes($file_size_bytes)
    {
        $this->file_size_bytes = (int) $file_size_bytes;
    }

    public function setMediaStatus($media_status)
    {
        $this->media_status = (int) $media_status;
    }

    public function setUploadedAt($uploaded_at)
    {
        $this->uploaded_at = $uploaded_at;
    }

    private function setDeletedAt($deleted_at)
    {
        $this->deleted_at = $deleted_at;
    }

    public function softDelete()
    {
        $this->setMediaStatus(0);
        $this->setDeletedAt(date('Y-m-d H:i:s'));
    }

    public function restore()
    {
        $this->setMediaStatus(1);
        $this->setDeletedAt(null);
    }

    public function isDeleted()
    {
        return (int) $this->media_status === 0 || $this->deleted_at !== null;
    }
}
