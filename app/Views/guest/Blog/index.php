<?php
$title = "Blogs | Portfolio";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($title); ?></title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            background: #f7fafc;
            color: #1a202c;
            line-height: 1.6;
        }
        .container {
            max-width: 900px;
            margin: 0 auto;
            padding: 40px 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 40px;
        }
        .header h1 {
            font-size: 36px;
            font-weight: 700;
            color: #2d3748;
        }
        .header p {
            font-size: 16px;
            color: #718096;
            margin-top: 8px;
        }
        .blogs-list {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 32px;
        }
        .blog-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 32px;
            transition: all 0.3s ease;
            text-decoration: none;
            color: inherit;
            display: flex;
            flex-direction: column;
        }
        .blog-card:hover {
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
            transform: translateY(-2px);
            border-color: #cbd5e0;
        }
        .blog-title {
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 12px;
            color: #2d3748;
        }
        .blog-desc {
            font-size: 16px;
            color: #4a5568;
            margin-bottom: 24px;
            flex-grow: 1;
        }
        .blog-meta {
            font-size: 14px;
            color: #a0aec0;
            border-top: 1px solid #edf2f7;
            padding-top: 16px;
            display: flex;
            justify-content: space-between;
        }
        .empty-state {
            text-align: center;
            padding: 40px;
            color: #718096;
            background: #ffffff;
            border-radius: 12px;
            border: 1px dashed #cbd5e0;
            grid-column: 1 / -1;
        }
    </style>
</head>
<body>
    <?php require_once __DIR__ . '/../../partials/_navbar.php'; ?>

    <main class="container">
        <div class="header">
            <h1>Blogs</h1>
            <p>Explore my different publication channels.</p>
        </div>

        <div class="blogs-list">
            <?php if (empty($blogs)): ?>
                <div class="empty-state">
                    <p>No active blogs found.</p>
                </div>
            <?php else: ?>
                <?php foreach ($blogs as $blog): ?>
                    <a href="<?php echo frontControllerUrl(['action' => 'blog_show', 'id' => $blog->getBlogId()]); ?>" class="blog-card">
                        <h2 class="blog-title"><?php echo htmlspecialchars($blog->getTitle()); ?></h2>
                        <div class="blog-desc">
                            <?php 
                            $desc = $blog->getDescription();
                            echo htmlspecialchars(strlen($desc) > 150 ? substr($desc, 0, 147) . '...' : $desc); 
                            ?>
                        </div>
                        <div class="blog-meta">
                            <span>Read Feed &rarr;</span>
                        </div>
                    </a>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </main>

    <?php require_once __DIR__ . '/../../partials/_footer.php'; ?>
</body>
</html>
