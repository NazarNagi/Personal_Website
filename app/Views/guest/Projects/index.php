<?php
$title = "Projects | Portfolio";
if (!function_exists('assetUrl')) {
    function assetUrl($path)
    {
        return '/PHP/Personal_Website/public/' . ltrim($path, '/');
    }
}

// Array of gradient classes for colorful covers
$gradientClasses = ['bg-gradient-blue', 'bg-gradient-purple', 'bg-gradient-orange', 'bg-gradient-green', 'bg-gradient-purple', 'bg-gradient-dark'];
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
            <h1>Projects</h1>
            <p>Explore my portfolio of web applications and tools</p>
        </div>

        <div class="grid-3">
            <?php if (empty($projects)): ?>
                <div class="empty-state" style="grid-column: 1 / -1;">
                    <p>No published projects found.</p>
                </div>
            <?php else: ?>
                <?php foreach ($projects as $index => $project): ?>
                    <?php
                    // Assign a gradient cyclically based on index
                    $gradientClass = $gradientClasses[$index % count($gradientClasses)];
                    $coverMedia = isset($projectCovers) && isset($projectCovers[$project->getProjectId()]) ? $projectCovers[$project->getProjectId()] : null;
                    ?>
                    <a href="<?php echo frontControllerUrl(['action' => 'project_show', 'id' => $project->getProjectId()]); ?>"
                        class="card">
                        <?php if ($coverMedia): ?>
                            <div class="card-cover">
                                <img src="/PHP/Personal_Website<?= htmlspecialchars($coverMedia->getFileUrl()) ?>" alt="<?= htmlspecialchars($project->getName()) ?> Cover" style="width: 100%; height: 100%; object-fit: cover; display: block;">
                            </div>
                        <?php else: ?>
                            <div class="card-cover <?= $gradientClass ?>">
                            </div>
                        <?php endif; ?>
                        <div class="card-body">
                            <h2 class="card-title"><?php echo htmlspecialchars($project->getName()); ?></h2>
                            <p class="card-desc">
                                <?php
                                $desc = strip_tags($project->getDescription());
                                echo htmlspecialchars(strlen($desc) > 120 ? substr($desc, 0, 117) . '...' : $desc);
                                ?>
                            </p>
                        </div>
                    </a>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </main>

    <?php require_once __DIR__ . '/../../partials/_footer.php'; ?>
</body>

</html>