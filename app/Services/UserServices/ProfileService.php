<?php

class ProfileService
{
    private $profileRepository;

    public function __construct(ProfileRepository $profileRepository)
    {
        $this->profileRepository = $profileRepository;
    }

    public function getProfile($user_id)
    {
        return $this->profileRepository->findByUserId($user_id);
    }

    public function saveProfile($user_id, $data)
    {
        $title = trim($data['title'] ?? '');
        $about_info = trim($data['about_info'] ?? '');
        $contact_email = trim($data['contact_email'] ?? '');

        // Basic validation
        if ($contact_email !== '' && !filter_var($contact_email, FILTER_VALIDATE_EMAIL)) {
            throw new InvalidArgumentException("Invalid contact email format.");
        }

        $profile = new Profile($user_id, $title, $about_info, $contact_email);
        $success = $this->profileRepository->createOrUpdateProfile($profile);

        if (!$success) {
            throw new RuntimeException("Failed to save profile.");
        }

        return true;
    }
}
