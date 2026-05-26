<?php $title = "Lectures | Portfolio"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($title); ?></title>
</head>
<body>
    <?php require_once __DIR__ . '/../../../../partials/_navbar.php'; ?>

    <main class="container--narrow">
        <div class="page-header">
            <h1>All Lectures</h1>
            <p>A global index of every lecture available across my courses.</p>
        </div>

        <div class="lecture-cards-list">
            <?php if (empty($lectures)): ?>
                <div class="empty-state">
                    <p>No active lectures found.</p>
                </div>
            <?php else: ?>
                <?php foreach ($lectures as $lecture): ?>
                    <a href="<?php echo frontControllerUrl(['action' => 'lecture_show', 'id' => $lecture->getLectureId()]); ?>" class="lecture-card">
                        <div class="lecture-card__course">Course ID #<?php echo htmlspecialchars($lecture->getCourseId()); ?></div>
                        <h2 class="lecture-card__title">
                            Lecture <?php echo htmlspecialchars($lecture->getOrderIndex()); ?>: 
                            <?php echo htmlspecialchars($lecture->getTitle()); ?>
                        </h2>
                        <div class="lecture-card__excerpt">
                            <?php 
                            $content = strip_tags($lecture->getContent());
                            echo htmlspecialchars(strlen($content) > 120 ? substr($content, 0, 117) . '...' : $content); 
                            ?>
                        </div>
                        <div class="lecture-card__meta">
                            <span>Added: <?php echo htmlspecialchars(date('M j, Y', strtotime($lecture->getCreatedAt()))); ?></span>
                            <?php if ($lecture->getVideoUrl()): ?>
                                <span class="lecture-card__video-badge">▶ Video Available</span>
                            <?php endif; ?>
                        </div>
                    </a>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </main>

    <?php require_once __DIR__ . '/../../../../partials/_footer.php'; ?>
</body>
</html>
