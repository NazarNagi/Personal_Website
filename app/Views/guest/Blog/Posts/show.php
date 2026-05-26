<?php
$title = $post->getTitle() . " | Blog";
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
            line-height: 1.8;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            padding: 60px 20px;
            background: #ffffff;
            min-height: 100vh;
        }
        .post-header {
            margin-bottom: 40px;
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
        .post-title {
            font-size: 42px;
            font-weight: 800;
            color: #1a202c;
            line-height: 1.2;
            margin-bottom: 16px;
        }
        .post-meta {
            font-size: 14px;
            color: #718096;
            display: flex;
            align-items: center;
            gap: 16px;
            border-bottom: 1px solid #edf2f7;
            padding-bottom: 24px;
        }
        .post-content {
            font-size: 18px;
            color: #2d3748;
        }
        .post-content p {
            margin-bottom: 24px;
        }
        .post-content h2 {
            font-size: 28px;
            margin-top: 48px;
            margin-bottom: 16px;
            color: #1a202c;
        }
        .post-content h3 {
            font-size: 24px;
            margin-top: 32px;
            margin-bottom: 16px;
            color: #2d3748;
        }
        .post-content ul, .post-content ol {
            margin-bottom: 24px;
            padding-left: 24px;
        }
        .post-content li {
            margin-bottom: 8px;
        }
        .post-content pre {
            background: #2d3748;
            color: #f7fafc;
            padding: 16px;
            border-radius: 8px;
            overflow-x: auto;
            margin-bottom: 24px;
            font-size: 14px;
        }
        .post-content code {
            font-family: 'Courier New', Courier, monospace;
        }
        .post-content blockquote {
            border-left: 4px solid #cbd5e0;
            padding-left: 16px;
            color: #4a5568;
            font-style: italic;
            margin-bottom: 24px;
        }
        @media (max-width: 768px) {
            .post-title {
                font-size: 32px;
            }
            .post-content {
                font-size: 16px;
            }
        }
    </style>
</head>
<body>
    <?php require_once __DIR__ . '/../../../partials/_navbar.php'; ?>

    <main class="container">
        <header class="post-header">
            <a href="<?php echo frontControllerUrl(['action' => 'blog_show', 'id' => $blog->getBlogId()]); ?>" class="back-link">&larr; Back to Blog Feed</a>
            <h1 class="post-title"><?php echo htmlspecialchars($post->getTitle()); ?></h1>
            <div class="post-meta">
                <span>Published on <?php echo htmlspecialchars(date('F j, Y', strtotime($post->getCreatedAt()))); ?></span>
                <?php if (isset($blog)): ?>
                    <span>In: <?php echo htmlspecialchars($blog->getTitle()); ?></span>
                <?php endif; ?>
            </div>
        </header>

        <article class="post-content">
            <?php 
            echo nl2br(htmlspecialchars($post->getContent())); 
            ?>
        </article>
    </main>

    <?php require_once __DIR__ . '/../../../partials/_footer.php'; ?>
</body>
</html>
