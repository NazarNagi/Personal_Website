<?php $title = "Blogs | Portfolio"; ?>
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
        <div class="page-header">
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
                    <a href="<?php echo frontControllerUrl(['action' => 'blog_show', 'id' => $blog->getBlogId()]); ?>"
                        class="blog-card">
                        <h2 class="blog-title"><?php echo htmlspecialchars($blog->getTitle()); ?></h2>
                        <div class="blog-desc">
                            <?php
                            $desc = $blog->getDescription();
                            echo htmlspecialchars(strlen($desc) > 150 ? substr($desc, 0, 147) . '...' : $desc);
                            ?>
                        </div>
                        <div class="blog-footer">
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