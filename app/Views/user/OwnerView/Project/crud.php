<?php
require_once __DIR__ . '/../../../../../bootstrap.php';

if (!function_exists('crud_get')) {
    function crud_get($source, $key, $default = '')
    {
        if (is_array($source) && array_key_exists($key, $source)) {
            return $source[$key];
        }

        if (is_object($source) && isset($source->$key)) {
            return $source->$key;
        }

        return $default;
    }
}

$mode = $mode ?? 'create';
$ownerUsername = $ownerUsername ?? ($_SESSION['username'] ?? 'owner');
$formAction = $formAction ?? '';
$projects = $projects ?? [];
$projectForm = $projectForm ?? [];

$name = crud_get($projectForm, 'name');
$description = crud_get($projectForm, 'description');
$repositoryUrl = crud_get($projectForm, 'repository_url');
$liveUrl = crud_get($projectForm, 'live_url');
$startDate = crud_get($projectForm, 'start_date');
$endDate = crud_get($projectForm, 'end_date');
$projectStatus = (string) crud_get($projectForm, 'project_status', '1');
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Project CRUD</title>
    <link rel="stylesheet" href="<?php echo e(assetUrl('assets/auth.css')); ?>">
</head>

<body>
    <main class="page">
        <section class="card crud-shell">
            <header class="crud-header">
                <p class="eyebrow">Owner View</p>
                <h1>Projects CRUD</h1>
                <p class="crud-subtitle">Manage projects for <?php echo e($ownerUsername); ?>. Use one form for create and update.</p>
            </header>

            <section class="crud-grid">
                <article class="crud-panel">
                    <h2><?php echo e($mode === 'edit' ? 'Update Project' : 'Create Project'); ?></h2>
                    <form class="crud-form" action="<?php echo e($formAction); ?>" method="post">
                        <div class="form-group">
                            <label for="project-name">Project Name</label>
                            <input id="project-name" type="text" name="name" value="<?php echo e($name); ?>" required>
                        </div>

                        <div class="form-group">
                            <label for="project-description">Description</label>
                            <textarea id="project-description" name="description"><?php echo e($description); ?></textarea>
                        </div>

                        <div class="form-group">
                            <label for="project-repo">Repository URL</label>
                            <input id="project-repo" type="url" name="repository_url" value="<?php echo e($repositoryUrl); ?>">
                        </div>

                        <div class="form-group">
                            <label for="project-live">Live URL</label>
                            <input id="project-live" type="url" name="live_url" value="<?php echo e($liveUrl); ?>">
                        </div>

                        <div class="form-group">
                            <label for="project-start">Start Date</label>
                            <input id="project-start" type="date" name="start_date" value="<?php echo e($startDate); ?>">
                        </div>

                        <div class="form-group">
                            <label for="project-end">End Date</label>
                            <input id="project-end" type="date" name="end_date" value="<?php echo e($endDate); ?>">
                        </div>

                        <div class="form-group">
                            <label for="project-status">Status</label>
                            <select id="project-status" name="project_status">
                                <option value="1" <?php echo $projectStatus === '1' ? 'selected' : ''; ?>>Active</option>
                                <option value="0" <?php echo $projectStatus === '0' ? 'selected' : ''; ?>>Inactive</option>
                            </select>
                        </div>

                        <div class="crud-actions">
                            <button class="btn" type="submit"><?php echo e($mode === 'edit' ? 'Update Project' : 'Create Project'); ?></button>
                            <a class="btn btn-ghost" href="index.php?action=dashboard">Cancel</a>
                        </div>
                    </form>
                </article>

                <article class="crud-panel">
                    <h2>Your Projects</h2>
                    <div class="crud-table-wrap">
                        <table class="crud-table">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Status</th>
                                    <th>Dates</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($projects)): ?>
                                    <?php foreach ($projects as $project): ?>
                                        <?php $isActive = (string) crud_get($project, 'project_status', '1') === '1'; ?>
                                        <tr>
                                            <td>
                                                <strong><?php echo e(crud_get($project, 'name', 'Untitled')); ?></strong><br>
                                                <?php if (crud_get($project, 'repository_url') !== ''): ?>
                                                    <a class="crud-link" target="_blank" rel="noopener noreferrer" href="<?php echo e(crud_get($project, 'repository_url')); ?>">Repo</a>
                                                <?php endif; ?>
                                            </td>
                                            <td><span class="status-pill <?php echo $isActive ? 'status-active' : 'status-inactive'; ?>"><?php echo $isActive ? 'Active' : 'Inactive'; ?></span></td>
                                            <td><?php echo e(crud_get($project, 'start_date', '-')); ?> to <?php echo e(crud_get($project, 'end_date', '-')); ?></td>
                                            <td>
                                                <a class="btn btn-ghost btn-small" href="#">Edit</a>
                                                <a class="btn btn-danger btn-small" href="#">Delete</a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="4">No projects yet.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </article>
            </section>
        </section>
    </main>
</body>

</html>