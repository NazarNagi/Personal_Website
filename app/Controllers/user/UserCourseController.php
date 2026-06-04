<?php

require_once __DIR__ . '/../../Services/UserServices/CourseService.php';

class UserCourseController
{
    private $courseService;

    public function __construct(CourseService $courseService)
    {
        $this->courseService = $courseService;
    }

    public function create()
    {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (empty($_SESSION['user_id'])) {
            header("Location: index.php?action=login");
            exit;
        }
        require_once __DIR__ . '/../../Views/user/OwnerView/Course/crud.php';
    }

    public function edit($courseId)
    {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $userId = $_SESSION['user_id'] ?? null;
        if (!$userId) {
            header("Location: index.php?action=login");
            exit;
        }

        try {
            $course = $this->courseService->getOwnedCourse($courseId, $userId);
            require_once __DIR__ . '/../../Views/user/OwnerView/Course/crud.php';
        } catch (Exception $e) {
            die($e->getMessage());
        }
    }

    public function store($request)
    {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $userId = $_SESSION['user_id'] ?? null;
        if (!$userId) {
            http_response_code(401);
            echo json_encode(['error' => 'Unauthorized']);
            return;
        }

        try {
            $course = $this->courseService->createCourse($request, $_FILES, $userId);
            header('Location: index.php?action=dashboard&page=courses&success=' . urlencode('Course created successfully.'));
            exit;
        } catch (Exception $e) {
            http_response_code(400);
            echo json_encode(['error' => $e->getMessage()]);
        }
    }

    public function update($courseId, $request)
    {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $userId = $_SESSION['user_id'] ?? null;
        if (!$userId) {
            http_response_code(401);
            echo json_encode(['error' => 'Unauthorized']);
            return;
        }

        try {
            $course = $this->courseService->updateCourse($courseId, $request, $_FILES, $userId);
            header('Location: index.php?action=dashboard&page=courses&success=' . urlencode('Course updated successfully.'));
            exit;
        } catch (Exception $e) {
            http_response_code(400);
            echo json_encode(['error' => $e->getMessage()]);
        }
    }

    public function destroy($courseId)
    {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $userId = $_SESSION['user_id'] ?? null;
        if (!$userId) throw new Exception('Unauthorized');

        try {
            $this->courseService->deleteCourse($courseId, $userId);
            header('Location: index.php?action=dashboard&page=courses&success=' . urlencode('Course deleted successfully.'));
            exit;
        } catch (Exception $e) {
            http_response_code(400);
            echo json_encode(['error' => $e->getMessage()]);
        }
    }
}
