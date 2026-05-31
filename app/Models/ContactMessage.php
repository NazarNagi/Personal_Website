<?php

class ContactMessage
{
    private $id;
    private $user_id;
    private $sender_name;
    private $sender_email;
    private $subject;
    private $message;
    private $is_read;
    private $created_at;

    public function __construct($user_id, $sender_name, $sender_email, $subject, $message, $is_read = 0, $id = null, $created_at = null)
    {
        $this->user_id = $user_id;
        $this->sender_name = $sender_name;
        $this->sender_email = $sender_email;
        $this->subject = $subject;
        $this->message = $message;
        $this->is_read = (int)$is_read;
        $this->id = $id;
        $this->created_at = $created_at;
    }

    public function getId() { return $this->id; }
    public function getUserId() { return $this->user_id; }
    public function getSenderName() { return $this->sender_name; }
    public function getSenderEmail() { return $this->sender_email; }
    public function getSubject() { return $this->subject; }
    public function getMessage() { return $this->message; }
    public function isRead() { return $this->is_read === 1; }
    public function getCreatedAt() { return $this->created_at; }

    public function markAsRead() { $this->is_read = 1; }
}
