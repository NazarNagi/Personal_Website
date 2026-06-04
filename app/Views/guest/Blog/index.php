<?php 
$title = "Blog | Portfolio"; 
if (!function_exists('assetUrl')) {
    function assetUrl($path)
    {
        return '/PHP/Personal_Website/public/' . ltrim($path, '/');
    }
}
// Array of tags to mock design
$mockTags = ['React', 'CSS', 'TypeScript', 'Node.js', 'PHP'];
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

    <main class="container">
        <div class="page-header">
            <h1>Blog</h1>
            <p>Thoughts on web development, design, and technology</p>
        </div>

        <div class="list-layout">
            <?php if (empty($blogs)): ?>
                <div class="empty-state">
                    <p>No active blogs found.</p>
                </div>
            <?php else: ?>
                <?php foreach ($blogs as $index => $blog): ?>
                    <?php $tag = $mockTags[$index % count($mockTags)]; ?>
                    <a href="<?php echo frontControllerUrl(['action' => 'blog_show', 'id' => $blog->getBlogId()]); ?>"
                        class="card-horizontal">
                        <div class="card-horizontal-header">
                            <div>
                                <span class="tag badge-blue mb-2" style="display:inline-block;"><?= $tag ?></span>
                                <h2 class="card-title"><?php echo htmlspecialchars($blog->getTitle()); ?></h2>
                                <div class="card-desc">
                                    <?php
                                    $desc = strip_tags($blog->getDescription());
                                    echo htmlspecialchars(strlen($desc) > 150 ? substr($desc, 0, 147) . '...' : $desc);
                                    ?>
                                </div>
                            </div>
                            <div class="card-horizontal-meta">
                                <div>
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                      <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
                                    </svg>
                                    April 20, 2026
                                </div>
                                <div>
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                      <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                    </svg>
                                    5 min read
                                </div>
                            </div>
                        </div>
                    </a>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </main>

    <?php require_once __DIR__ . '/../../partials/_footer.php'; ?>
</body>

</html>