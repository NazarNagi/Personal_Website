<?php

require_once __DIR__ . '/../../Models/ModelsRepository/PostRepository.php';
require_once __DIR__ . '/../../Models/ModelsRepository/BlogRepository.php';
require_once __DIR__ . '/../../Models/Post.php';

class PostService
{
    private $postRepository;
    private $blogRepository;

    public function __construct(PostRepository $postRepository, BlogRepository $blogRepository)
    {
        $this->postRepository = $postRepository;
        $this->blogRepository = $blogRepository;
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

    public function createPost(array $data, $userId)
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
        
        if (isset($data['published_at'])) {
            $post->setPublishedAt($data['published_at']);
        }

        $success = $this->postRepository->createPost($post);

        if (!$success) {
            throw new RuntimeException('Failed to create post.');
        }

        return $post;
    }

    public function updatePost($postId, array $data, $userId)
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

        $success = $this->postRepository->updatePost($postId, $post);

        if (!$success) {
            throw new RuntimeException('Failed to update post.');
        }

        return $post;
    }

    public function publishPost($postId, $userId)
    {
        $this->getOwnedPost((int)$postId, (int)$userId);
        return $this->postRepository->publishPost($postId, date('Y-m-d H:i:s'));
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
        $sanitized['content'] = trim($data['content']);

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
