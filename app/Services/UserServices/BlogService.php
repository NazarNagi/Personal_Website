<?php

require_once __DIR__ . '/../../Models/ModelsRepository/BlogRepository.php';
require_once __DIR__ . '/../../Models/Blog.php';
require_once __DIR__ . '/SanitizerService.php';

class BlogService
{
    private $blogRepository;
    private $mediaService;
    private $pivotRepository;

    public function __construct(BlogRepository $blogRepository, MediaService $mediaService = null, PivotRepository $pivotRepository = null)
    {
        $this->blogRepository = $blogRepository;
        $this->mediaService = $mediaService;
        $this->pivotRepository = $pivotRepository;
    }

    public function getBlogsByUser($userId)
    {
        return $this->blogRepository->findByUser($userId);
    }

    public function getBlogById($blogId)
    {
        return $this->blogRepository->findById($blogId);
    }

    public function getOwnedBlog($blogId, $userId)
    {
        $blog = $this->blogRepository->findById($blogId);
        if (!$blog || $blog->getUserId() !== (int)$userId) {
            throw new RuntimeException('Blog not found or access denied.');
        }
        return $blog;
    }

    public function createBlog(array $data, $userId, array $files = [])
    {
        $sanitized = $this->validateBlogData($data);

        $blog = new Blog(
            $userId,
            $sanitized['title'],
            $sanitized['description'] ?? null
        );

        if (isset($data['blog_status'])) {
            $blog->setBlogStatus((int)$data['blog_status']);
        }

        $success = $this->blogRepository->createBlog($blog);

        if (!$success) {
            throw new RuntimeException('Failed to create blog.');
        }

        if (!empty($files['blog_cover']) && $files['blog_cover']['error'] === UPLOAD_ERR_OK && $this->mediaService && $this->pivotRepository) {
            $media = $this->mediaService->uploadMedia($files['blog_cover']);
            $this->pivotRepository->attachMediaToBlog($blog->getBlogId(), $media->getMediaId(), 'blog_cover');
        }

        return $blog;
    }

    public function updateBlog($blogId, array $data, $userId, array $files = [])
    {
        $blog = $this->getOwnedBlog((int)$blogId, (int)$userId);
        
        $sanitized = $this->validateBlogData(array_merge($data, ['blog_id' => $blogId, 'user_id' => $userId]));

        $blog->setTitle($sanitized['title']);
        if (isset($sanitized['description'])) {
            $blog->setDescription($sanitized['description']);
        }

        if (isset($data['blog_status'])) {
            $blog->setBlogStatus((int)$data['blog_status']);
        }

        $success = $this->blogRepository->updateBlog($blogId, $blog);

        if (!$success) {
            throw new RuntimeException('Failed to update blog.');
        }

        if (!empty($files['blog_cover']) && $files['blog_cover']['error'] === UPLOAD_ERR_OK && $this->mediaService && $this->pivotRepository) {
            $media = $this->mediaService->uploadMedia($files['blog_cover']);
            
            // Unlink existing covers conceptually by detaching all current covers.
            $existingMedia = $this->pivotRepository->listBlogMedia($blogId);
            foreach ($existingMedia as $m) {
                if ($m->getMediaRole() === 'blog_cover') {
                    $this->pivotRepository->detachMediaFromBlog($blogId, $m->getMediaId());
                }
            }

            $this->pivotRepository->attachMediaToBlog($blogId, $media->getMediaId(), 'blog_cover');
        }

        return $blog;
    }

    public function disableBlog($blogId, $userId)
    {
        $this->getOwnedBlog((int)$blogId, (int)$userId);
        return $this->blogRepository->softDeleteBlog($blogId);
    }

    public function deleteBlog($blogId, $userId)
    {
        // For soft delete, same as disable
        return $this->disableBlog($blogId, $userId);
    }

    private function validateBlogData(array $data)
    {
        $sanitized = [];

        if (empty($data['title'])) {
            throw new InvalidArgumentException('Blog title is required.');
        }

        $sanitized['title'] = trim(strip_tags($data['title']));
        $sanitized['description'] = isset($data['description']) ? SanitizerService::cleanHtml($data['description']) : null;

        // Verification for updates
        if (!empty($data['blog_id'])) {
            $blog = $this->blogRepository->findById((int)$data['blog_id']);
            if ($blog === null) {
                throw new RuntimeException('Blog not found.');
            }
            if (!empty($data['user_id']) && $blog->getUserId() !== (int)$data['user_id']) {
                throw new RuntimeException('Not authorized to modify this blog.');
            }
            $sanitized['blog_id'] = (int)$data['blog_id'];
        }

        return $sanitized;
    }
}
