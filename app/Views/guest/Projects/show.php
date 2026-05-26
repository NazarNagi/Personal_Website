<?php
$title = $project->getName() . " | Project";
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
            line-height: 1.8;
        }
        .container {
            max-width: 900px;
            margin: 0 auto;
            padding: 40px 20px;
        }
        .back-link {
            display: inline-block;
            margin-bottom: 24px;
            color: #718096;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
        }
        .back-link:hover {
            color: #2d3748;
        }
        .project-hero {
            background: #ffffff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
            margin-bottom: 40px;
        }
        .project-cover {
            width: 100%;
            height: 400px;
            background: #cbd5e0;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .project-cover img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .project-info {
            padding: 40px;
        }
        .project-title {
            font-size: 36px;
            font-weight: 800;
            margin-bottom: 16px;
            color: #2d3748;
        }
        .project-meta {
            display: flex;
            gap: 24px;
            margin-bottom: 24px;
            color: #718096;
            font-size: 14px;
            border-bottom: 1px solid #edf2f7;
            padding-bottom: 24px;
        }
        .project-description {
            font-size: 16px;
            color: #4a5568;
            margin-bottom: 32px;
        }
        .project-links {
            display: flex;
            gap: 16px;
        }
        .btn {
            padding: 10px 20px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            transition: all 0.3s;
        }
        .btn-primary {
            background: #2b6cb0;
            color: white;
        }
        .btn-primary:hover {
            background: #2c5282;
        }
        .btn-secondary {
            background: #e2e8f0;
            color: #4a5568;
        }
        .btn-secondary:hover {
            background: #cbd5e0;
            color: #1a202c;
        }
    </style>
</head>
<body>
    <?php require_once __DIR__ . '/../../partials/_navbar.php'; ?>

    <main class="container">
        <a href="<?php echo frontControllerUrl(['action' => 'projects']); ?>" class="back-link">&larr; Back to Projects</a>
        
        <div class="project-hero">
            <?php if ($project->getMainCoverUrl()): ?>
                <div class="project-cover">
                    <img src="<?php echo htmlspecialchars($project->getMainCoverUrl()); ?>" alt="<?php echo htmlspecialchars($project->getName()); ?>">
                </div>
            <?php endif; ?>
            
            <div class="project-info">
                <h1 class="project-title"><?php echo htmlspecialchars($project->getName()); ?></h1>
                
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