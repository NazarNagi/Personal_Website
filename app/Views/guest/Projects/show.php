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

$title = view_get($project, 'name', view_get($project, 'title', view_get($project, 'project_name', 'Untitled project')));
$description = view_get($project, 'description', 'No project description provided yet.');

$rawStatus = (string) view_get($project, 'project_status', view_get($project, 'status', ''));
$status = 'Not specified';
if ($rawStatus !== '') {
    $status = ($rawStatus === '1' || strtolower($rawStatus) === 'active') ? 'Active / Published' : 'Draft / Hidden';
}

$repositoryUrl = view_get($project, 'repository_url', view_get($project, 'repo_url', view_get($project, 'github_url', '')));
$liveUrl = view_get($project, 'live_url', view_get($project, 'demo_url', view_get($project, 'url', '')));
$startDate = view_get($project, 'start_date', '');
$endDate = view_get($project, 'end_date', '');
$createdAt = view_get($project, 'created_at', '');

$featuredImage = view_get($project, 'main_cover_url', view_get($project, 'thumbnail_url', view_get($project, 'cover_image', view_get($project, 'image_url', ''))));

$projectMedia = $projectMedia ?? [];
$ownerUsername = $ownerUsername ?? '';
$backUrl = $backUrl ?? 'index.php';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($title); ?> | Project</title>
    <link rel="stylesheet" href="assets/auth.css">
</head>

<body>
    <main class="page">
        <section class="card model-shell model-project">
            <p class="eyebrow">Project</p>
            <h1 class="model-title"><?php echo e($title); ?></h1>
            <?php if ($ownerUsername !== ''): ?>
                <p class="model-owner">From <?php echo e($ownerUsername); ?>'s portfolio.</p>
            <?php endif; ?>

            <?php if ($featuredImage !== ''): ?>
                <section class="project-hero">
                    <figure class="project-cover">
                        <img src="<?php echo e($featuredImage); ?>" alt="<?php echo e($title); ?> cover">
                    </figure>
                </section>
            <?php endif; ?>

            <section class="model-section">
                <h2>Overview</h2>
                <p class="model-description"><?php echo nl2br(e($description)); ?></p>
            </section>

            <section class="project-grid">
                <article class="project-panel">
                    <h2>Project Snapshot</h2>
                    <ul class="model-meta">
                        <li><strong>Status</strong><span><?php echo e($status); ?></span></li>
                        <li><strong>Start Date</strong><span><?php echo e($startDate !== '' ? $startDate : 'Not specified'); ?></span></li>
                        <li><strong>End Date</strong><span><?php echo e($endDate !== '' ? $endDate : 'Not specified'); ?></span></li>
                        <li><strong>Created</strong><span><?php echo e($createdAt !== '' ? $createdAt : 'Not available'); ?></span></li>
                    </ul>
                </article>

                <article class="project-panel">
                    <h2>Project Links</h2>
                    <div class="actions" style="margin-top: 0;">
                        <?php if ($liveUrl !== ''): ?>
                            <a class="btn" href="<?php echo e($liveUrl); ?>" target="_blank" rel="noopener noreferrer">View Live Project</a>
                        <?php endif; ?>
                        <?php if ($repositoryUrl !== ''): ?>
                            <a class="btn btn-ghost" href="<?php echo e($repositoryUrl); ?>" target="_blank" rel="noopener noreferrer">View Repository</a>
                        <?php endif; ?>
                    </div>
                    <?php if ($liveUrl === '' && $repositoryUrl === ''): ?>
                        <p class="empty-note">No public links added for this project yet.</p>
                    <?php endif; ?>
                </article>
            </section>

            <?php if ($featuredImage !== ''): ?>
                <section class="model-section">
                    <h2>Main Cover</h2>
                    <figure class="project-cover project-hero">
                        <img src="<?php echo e($featuredImage); ?>" alt="<?php echo e($title); ?> main cover">
                    </figure>
                </section>
            <?php endif; ?>

            <section class="model-section">
                <h2>Gallery Screenshots</h2>
                <?php if (!empty($projectMedia)): ?>
                    <div class="gallery-grid">
                        <?php foreach ($projectMedia as $media): ?>
                            <?php
                            $mediaRole = strtolower((string) view_get($media, 'role', ''));
                            if ($mediaRole === 'cover' || $mediaRole === 'thumbnail') {
                                continue;
                            }
                            $mediaUrl = view_get($media, 'url', view_get($media, 'path', ''));
                            $mediaAlt = view_get($media, 'alt_text', view_get($media, 'name', 'Project screenshot'));
                            ?>
                            <?php if ($mediaUrl !== ''): ?>
                                <figure class="gallery-card">
                                    <img src="<?php echo e($mediaUrl); ?>" alt="<?php echo e($mediaAlt); ?>">
                                    <figcaption>Screenshot</figcaption>
                                </figure>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <p class="empty-note">No gallery screenshots uploaded for this project yet.</p>
                <?php endif; ?>
            </section>

            <div class="actions">
                <a class="btn btn-ghost" href="<?php echo e($backUrl); ?>">Back to Projects</a>
            </div>
        </section>
    </main>
</body>

</html>