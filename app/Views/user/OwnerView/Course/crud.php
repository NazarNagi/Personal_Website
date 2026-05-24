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
$courses = $courses ?? [];
$courseForm = $courseForm ?? [];

$title = crud_get($courseForm, 'title');
$description = crud_get($courseForm, 'description');
$status = (string) crud_get($courseForm, 'status', 'draft');
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Course CRUD</title>
    <link rel="stylesheet" href="<?php echo e(assetUrl('assets/auth.css')); ?>">
</head>

<body>
    <main class="page">
        <section class="card crud-shell">
            <header class="crud-header">
                <p class="eyebrow">Owner View</p>
                <h1>Courses CRUD</h1>
                <p class="crud-subtitle">Manage courses for <?php echo e($ownerUsername); ?>.</p>
            </header>

            <section class="crud-grid">
                <article class="crud-panel">
                    <h2><?php echo e($mode === 'edit' ? 'Update Course' : 'Create Course'); ?></h2>
                    <form class="crud-form" action="<?php echo e($formAction); ?>" method="post">
                        <div class="form-group">
                            <label for="course-title">Course Title</label>
                            <input id="course-title" type="text" name="title" value="<?php echo e($title); ?>" required>
                        </div>

                        <div class="form-group">
                            <label for="course-description">Description</label>
                            <textarea id="course-description" name="description"><?php echo e($description); ?></textarea>
                        </div>

                        <div class="form-group">
                            <label for="course-status">Status</label>
                            <select id="course-status" name="status">
                                <option value="draft" <?php echo $status === 'draft' ? 'selected' : ''; ?>>Draft</option>
                                <option value="published" <?php echo $status === 'published' ? 'selected' : ''; ?>>Published</option>
                            </select>
                        </div>

                        <div class="crud-actions">
                            <button class="btn" type="submit"><?php echo e($mode === 'edit' ? 'Update Course' : 'Create Course'); ?></button>
                            <a class="btn btn-ghost" href="index.php?action=dashboard">Cancel</a>
                        </div>
                    </form>
                </article>

                <article class="crud-panel">
                    <h2>Your Courses</h2>
                    <div class="crud-table-wrap">
                        <table class="crud-table">
                            <thead>
                                <tr>
                                    <th>Title</th>
                                    <th>Status</th>
                                    <th>Created</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($courses)): ?>
                                    <?php foreach ($courses as $course): ?>
                                        <?php $isPublished = crud_get($course, 'status', 'draft') === 'published'; ?>
                                        <tr>
                                            <td>
                                                <strong><?php echo e(crud_get($course, 'title', 'Untitled')); ?></strong><br>
                                                <span><?php echo e(crud_get($course, 'description', '')); ?></span>
                                            </td>
                                            <td><span class="status-pill <?php echo $isPublished ? 'status-published' : 'status-draft'; ?>"><?php echo $isPublished ? 'Published' : 'Draft'; ?></span></td>
                                            <td><?php echo e(crud_get($course, 'created_at', '-')); ?></td>
                                            <td>
                                                <a class="btn btn-ghost btn-small" href="#">Edit</a>
                                                <a class="btn btn-danger btn-small" href="#">Delete</a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="4">No courses yet.</td>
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