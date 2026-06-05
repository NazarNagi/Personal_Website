<?php

require_once __DIR__ . '/../../Services/UserServices/MediaService.php';

class MediaController
{
    private $mediaService;

    public function __construct(MediaService $mediaService)
    {
        $this->mediaService = $mediaService;
    }

    public function create()
    {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (empty($_SESSION['user_id'])) {
            header("Location: index.php?action=login");
            exit;
        }

        require_once __DIR__ . '/../../Views/user/OwnerView/Media/crud.php';
    }

    public function store($files)
    {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $userId = $_SESSION['user_id'] ?? null;
        if (!$userId) {
            http_response_code(401);
            echo json_encode(['error' => 'Unauthorized']);
            return;
        }

        if (!isset($files['media_file'])) {
            header('Location: index.php?action=dashboard&page=media&error=' . urlencode('No file uploaded.'));
            exit;
        }

        try {
            $this->mediaService->uploadMedia($files['media_file'], $userId);
            header('Location: index.php?action=dashboard&page=media&success=' . urlencode('Media uploaded successfully.'));
            exit;
        } catch (Exception $e) {
            header('Location: index.php?action=dashboard&page=media&error=' . urlencode($e->getMessage()));
            exit;
        }
    }

    public function destroy($mediaId)
    {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $userId = $_SESSION['user_id'] ?? null;
        if (!$userId) {
            http_response_code(401);
            echo json_encode(['error' => 'Unauthorized']);
            return;
        }

        try {
            $this->mediaService->deleteMedia($mediaId);
            header('Location: index.php?action=dashboard&page=media&success=' . urlencode('Media deleted successfully.'));
            exit;
        } catch (Exception $e) {
            header('Location: index.php?action=dashboard&page=media&error=' . urlencode($e->getMessage()));
            exit;
        }
    }
}
