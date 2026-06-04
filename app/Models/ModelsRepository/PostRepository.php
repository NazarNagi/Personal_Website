<?php
require_once __DIR__ . '/../Post.php';

// findById(id)

// findBySlug(slug)

// findPublished(limit, offset)
// findDraftsByAuthor(userId, limit, offset)
// findByBlog(blogId, limit, offset)

// createPost(data)
// updatePost(id, data)

// publishPost(id, publishedAt)
// unpublishPost(id)

// slugExists(slug, excludePostId = null)

// softDeletePost(id), restorePost(id)
// hardDeletePost(id)

class PostRepository
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    public function findById($id)
    {
        $sql = 'SELECT * FROM post 
                WHERE post_id = :post_id 
                AND deleted_at IS NULL
                LIMIT 1';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':post_id' => $id]);

        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$result) {
            return null;
        }

        return $this->mapRowToPost($result);
    }
    public function findPublishedByBlogId($blogId, $limit, $offset)
    {
        $sql = 'SELECT * FROM post 
                WHERE blog_id = :blog_id
                AND publish_state = "published"
                AND post_status = 1 
                AND deleted_at IS NULL
                ORDER BY published_at DESC
                LIMIT :limit OFFSET :offset';
        $stmt = $this->pdo->prepare($sql);

        $stmt->bindValue(':blog_id', $blogId, PDO::PARAM_INT);
        $stmt->bindValue(':limit', (int) $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', (int) $offset, PDO::PARAM_INT);
        $stmt->execute();

        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $posts = [];
        foreach ($results as $row) {
            $posts[] = $this->mapRowToPost($row);
        }

        return $posts;
    }

    public function findBySlug($slug)
    {
        $sql = 'SELECT * FROM post 
                WHERE slug = :slug 
                AND deleted_at IS NULL
                LIMIT 1';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':slug' => $slug]);

        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$result) {
            return null;
        }

        return $this->mapRowToPost($result);
    }

    public function findPublished($limit, $offset)
    {
        $sql = 'SELECT * FROM post 
                WHERE publish_state = "published" 
                AND post_status = 1 
                AND deleted_at IS NULL 
                ORDER BY published_at DESC
                LIMIT :limit OFFSET :offset';
        $stmt = $this->pdo->prepare($sql);

        $stmt->bindValue(':limit', (int) $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', (int) $offset, PDO::PARAM_INT);
        $stmt->execute();

        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $posts = [];
        foreach ($results as $row) {
            $posts[] = $this->mapRowToPost($row);
        }

        return $posts;
    }

    public function findDraftsByAuthor($userId, $limit, $offset)
    {
        // Using a JOIN since the post table only knows the blog_id, not the user_id directly
        $sql = 'SELECT p.* FROM post p
                JOIN blog b ON p.blog_id = b.blog_id
                WHERE b.user_id = :user_id 
                AND p.publish_state = "draft" 
                AND p.post_status = 1 
                AND p.deleted_at IS NULL 
                ORDER BY p.created_at DESC
                LIMIT :limit OFFSET :offset';

        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':user_id', $userId, PDO::PARAM_INT);
        $stmt->bindValue(':limit', (int) $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', (int) $offset, PDO::PARAM_INT);
        $stmt->execute();

        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $posts = [];
        foreach ($results as $row) {
            $posts[] = $this->mapRowToPost($row);
        }

        return $posts;
    }

    public function findByBlog($blogId, $limit, $offset)
    {
        $sql = 'SELECT * FROM post 
                WHERE blog_id = :blog_id 
                AND deleted_at IS NULL 
                ORDER BY created_at DESC
                LIMIT :limit OFFSET :offset';
        $stmt = $this->pdo->prepare($sql);

        $stmt->bindValue(':blog_id', $blogId, PDO::PARAM_INT);
        $stmt->bindValue(':limit', (int) $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', (int) $offset, PDO::PARAM_INT);
        $stmt->execute();

        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $posts = [];
        foreach ($results as $row) {
            $posts[] = $this->mapRowToPost($row);
        }

        return $posts;
    }

    public function createPost(Post $post)
    {
        // DB handles post_id, post_status (default 1), created_at, deleted_at
        $sql = 'INSERT INTO post (blog_id, title, slug, content, publish_state, published_at)
                VALUES (:blog_id, :title, :slug, :content, :publish_state, :published_at)';

        $stmt = $this->pdo->prepare($sql);

        $success = $stmt->execute([
            ':blog_id' => $post->getBlogId(),
            ':title' => $post->getTitle(),
            ':slug' => $post->getSlug(),
            ':content' => $post->getContent(),
            ':publish_state' => $post->getPublishState(),
            ':published_at' => $post->getPublishedAt()
        ]);

        if ($success) {
            $post->setPostId($this->pdo->lastInsertId());
        }

        return $success;
    }

    public function updatePost($id, Post $post)
    {
        $sql = 'UPDATE post
                SET blog_id = :blog_id, 
                    title = :title, 
                    slug = :slug, 
                    content = :content, 
                    publish_state = :publish_state, 
                    published_at = :published_at,
                    post_status = :status
                WHERE post_id = :post_id 
                AND deleted_at IS NULL 
                LIMIT 1';

        $stmt = $this->pdo->prepare($sql);

        $success = $stmt->execute([
            ':post_id' => $id,
            ':blog_id' => $post->getBlogId(),
            ':title' => $post->getTitle(),
            ':slug' => $post->getSlug(),
            ':content' => $post->getContent(),
            ':publish_state' => $post->getPublishState(),
            ':published_at' => $post->getPublishedAt(),
            ':status' => $post->getPostStatus()
        ]);

        return $success;
    }

    public function publishPost($id, $publishedAt)
    {
        $sql = 'UPDATE post
                SET publish_state = "published", published_at = :published_at
                WHERE post_id = :post_id 
                AND deleted_at IS NULL 
                LIMIT 1';
        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            ':post_id' => $id,
            ':published_at' => $publishedAt
        ]);
    }

    public function unpublishPost($id)
    {
        $sql = 'UPDATE post
                SET publish_state = "draft", published_at = NULL
                WHERE post_id = :post_id 
                AND deleted_at IS NULL 
                LIMIT 1';
        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            ':post_id' => $id
        ]);
    }

    public function slugExists($slug, $excludePostId = null)
    {
        $sql = 'SELECT post_id FROM post WHERE slug = :slug';
        $params = [':slug' => $slug];

        // If we are updating an existing post, we want to exclude its own ID from the check
        if ($excludePostId !== null) {
            $sql .= ' AND post_id != :exclude_id';
            $params[':exclude_id'] = $excludePostId;
        }

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);

        // fetchColumn returns the ID if found, or false if not found
        return $stmt->fetchColumn() !== false;
    }

    public function softDeletePost($id)
    {
        $sql = 'UPDATE post
                SET post_status = 0, deleted_at = :deleted_at
                WHERE post_id = :post_id 
                AND deleted_at IS NULL 
                LIMIT 1';
        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            ':post_id' => $id,
            ':deleted_at' => date('Y-m-d H:i:s')
        ]);
    }

    public function restorePost($id)
    {
        $sql = 'UPDATE post
                SET post_status = 1, deleted_at = NULL
                WHERE post_id = :post_id 
                AND deleted_at IS NOT NULL 
                LIMIT 1';
        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            ':post_id' => $id
        ]);
    }

    public function countPublished()
    {
        $sql = 'SELECT COUNT(*) FROM post 
                WHERE publish_state = "published" 
                AND post_status = 1 
                AND deleted_at IS NULL';
        $stmt = $this->pdo->query($sql);
        $result = (int) $stmt->fetchColumn();
        return $result;
    }

    public function countByBlog($blogId)
    {
        $sql = 'SELECT COUNT(*) FROM post 
                WHERE blog_id = :blog_id 
                AND post_status = 1 
                AND deleted_at IS NULL';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':blog_id' => $blogId]);

        $result = (int) $stmt->fetchColumn();
        return $result;
    }

    public function findAllForAdmin($limit, $offset)
    {
        $sql = 'SELECT * FROM post 
                ORDER BY created_at DESC 
                LIMIT :limit OFFSET :offset';
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':limit', (int) $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', (int) $offset, PDO::PARAM_INT);
        $stmt->execute();

        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $posts = [];

        foreach ($results as $row) {
            $posts[] = $this->mapRowToPost($row);
        }

        return $posts;
    }

    private function mapRowToPost(array $row)
    {
        return Post::fromDatabase(
            $row['post_id'],
            $row['blog_id'],
            $row['title'],
            $row['slug'],
            $row['content'],
            $row['publish_state'],
            $row['post_status'],
            $row['published_at'],
            $row['created_at'],
            $row['deleted_at']
        );
    }
}
