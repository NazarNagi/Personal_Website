<?php
$title = $post->getTitle() . " | Blog";
if (!function_exists('assetUrl')) {
    function assetUrl($path)
    {
        return '/PHP/Personal_Website/public/' . ltrim($path, '/');
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($title); ?></title>
    <link rel="stylesheet" href="<?= assetUrl('assets/portfolio-theme.css') ?>">
</head>

<body>
    <?php require_once __DIR__ . '/../../../partials/_navbar.php'; ?>

    <main class="container-reading">
        <header class="hero-header" style="margin-top: 4rem;">
            <a href="<?php echo frontControllerUrl(['action' => 'blog_show', 'id' => $blog->getBlogId()]); ?>"
                class="back-link" style="margin-top: 0;">&larr; Back to
                <?php echo htmlspecialchars($blog->getTitle()); ?></a>
            <h1 class="hero-title" style="margin-top: 1rem;"><?php echo htmlspecialchars($post->getTitle()); ?></h1>
            <div class="hero-meta">
                <span><strong>Published:</strong>
                    <?php echo htmlspecialchars(date('F j, Y', strtotime($post->getCreatedAt()))); ?></span>
            </div>
        </header>

        <article class="content-body">
            <?php echo nl2br(htmlspecialchars($post->getContent())); ?>
        </article>
    </main>

    <?php require_once __DIR__ . '/../../../partials/_footer.php'; ?>
</body>

</html>