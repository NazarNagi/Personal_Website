<?php $title = $course->getTitle() . " | Course"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($title); ?></title>
</head>
<body>
    <?php require_once __DIR__ . '/../../partials/_navbar.php'; ?>

    <header class="course-hero-header">
        <div class="container--narrow">
            <a href="<?php echo frontControllerUrl(['action' => 'courses']); ?>" class="back-link back-link--light">&larr; Back to Courses</a>
            <h1 class="course-title--hero"><?php echo htmlspecialchars($course->getTitle()); ?></h1>
            <p class="course-desc--hero"><?php echo nl2br(htmlspecialchars($course->getDescription())); ?></p>
        </div>
    </header>

    <main class="content-section">
        <div class="container--narrow">
            <div class="lectures-list">
                <div class="lecture-list-header">Course Content</div>
                <?php if (empty($lectures)): ?>
                    <div class="empty-state">
                        <p>No lectures available for this course yet.</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($lectures as $lecture): ?>
                        <?php if ($lecture->getLectureStatus() == 1): ?>
                            <a href="<?php echo frontControllerUrl(['action' => 'lecture_show', 'id' => $lecture->getLectureId()]); ?>" class="lecture-item-link">
                                <div class="lecture-item">
                                    <h3 class="lecture-title-row">
                                        <span class="lecture-order-badge">Lecture <?php echo htmlspecialchars($lecture->getOrderIndex()); ?></span>
                                        <?php echo htmlspecialchars($lecture->getTitle()); ?>
                                    </h3>
                                    <div class="lecture-excerpt">
                                        <?php 
                                        $content = strip_tags($lecture->getContent());
                                        echo htmlspecialchars(strlen($content) > 100 ? substr($content, 0, 97) . '...' : $content); 
                                        ?>
                                    </div>
                                    <?php if ($lecture->getVideoUrl()): ?>
                                        <div class="lecture-has-video">▶ Contains Video</div>
                                    <?php endif; ?>
                                </div>
                            </a>
                        <?php endif; ?>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </main>

    <?php require_once __DIR__ . '/../../partials/_footer.php'; ?>
</body>
</html>