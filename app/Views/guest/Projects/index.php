<?php
$title = "Projects | Portfolio";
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

    <main class="container">
        <div class="page-header">
            <h1>My Projects</h1>
            <p>Explore my latest work, open source contributions, and personal experiments.</p>
        </div>

        <div class="projects-grid">
            <?php if (empty($projects)): ?>
                <div class="empty-state">
                    <p>No published projects found.</p>
                </div>
            <?php else: ?>
                <?php foreach ($projects as $project): ?>
                    <a href="<?php echo frontControllerUrl(['action' => 'project_show', 'id' => $project->getProjectId()]); ?>" class="project-card">
                        <div class="project-image">
                            <?php if ($project->getMainCoverUrl()): ?>
                                <img src="<?php echo htmlspecialchars($project->getMainCoverUrl()); ?>" alt="<?php echo htmlspecialchars($project->getName()); ?>">
                            <?php else: ?>
                                📁
                            <?php endif; ?>
                        </div>
                        <div class="project-content">
                            <h2 class="project-title"><?php echo htmlspecialchars($project->getName()); ?></h2>
                            <p class="project-desc">
                                <?php 
                                $desc = $project->getDescription(); 
                                echo htmlspecialchars(strlen($desc) > 100 ? substr($desc, 0, 97) . '...' : $desc); 
                                ?>
                            </p>
                            <div class="project-footer">
                                <span><?php echo htmlspecialchars($project->getCreatedAt() ? date('M j, Y', strtotime($project->getCreatedAt())) : ''); ?></span>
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
