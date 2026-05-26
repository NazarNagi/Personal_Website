<?php
$isEdit = isset($lecture) && $lecture !== null;
$actionUrl = $isEdit ? "index.php?action=update_lecture&id=" . $lecture->getLectureId() : "index.php?action=store_lecture";
$title = $isEdit ? "Edit Lecture" : "Create New Lecture";
$btnText = $isEdit ? "Update Lecture" : "Save Lecture";

// Fetch the user's courses to populate the dropdown
if (session_status() === PHP_SESSION_NONE) session_start();
$pdo = getDatabaseConnection();
require_once __DIR__ . '/../../../../Models/ModelsRepository/CourseRepository.php';
$courseRepo = new CourseRepository($pdo);
$courses = $courseRepo->findAllByUser($_SESSION['user_id'] ?? 0);

if (empty($courses)) {
    header("Location: index.php?action=dashboard&page=courses&error=" . urlencode("You must create a Course before you can add a Lecture."));
    exit;
}

function escLecture($val) { return htmlspecialchars((string)$val, ENT_QUOTES, 'UTF-8'); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= $title ?></title>
    <link rel="stylesheet" href="assets/admin.css">
</head>
<body style="background: #f4f7f6; padding: 40px 20px;">
<div class="crud-container">
    <h2><?= $title ?></h2>
    <form action="<?= $actionUrl ?>" method="POST" enctype="multipart/form-data" class="crud-form">
        
        <fieldset class="crud-fieldset">
            <legend>Lecture Details</legend>
            
            <div class="form-group">
                <label for="course_id" class="form-label">Select Parent Course *</label>
                <select id="course_id" name="course_id" required class="form-control">
                    <option value="">-- Select a Course --</option>
                    <?php foreach($courses as $c): ?>
                        <option value="<?= $c->getCourseId() ?>" <?= ($isEdit && $lecture->getCourseId() == $c->getCourseId()) ? 'selected' : '' ?>>
                            <?= escLecture($c->getTitle()) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="title" class="form-label">Lecture Title *</label>
                <input type="text" id="title" name="title" value="<?= $isEdit ? escLecture($lecture->getTitle()) : '' ?>" required class="form-control">
            </div>

            <div class="form-group">
                <label for="order_index" class="form-label">Lecture Order (e.g., 1, 2, 3)</label>
                <input type="number" id="order_index" name="order_index" value="<?= $isEdit ? (int)$lecture->getOrderIndex() : '0' ?>" class="form-control">
            </div>

            <div class="form-group">
                <label for="content" class="form-label">Content</label>
                <textarea id="content" name="content" rows="12" class="form-control" style="font-family: monospace;"><?= $isEdit ? escLecture($lecture->getContent()) : '' ?></textarea>
            </div>
        </fieldset>

        <fieldset class="crud-fieldset">
            <legend>Publishing Settings</legend>
            <div class="form-group">
                <label for="lecture_status" class="form-label">Visibility Status</label>
                <select id="lecture_status" name="lecture_status" class="form-control">
                    <option value="1" <?= $isEdit && $lecture->getLectureStatus() == 1 ? 'selected' : '' ?>>Active / Visible</option>
                    <option value="0" <?= $isEdit && $lecture->getLectureStatus() == 0 ? 'selected' : '' ?>>Hidden / Archive</option>
                </select>
            </div>
        </fieldset>

        <div class="form-actions">
            <a href="index.php?action=dashboard&page=courses" class="btn btn-secondary">Cancel / Go Back</a>
            <button type="submit" class="btn btn-primary"><?= $btnText ?></button>
        </div>
    </form>
</div>
</body>
</html>