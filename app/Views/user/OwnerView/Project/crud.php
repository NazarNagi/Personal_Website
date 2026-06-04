<?php
$isEdit = isset($project) && $project !== null;
$actionUrl = $isEdit ? "index.php?action=update_project&id=" . $project->getProjectId() : "index.php?action=store_project";
$title = $isEdit ? "Edit Project" : "Create New Project";
$btnText = $isEdit ? "Update Project" : "Save Project";

function escProject($val)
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

        <!-- Project Basics -->
        <fieldset>
            <legend>Project Details</legend>
            <div style="margin-bottom: 10px;">
                <label for="name">Project Name *</label>
                <input type="text" id="name" name="name" value="<?= $isEdit ? escProject($project->getName()) : '' ?>" required>
            </div>

            <div style="margin-bottom: 15px;">
                <?php
                $editorName = 'description';
                $editorLabel = 'Description';
                $initialContent = $isEdit ? $project->getDescription() : '';
                require __DIR__ . '/../../../partials/_wysiwyg_editor.php';
                ?>
            </div>

            <div style="margin-bottom: 10px;">
                <label for="project_status">Project Status</label>
                <select id="project_status" name="project_status">
                    <option value="1" <?= $isEdit && $project->getProjectStatus() == 1 ? 'selected' : '' ?>>Active / Published</option>
                    <option value="0" <?= $isEdit && $project->getProjectStatus() == 0 ? 'selected' : '' ?>>Draft / Hidden</option>
                </select>
            </div>
        </fieldset>

        <!-- URLs -->
        <fieldset>
            <legend>Links</legend>
            <div style="margin-bottom: 10px;">
                <label for="repository_url">Repository URL</label>
                <input type="url" id="repository_url" name="repository_url"
                    value="<?= $isEdit ? escProject($project->getRepositoryUrl()) : '' ?>"
                    placeholder="https://github.com/...">
            </div>

            <div style="margin-bottom: 10px;">
                <label for="live_url">Live URL</label>
                <input type="url" id="live_url" name="live_url"
                    value="<?= $isEdit ? escProject($project->getLiveUrl()) : '' ?>" placeholder="https://...">
            </div>
        </fieldset>

        <!-- Dates -->
        <fieldset>
            <legend>Timeline</legend>
            <div style="display: flex; gap: 15px;">
                <div style="flex: 1;">
                    <label for="start_date">Start Date</label>
                    <input type="date" id="start_date" name="start_date"
                        value="<?= $isEdit ? escProject($project->getStartDate()) : '' ?>">
                </div>
                <div style="flex: 1;">
                    <label for="end_date">End Date</label>
                    <input type="date" id="end_date" name="end_date"
                        value="<?= $isEdit ? escProject($project->getEndDate()) : '' ?>">
                </div>
            </div>
        </fieldset>

        <!-- Media Uploads (Approach 1) -->
        <fieldset>
            <legend>Media Uploads</legend>
            <div style="margin-bottom: 15px;">
                <label for="main_cover">Main Cover Image <?= $isEdit ? '' : '*' ?></label>
                <p style="font-size: 0.85em; color: #666; margin-top: 0; margin-bottom: 5px;">This will be the primary
                    thumbnail for the project.</p>
                <input type="file" id="main_cover" name="main_cover" accept="image/*" <?= $isEdit ? '' : 'required' ?>>
            </div>

            <div>
                <label for="gallery_images">Additional Screenshots / Gallery</label>
                <p style="font-size: 0.85em; color: #666; margin-top: 0; margin-bottom: 5px;">Hold CTRL (or CMD) to
                    select multiple files.</p>
                <input type="file" id="gallery_images" name="gallery_images[]" accept="image/*" multiple>
            </div>
        </fieldset>

        <div class="form-actions">
            <a href="index.php?action=dashboard&page=projects" class="btn btn-secondary">Cancel / Go Back</a>
            <button type="submit" class="btn btn-primary" style="flex: 1;">
                <?= $btnText ?>
            </button>
        </div>
    </form>
</div>
</body>
</html>