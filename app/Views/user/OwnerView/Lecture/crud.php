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
<div class="lecture-form-container" style="max-width: 800px; margin: 0 auto; padding: 20px; font-family: sans-serif;">
    <h2><?= $title ?></h2>
    <form action="<?= $actionUrl ?>" method="POST" enctype="multipart/form-data"
        style="display: flex; flex-direction: column; gap: 15px;">

        <fieldset style="padding: 15px; border: 1px solid #ccc; border-radius: 5px;">
            <legend style="font-weight: bold;">Lecture Details</legend>

            <div style="margin-bottom: 10px;">
                <label for="course_id" style="display: block; margin-bottom: 5px;">Select Parent Course *</label>
                <select id="course_id" name="course_id" required
                    style="width: 100%; padding: 8px; box-sizing: border-box;">
                    <option value="">-- Select a Course --</option>
                    <?php foreach ($courses as $c): ?>
                        <option value="<?= $c->getCourseId() ?>" <?= ($isEdit && $lecture->getCourseId() == $c->getCourseId()) ? 'selected' : '' ?>>
                            <?= escLecture($c->getTitle()) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div style="margin-bottom: 10px;">
                <label for="title" style="display: block; margin-bottom: 5px;">Lecture Title *</label>
                <input type="text" id="title" name="title"
                    value="<?= $isEdit ? escLecture($lecture->getTitle()) : '' ?>" required
                    style="width: 100%; padding: 8px; box-sizing: border-box;">
            </div>

            <div style="margin-bottom: 10px;">
                <label for="order_index" style="display: block; margin-bottom: 5px;">Lecture Order (e.g., 1, 2,
                    3)</label>
                <input type="number" id="order_index" name="order_index"
                    value="<?= $isEdit ? (int) $lecture->getOrderIndex() : '0' ?>"
                    style="width: 100%; padding: 8px; box-sizing: border-box;">
            </div>

            <div style="margin-bottom: 0;">
                <label for="content" style="display: block; margin-bottom: 5px;">Content</label>
                <textarea id="content" name="content" rows="12"
                    style="width: 100%; padding: 8px; box-sizing: border-box; font-family: monospace;"><?= $isEdit ? escLecture($lecture->getContent()) : '' ?></textarea>
            </div>
        </fieldset>

        <fieldset style="padding: 15px; border: 1px solid #ccc; border-radius: 5px;">
            <legend style="font-weight: bold;">Publishing Settings</legend>
            <div style="display: flex; gap: 15px;">
                <div style="flex: 1;">
                    <label for="lecture_status" style="display: block; margin-bottom: 5px;">Visibility Status</label>
                    <select id="lecture_status" name="lecture_status"
                        style="width: 100%; padding: 8px; box-sizing: border-box;">
                        <option value="1" <?= $isEdit && $lecture->getLectureStatus() == 1 ? 'selected' : '' ?>>Active /
                            Visible</option>
                        <option value="0" <?= $isEdit && $lecture->getLectureStatus() == 0 ? 'selected' : '' ?>>Hidden /
                            Archive</option>
                    </select>
                </div>
            </div>
        </fieldset>

        <div style="display: flex; gap: 15px; margin-top: 10px;">
            <a href="index.php?action=dashboard&page=courses"
                style="padding: 12px 20px; background-color: #6c757d; color: white; text-decoration: none; border-radius: 5px; font-size: 16px; text-align: center;">Cancel
                / Go Back</a>
            <button type="submit"
                style="padding: 12px 20px; background-color: #007BFF; color: white; border: none; border-radius: 5px; cursor: pointer; font-size: 16px; flex: 1;">
                <?= $btnText ?>
            </button>
        </div>
    </form>
</div>