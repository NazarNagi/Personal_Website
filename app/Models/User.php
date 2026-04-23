<?php

class User
{
    // Attributes
    private $user_id;
    private $username;
    private $email;
    private $password_hash;
    private $created_at;
    private $user_role;
    private $deleted_at;
    private $user_status;

    private function __construct($username, $email, $password_hash, $user_role = 'user', $user_id = null, $created_at = null, $user_status = 0, $deleted_at = null)
    {
        $this->user_id = $user_id;
        $this->username = $username;
        $this->email = $email;
        $this->password_hash = $password_hash;
        $this->created_at = $created_at ?? date('Y-m-d H:i:s');
        $this->user_role = $user_role;
        $this->deleted_at = $deleted_at;
        $this->user_status = (int) $user_status;
    }

    public static function registerUser($username, $email, $user_password, $user_role = 'user', $user_status = 0)
    {
        $password_hash = password_hash($user_password, PASSWORD_DEFAULT);
        return new self($username, $email, $password_hash, $user_role, null, null, $user_status, null);
    }

    public static function fromDatabase($user_id, $username, $email, $password_hash, $user_role, $created_at, $user_status, $deleted_at)
    {
        return new self($username, $email, $password_hash, $user_role, $user_id, $created_at, $user_status, $deleted_at);
    }

    // Getters
    public function getUserId()
    {
        return $this->user_id;
    }

    public function getUsername()
    {
        return $this->username;
    }

    public function getEmail()
    {
        return $this->email;
    }

    private function getPasswordHash()
    {
        return $this->password_hash;
    }

    public function getCreatedAt()
    {
        return $this->created_at;
    }

    public function getUserRole()
    {
        return $this->user_role;
    }

    public function getDeletedAt()
    {
        return $this->deleted_at;
    }

    public function getUserStatus()
    {
        return $this->user_status;
    }

    // Setters
    private function setUserId($user_id)
    {
        $this->user_id = $user_id;
    }

    public function setUsername($username)
    {
        $this->username = $username;
    }

    public function setEmail($email)
    {
        $this->email = $email;
    }

    private function setPassword($password)
    {
        $this->password_hash = $this->hashPassword($password);
    }

    public function updatePassword($newPassword)
    {
        $this->setPassword($newPassword);
    }

    private function setPasswordHash($password_hash)
    {
        $this->password_hash = $password_hash;
    }

    public function setCreatedAt($created_at)
    {
        $this->created_at = $created_at;
    }

    private function setUserRole($user_role)
    {
        $this->user_role = $user_role;
    }

    private function setDeletedAt($deleted_at)
    {
        $this->deleted_at = $deleted_at;
    }

    public function softDelete()
    {
        $this->setDeletedAt(date('Y-m-d H:i:s'));
    }

    public function restore()
    {
        $this->setDeletedAt(null);
    }

    private function setUserStatus($user_status)
    {
        $this->user_status = (int) $user_status;
    }

    public function disableUser()
    {
        $this->setUserStatus(0);
    }
    public function enableUser()
    {
        $this->setUserStatus(1);
    }

    // Password handling
    private function hashPassword($password)
    {
        return password_hash($password, PASSWORD_DEFAULT);
    }

    private function verifyPassword($password, $hash)
    {
        return password_verify($password, $hash);
    }

    public function checkPassword($password)
    {
        return $this->verifyPassword($password, $this->password_hash);
    }
}
