<?php
require_once __DIR__ . '/SanitizerService.php';

class ProfileService
{
    private $profileRepository;
    private $mediaService;
    private $pivotRepository;

    public function __construct(ProfileRepository $profileRepository, MediaService $mediaService = null, PivotRepository $pivotRepository = null)
    {
        $this->profileRepository = $profileRepository;
        $this->mediaService      = $mediaService;
        $this->pivotRepository   = $pivotRepository;
    }

    public function getProfile($user_id)
    {
        return $this->profileRepository->findByUserId($user_id);
    }

    public function saveProfile($user_id, $data, array $files = [])
    {
        $title         = trim($data['title'] ?? '');
        $about_info    = isset($data['about_info']) ? SanitizerService::cleanHtml($data['about_info']) : '';
        $contact_email = trim($data['contact_email'] ?? '');
        $github_username = trim($data['github_username'] ?? '');

        // Basic validation
        if ($contact_email !== '' && !filter_var($contact_email, FILTER_VALIDATE_EMAIL)) {
            throw new InvalidArgumentException("Invalid contact email format.");
        }

        $profile = new Profile($user_id, $title, $about_info, $contact_email, $github_username);
        $success = $this->profileRepository->createOrUpdateProfile($profile);

        if (!$success) {
            throw new RuntimeException("Failed to save profile.");
        }

        // Re-fetch the saved profile to get its DB id for pivot attachment
        $savedProfile = $this->profileRepository->findByUserId($user_id);
        if ($savedProfile) {
            $this->handleProfileMediaUploads($savedProfile->getId(), $files);
        }

        return true;
    }

    private function handleProfileMediaUploads($profileId, array $files)
    {
        if (!$this->mediaService || !$this->pivotRepository) {
            return;
        }

        if (!empty($files['profile_photo']) && $files['profile_photo']['error'] === UPLOAD_ERR_OK) {
            // Replace any existing photo: detach specific role, then attach the new one
            $this->pivotRepository->detachMediaFromProfileByRole($profileId, 'profile_photo');

            $media = $this->mediaService->uploadMedia($files['profile_photo']);
            if ($media) {
                $this->pivotRepository->attachMediaToProfile($profileId, $media->getMediaId(), 'profile_photo');
            }
        }

        if (!empty($files['navbar_logo']) && $files['navbar_logo']['error'] === UPLOAD_ERR_OK) {
            $this->pivotRepository->detachMediaFromProfileByRole($profileId, 'navbar_logo');

            $media = $this->mediaService->uploadMedia($files['navbar_logo']);
            if ($media) {
                $this->pivotRepository->attachMediaToProfile($profileId, $media->getMediaId(), 'navbar_logo');
            }
        }
    }
}
