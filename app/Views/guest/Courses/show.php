<?php $title = $course->getTitle() . " | Course"; ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($title); ?></title>
    <link rel="stylesheet" href="<?= assetUrl('assets/portfolio-theme.css') ?>">
</head>

<body>
    <?php require_once __DIR__ . '/../../partials/_navbar.php'; ?>

    <main class="container-reading">
        <a href="<?php echo frontControllerUrl(['url' => $portfolioUsername . '/courses']); ?>" class="back-link">&larr;
            Back to Courses</a>

        <header class="hero-header">
            <h1 class="hero-title"><?php echo htmlspecialchars($course->getTitle()); ?></h1>
            <div class="hero-meta">
                <span><strong>Status:</strong> <?php echo htmlspecialchars(ucfirst($course->getStatus())); ?></span>
            </div>
        </header>

        <div class="content-body">
            <div style="margin-bottom: 3rem;">
                <?php echo nl2br(htmlspecialchars($course->getDescription())); ?>
            </div>

            <h2 style="margin-bottom: 1.5rem; font-size: 1.5rem;">Course Content</h2>
            <div style="display: flex; flex-direction: column; gap: 1rem;">
                <?php if (empty($lectures)): ?>
                    <div class="empty-state">
                        <p>No lectures available for this course yet.</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($lectures as $lecture): ?>
                        <?php if ($lecture->getLectureStatus() == 1): ?>
                            <a href="<?php echo frontControllerUrl(['action' => 'lecture_show', 'id' => $lecture->getLectureId()]); ?>"
                                style="text-decoration: none; color: inherit; display: block; border: 1px solid var(--color-border); border-radius: var(--radius-md); padding: 1.5rem; transition: box-shadow 0.2s, transform 0.2s; background: var(--color-surface);"
                                onmouseover="this.style.boxShadow='var(--shadow-md)'; this.style.transform='translateY(-2px)';"
                                onmouseout="this.style.boxShadow='none'; this.style.transform='none';">
                                <h3
                                    style="margin: 0 0 0.5rem 0; font-size: 1.125rem; font-weight: 600; display: flex; align-items: center; gap: 0.75rem;">
                                    <span
                                        style="background: var(--color-bg); padding: 0.25rem 0.5rem; border-radius: var(--radius-sm); font-size: 0.8rem; color: var(--color-text-muted); font-weight: 600;">Lecture
                                        <?php echo htmlspecialchars($lecture->getOrderIndex()); ?></span>
                                    <?php echo htmlspecialchars($lecture->getTitle()); ?>
                                </h3>
                                <div style="font-size: 0.95rem; color: var(--color-text-muted); margin-bottom: 1rem;">
                                    <?php
                                    $content = strip_tags($lecture->getContent());
                                    echo htmlspecialchars(strlen($content) > 100 ? substr($content, 0, 97) . '...' : $content);
                                    ?>
                                </div>
                                <?php if ($lecture->getVideoUrl()): ?>
                                    <div
                                        style="font-size: 0.85rem; color: var(--color-primary); font-weight: 500; display: flex; align-items: center; gap: 0.25rem;">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"
                                            style="width: 1rem; height: 1rem;">
                                            <path
                                                d="M6.3 2.841A1.5 1.5 0 004 4.11V15.89a1.5 1.5 0 002.3 1.269l9.344-5.89a1.5 1.5 0 000-2.538L6.3 2.84z" />
                                        </svg>
                                        Contains Video
                                    </div>
                                <?php endif; ?>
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