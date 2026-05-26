<?php $title = "Courses | Portfolio"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($title); ?></title>
</head>
<body>
    <?php require_once __DIR__ . '/../../partials/_navbar.php'; ?>

    <main class="container">
        <div class="page-header">
            <h1>Courses</h1>
            <p>Learn new skills with my structured educational content.</p>
        </div>

        <div class="courses-grid">
            <?php if (empty($courses)): ?>
                <div class="empty-state">
                    <p>No published courses found.</p>
                </div>
            <?php else: ?>
                <?php foreach ($courses as $course): ?>
                    <a href="<?php echo frontControllerUrl(['action' => 'course_show', 'id' => $course->getCourseId()]); ?>" class="course-card">
                        <div class="course-image">🎓</div>
                        <div class="course-content">
                            <h2 class="course-title"><?php echo htmlspecialchars($course->getTitle()); ?></h2>
                            <p class="course-desc">
                                <?php 
                                $desc = $course->getDescription(); 
                                echo htmlspecialchars(strlen($desc) > 120 ? substr($desc, 0, 117) . '...' : $desc); 
                                ?>
                            </p>
                            <div class="course-footer">
                                <span>Start Learning</span>
                                <span>&rarr;</span>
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
