<?php

class Profile
{
    private $id;
    private $user_id;
    private $title;
    private $about_info;
    private $contact_email;
    private $created_at;
    private $updated_at;

    public function __construct($user_id, $title = null, $about_info = null, $contact_email = null, $id = null, $created_at = null, $updated_at = null)
    {
        $this->user_id = $user_id;
        $this->title = $title;
        $this->about_info = $about_info;
        $this->contact_email = $contact_email;
        $this->id = $id;
        $this->created_at = $created_at;
        $this->updated_at = $updated_at;
    }

    public function getId() { return $this->id; }
    public function getUserId() { return $this->user_id; }
    public function getTitle() { return $this->title; }
    public function getAboutInfo() { return $this->about_info; }
    public function getContactEmail() { return $this->contact_email; }
    public function getCreatedAt() { return $this->created_at; }
    public function getUpdatedAt() { return $this->updated_at; }

    public function setTitle($title) { $this->title = $title; }
    public function setAboutInfo($about) { $this->about_info = $about; }
    public function setContactEmail($email) { $this->contact_email = $email; }
}
