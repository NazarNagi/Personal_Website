<?php

require_once __DIR__ . '/../../Services/UserServices/BlogService.php';

class UserBlogController
{
    private $blogService;

    public function __construct(BlogService $blogService)
    {
        $this->blogService = $blogService;
    }

    public function create()
    {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (empty($_SESSION['user_id'])) {
            header("Location: index.php?action=login");
            exit;
        }
        require_once __DIR__ . '/../../Views/user/OwnerView/Blog/crud.php';
    }

    public function edit($blogId)
    {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $userId = $_SESSION['user_id'] ?? null;
        if (!$userId) {
            header("Location: index.php?action=login");
            exit;
        }

        try {
            $blog = $this->blogService->getOwnedBlog($blogId, $userId);
            require_once __DIR__ . '/../../Views/user/OwnerView/Blog/crud.php';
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
            $blog = $this->blogService->createBlog($request, $userId, $_FILES ?? []);
            header('Location: index.php?action=dashboard&page=blogs&success=' . urlencode('Blog created successfully.'));
            exit;
        } catch (Exception $e) {
            http_response_code(400);
            echo json_encode(['error' => $e->getMessage()]);
        }
    }

    public function update($blogId, $request)
    {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $userId = $_SESSION['user_id'] ?? null;
        if (!$userId) {
            http_response_code(401);
            echo json_encode(['error' => 'Unauthorized']);
            return;
        }

        try {
            $blog = $this->blogService->updateBlog($blogId, $request, $userId, $_FILES ?? []);
            header('Location: index.php?action=dashboard&page=blogs&success=' . urlencode('Blog updated successfully.'));
            exit;
        } catch (Exception $e) {
            http_response_code(400);
            echo json_encode(['error' => $e->getMessage()]);
        }
    }

    public function destroy($blogId)
    {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $userId = $_SESSION['user_id'] ?? null;
        if (!$userId) throw new Exception('Unauthorized');

        try {
            $this->blogService->deleteBlog($blogId, $userId);
            header('Location: index.php?action=dashboard&page=blogs&success=' . urlencode('Blog deleted successfully.'));
            exit;
        } catch (Exception $e) {
            http_response_code(400);
            echo json_encode(['error' => $e->getMessage()]);
        }
    }
}
