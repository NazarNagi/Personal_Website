<?php
$title = "Projects | Portfolio";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($title); ?></title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            background: #f7fafc;
            color: #1a202c;
            line-height: 1.6;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 40px 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 40px;
        }
        .header h1 {
            font-size: 36px;
            font-weight: 700;
            color: #2d3748;
        }
        .header p {
            font-size: 16px;
            color: #718096;
            margin-top: 8px;
        }
        .projects-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 24px;
        }
        .project-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            overflow: hidden;
            transition: all 0.3s ease;
            text-decoration: none;
            color: inherit;
            display: flex;
            flex-direction: column;
        }
        .project-card:hover {
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            transform: translateY(-4px);
        }
        .project-image {
            width: 100%;
            height: 160px;
            background: #cbd5e0;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #a0aec0;
            font-size: 24px;
        }
        .project-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .project-content {
            padding: 20px;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }
        .project-title {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 8px;
        }
        .project-desc {
            font-size: 14px;
            color: #4a5568;
            margin-bottom: 16px;
            flex-grow: 1;
        }
        .project-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 12px;
            color: #a0aec0;
            border-top: 1px solid #edf2f7;
            padding-top: 12px;
        }
        .empty-state {
            text-align: center;
            padding: 40px;
            color: #718096;
            grid-column: 1 / -1;
        }
    </style>
</head>
<body>
    <?php require_once __DIR__ . '/../../partials/_navbar.php'; ?>

    <main class="container">
        <div class="header">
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
