<?php

require_once __DIR__ . '/../../Services/UserServices/PostService.php';

class UserPostController
{
    private $postService;

    public function __construct(PostService $postService)
    {
        $this->postService = $postService;
    }

    public function create()
    {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (empty($_SESSION['user_id'])) {
            header("Location: index.php?action=login");
            exit;
        }
        
        // Ensure they have a blog_id in $_GET if they clicked from a specific blog,
        // or let the view handle it
        require_once __DIR__ . '/../../Views/user/OwnerView/BlogPost/crud.php';
    }

    public function edit($postId)
    {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $userId = $_SESSION['user_id'] ?? null;
        if (!$userId) {
            header("Location: index.php?action=login");
            exit;
        }

        try {
            $post = $this->postService->getOwnedPost($postId, $userId);
            require_once __DIR__ . '/../../Views/user/OwnerView/BlogPost/crud.php';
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
            $post = $this->postService->createPost($request, $userId, $_FILES ?? []);
            header('Location: index.php?action=dashboard&page=blogs&success=' . urlencode('Post created successfully.'));
            exit;
        } catch (Exception $e) {
            http_response_code(400);
            echo json_encode(['error' => $e->getMessage()]);
        }
    }

    public function update($postId, $request)
    {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $userId = $_SESSION['user_id'] ?? null;
        if (!$userId) {
            http_response_code(401);
            echo json_encode(['error' => 'Unauthorized']);
            return;
        }

        try {
            $post = $this->postService->updatePost($postId, $request, $userId, $_FILES ?? []);
            header('Location: index.php?action=dashboard&page=blogs&success=' . urlencode('Post updated successfully.'));
            exit;
        } catch (Exception $e) {
            http_response_code(400);
            echo json_encode(['error' => $e->getMessage()]);
        }
    }

    public function destroy($postId)
    {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $userId = $_SESSION['user_id'] ?? null;
        if (!$userId) throw new Exception('Unauthorized');

        try {
            $this->postService->deletePost($postId, $userId);
            header('Location: index.php?action=dashboard&page=blogs&success=' . urlencode('Post deleted successfully.'));
            exit;
        } catch (Exception $e) {
            http_response_code(400);
            echo json_encode(['error' => $e->getMessage()]);
        }
    }

    public function publish($postId)
    {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $userId = $_SESSION['user_id'] ?? null;
        if (!$userId) throw new Exception('Unauthorized');

        try {
            $this->postService->publishPost($postId, $userId);
            header('Location: index.php?action=dashboard&page=blogs&success=' . urlencode('Post published successfully.'));
            exit;
        } catch (Exception $e) {
            http_response_code(400);
            echo json_encode(['error' => $e->getMessage()]);
        }
    }

    public function unpublish($postId)
    {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $userId = $_SESSION['user_id'] ?? null;
        if (!$userId) throw new Exception('Unauthorized');

        try {
            $this->postService->unpublishPost($postId, $userId);
            header('Location: index.php?action=dashboard&page=blogs&success=' . urlencode('Post unpublished successfully.'));
            exit;
        } catch (Exception $e) {
            http_response_code(400);
            echo json_encode(['error' => $e->getMessage()]);
        }
    }
}
