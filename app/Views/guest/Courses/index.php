<?php 
$title = "Courses | Portfolio"; 
if (!function_exists('assetUrl')) {
    function assetUrl($path)
    {
        return '/PHP/Personal_Website/public/' . ltrim($path, '/');
    }
}
// Array of gradient classes for colorful covers
$gradientClasses = ['bg-gradient-blue', 'bg-gradient-purple', 'bg-gradient-green', 'bg-gradient-orange', 'bg-gradient-purple', 'bg-gradient-yellow'];
?>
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

    <main class="container">
        <div class="page-header">
            <h1>Courses</h1>
            <p>Learn new skills with comprehensive video courses</p>
        </div>

        <div class="grid-3">
            <?php if (empty($courses)): ?>
                <div class="empty-state" style="grid-column: 1 / -1;">
                    <p>No published courses found.</p>
                </div>
            <?php else: ?>
                <?php foreach ($courses as $index => $course): ?>
                    <?php 
                        $gradientClass = $gradientClasses[$index % count($gradientClasses)];
                        $coverMedia = isset($courseCovers) && isset($courseCovers[$course->getCourseId()]) ? $courseCovers[$course->getCourseId()] : null;
                    ?>
                    <a href="<?php echo frontControllerUrl(['action' => 'course_show', 'id' => $course->getCourseId()]); ?>" class="card">
                        <?php if ($coverMedia): ?>
                            <div class="card-cover">
                                <img src="/PHP/Personal_Website<?= htmlspecialchars($coverMedia->getFileUrl()) ?>" alt="<?= htmlspecialchars($course->getTitle()) ?> Cover" style="width: 100%; height: 100%; object-fit: cover; display: block;">
                            </div>
                        <?php else: ?>
                            <div class="card-cover <?= $gradientClass ?>">
                            </div>
                        <?php endif; ?>
                        <div class="card-body">

                            <h2 class="card-title"><?php echo htmlspecialchars($course->getTitle()); ?></h2>
                            <p class="card-desc">
                                <?php 
                                $desc = strip_tags($course->getDescription()); 
                                echo htmlspecialchars(strlen($desc) > 120 ? substr($desc, 0, 117) . '...' : $desc); 
                                ?>
                            </p>
                            <div class="card-footer">
                                <div class="card-footer-item">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                      <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25" />
                                    </svg>
                                    <span><?= isset($lectureCounts[$course->getCourseId()]) ? $lectureCounts[$course->getCourseId()] : 0 ?> lectures</span>
                                </div>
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
