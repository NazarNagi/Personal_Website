<?php
$title = "Courses | Portfolio";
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
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 40px 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 40px;
        }
        .header h1 {
            font-size: 36px;
            font-weight: 700;
            color: #2d3748;
        }
        .header p {
            font-size: 16px;
            color: #718096;
            margin-top: 8px;
        }
        .courses-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 32px;
        }
        .course-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            overflow: hidden;
            transition: all 0.3s ease;
            text-decoration: none;
            color: inherit;
            display: flex;
            flex-direction: column;
        }
        .course-card:hover {
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            transform: translateY(-4px);
        }
        .course-image {
            width: 100%;
            height: 180px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 48px;
        }
        .course-content {
            padding: 24px;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }
        .course-title {
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 12px;
            color: #2d3748;
        }
        .course-desc {
            font-size: 14px;
            color: #4a5568;
            margin-bottom: 24px;
            flex-grow: 1;
        }
        .course-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 14px;
            font-weight: 600;
            color: #667eea;
            border-top: 1px solid #edf2f7;
            padding-top: 16px;
        }
        .empty-state {
            text-align: center;
            padding: 40px;
            color: #718096;
            background: #ffffff;
            border-radius: 12px;
            border: 1px dashed #cbd5e0;
            grid-column: 1 / -1;
        }
    </style>
</head>
<body>
    <?php require_once __DIR__ . '/../../partials/_navbar.php'; ?>

    <main class="container">
        <div class="header">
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
                        <div class="course-image">
                            🎓
                        </div>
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
