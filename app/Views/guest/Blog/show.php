<?php
$title = $blog->getTitle() . " | Blog";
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
            background: #ffffff;
            padding: 40px;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        }
        .back-link {
            display: inline-block;
            margin-bottom: 24px;
            color: #718096;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
        }
        .back-link:hover {
            color: #2d3748;
        }
        .header h1 {
            font-size: 36px;
            font-weight: 700;
            color: #2d3748;
        }
        .header p {
            font-size: 16px;
            color: #718096;
            margin-top: 16px;
        }
        .posts-list {
            display: flex;
            flex-direction: column;
            gap: 32px;
        }
        .post-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 32px;
            transition: all 0.3s ease;
            text-decoration: none;
            color: inherit;
        }
        .post-card:hover {
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
            transform: translateY(-2px);
            border-color: #cbd5e0;
        }
        .post-title {
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 12px;
            color: #2d3748;
        }
        .post-excerpt {
            font-size: 16px;
            color: #4a5568;
            margin-bottom: 24px;
            line-height: 1.8;
        }
        .post-meta {
            font-size: 14px;
            color: #a0aec0;
            display: flex;
            align-items: center;
            gap: 16px;
            border-top: 1px solid #edf2f7;
            padding-top: 16px;
        }
        .read-more {
            color: #3182ce;
            font-weight: 600;
            font-size: 14px;
            margin-left: auto;
        }
        .empty-state {
            text-align: center;
            padding: 40px;
            color: #718096;
            background: #ffffff;
            border-radius: 12px;
            border: 1px dashed #cbd5e0;
        }
    </style>
</head>
<body>
    <?php require_once __DIR__ . '/../../partials/_navbar.php'; ?>

    <main class="container">
        <a href="<?php echo frontControllerUrl(['action' => 'blogs']); ?>" class="back-link">&larr; Back to Blogs</a>

        <div class="header">
            <h1><?php echo htmlspecialchars($blog->getTitle()); ?></h1>
            <p><?php echo nl2br(htmlspecialchars($blog->getDescription())); ?></p>
        </div>

        <div class="posts-list">
            <?php if (empty($posts)): ?>
                <div class="empty-state">
                    <p>No published posts found in this blog.</p>
                </div>
            <?php else: ?>
                <?php foreach ($posts as $post): ?>
                    <a href="<?php echo frontControllerUrl(['action' => 'post_show', 'id' => $post->getPostId()]); ?>" class="post-card">
                        <h2 class="post-title"><?php echo htmlspecialchars($post->getTitle()); ?></h2>
                        <div class="post-excerpt">
                            <?php 
                            $content = strip_tags($post->getContent());
                            echo htmlspecialchars(strlen($content) > 200 ? substr($content, 0, 197) . '...' : $content); 
                            ?>
                        </div>
                        <div class="post-meta">
                            <span>📅 <?php echo htmlspecialchars(date('M j, Y', strtotime($post->getCreatedAt()))); ?></span>
                            <span class="read-more">Read Article &rarr;</span>
                        </div>
                    </a>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </main>

    <?php require_once __DIR__ . '/../../partials/_footer.php'; ?>
</body>
</html>