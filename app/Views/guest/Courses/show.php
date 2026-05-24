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

$course = $course ?? null;

$title = view_get($course, 'title', 'Untitled course');
$description = view_get($course, 'description', 'No description provided.');
$status = view_get($course, 'status', '');
$createdAt = view_get($course, 'created_at', '');
$lecturesCount = $lecturesCount ?? null;

$ownerUsername = $ownerUsername ?? '';
$backUrl = $backUrl ?? 'index.php';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($title); ?> | Course</title>
    <link rel="stylesheet" href="assets/auth.css">
</head>

<body>
    <main class="page">
        <section class="card model-shell model-course">
            <p class="eyebrow">Course</p>
            <h1 class="model-title"><?php echo e($title); ?></h1>
            <?php if ($ownerUsername !== ''): ?>
                <p class="model-owner">From <?php echo e($ownerUsername); ?>'s website.</p>
            <?php endif; ?>

            <section class="model-section">
                <h2>About this course</h2>
                <p class="model-description"><?php echo nl2br(e($description)); ?></p>
            </section>

            <section class="model-section">
                <h2>Details</h2>
                <ul class="model-meta">
                    <?php if ($lecturesCount !== null): ?>
                        <li><strong>Lectures</strong><span><?php echo e((string)$lecturesCount); ?></span></li>
                    <?php endif; ?>
                    <?php if ($status !== ''): ?>
                        <li><strong>Status</strong><span><?php echo e($status); ?></span></li>
                    <?php endif; ?>
                    <li><strong>Added on</strong><span><?php echo e($createdAt !== '' ? $createdAt : 'Not available'); ?></span></li>
                </ul>
            </section>

            <div class="actions">
                <a class="btn btn-ghost" href="<?php echo e($backUrl); ?>">Back</a>
            </div>
        </section>
    </main>
</body>

</html>