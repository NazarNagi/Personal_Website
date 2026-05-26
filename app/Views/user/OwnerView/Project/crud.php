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
    <title><?= $title ?></title>
    <link rel="stylesheet" href="assets/admin.css">
</head>
<body style="background: #f4f7f6; padding: 40px 20px;">
<div class="crud-container">
    <h2><?= $title ?></h2>
    <form action="<?= $actionUrl ?>" method="POST" enctype="multipart/form-data" class="crud-form">

        <!-- Project Basics -->
        <fieldset class="crud-fieldset">
            <legend>Project Details</legend>
            <div class="form-group">
                <label for="name" class="form-label">Project Name *</label>
                <input type="text" id="name" name="name" value="<?= $isEdit ? escProject($project->getName()) : '' ?>" required class="form-control">
            </div>

            <div class="form-group">
                <label for="description" class="form-label">Description</label>
                <textarea id="description" name="description" class="form-control"><?= $isEdit ? escProject($project->getDescription()) : '' ?></textarea>
            </div>

            <div class="form-group">
                <label for="project_status" class="form-label">Project Status</label>
                <select id="project_status" name="project_status" class="form-control">
                    <option value="1" <?= $isEdit && $project->getProjectStatus() == 1 ? 'selected' : '' ?>>Active / Published</option>
                    <option value="0" <?= $isEdit && $project->getProjectStatus() == 0 ? 'selected' : '' ?>>Draft / Hidden</option>
                </select>
            </div>
        </fieldset>

        <!-- URLs -->
        <fieldset class="crud-fieldset">
            <legend>Links</legend>
            <div class="form-group">
                <label for="repository_url" class="form-label">Repository URL</label>
                <input type="url" id="repository_url" name="repository_url" value="<?= $isEdit ? escProject($project->getRepositoryUrl()) : '' ?>" placeholder="https://github.com/..." class="form-control">
            </div>

            <div class="form-group">
                <label for="live_url" class="form-label">Live URL</label>
                <input type="url" id="live_url" name="live_url" value="<?= $isEdit ? escProject($project->getLiveUrl()) : '' ?>" placeholder="https://..." class="form-control">
            </div>
        </fieldset>

        <!-- Dates -->
        <fieldset class="crud-fieldset">
            <legend>Timeline</legend>
            <div class="form-row">
                <div class="form-col">
                    <label for="start_date" class="form-label">Start Date</label>
                    <input type="date" id="start_date" name="start_date" value="<?= $isEdit ? escProject($project->getStartDate()) : '' ?>" class="form-control">
                </div>
                <div class="form-col">
                    <label for="end_date" class="form-label">End Date</label>
                    <input type="date" id="end_date" name="end_date" value="<?= $isEdit ? escProject($project->getEndDate()) : '' ?>" class="form-control">
                </div>
            </div>
        </fieldset>

        <!-- Media Uploads -->
        <fieldset class="crud-fieldset">
            <legend>Media Uploads</legend>
            <div class="form-group">
                <label for="main_cover" class="form-label">Main Cover Image <?= $isEdit ? '' : '*' ?></label>
                <span class="form-help">This will be the primary thumbnail for the project.</span>
                <input type="file" id="main_cover" name="main_cover" accept="image/*" <?= $isEdit ? '' : 'required' ?>>
            </div>

            <div class="form-group">
                <label for="gallery_images" class="form-label">Additional Screenshots / Gallery</label>
                <span class="form-help">Hold CTRL (or CMD) to select multiple files.</span>
                <input type="file" id="gallery_images" name="gallery_images[]" accept="image/*" multiple>
            </div>
        </fieldset>

        <div class="form-actions">
            <a href="index.php?action=dashboard&page=projects" class="btn btn-secondary">Cancel / Go Back</a>
            <button type="submit" class="btn btn-primary"><?= $btnText ?></button>
        </div>
    </form>
</div>
</body>
</html>