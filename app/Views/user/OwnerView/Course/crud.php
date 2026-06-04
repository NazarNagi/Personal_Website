<?php
$isEdit = isset($course) && $course !== null;
$actionUrl = $isEdit ? "index.php?action=update_course&id=" . $course->getCourseId() : "index.php?action=store_course";
$title = $isEdit ? "Edit Course" : "Create New Course";
$btnText = $isEdit ? "Update Course" : "Save Course";

function escCourse($val)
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
        <p style="color: #666; font-size: 0.9em; margin-bottom: 20px;">Use this to create a new Course category. Later, you
            can assign individual Lectures to this Course.</p>
        <form action="<?= $actionUrl ?>" method="POST" enctype="multipart/form-data">

            <fieldset>
                <legend>Course Details</legend>

                <div style="margin-bottom: 10px;">
                    <label for="title">Course Title *</label>
                    <input type="text" id="title" name="title" value="<?= $isEdit ? escCourse($course->getTitle()) : '' ?>"
                        required placeholder="e.g. Introduction to PHP">
                </div>

                <div style="margin-bottom: 15px;">
                    <?php
                    $editorName = 'description';
                    $editorLabel = 'Description';
                    $initialContent = $isEdit ? $course->getDescription() : '';
                    require __DIR__ . '/../../../partials/_wysiwyg_editor.php';
                    ?>
                </div>

                <div style="margin-bottom: 10px;">
                    <label for="status">Visibility Status</label>
                    <select id="status" name="status">
                        <option value="published" <?= $isEdit && $course->getStatus() === 'published' ? 'selected' : '' ?>>
                            Active / Visible</option>
                        <option value="draft" <?= $isEdit && $course->getStatus() === 'draft' ? 'selected' : '' ?>>Disabled /
                            Hidden</option>
                    </select>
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