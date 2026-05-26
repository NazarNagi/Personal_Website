<?php
$title = $lecture->getTitle() . " | Lecture";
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
        .header {
            background: #2d3748;
            color: white;
            padding: 40px 20px;
        }
        .container {
            max-width: 900px;
            margin: 0 auto;
        }
        .back-link {
            display: inline-block;
            margin-bottom: 24px;
            color: #a0aec0;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
        }
        .back-link:hover {
            color: white;
        }
        .course-title-label {
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #cbd5e0;
            margin-bottom: 8px;
        }
        .lecture-title {
            font-size: 36px;
            font-weight: 800;
            margin-bottom: 16px;
        }
        .lecture-meta {
            font-size: 14px;
            color: #a0aec0;
        }
        .content-section {
            padding: 60px 20px;
            background: #ffffff;
            min-height: calc(100vh - 250px);
        }
        .video-container {
            background: #1a202c;
            border-radius: 12px;
            padding: 40px;
            text-align: center;
            margin-bottom: 40px;
        }
        .video-btn {
            display: inline-block;
            background: #e53e3e;
            color: white;
            padding: 12px 32px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: 700;
            font-size: 18px;
            transition: all 0.3s;
        }
        .video-btn:hover {
            background: #c53030;
            transform: scale(1.05);
        }
        .lecture-text {
            font-size: 18px;
            color: #4a5568;
            line-height: 1.8;
        }
        .lecture-text p {
            margin-bottom: 24px;
        }
    </style>
</head>
<body>
    <?php require_once __DIR__ . '/../../../../partials/_navbar.php'; ?>

    <header class="header">
        <div class="container">
            <a href="<?php echo frontControllerUrl(['action' => 'course_show', 'id' => $course->getCourseId()]); ?>" class="back-link">&larr; Back to Course</a>
            <div class="course-title-label">Course: <?php echo htmlspecialchars($course->getTitle()); ?></div>
            <h1 class="lecture-title">Lecture <?php echo htmlspecialchars($lecture->getOrderIndex()); ?>: <?php echo htmlspecialchars($lecture->getTitle()); ?></h1>
            <div class="lecture-meta">
                Added on <?php echo htmlspecialchars(date('F j, Y', strtotime($lecture->getCreatedAt()))); ?>
            </div>
        </div>
    </header>

    <main class="content-section">
        <div class="container">
            <?php if ($lecture->getVideoUrl()): ?>
                <div class="video-container">
                    <a href="<?php echo htmlspecialchars($lecture->getVideoUrl()); ?>" target="_blank" class="video-btn">▶ Watch Video Lecture</a>
                </div>
            <?php endif; ?>

            <div class="lecture-text">
                <?php echo nl2br(htmlspecialchars($lecture->getContent())); ?>
            </div>
        </div>
    </main>

    <?php require_once __DIR__ . '/../../../../partials/_footer.php'; ?>
</body>
</html>