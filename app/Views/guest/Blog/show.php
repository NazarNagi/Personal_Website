<?php
$title = $blog->getTitle() . " | Blog";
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
    <?php require_once __DIR__ . '/../../partials/_navbar.php'; ?>

    <main class="container-reading">
        <a href="<?php echo frontControllerUrl(['url' => $portfolioUsername . '/blogs']); ?>" class="back-link">&larr;
            Back to Blogs</a>

        <header class="hero-header">
            <h1 class="hero-title"><?php echo htmlspecialchars($blog->getTitle()); ?></h1>
            <div style="font-size: 1.125rem; color: var(--color-text-muted); line-height: 1.6; margin-top: 1rem;">
                <?php echo nl2br(htmlspecialchars($blog->getDescription())); ?>
            </div>
        </header>

        <div style="display: flex; flex-direction: column; gap: 1.5rem; margin-bottom: 4rem;">
            <?php if (empty($posts)): ?>
                <div class="empty-state">
                    <p>No published posts found in this blog.</p>
                </div>
            <?php else: ?>
                <?php foreach ($posts as $post): ?>
                    <a href="<?php echo frontControllerUrl(['action' => 'post_show', 'id' => $post->getPostId()]); ?>"
                        style="text-decoration: none; color: inherit; display: block; border: 1px solid var(--color-border); border-radius: var(--radius-lg); padding: 2rem; background: var(--color-surface); transition: box-shadow 0.2s, transform 0.2s;"
                        onmouseover="this.style.boxShadow='var(--shadow-md)'; this.style.transform='translateY(-2px)';"
                        onmouseout="this.style.boxShadow='var(--shadow-sm)'; this.style.transform='none';">
                        <h2 style="font-size: 1.5rem; font-weight: 700; color: var(--color-text-main); margin-bottom: 0.75rem;">
                            <?php echo htmlspecialchars($post->getTitle()); ?></h2>
                        <div
                            style="color: var(--color-text-muted); line-height: 1.6; margin-bottom: 1.5rem; font-size: 1.05rem;">
                            <?php
                            $content = strip_tags($post->getContent());
                            echo htmlspecialchars(strlen($content) > 200 ? substr($content, 0, 197) . '...' : $content);
                            ?>
                        </div>
                        <div
                            style="display: flex; justify-content: space-between; align-items: center; border-top: 1px solid var(--color-border); padding-top: 1.25rem; font-size: 0.9rem;">
                            <span style="color: var(--color-text-muted); display: flex; align-items: center; gap: 0.5rem;">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"
                                    style="width: 1rem; height: 1rem;">
                                    <path fill-rule="evenodd"
                                        d="M5.75 2a.75.75 0 01.75.75V4h7V2.75a.75.75 0 011.5 0V4h.25A2.75 2.75 0 0118 6.75v8.5A2.75 2.75 0 0115.25 18H4.75A2.75 2.75 0 012 15.25v-8.5A2.75 2.75 0 014.75 4H5V2.75A.75.75 0 015.75 2zM4.75 5.5c-.69 0-1.25.56-1.25 1.25v.25h13V6.75c0-.69-.56-1.25-1.25-1.25H4.75z"
                                        clip-rule="evenodd" />
                                </svg>
                                <?php echo htmlspecialchars(date('M j, Y', strtotime($post->getCreatedAt()))); ?>
                            </span>
                            <span
                                style="color: var(--color-primary); font-weight: 600; display: flex; align-items: center; gap: 0.25rem;">
                                Read Article &rarr;
                            </span>
                        </div>
                    </a>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </main>

    <?php require_once __DIR__ . '/../../partials/_footer.php'; ?>
</body>

</html>