<?php $title = $lecture->getTitle() . " | Lecture"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($title); ?></title>
    <link rel="stylesheet" href="<?= assetUrl('assets/portfolio-theme.css') ?>">
</head>
<body>
    <?php require_once __DIR__ . '/../../../../partials/_navbar.php'; ?>

    <main class="container-reading">
        <a href="<?php echo frontControllerUrl(['action' => 'course_show', 'id' => $course->getCourseId()]); ?>" class="back-link">&larr; Back to <?php echo htmlspecialchars($course->getTitle()); ?></a>

        <header class="hero-header">
            <div style="color: var(--color-primary); font-weight: 600; font-size: 0.95rem; margin-bottom: 0.5rem; text-transform: uppercase; letter-spacing: 0.05em;">Lecture <?php echo htmlspecialchars($lecture->getOrderIndex()); ?></div>
            <h1 class="hero-title"><?php echo htmlspecialchars($lecture->getTitle()); ?></h1>
            <div class="hero-meta">
                <span><strong>Added on:</strong> <?php echo htmlspecialchars(date('F j, Y', strtotime($lecture->getCreatedAt()))); ?></span>
            </div>
        </header>

        <div class="content-body">
            <?php if ($lecture->getVideoUrl()): ?>
                <div style="margin-bottom: 2.5rem;">
                    <a href="<?php echo htmlspecialchars($lecture->getVideoUrl()); ?>" target="_blank" class="btn btn-primary" style="width: 100%; padding: 1.25rem; font-size: 1.1rem; display: flex; gap: 0.75rem;">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" style="width: 1.5rem; height: 1.5rem;">
                            <path d="M6.3 2.841A1.5 1.5 0 004 4.11V15.89a1.5 1.5 0 002.3 1.269l9.344-5.89a1.5 1.5 0 000-2.538L6.3 2.84z" />
                        </svg>
                        Watch Video Lecture
                    </a>
                </div>
            <?php endif; ?>

            <div>
                <?php echo nl2br(htmlspecialchars($lecture->getContent())); ?>
            </div>
        </div>
    </main>

    <?php require_once __DIR__ . '/../../../../partials/_footer.php'; ?>
</body>
</html>