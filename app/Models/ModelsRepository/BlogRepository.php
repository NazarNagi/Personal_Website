<?php
require_once __DIR__ . '/../Blog.php';
// findById(id)
// findByUser(userId)
// createBlog(data)
// updateBlog(id, data)
// softDeleteBlog(id), restoreBlog(id)

class BlogRepository
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    public function findById($id)
    {
        $sql = 'SELECT * FROM blog 
                WHERE blog_id = :blog_id 
                AND deleted_at IS NULL
                LIMIT 1';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':blog_id' => $id]);

        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$result) {
            return null;
        }

        return $this->mapRowToBlog($result);
    }

    public function findByUser($userId)
    {
        $sql = 'SELECT * FROM blog 
                WHERE user_id = :user_id 
                AND deleted_at IS NULL 
                ORDER BY created_at DESC';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':user_id' => $userId]);

        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $blogs = [];
        foreach ($results as $row) {
            $blogs[] = $this->mapRowToBlog($row);
        }

        return $blogs;
    }
    public function findPublishedByUser($userId)
    {
        $sql = 'SELECT * FROM blog 
                WHERE user_id = :user_id 
                AND deleted_at IS NULL 
                AND blog_status = 1
                ORDER BY created_at DESC';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':user_id' => $userId]);

        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $blogs = [];
        foreach ($results as $row) {
            $blogs[] = $this->mapRowToBlog($row);
        }

        return $blogs;
    }

    public function createBlog(Blog $blog)
    {
        // DB handles blog_id, blog_status (default 1), created_at, deleted_at
        $sql = 'INSERT INTO blog (user_id, title, description)
                VALUES (:user_id, :title, :description)';

        $stmt = $this->pdo->prepare($sql);

        $success = $stmt->execute([
            ':user_id' => $blog->getUserId(),
            ':title' => $blog->getTitle(),
            ':description' => $blog->getDescription()
        ]);

        if ($success) {
            $blog->setBlogId($this->pdo->lastInsertId());
        }

        return $success;
    }

    public function updateBlog($id, Blog $blog)
    {
        $sql = 'UPDATE blog
                SET title = :title, 
                    description = :description, 
                    blog_status = :status
                WHERE blog_id = :blog_id 
                AND deleted_at IS NULL 
                LIMIT 1';

        $stmt = $this->pdo->prepare($sql);

        $success = $stmt->execute([
            ':blog_id' => $id,
            ':title' => $blog->getTitle(),
            ':description' => $blog->getDescription(),
            ':status' => $blog->getBlogStatus()
        ]);

        return $success;
    }

    public function softDeleteBlog($id)
    {
        // Status 0 represents disabled/deleted
        $sql = 'UPDATE blog
                SET blog_status = 0, deleted_at = :deleted_at
                WHERE blog_id = :blog_id 
                AND deleted_at IS NULL 
                LIMIT 1';
        $stmt = $this->pdo->prepare($sql);

        $success = $stmt->execute([
            ':blog_id' => $id,
            ':deleted_at' => date('Y-m-d H:i:s')
        ]);

        return $success;
    }

    public function restoreBlog($id)
    {
        // Status 1 restores the blog to active
        $sql = 'UPDATE blog
                SET blog_status = 1, deleted_at = NULL
                WHERE blog_id = :blog_id 
                AND deleted_at IS NOT NULL 
                LIMIT 1';
        $stmt = $this->pdo->prepare($sql);

        $success = $stmt->execute([
            ':blog_id' => $id
        ]);

        return $success;
    }

    public function findAllForAdmin($limit, $offset)
    {
        $sql = 'SELECT * FROM blog 
                ORDER BY created_at DESC 
                LIMIT :limit OFFSET :offset';
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':limit', (int) $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', (int) $offset, PDO::PARAM_INT);
        $stmt->execute();

        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $blogs = [];

        foreach ($results as $row) {
            $blogs[] = $this->mapRowToBlog($row);
        }

        return $blogs;
    }



    // Helper method to map Database row to Blog Model
    private function mapRowToBlog(array $row)
    {
        return Blog::fromDatabase(
            $row['blog_id'],
            $row['user_id'],
            $row['title'],
            $row['description'],
            $row['blog_status'],
            $row['created_at'],
            $row['deleted_at']
        );
    }
}
