<?php

require_once __DIR__ . '/../../Models/ModelsRepository/MediaRepository.php';
require_once __DIR__ . '/../../Models/Media.php';

class MediaService
{
    private $mediaRepository;

    public function __construct(MediaRepository $mediaRepository)
    {
        $this->mediaRepository = $mediaRepository;
    }

    public function getAllActiveMedia($limit = 100, $offset = 0)
    {
        return $this->mediaRepository->findAllActive($limit, $offset);
    }

    public function uploadMedia(array $fileData, $userId = null)
    {
        // $fileData should be from $_FILES['media_file']
        if (!isset($fileData['tmp_name']) || empty($fileData['tmp_name'])) {
            throw new InvalidArgumentException('No file uploaded or upload error.');
        }

        $uploadDir = __DIR__ . '/../../../public/uploads/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $fileName = basename($fileData['name']);
        // Sanitize file name
        $fileName = preg_replace('/[^A-Za-z0-9.\-_]/', '_', $fileName);
        
        // Ensure unique filename
        $uniqueName = uniqid() . '_' . $fileName;
        $targetPath = $uploadDir . $uniqueName;

        if (!move_uploaded_file($fileData['tmp_name'], $targetPath)) {
            throw new RuntimeException('Failed to move uploaded file.');
        }

        // Determine media type (image, video, document, etc.)
        $mimeType = mime_content_type($targetPath);
        $mediaType = 'document';
        if (strpos($mimeType, 'image/') === 0) {
            $mediaType = 'image';
        } elseif (strpos($mimeType, 'video/') === 0) {
            $mediaType = 'video';
        } elseif (strpos($mimeType, 'audio/') === 0) {
            $mediaType = 'audio';
        }

        $fileSizeBytes = filesize($targetPath);
        $fileUrl = '/public/uploads/' . $uniqueName;

        $media = new Media(
            $fileUrl,
            $fileName,
            $mediaType,
            $fileSizeBytes
        );

        // Link the media to its uploader
        if ($userId) {
            $media->setUploadedBy($userId);
        }

        $mediaId = $this->mediaRepository->createMedia($media);

        if (!$mediaId) {
            // Cleanup file if DB insert fails
            unlink($targetPath);
            throw new RuntimeException('Failed to save media record to database.');
        }

        $media->setMediaId($mediaId);
        return $media;
    }

    public function getMediaByUser($userId, $limit = 100, $offset = 0)
    {
        return $this->mediaRepository->findByUser($userId, $limit, $offset);
    }

    public function deleteMedia($mediaId)
    {
        $media = $this->mediaRepository->findById((int)$mediaId);
        if (!$media) {
            throw new RuntimeException('Media not found.');
        }

        // Soft delete the DB record
        $success = $this->mediaRepository->softDeleteMedia($mediaId);
        if (!$success) {
            throw new RuntimeException('Failed to delete media record.');
        }

        return true;
    }
}
