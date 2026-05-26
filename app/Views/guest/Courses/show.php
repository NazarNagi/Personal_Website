<?php
$title = $course->getTitle() . " | Course";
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
        .course-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 80px 20px;
            text-align: center;
        }
        .container {
            max-width: 1000px;
            margin: 0 auto;
        }
        .back-link {
            display: inline-block;
            margin-bottom: 24px;
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
        }
        .back-link:hover {
            color: white;
        }
        .course-title {
            font-size: 48px;
            font-weight: 800;
            margin-bottom: 24px;
        }
        .course-desc {
            font-size: 18px;
            max-width: 800px;
            margin: 0 auto;
            opacity: 0.9;
        }
        .content-section {
            padding: 60px 20px;
        }
        .lectures-list {
            background: white;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        }
        .lecture-header {
            padding: 24px;
            background: #f7fafc;
            border-bottom: 1px solid #e2e8f0;
            font-size: 20px;
            font-weight: 700;
            color: #2d3748;
        }
        .lecture-item {
            padding: 24px;
            border-bottom: 1px solid #e2e8f0;
        }
        .lecture-item:last-child {
            border-bottom: none;
        }
        .lecture-title {
            font-size: 18px;
            font-weight: 600;
            color: #2d3748;
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .lecture-title span.order {
            background: #e2e8f0;
            color: #4a5568;
            font-size: 12px;
            padding: 4px 8px;
            border-radius: 4px;
        }
        .lecture-content {
            color: #4a5568;
            margin-top: 16px;
        }
        .lecture-content p {
            margin-bottom: 12px;
        }
        .lecture-video {
            margin-top: 16px;
            background: #2d3748;
            padding: 24px;
            border-radius: 8px;
            color: white;
            text-align: center;
        }
        .empty-state {
            padding: 40px;
            text-align: center;
            color: #718096;
        }
    </style>
</head>
<body>
    <?php require_once __DIR__ . '/../../partials/_navbar.php'; ?>

    <header class="course-header">
        <div class="container">
            <a href="<?php echo frontControllerUrl(['action' => 'courses']); ?>" class="back-link">&larr; Back to Courses</a>
            <h1 class="course-title"><?php echo htmlspecialchars($course->getTitle()); ?></h1>
            <p class="course-desc"><?php echo nl2br(htmlspecialchars($course->getDescription())); ?></p>
        </div>
    </header>

    <main class="content-section container">
        <div class="lectures-list">
            <div class="lecture-header">
                Course Content
            </div>
            <?php if (empty($lectures)): ?>
                <div class="empty-state">
                    <p>No lectures available for this course yet.</p>
                </div>
            <?php else: ?>
                <?php foreach ($lectures as $lecture): ?>
                    <?php if ($lecture->getLectureStatus() == 1): // Only show active lectures ?>
                        <a href="<?php echo frontControllerUrl(['action' => 'lecture_show', 'id' => $lecture->getLectureId()]); ?>" style="text-decoration: none;">
                            <div class="lecture-item">
                                <h3 class="lecture-title">
                                    <span class="order">Lecture <?php echo htmlspecialchars($lecture->getOrderIndex()); ?></span>
                                    <?php echo htmlspecialchars($lecture->getTitle()); ?>
                                </h3>
                                <div class="lecture-content" style="color: #4a5568;">
                                    <?php 
                                    $content = strip_tags($lecture->getContent());
                                    echo htmlspecialchars(strlen($content) > 100 ? substr($content, 0, 97) . '...' : $content); 
                                    ?>
                                </div>
                                <?php if ($lecture->getVideoUrl()): ?>
                                    <div style="margin-top: 12px; color: #63b3ed; font-size: 14px; font-weight: 600;">▶ Contains Video</div>
                                <?php endif; ?>
                            </div>
                        </a>
                    <?php endif; ?>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </main>

    <?php require_once __DIR__ . '/../../partials/_footer.php'; ?>
</body>
</html>