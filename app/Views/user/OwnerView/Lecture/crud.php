<?php
$isEdit = isset($lecture) && $lecture !== null;
$actionUrl = $isEdit ? "index.php?action=update_lecture&id=" . $lecture->getLectureId() : "index.php?action=store_lecture";
$title = $isEdit ? "Edit Lecture" : "Create New Lecture";
$btnText = $isEdit ? "Update Lecture" : "Save Lecture";

// Fetch the user's courses to populate the dropdown
if (session_status() === PHP_SESSION_NONE)
    session_start();
$pdo = getDatabaseConnection();
require_once __DIR__ . '/../../../../Models/ModelsRepository/CourseRepository.php';
$courseRepo = new CourseRepository($pdo);
$courses = $courseRepo->findAllByUser($_SESSION['user_id'] ?? 0);

if (empty($courses)) {
    header("Location: index.php?action=dashboard&page=courses&error=" . urlencode("You must create a Course before you can add a Lecture."));
    exit;
}

function escLecture($val)
{
    return htmlspecialchars((string) $val, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?> - Admin Panel</title>
    <link rel="stylesheet" href="/PHP/Personal_Website/public/assets/admin.css">
</head>
<body style="padding: 40px; display: block;">
    <div class="form-container">
        <h2><?= $title ?></h2>
        <form action="<?= $actionUrl ?>" method="POST" enctype="multipart/form-data">

            <fieldset>
                <legend>Lecture Details</legend>

                <div style="margin-bottom: 10px;">
                    <label for="course_id">Select Parent Course *</label>
                    <select id="course_id" name="course_id" required>
                        <option value="">-- Select a Course --</option>
                        <?php foreach ($courses as $c): ?>
                            <option value="<?= $c->getCourseId() ?>" <?= ($isEdit && $lecture->getCourseId() == $c->getCourseId()) ? 'selected' : '' ?>>
                                <?= escLecture($c->getTitle()) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div style="margin-bottom: 10px;">
                    <label for="title">Lecture Title *</label>
                    <input type="text" id="title" name="title"
                        value="<?= $isEdit ? escLecture($lecture->getTitle()) : '' ?>" required>
                </div>

                <div style="margin-bottom: 10px;">
                    <label for="order_index">Lecture Order (e.g., 1, 2, 3)</label>
                    <input type="number" id="order_index" name="order_index"
                        value="<?= $isEdit ? (int) $lecture->getOrderIndex() : '0' ?>" style="width: 100%; padding: 8px; box-sizing: border-box; border: 1px solid #ccc; border-radius: 4px;">
                </div>

                <div style="margin-bottom: 15px;">
                    <?php
                    $editorName = 'content';
                    $editorLabel = 'Content';
                    $initialContent = $isEdit ? $lecture->getContent() : '';
                    require __DIR__ . '/../../../partials/_wysiwyg_editor.php';
                    ?>
                </div>
            </fieldset>

            <fieldset>
                <legend>Publishing Settings</legend>
                <div style="display: flex; gap: 15px;">
                    <div style="flex: 1;">
                        <label for="lecture_status">Visibility Status</label>
                        <select id="lecture_status" name="lecture_status">
                            <option value="1" <?= $isEdit && $lecture->getLectureStatus() == 1 ? 'selected' : '' ?>>Active / Visible</option>
                            <option value="0" <?= $isEdit && $lecture->getLectureStatus() == 0 ? 'selected' : '' ?>>Hidden / Archive</option>
                        </select>
                    </div>
                </div>
            </fieldset>

            <div class="form-actions">
                <a href="index.php?action=dashboard&page=courses" class="btn btn-secondary">Cancel / Go Back</a>
                <button type="submit" class="btn btn-primary" style="flex: 1;">
                    <?= $btnText ?>
                </button>
            </div>
        </form>
    </div>
</body>
</html>