<?php
require_once __DIR__ . '/../../../../bootstrap.php';

if (!function_exists('view_get')) {
    function view_get($source, $key, $default = '')
    {
        if (is_array($source) && array_key_exists($key, $source)) {
            return $source[$key];
        }

        if (is_object($source) && isset($source->$key)) {
            return $source->$key;
        }

        return $default;
    }
}

$post = $post ?? null;

$title = view_get($post, 'title', 'Untitled post');
$content = view_get($post, 'content', 'No content available.');
$slug = view_get($post, 'slug', '');
$publishedAt = view_get($post, 'published_at', '');
$createdAt = view_get($post, 'created_at', '');

$ownerUsername = $ownerUsername ?? '';
$backUrl = $backUrl ?? 'index.php';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($title); ?> | Blog Post</title>
    <link rel="stylesheet" href="assets/auth.css">
</head>

<body>
    <main class="page">
        <section class="card model-shell model-post">
            <p class="eyebrow">Blog Post</p>
            <h1 class="model-title"><?php echo e($title); ?></h1>
            <?php if ($ownerUsername !== ''): ?>
                <p class="model-owner">From <?php echo e($ownerUsername); ?>'s website.</p>
            <?php endif; ?>

            <section class="model-section">
                <h2>Meta</h2>
                <ul class="model-meta">
                    <?php if ($slug !== ''): ?>
                        <li><strong>Slug</strong><span><?php echo e($slug); ?></span></li>
                    <?php endif; ?>
                    <li><strong>Published</strong><span><?php echo e($publishedAt !== '' ? $publishedAt : 'Not published date listed'); ?></span></li>
                    <li><strong>Created</strong><span><?php echo e($createdAt !== '' ? $createdAt : 'Not available'); ?></span></li>
                </ul>
            </section>

            <section class="model-section">
                <h2>Content</h2>
                <p class="model-content"><?php echo nl2br(e($content)); ?></p>
            </section>

            <div class="actions">
                <a class="btn btn-ghost" href="<?php echo e($backUrl); ?>">Back</a>
            </div>
        </section>
    </main>
</body>

</html>