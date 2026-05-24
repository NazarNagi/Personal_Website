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

$project = $project ?? null;

$projectName = view_get($project, 'name', 'Untitled project');
$description = view_get($project, 'description', 'No description provided.');
$repositoryUrl = view_get($project, 'repository_url', '');
$liveUrl = view_get($project, 'live_url', '');
$startDate = view_get($project, 'start_date', '');
$endDate = view_get($project, 'end_date', '');
$createdAt = view_get($project, 'created_at', '');

$ownerUsername = $ownerUsername ?? '';
$backUrl = $backUrl ?? 'index.php';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($projectName); ?> | Project</title>
    <link rel="stylesheet" href="assets/auth.css">
</head>

<body>
    <main class="page">
        <section class="card model-shell model-project">
            <p class="eyebrow">Project</p>
            <h1 class="model-title"><?php echo e($projectName); ?></h1>
            <?php if ($ownerUsername !== ''): ?>
                <p class="model-owner">From <?php echo e($ownerUsername); ?>'s website.</p>
            <?php endif; ?>

            <section class="model-section">
                <h2>Overview</h2>
                <p class="model-description"><?php echo nl2br(e($description)); ?></p>
            </section>

            <section class="model-section">
                <h2>Details</h2>
                <ul class="model-meta">
                    <li><strong>Start date</strong><span><?php echo e($startDate !== '' ? $startDate : 'Not specified'); ?></span></li>
                    <li><strong>End date</strong><span><?php echo e($endDate !== '' ? $endDate : 'Not specified'); ?></span></li>
                    <li><strong>Added on</strong><span><?php echo e($createdAt !== '' ? $createdAt : 'Not available'); ?></span></li>
                </ul>
            </section>

            <div class="actions">
                <?php if ($repositoryUrl !== ''): ?>
                    <a class="btn" href="<?php echo e($repositoryUrl); ?>" target="_blank" rel="noopener noreferrer">Repository</a>
                <?php endif; ?>
                <?php if ($liveUrl !== ''): ?>
                    <a class="btn btn-ghost" href="<?php echo e($liveUrl); ?>" target="_blank" rel="noopener noreferrer">Live Demo</a>
                <?php endif; ?>
                <a class="btn btn-ghost" href="<?php echo e($backUrl); ?>">Back</a>
            </div>
        </section>
    </main>
</body>

</html>