<?php $title = $blog->getTitle() . " | Blog"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($title); ?></title>
</head>
<body>
    <?php require_once __DIR__ . '/../../partials/_navbar.php'; ?>

    <main class="container--narrow">
        <a href="<?php echo frontControllerUrl(['action' => 'blogs']); ?>" class="back-link">&larr; Back to Blogs</a>

        <div class="blog-feed-header">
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
                            <span class="post-read-more">Read Article &rarr;</span>
                        </div>
                    </a>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </main>

    <?php require_once __DIR__ . '/../../partials/_footer.php'; ?>
</body>
</html>