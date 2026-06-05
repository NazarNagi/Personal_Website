<?php

require_once __DIR__ . '/../../Models/ModelsRepository/PostRepository.php';
require_once __DIR__ . '/../../Models/ModelsRepository/BlogRepository.php';
require_once __DIR__ . '/../../Models/Post.php';
require_once __DIR__ . '/SanitizerService.php';

class PostService
{
    private $postRepository;
    private $blogRepository;
    private $mediaService;
    private $pivotRepository;

    public function __construct(PostRepository $postRepository, BlogRepository $blogRepository, MediaService $mediaService = null, PivotRepository $pivotRepository = null)
    {
        $this->postRepository = $postRepository;
        $this->blogRepository = $blogRepository;
        $this->mediaService = $mediaService;
        $this->pivotRepository = $pivotRepository;
    }

    public function getDraftsByAuthor($userId, $limit = 50, $offset = 0)
    {
        return $this->postRepository->findDraftsByAuthor($userId, $limit, $offset);
    }

    public function getPostsByBlog($blogId, $limit = 50, $offset = 0)
    {
        return $this->postRepository->findByBlog($blogId, $limit, $offset);
    }

    public function getPostById($postId)
    {
        return $this->postRepository->findById($postId);
    }

    public function getOwnedPost($postId, $userId)
    {
        $post = $this->postRepository->findById($postId);
        if (!$post) {
            throw new RuntimeException('Post not found.');
        }

        // Verify that the blog belongs to the user
        $blog = $this->blogRepository->findById($post->getBlogId());
        if (!$blog || $blog->getUserId() !== (int)$userId) {
            throw new RuntimeException('Access denied. You do not own the parent blog.');
        }

        return $post;
    }

    public function createPost(array $data, $userId, array $files = [])
    {
        $sanitized = $this->validatePostData($data, $userId);

        $post = new Post(
            $sanitized['blog_id'],
            $sanitized['title'],
            $sanitized['slug'],
            $sanitized['content'],
            $sanitized['publish_state'] ?? 'draft'
        );

        if (isset($data['post_status'])) {
            $post->setPostStatus((int)$data['post_status']);
        }
        
        // Handle published_at date
        if (!empty($data['published_at'])) {
            $post->setPublishedAt($data['published_at']);
        } elseif ($post->getPublishState() === 'published') {
            // Auto-set publish date if publishing without an explicit date
            $post->setPublishedAt(date('Y-m-d H:i:s'));
        }

        $success = $this->postRepository->createPost($post);

        if (!$success) {
            throw new RuntimeException('Failed to create post.');
        }

        $this->handlePostMediaUploads($post->getPostId(), $files);

        if ($this->pivotRepository && isset($data['mentioned_projects']) && is_array($data['mentioned_projects'])) {
            foreach ($data['mentioned_projects'] as $projectId) {
                $this->pivotRepository->mentionProjectInPost($post->getPostId(), (int)$projectId);
            }
        }

        return $post;
    }

    public function updatePost($postId, array $data, $userId, array $files = [])
    {
        $post = $this->getOwnedPost((int)$postId, (int)$userId);
        
        $sanitized = $this->validatePostData(array_merge($data, ['post_id' => $postId]), $userId);

        $post->setBlogId($sanitized['blog_id']);
        $post->setTitle($sanitized['title']);
        $post->setSlug($sanitized['slug']);
        $post->setContent($sanitized['content']);
        
        if (isset($sanitized['publish_state'])) {
            $post->setPublishState($sanitized['publish_state']);
        }

        if (isset($data['post_status'])) {
            $post->setPostStatus((int)$data['post_status']);
        }

        // Handle published_at date
        if (!empty($data['published_at'])) {
            // User explicitly set a publish date via the form
            $post->setPublishedAt($data['published_at']);
        } elseif ($post->getPublishState() === 'published' && !$post->getPublishedAt()) {
            // Switching to published without a date — auto-set to now
            $post->setPublishedAt(date('Y-m-d H:i:s'));
        } elseif ($post->getPublishState() === 'draft') {
            // Switched back to draft — clear the publish date
            $post->setPublishedAt(null);
        }

        $success = $this->postRepository->updatePost($postId, $post);

        if (!$success) {
            throw new RuntimeException('Failed to update post.');
        }

        // Handle media updates
        if ($this->pivotRepository && $this->mediaService) {
            if (!empty($files['featured_media']) && $files['featured_media']['error'] === UPLOAD_ERR_OK) {
                // Detach existing featured image
                $existingMedia = $this->pivotRepository->listPostMedia($postId);
                foreach ($existingMedia as $m) {
                    if ($m->getMediaRole() === 'featured_image') {
                        $this->pivotRepository->detachMediaFromPost($postId, $m->getMediaId());
                    }
                }
            }
        }
        $this->handlePostMediaUploads($postId, $files);

        if ($this->pivotRepository) {
            $this->pivotRepository->unmentionAllProjectsFromPost($postId);
            if (isset($data['mentioned_projects']) && is_array($data['mentioned_projects'])) {
                foreach ($data['mentioned_projects'] as $projectId) {
                    $this->pivotRepository->mentionProjectInPost($postId, (int)$projectId);
                }
            }
        }

        return $post;
    }

    public function publishPost($postId, $userId)
    {
        $this->getOwnedPost((int)$postId, (int)$userId);
        return $this->postRepository->publishPost($postId, date('Y-m-d H:i:s'));
    }

    private function handlePostMediaUploads($postId, array $files)
    {
        if (!$this->mediaService || !$this->pivotRepository) return;

        // Featured Media
        if (!empty($files['featured_media']) && $files['featured_media']['error'] === UPLOAD_ERR_OK) {
            $media = $this->mediaService->uploadMedia($files['featured_media']);
            $this->pivotRepository->attachMediaToPost($postId, $media->getMediaId(), 1);
        }

        // Inline Images
        if (!empty($files['inline_images']) && is_array($files['inline_images']['name'])) {
            $count = count($files['inline_images']['name']);
            for ($i = 0; $i < $count; $i++) {
                if ($files['inline_images']['error'][$i] === UPLOAD_ERR_OK) {
                    $fileData = [
                        'name' => $files['inline_images']['name'][$i],
                        'type' => $files['inline_images']['type'][$i],
                        'tmp_name' => $files['inline_images']['tmp_name'][$i],
                        'error' => $files['inline_images']['error'][$i],
                        'size' => $files['inline_images']['size'][$i]
                    ];
                    $media = $this->mediaService->uploadMedia($fileData);
                    $this->pivotRepository->attachMediaToPost($postId, $media->getMediaId(), 0);
                }
            }
        }
    }

    public function unpublishPost($postId, $userId)
    {
        $this->getOwnedPost((int)$postId, (int)$userId);
        return $this->postRepository->unpublishPost($postId);
    }

    public function deletePost($postId, $userId)
    {
        $this->getOwnedPost((int)$postId, (int)$userId);
        return $this->postRepository->softDeletePost($postId);
    }

    private function validatePostData(array $data, $userId)
    {
        $sanitized = [];

        if (empty($data['blog_id'])) {
            throw new InvalidArgumentException('Blog ID is required.');
        }

        // Check if user owns the blog
        $blog = $this->blogRepository->findById((int)$data['blog_id']);
        if (!$blog || $blog->getUserId() !== (int)$userId) {
            throw new RuntimeException('Invalid Blog ID or access denied.');
        }
        $sanitized['blog_id'] = (int)$data['blog_id'];

        if (empty($data['title'])) {
            throw new InvalidArgumentException('Post title is required.');
        }
        $sanitized['title'] = trim(strip_tags($data['title']));

        if (empty($data['content'])) {
            throw new InvalidArgumentException('Post content is required.');
        }
        // Basic sanitization for content, assuming a rich text editor might be used, we might want to allow some HTML, but let's assume we clean it up or allow it
        $sanitized['content'] = SanitizerService::cleanHtml($data['content']);

        // Handle Slug
        $slug = !empty($data['slug']) ? $data['slug'] : $sanitized['title'];
        $slug = $this->generateSlug($slug);
        
        $excludePostId = !empty($data['post_id']) ? (int)$data['post_id'] : null;
        if ($this->postRepository->slugExists($slug, $excludePostId)) {
            // Append random string to make it unique
            $slug .= '-' . substr(md5(uniqid()), 0, 5);
        }
        $sanitized['slug'] = $slug;

        if (isset($data['publish_state']) && in_array($data['publish_state'], ['draft', 'published'])) {
            $sanitized['publish_state'] = $data['publish_state'];
        }

        return $sanitized;
    }

    private function generateSlug($text)
    {
        // replace non letter or digits by -
        $text = preg_replace('~[^\pL\d]+~u', '-', $text);
        // transliterate
        if (function_exists('iconv')) {
            $text = iconv('utf-8', 'us-ascii//TRANSLIT', $text);
        }
        // remove unwanted characters
        $text = preg_replace('~[^-\w]+~', '', $text);
        // trim
        $text = trim($text, '-');
        // remove duplicate -
        $text = preg_replace('~-+~', '-', $text);
        // lowercase
        $text = strtolower($text);

        if (empty($text)) {
            return 'n-a';
        }

        return $text;
    }
}
