<?php

class UserProfileController
{
    private $profileService;

    public function __construct(ProfileService $profileService)
    {
        $this->profileService = $profileService;
    }

    public function store(array $postData)
    {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $user_id = $_SESSION['user_id'] ?? null;

        if (!$user_id) {
            header('Location: index.php?action=login');
            exit;
        }

        try {
            $this->profileService->saveProfile($user_id, $postData, $_FILES);
            header('Location: index.php?action=dashboard&page=profile&success=' . urlencode('Profile updated successfully!'));
            exit;
        } catch (Exception $e) {
            header('Location: index.php?action=dashboard&page=profile&error=' . urlencode($e->getMessage()));
            exit;
        }
    }
}
