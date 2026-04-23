<?php

class Certification
{
    // Attributes mapped from `certification` table
    private $cert_id;
    private $user_id;
    private $name;
    private $issuing_organization;
    private $issue_date;
    private $expiration_date;
    private $cert_url;
    private $certification_status;
    private $created_at;
    private $deleted_at;

    public function __construct(
        $user_id,
        $name,
        $issuing_organization,
        $issue_date,
        $expiration_date = null,
        $cert_url = null,
        $cert_id = null,
        $created_at = null,
        $deleted_at = null,
        $certification_status = 0
    ) {
        $this->cert_id = $cert_id;
        $this->user_id = $user_id;
        $this->name = $name;
        $this->issuing_organization = $issuing_organization;
        $this->issue_date = $issue_date;
        $this->expiration_date = $expiration_date;
        $this->cert_url = $cert_url;
        $this->certification_status = (int) $certification_status;
        $this->created_at = $created_at ?? date('Y-m-d H:i:s');
        $this->deleted_at = $deleted_at;
    }

    public static function fromDatabase(
        $cert_id,
        $user_id,
        $name,
        $issuing_organization,
        $issue_date,
        $expiration_date,
        $cert_url,
        $certification_status,
        $created_at,
        $deleted_at
    ) {
        return new self(
            $user_id,
            $name,
            $issuing_organization,
            $issue_date,
            $expiration_date,
            $cert_url,
            $cert_id,
            $created_at,
            $deleted_at,
            $certification_status
        );
    }

    public function getCertId()
    {
        return $this->cert_id;
    }

    public function getUserId()
    {
        return $this->user_id;
    }

    public function getName()
    {
        return $this->name;
    }

    public function getIssuingOrganization()
    {
        return $this->issuing_organization;
    }

    public function getIssueDate()
    {
        return $this->issue_date;
    }

    public function getExpirationDate()
    {
        return $this->expiration_date;
    }

    public function getCertUrl()
    {
        return $this->cert_url;
    }

    public function getCertificationStatus()
    {
        return $this->certification_status;
    }

    public function getCreatedAt()
    {
        return $this->created_at;
    }

    public function getDeletedAt()
    {
        return $this->deleted_at;
    }

    public function setCertId($cert_id)
    {
        $this->cert_id = $cert_id;
    }

    public function setUserId($user_id)
    {
        $this->user_id = $user_id;
    }

    public function setName($name)
    {
        $this->name = $name;
    }

    public function setIssuingOrganization($issuing_organization)
    {
        $this->issuing_organization = $issuing_organization;
    }

    public function setIssueDate($issue_date)
    {
        $this->issue_date = $issue_date;
    }

    public function setExpirationDate($expiration_date)
    {
        $this->expiration_date = $expiration_date;
    }

    public function setCertUrl($cert_url)
    {
        $this->cert_url = $cert_url;
    }

    public function setCertificationStatus($certification_status)
    {
        $this->certification_status = (int) $certification_status;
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
        $this->setCertificationStatus(1);
        $this->setDeletedAt(date('Y-m-d H:i:s'));
    }

    public function restore()
    {
        $this->setCertificationStatus(0);
        $this->setDeletedAt(null);
    }

    public function isDeleted()
    {
        return (int) $this->certification_status === 1 || $this->deleted_at !== null;
    }
}
