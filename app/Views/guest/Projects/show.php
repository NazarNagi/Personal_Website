<?php
$title = $project->getName() . " | Project";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($title); ?></title>
</head>
<body>
    <?php require_once __DIR__ . '/../../partials/_navbar.php'; ?>

    <main class="container--narrow">
        <a href="<?php echo frontControllerUrl(['action' => 'projects']); ?>" class="back-link">&larr; Back to Projects</a>
        
        <div class="project-hero">
            <?php if ($project->getMainCoverUrl()): ?>
                <div class="project-cover">
                    <img src="<?php echo htmlspecialchars($project->getMainCoverUrl()); ?>" alt="<?php echo htmlspecialchars($project->getName()); ?>">
                </div>
            <?php endif; ?>
            
            <div class="project-info">
                <h1 class="project-title--hero"><?php echo htmlspecialchars($project->getName()); ?></h1>
                
                <div class="project-meta">
                    <?php if ($project->getStartDate()): ?>
                        <span>Started: <?php echo htmlspecialchars(date('M Y', strtotime($project->getStartDate()))); ?></span>
                    <?php endif; ?>
                    <?php if ($project->getEndDate()): ?>
                        <span>Ended: <?php echo htmlspecialchars(date('M Y', strtotime($project->getEndDate()))); ?></span>
                    <?php endif; ?>
                </div>

                <div class="project-description">
                    <?php echo nl2br(htmlspecialchars($project->getDescription())); ?>
                </div>

                <div class="project-links">
                    <?php if ($project->getLiveUrl()): ?>
                        <a href="<?php echo htmlspecialchars($project->getLiveUrl()); ?>" target="_blank" class="btn btn-primary">View Live Project</a>
                    <?php endif; ?>
                    <?php if ($project->getRepositoryUrl()): ?>
                        <a href="<?php echo htmlspecialchars($project->getRepositoryUrl()); ?>" target="_blank" class="btn btn-secondary">Source Code</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </main>

    <?php require_once __DIR__ . '/../../partials/_footer.php'; ?>
</body>
</html>