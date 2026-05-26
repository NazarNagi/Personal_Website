<?php $title = $post->getTitle() . " | Blog"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($title); ?></title>
</head>
<body>
    <?php require_once __DIR__ . '/../../../partials/_navbar.php'; ?>

    <main class="post-reading-container">
        <header class="post-header">
            <a href="<?php echo frontControllerUrl(['action' => 'blog_show', 'id' => $blog->getBlogId()]); ?>" class="back-link">&larr; Back to Blog Feed</a>
            <h1 class="post-title--hero"><?php echo htmlspecialchars($post->getTitle()); ?></h1>
            <div class="post-meta--hero">
                <span>Published on <?php echo htmlspecialchars(date('F j, Y', strtotime($post->getCreatedAt()))); ?></span>
                <?php if (isset($blog)): ?>
                    <span>In: <?php echo htmlspecialchars($blog->getTitle()); ?></span>
                <?php endif; ?>
            </div>
        </header>

        <article class="post-content">
            <?php echo nl2br(htmlspecialchars($post->getContent())); ?>
        </article>
    </main>

    <?php require_once __DIR__ . '/../../../partials/_footer.php'; ?>
</body>
</html>
