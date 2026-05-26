<?php
$title = "Lectures | Portfolio";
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
            max-width: 1000px;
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
        .lectures-list {
            display: flex;
            flex-direction: column;
            gap: 24px;
        }
        .lecture-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 24px;
            display: flex;
            flex-direction: column;
            transition: all 0.3s ease;
            text-decoration: none;
            color: inherit;
        }
        .lecture-card:hover {
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
            transform: translateY(-2px);
            border-color: #cbd5e0;
        }
        .lecture-title {
            font-size: 20px;
            font-weight: 700;
            color: #2d3748;
            margin-bottom: 8px;
        }
        .lecture-course {
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #667eea;
            font-weight: 600;
            margin-bottom: 16px;
        }
        .lecture-excerpt {
            font-size: 15px;
            color: #4a5568;
            margin-bottom: 16px;
        }
        .lecture-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 14px;
            color: #a0aec0;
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
        }
    </style>
</head>
<body>
    <?php require_once __DIR__ . '/../../../../partials/_navbar.php'; ?>

    <main class="container">
        <div class="header">
            <h1>All Lectures</h1>
            <p>A global index of every lecture available across my courses.</p>
        </div>

        <div class="lectures-list">
            <?php if (empty($lectures)): ?>
                <div class="empty-state">
                    <p>No active lectures found.</p>
                </div>
            <?php else: ?>
                <?php foreach ($lectures as $lecture): ?>
                    <a href="<?php echo frontControllerUrl(['action' => 'lecture_show', 'id' => $lecture->getLectureId()]); ?>" class="lecture-card">
                        <div class="lecture-course">Course ID #<?php echo htmlspecialchars($lecture->getCourseId()); ?></div>
                        <h2 class="lecture-title">
                            Lecture <?php echo htmlspecialchars($lecture->getOrderIndex()); ?>: 
                            <?php echo htmlspecialchars($lecture->getTitle()); ?>
                        </h2>
                        <div class="lecture-excerpt">
                            <?php 
                            $content = strip_tags($lecture->getContent());
                            echo htmlspecialchars(strlen($content) > 120 ? substr($content, 0, 117) . '...' : $content); 
                            ?>
                        </div>
                        <div class="lecture-meta">
                            <span>Added: <?php echo htmlspecialchars(date('M j, Y', strtotime($lecture->getCreatedAt()))); ?></span>
                            <?php if ($lecture->getVideoUrl()): ?>
                                <span style="color: #e53e3e; font-weight: 600;">▶ Video Available</span>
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
