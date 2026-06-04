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
    <?php require_once __DIR__ . '/../../../partials/_navbar.php'; ?>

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
            <?php if (!empty($lectureVideo)): ?>
                <div style="margin-bottom: 2.5rem; border-radius: var(--radius-lg); overflow: hidden; box-shadow: var(--shadow-sm); border: 1px solid var(--color-border); background: #000;">
                    <video controls style="width: 100%; max-height: 600px; display: block;">
                        <source src="/PHP/Personal_Website<?php echo htmlspecialchars($lectureVideo->getFileUrl()); ?>">
                        Your browser does not support the video tag.
                    </video>
                </div>
            <?php endif; ?>

            <?php if (!empty($lectureFiles)): ?>
                <div style="margin-bottom: 2.5rem;">
                    <h3 style="font-size: 1.2rem; margin-bottom: 1rem; border-bottom: 2px solid var(--color-border); padding-bottom: 0.5rem;">Supplementary Files</h3>
                    <ul style="list-style: none; padding: 0; display: flex; flex-direction: column; gap: 0.5rem;">
                        <?php foreach ($lectureFiles as $fileMedia): ?>
                            <li>
                                <a href="/PHP/Personal_Website<?php echo htmlspecialchars($fileMedia->getFileUrl()); ?>" target="_blank" style="display: flex; align-items: center; gap: 0.5rem; text-decoration: none; color: var(--color-primary); background: var(--color-surface); padding: 0.75rem 1rem; border: 1px solid var(--color-border); border-radius: var(--radius-md); transition: background 0.2s;">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width: 1.25rem; height: 1.25rem;">
                                      <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m.75 12 3 3m0 0 3-3m-3 3v-6m-1.5-9H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                                    </svg>
                                    <?php echo htmlspecialchars(basename($fileMedia->getFileName())); ?>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <div>
                <?php echo $lecture->getContent(); ?>
            </div>
        </div>
    </main>

    <?php require_once __DIR__ . '/../../../partials/_footer.php'; ?>
</body>
</html>