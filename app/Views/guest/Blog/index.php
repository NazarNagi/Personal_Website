<?php
// Blog Listing Page
// Displays all published blog posts

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Load database connection and repositories
require_once __DIR__ . '/../../../../config/database.php';
require_once __DIR__ . '/../../../../app/Models/Post.php';
require_once __DIR__ . '/../../../../app/Models/ModelsRepository/PostRepository.php';

// Helper functions
if (!function_exists('e')) {
    function e($value)
    {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('frontControllerUrl')) {
    function frontControllerUrl($params = [])
    {
        $base = '/PHP/Personal_Website/public/index.php';
        if (!empty($params)) {
            return $base . '?' . http_build_query($params);
        }
        return $base;
    }
}

// Check session
$isLoggedIn = !empty($_SESSION['username']);
$searchQuery = isset($_GET['search']) ? trim($_GET['search']) : '';
$currentPage = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$postsPerPage = 10;

// Initialize data
$allPosts = [];
$featuredPost = null;
$totalPosts = 0;
$totalPages = 1;

// Load posts from database
try {
    $dbConfig = new dbConfig();
    $pdo = $dbConfig->createPDO();
    $postRepo = new PostRepository($pdo);
    
    // Fetch all published posts
    $allPosts = $postRepo->findPublished(1000, 0);
    $totalPosts = count($allPosts);
    
    // Apply search filter if provided
    if (!empty($searchQuery)) {
        $allPosts = array_filter($allPosts, function($post) use ($searchQuery) {
            $search = strtolower($searchQuery);
            return stripos($post->getTitle(), $searchQuery) !== false || 
                   stripos($post->getContent(), $searchQuery) !== false;
        });
        $totalPosts = count($allPosts);
    }
    
    // Calculate pagination
    $totalPages = ceil($totalPosts / $postsPerPage);
    $currentPage = min($currentPage, $totalPages);
    $offset = ($currentPage - 1) * $postsPerPage;
    
    // Get featured post (first one)
    $featuredPost = $allPosts[0] ?? null;
    
    // Get paginated posts
    $paginatedPosts = array_slice($allPosts, $offset, $postsPerPage);
    
} catch (Exception $e) {
    error_log('Error loading blog posts: ' . $e->getMessage());
    $allPosts = [];
    $paginatedPosts = [];
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog - Professional Portfolio Platform</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            color: #1a202c;
            background: #f7fafc;
            line-height: 1.6;
        }

        /* SEARCH & FILTER */
        .blog-header {
            background: white;
            padding: 48px 52px;
            border-bottom: 1px solid #e2e8f0;
        }

        .blog-header h1 {
            font-size: 36px;
            font-weight: 700;
            margin-bottom: 12px;
            color: #1a202c;
        }

        .blog-header p {
            color: #718096;
            font-size: 16px;
            margin-bottom: 24px;
        }

        .search-box {
            display: flex;
            gap: 12px;
            max-width: 500px;
        }

        .search-box input {
            flex: 1;
            padding: 12px 16px;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            font-size: 14px;
            outline: none;
            transition: border-color 0.3s;
        }

        .search-box input:focus {
            border-color: #667eea;
        }

        .search-box button {
            background: #667eea;
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
            font-size: 14px;
            transition: background 0.3s;
        }

        .search-box button:hover {
            background: #5568d3;
        }

        /* FEATURED POST */
        .featured-section {
            padding: 48px 52px;
            background: white;
            border-bottom: 1px solid #e2e8f0;
        }

        .featured-post {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 48px;
            background: white;
        }

        .featured-post-image {
            width: 100%;
            height: 400px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 80px;
            color: rgba(255, 255, 255, 0.3);
        }

        .featured-post-content {
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .featured-post-content h2 {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 12px;
            color: #1a202c;
            line-height: 1.3;
        }

        .featured-post-meta {
            font-size: 13px;
            color: #a0aec0;
            margin-bottom: 16px;
        }

        .featured-post-content p {
            font-size: 16px;
            color: #4a5568;
            margin-bottom: 24px;
            line-height: 1.8;
        }

        .featured-post-link {
            align-self: flex-start;
            background: #667eea;
            color: white;
            padding: 12px 24px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: 600;
            transition: background 0.3s;
        }

        .featured-post-link:hover {
            background: #5568d3;
        }

        /* POSTS GRID */
        .posts-section {
            padding: 48px 52px;
        }

        .section-header {
            margin-bottom: 32px;
        }

        .section-title {
            font-size: 28px;
            font-weight: 700;
            color: #1a202c;
        }

        .posts-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 32px;
            margin-bottom: 48px;
        }

        .post-card {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            border: 1px solid #e2e8f0;
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .post-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        .post-card-image {
            width: 100%;
            height: 200px;
            background: linear-gradient(135deg, #f093fb, #f5576c);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 48px;
            color: rgba(255, 255, 255, 0.3);
        }

        .post-card-content {
            padding: 24px;
        }

        .post-card-date {
            font-size: 12px;
            color: #a0aec0;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 8px;
        }

        .post-card-title {
            font-size: 18px;
            font-weight: 700;
            color: #1a202c;
            margin-bottom: 12px;
            line-height: 1.4;
        }

        .post-card-excerpt {
            font-size: 14px;
            color: #718096;
            margin-bottom: 16px;
            line-height: 1.6;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .post-card-meta {
            font-size: 12px;
            color: #a0aec0;
            display: flex;
            justify-content: space-between;
        }

        .post-card a {
            text-decoration: none;
            color: inherit;
            display: block;
        }

        /* PAGINATION */
        .pagination {
            display: flex;
            gap: 8px;
            justify-content: center;
            align-items: center;
            margin-top: 48px;
        }

        .pagination a,
        .pagination span {
            padding: 8px 12px;
            border-radius: 6px;
            font-size: 14px;
            text-decoration: none;
            color: #4a5568;
            border: 1px solid #e2e8f0;
            transition: all 0.3s;
        }

        .pagination a:hover {
            background: #667eea;
            color: white;
            border-color: #667eea;
        }

        .pagination .active {
            background: #667eea;
            color: white;
            border-color: #667eea;
        }

        .pagination .disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        /* EMPTY STATE */
        .empty-state {
            text-align: center;
            padding: 60px 20px;
        }

        .empty-state-icon {
            font-size: 64px;
            margin-bottom: 16px;
        }

        .empty-state h3 {
            font-size: 24px;
            margin-bottom: 8px;
            color: #1a202c;
        }

        .empty-state p {
            color: #718096;
            margin-bottom: 24px;
        }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            .blog-header {
                padding: 32px 20px;
            }

            .blog-header h1 {
                font-size: 28px;
            }

            .featured-section {
                padding: 32px 20px;
            }

            .featured-post {
                grid-template-columns: 1fr;
                gap: 24px;
            }

            .featured-post-image {
                height: 250px;
            }

            .posts-section {
                padding: 32px 20px;
            }

            .posts-grid {
                grid-template-columns: 1fr;
                gap: 24px;
            }

            .search-box {
                flex-direction: column;
            }

            .section-title {
                font-size: 24px;
            }
        }
    </style>
</head>

<body>
    <!-- NAVBAR PARTIAL -->
    <?php require_once __DIR__ . '/../../partials/_navbar.php'; ?>

    <!-- BLOG HEADER WITH SEARCH -->
    <div class="blog-header">
        <h1>Blog</h1>
        <p>Explore articles, insights, and stories from our community</p>
        <form class="search-box" method="GET">
            <input type="text" name="search" placeholder="Search posts..." value="<?php echo e($searchQuery); ?>">
            <button type="submit">Search</button>
            <?php if (!empty($searchQuery)): ?>
                <a href="<?php echo frontControllerUrl(['action' => 'blog']); ?>" style="align-self: center; color: #667eea; text-decoration: none; font-weight: 600;">Clear</a>
            <?php endif; ?>
        </form>
    </div>

    <!-- FEATURED POST -->
    <?php if ($featuredPost): ?>
        <div class="featured-section">
            <a href="<?php echo frontControllerUrl(['action' => 'guest_post_show', 'slug' => $featuredPost->getSlug()]); ?>" class="featured-post" style="text-decoration: none; color: inherit;">
                <div class="featured-post-image">📰</div>
                <div class="featured-post-content">
                    <h2><?php echo e($featuredPost->getTitle()); ?></h2>
                    <div class="featured-post-meta">
                        Published <?php echo $featuredPost->getCreatedAt() ? date('M d, Y', strtotime($featuredPost->getCreatedAt())) : 'Recently'; ?> • 
                        <?php echo ceil(str_word_count($featuredPost->getContent()) / 200); ?> min read
                    </div>
                    <p><?php echo e(substr(strip_tags($featuredPost->getContent()), 0, 200)); ?>...</p>
                    <a href="<?php echo frontControllerUrl(['action' => 'guest_post_show', 'slug' => $featuredPost->getSlug()]); ?>" class="featured-post-link">Read Article →</a>
                </div>
            </a>
        </div>
    <?php endif; ?>

    <!-- POSTS LISTING -->
    <div class="posts-section">
        <?php if (!empty($paginatedPosts)): ?>
            <div class="section-header">
                <h3 class="section-title">
                    <?php if (!empty($searchQuery)): ?>
                        Search Results (<?php echo $totalPosts; ?> found)
                    <?php else: ?>
                        All Articles (<?php echo $totalPosts; ?> total)
                    <?php endif; ?>
                </h3>
            </div>

            <div class="posts-grid">
                <?php foreach ($paginatedPosts as $post): ?>
                    <a href="<?php echo frontControllerUrl(['action' => 'guest_post_show', 'slug' => $post->getSlug()]); ?>" class="post-card" style="text-decoration: none; color: inherit;">
                        <div class="post-card-image">📝</div>
                        <div class="post-card-content">
                            <div class="post-card-date">
                                <?php echo $post->getCreatedAt() ? date('M d, Y', strtotime($post->getCreatedAt())) : 'Recent'; ?>
                            </div>
                            <div class="post-card-title"><?php echo e($post->getTitle()); ?></div>
                            <div class="post-card-excerpt">
                                <?php echo e(substr(strip_tags($post->getContent()), 0, 150)); ?>...
                            </div>
                            <div class="post-card-meta">
                                <span><?php echo ceil(str_word_count($post->getContent()) / 200); ?> min read</span>
                            </div>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>

            <!-- PAGINATION -->
            <?php if ($totalPages > 1): ?>
                <div class="pagination">
                    <?php if ($currentPage > 1): ?>
                        <a href="<?php echo frontControllerUrl(['action' => 'blog', 'page' => 1]); ?><?php echo !empty($searchQuery) ? '&search=' . urlencode($searchQuery) : ''; ?>">First</a>
                        <a href="<?php echo frontControllerUrl(['action' => 'blog', 'page' => $currentPage - 1]); ?><?php echo !empty($searchQuery) ? '&search=' . urlencode($searchQuery) : ''; ?>">Previous</a>
                    <?php else: ?>
                        <span class="disabled">First</span>
                        <span class="disabled">Previous</span>
                    <?php endif; ?>

                    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                        <?php if ($i == $currentPage): ?>
                            <span class="active"><?php echo $i; ?></span>
                        <?php else: ?>
                            <a href="<?php echo frontControllerUrl(['action' => 'blog', 'page' => $i]); ?><?php echo !empty($searchQuery) ? '&search=' . urlencode($searchQuery) : ''; ?>"><?php echo $i; ?></a>
                        <?php endif; ?>
                    <?php endfor; ?>

                    <?php if ($currentPage < $totalPages): ?>
                        <a href="<?php echo frontControllerUrl(['action' => 'blog', 'page' => $currentPage + 1]); ?><?php echo !empty($searchQuery) ? '&search=' . urlencode($searchQuery) : ''; ?>">Next</a>
                        <a href="<?php echo frontControllerUrl(['action' => 'blog', 'page' => $totalPages]); ?><?php echo !empty($searchQuery) ? '&search=' . urlencode($searchQuery) : ''; ?>">Last</a>
                    <?php else: ?>
                        <span class="disabled">Next</span>
                        <span class="disabled">Last</span>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

        <?php else: ?>
            <div class="empty-state">
                <div class="empty-state-icon">📝</div>
                <h3>No Articles Found</h3>
                <p>
                    <?php if (!empty($searchQuery)): ?>
                        We couldn't find any articles matching "<?php echo e($searchQuery); ?>". Try a different search term.
                    <?php else: ?>
                        No articles published yet. Check back soon for updates!
                    <?php endif; ?>
                </p>
                <?php if (!empty($searchQuery)): ?>
                    <a href="<?php echo frontControllerUrl(['action' => 'blog']); ?>" style="color: #667eea; text-decoration: none; font-weight: 600;">← Back to all articles</a>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>

    <!-- FOOTER PARTIAL -->
    <?php require_once __DIR__ . '/../../partials/_footer.php'; ?>
</body>

</html>
