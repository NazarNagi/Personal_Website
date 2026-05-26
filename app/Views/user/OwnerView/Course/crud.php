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
<div class="course-form-container" style="max-width: 800px; margin: 0 auto; padding: 20px; font-family: sans-serif;">
    <h2><?= $title ?></h2>
    <p style="color: #666; font-size: 0.9em; margin-bottom: 20px;">Use this to create a new Course category. Later, you
        can assign individual Lectures to this Course.</p>
    <form action="<?= $actionUrl ?>" method="POST" enctype="multipart/form-data"
        style="display: flex; flex-direction: column; gap: 15px;">

        <fieldset style="padding: 15px; border: 1px solid #ccc; border-radius: 5px;">
            <legend style="font-weight: bold;">Course Details</legend>

            <div style="margin-bottom: 10px;">
                <label for="title" style="display: block; margin-bottom: 5px;">Course Title *</label>
                <input type="text" id="title" name="title" value="<?= $isEdit ? escCourse($course->getTitle()) : '' ?>"
                    required style="width: 100%; padding: 8px; box-sizing: border-box;"
                    placeholder="e.g. Introduction to PHP">
            </div>

            <div style="margin-bottom: 10px;">
                <label for="description" style="display: block; margin-bottom: 5px;">Description</label>
                <textarea id="description" name="description" rows="4"
                    style="width: 100%; padding: 8px; box-sizing: border-box;"
                    placeholder="What will students learn?"><?= $isEdit ? escCourse($course->getDescription()) : '' ?></textarea>
            </div>

            <div style="margin-bottom: 10px;">
                <label for="status" style="display: block; margin-bottom: 5px;">Visibility Status</label>
                <select id="status" name="status" style="width: 100%; padding: 8px; box-sizing: border-box;">
                    <option value="published" <?= $isEdit && $course->getStatus() === 'published' ? 'selected' : '' ?>>
                        Active / Visible</option>
                    <option value="draft" <?= $isEdit && $course->getStatus() === 'draft' ? 'selected' : '' ?>>Disabled /
                        Hidden</option>
                </select>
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