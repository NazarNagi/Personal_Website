<?php
$pageTitle = htmlspecialchars($project->getName()) . " | Project";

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
    <title><?= $pageTitle ?></title>
    <link rel="stylesheet" href="<?= assetUrl('assets/portfolio-theme.css') ?>">
</head>

<body>
    <!-- NAVBAR -->
    <?php require_once __DIR__ . '/../../partials/_navbar.php'; ?>

    <!-- PROJECT CONTENT -->
    <main class="container-reading">
        <a href="<?php echo frontControllerUrl(['url' => $portfolioUsername . '/projects']); ?>"
            class="back-link">&larr; Back to Projects</a>

        <header class="hero-header">
            <h1 class="hero-title">
                <?= htmlspecialchars($project->getName()) ?>
            </h1>

            <div class="hero-meta">
                <?php if ($project->getStartDate()): ?>
                    <span><strong>Started:</strong>
                        <?= htmlspecialchars(date('M Y', strtotime($project->getStartDate()))) ?></span>
                <?php endif; ?>
                <?php if ($project->getEndDate()): ?>
                    <span><strong>Ended:</strong>
                        <?= htmlspecialchars(date('M Y', strtotime($project->getEndDate()))) ?></span>
                <?php elseif ($project->getStartDate()): ?>
                    <span><strong>Ended:</strong> Ongoing</span>
                <?php endif; ?>
                <span><strong>Status:</strong> <?= $project->getProjectStatus() ? 'Active' : 'Draft' ?></span>
            </div>
        </header>

        <div class="content-body">
            <?php if (method_exists($project, 'getMainCoverUrl') && $project->getMainCoverUrl()): ?>
                <img src="<?= htmlspecialchars($project->getMainCoverUrl()) ?>"
                    alt="<?= htmlspecialchars($project->getName()) ?>">
            <?php endif; ?>

            <div>
                <?= nl2br(htmlspecialchars($project->getDescription() ?? 'No description provided.')) ?>
            </div>

            <?php if ($project->getLiveUrl() || $project->getRepositoryUrl()): ?>
                <div style="display: flex; gap: 1rem; margin-top: 2.5rem;">
                    <?php if ($project->getLiveUrl()): ?>
                        <a href="<?= htmlspecialchars($project->getLiveUrl()) ?>" target="_blank" rel="noopener noreferrer"
                            class="btn btn-primary">
                            View Live Project
                        </a>
                    <?php endif; ?>
                    <?php if ($project->getRepositoryUrl()): ?>
                        <a href="<?= htmlspecialchars($project->getRepositoryUrl()) ?>" target="_blank"
                            rel="noopener noreferrer" class="btn btn-outline">
                            Source Code
                        </a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <!-- FOOTER -->
    <?php require_once __DIR__ . '/../../partials/_footer.php'; ?>
</body>

</html>