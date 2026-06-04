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
$difficultyLevels = ['Beginner', 'Intermediate', 'Advanced'];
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
                        $difficulty = $difficultyLevels[$index % count($difficultyLevels)];
                    ?>
                    <a href="<?php echo frontControllerUrl(['action' => 'course_show', 'id' => $course->getCourseId()]); ?>" class="card">
                        <div class="card-cover <?= $gradientClass ?>">
                            <div class="play-button">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                  <path stroke-linecap="round" stroke-linejoin="round" d="M5.25 5.653c0-.856.917-1.398 1.667-.986l11.54 6.347a1.125 1.125 0 0 1 0 1.972l-11.54 6.347a1.125 1.125 0 0 1-1.667-.986V5.653Z" />
                                </svg>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="mb-2">
                                <span class="tag badge-blue"><?= $difficulty ?></span>
                            </div>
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
                                    <span><?= rand(20, 80) ?> lectures</span>
                                </div>
                                <div class="card-footer-item" style="margin-left:auto;">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                      <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                    </svg>
                                    <span><?= rand(5, 20) ?> hours</span>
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
