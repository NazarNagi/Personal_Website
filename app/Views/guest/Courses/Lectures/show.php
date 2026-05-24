<?php
require_once __DIR__ . '/../../../../../bootstrap.php';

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

$lecture = $lecture ?? null;

$title = view_get($lecture, 'title', 'Untitled lecture');
$content = view_get($lecture, 'content', 'No lecture content available.');
$orderIndex = view_get($lecture, 'order_index', '');
$createdAt = view_get($lecture, 'created_at', '');

$courseTitle = $courseTitle ?? '';
$ownerUsername = $ownerUsername ?? '';
$backUrl = $backUrl ?? 'index.php';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($title); ?> | Lecture</title>
    <link rel="stylesheet" href="assets/auth.css">
</head>

<body>
    <main class="page">
        <section class="card model-shell model-lecture">
            <p class="eyebrow">Lecture</p>
            <h1 class="model-title"><?php echo e($title); ?></h1>
            <?php if ($ownerUsername !== ''): ?>
                <p class="model-owner">From <?php echo e($ownerUsername); ?>'s website.</p>
            <?php endif; ?>

            <section class="model-section">
                <h2>Details</h2>
                <ul class="model-meta">
                    <?php if ($courseTitle !== ''): ?>
                        <li><strong>Course</strong><span><?php echo e($courseTitle); ?></span></li>
                    <?php endif; ?>
                    <?php if ($orderIndex !== ''): ?>
                        <li><strong>Lecture order</strong><span><?php echo e((string)$orderIndex); ?></span></li>
                    <?php endif; ?>
                    <li><strong>Added on</strong><span><?php echo e($createdAt !== '' ? $createdAt : 'Not available'); ?></span></li>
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