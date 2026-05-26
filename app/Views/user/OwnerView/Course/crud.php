<?php
$isEdit = isset($course) && $course !== null;
$actionUrl = $isEdit ? "index.php?action=update_course&id=" . $course->getCourseId() : "index.php?action=store_course";
$title = $isEdit ? "Edit Course" : "Create New Course";
$btnText = $isEdit ? "Update Course" : "Save Course";

function escCourse($val) { return htmlspecialchars((string)$val, ENT_QUOTES, 'UTF-8'); }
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
    <p class="form-help">Use this to create a new Course category. Later, you can assign individual Lectures to this Course.</p>
    <form action="<?= $actionUrl ?>" method="POST" enctype="multipart/form-data" class="crud-form">

        <fieldset class="crud-fieldset">
            <legend>Course Details</legend>

            <div class="form-group">
                <label for="title" class="form-label">Course Title *</label>
                <input type="text" id="title" name="title" value="<?= $isEdit ? escCourse($course->getTitle()) : '' ?>" required class="form-control" placeholder="e.g. Introduction to PHP">
            </div>

            <div class="form-group">
                <label for="description" class="form-label">Description</label>
                <textarea id="description" name="description" rows="4" class="form-control" placeholder="What will students learn?"><?= $isEdit ? escCourse($course->getDescription()) : '' ?></textarea>
            </div>

            <div class="form-group">
                <label for="status" class="form-label">Visibility Status</label>
                <select id="status" name="status" class="form-control">
                    <option value="published" <?= $isEdit && $course->getStatus() === 'published' ? 'selected' : '' ?>>Active / Visible</option>
                    <option value="draft" <?= $isEdit && $course->getStatus() === 'draft' ? 'selected' : '' ?>>Disabled / Hidden</option>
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