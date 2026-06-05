<?php
require_once __DIR__ . '/../Profile.php';

class ProfileRepository
{
    private $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function findByUserId($user_id)
    {
        $stmt = $this->db->prepare("SELECT * FROM Profile WHERE user_id = :user_id");
        $stmt->execute(['user_id' => $user_id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$row) {
            return null;
        }

        return new Profile(
            $row['user_id'],
            $row['title'],
            $row['about_info'],
            $row['contact_email'],
            $row['github_username'],
            $row['id'],
            $row['created_at'],
            $row['updated_at']
        );
    }

    public function createOrUpdateProfile(Profile $profile)
    {
        // UPSERT logic using ON DUPLICATE KEY UPDATE
        $sql = "INSERT INTO Profile (user_id, title, about_info, contact_email, github_username) 
                VALUES (:user_id, :title, :about_info, :contact_email, :github_username)
                ON DUPLICATE KEY UPDATE 
                title = VALUES(title), 
                about_info = VALUES(about_info), 
                contact_email = VALUES(contact_email),
                github_username = VALUES(github_username)";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'user_id' => $profile->getUserId(),
            'title' => $profile->getTitle(),
            'about_info' => $profile->getAboutInfo(),
            'contact_email' => $profile->getContactEmail(),
            'github_username' => $profile->getGithubUsername()
        ]);
    }
}
