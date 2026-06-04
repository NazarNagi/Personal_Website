<?php

require_once __DIR__ . '/../../Services/UserServices/LectureService.php';

class UserLectureController
{
    private $lectureService;

    public function __construct(LectureService $lectureService)
    {
        $this->lectureService = $lectureService;
    }

    public function create()
    {
        if (session_status() === PHP_SESSION_NONE)
            session_start();
        if (empty($_SESSION['user_id'])) {
            header("Location: index.php?action=login");
            exit;
        }

        require_once __DIR__ . '/../../Views/user/OwnerView/Lecture/crud.php';
    }

    public function edit($lectureId)
    {
        if (session_status() === PHP_SESSION_NONE)
            session_start();
        $userId = $_SESSION['user_id'] ?? null;
        if (!$userId) {
            header("Location: index.php?action=login");
            exit;
        }

        try {
            $lecture = $this->lectureService->getOwnedLecture($lectureId, $userId);
            require_once __DIR__ . '/../../Views/user/OwnerView/Lecture/crud.php';
        } catch (Exception $e) {
            die($e->getMessage());
        }
    }

    public function store($request)
    {
        if (session_status() === PHP_SESSION_NONE)
            session_start();
        $userId = $_SESSION['user_id'] ?? null;
        if (!$userId) {
            http_response_code(401);
            echo json_encode(['error' => 'Unauthorized']);
            return;
        }

        try {
            $lecture = $this->lectureService->createLecture($request, $_FILES, $userId);
            header('Location: index.php?action=dashboard&page=courses&success=' . urlencode('Lecture created successfully.'));
            exit;
        } catch (Exception $e) {
            http_response_code(400);
            echo json_encode(['error' => $e->getMessage()]);
        }
    }

    public function update($lectureId, $request)
    {
        if (session_status() === PHP_SESSION_NONE)
            session_start();
        $userId = $_SESSION['user_id'] ?? null;
        if (!$userId) {
            http_response_code(401);
            echo json_encode(['error' => 'Unauthorized']);
            return;
        }

        try {
            $lecture = $this->lectureService->updateLecture($lectureId, $request, $_FILES, $userId);
            header('Location: index.php?action=dashboard&page=courses&success=' . urlencode('Lecture updated successfully.'));
            exit;
        } catch (Exception $e) {
            http_response_code(400);
            echo json_encode(['error' => $e->getMessage()]);
        }
    }

    public function destroy($lectureId)
    {
        if (session_status() === PHP_SESSION_NONE)
            session_start();
        $userId = $_SESSION['user_id'] ?? null;
        if (!$userId)
            throw new Exception('Unauthorized');

        try {
            $this->lectureService->deleteLecture($lectureId, $userId);
            header('Location: index.php?action=dashboard&page=courses&success=' . urlencode('Lecture deleted successfully.'));
            exit;
        } catch (Exception $e) {
            http_response_code(400);
            echo json_encode(['error' => $e->getMessage()]);
        }
    }


}
