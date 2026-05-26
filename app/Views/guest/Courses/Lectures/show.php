<?php $title = $lecture->getTitle() . " | Lecture"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($title); ?></title>
</head>
<body>
    <?php require_once __DIR__ . '/../../../../partials/_navbar.php'; ?>

    <header class="lecture-detail-header">
        <div class="container--narrow">
            <a href="<?php echo frontControllerUrl(['action' => 'course_show', 'id' => $course->getCourseId()]); ?>" class="back-link back-link--light">&larr; Back to Course</a>
            <div class="course-label">Course: <?php echo htmlspecialchars($course->getTitle()); ?></div>
            <h1 class="lecture-title">Lecture <?php echo htmlspecialchars($lecture->getOrderIndex()); ?>: <?php echo htmlspecialchars($lecture->getTitle()); ?></h1>
            <div class="lecture-date">
                Added on <?php echo htmlspecialchars(date('F j, Y', strtotime($lecture->getCreatedAt()))); ?>
            </div>
        </div>
    </header>

    <main class="lecture-detail-body">
        <div class="container--narrow">
            <?php if ($lecture->getVideoUrl()): ?>
                <div class="video-container">
                    <a href="<?php echo htmlspecialchars($lecture->getVideoUrl()); ?>" target="_blank" class="video-btn">▶ Watch Video Lecture</a>
                </div>
            <?php endif; ?>

            <div class="lecture-body-text">
                <?php echo nl2br(htmlspecialchars($lecture->getContent())); ?>
            </div>
        </div>
    </main>

    <?php require_once __DIR__ . '/../../../../partials/_footer.php'; ?>
</body>
</html>