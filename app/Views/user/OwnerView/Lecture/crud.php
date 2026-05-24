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
$lectures = $lectures ?? [];
$lectureForm = $lectureForm ?? [];
$courses = $courses ?? [];

$courseId = (string) crud_get($lectureForm, 'course_id');
$title = crud_get($lectureForm, 'title');
$content = crud_get($lectureForm, 'content');
$orderIndex = (string) crud_get($lectureForm, 'order_index', '0');
$lectureStatus = (string) crud_get($lectureForm, 'lecture_status', '1');
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lecture CRUD</title>
    <link rel="stylesheet" href="<?php echo e(assetUrl('assets/auth.css')); ?>">
</head>

<body>
    <main class="page">
        <section class="card crud-shell">
            <header class="crud-header">
                <p class="eyebrow">Owner View</p>
                <h1>Lectures CRUD</h1>
                <p class="crud-subtitle">Manage lectures for <?php echo e($ownerUsername); ?>.</p>
            </header>

            <section class="crud-grid">
                <article class="crud-panel">
                    <h2><?php echo e($mode === 'edit' ? 'Update Lecture' : 'Create Lecture'); ?></h2>
                    <form class="crud-form" action="<?php echo e($formAction); ?>" method="post">
                        <div class="form-group">
                            <label for="lecture-course">Course</label>
                            <select id="lecture-course" name="course_id" required>
                                <option value="">Select course</option>
                                <?php foreach ($courses as $course): ?>
                                    <?php $courseValue = (string) crud_get($course, 'course_id'); ?>
                                    <option value="<?php echo e($courseValue); ?>" <?php echo $courseValue === $courseId ? 'selected' : ''; ?>><?php echo e(crud_get($course, 'title', 'Untitled')); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="lecture-title">Lecture Title</label>
                            <input id="lecture-title" type="text" name="title" value="<?php echo e($title); ?>" required>
                        </div>

                        <div class="form-group">
                            <label for="lecture-content">Content</label>
                            <textarea id="lecture-content" name="content"><?php echo e($content); ?></textarea>
                        </div>

                        <div class="form-group">
                            <label for="lecture-order">Order Index</label>
                            <input id="lecture-order" type="number" min="0" name="order_index" value="<?php echo e($orderIndex); ?>" required>
                        </div>

                        <div class="form-group">
                            <label for="lecture-status">Status</label>
                            <select id="lecture-status" name="lecture_status">
                                <option value="1" <?php echo $lectureStatus === '1' ? 'selected' : ''; ?>>Active</option>
                                <option value="0" <?php echo $lectureStatus === '0' ? 'selected' : ''; ?>>Inactive</option>
                            </select>
                        </div>

                        <div class="crud-actions">
                            <button class="btn" type="submit"><?php echo e($mode === 'edit' ? 'Update Lecture' : 'Create Lecture'); ?></button>
                            <a class="btn btn-ghost" href="index.php?action=dashboard">Cancel</a>
                        </div>
                    </form>
                </article>

                <article class="crud-panel">
                    <h2>Your Lectures</h2>
                    <div class="crud-table-wrap">
                        <table class="crud-table">
                            <thead>
                                <tr>
                                    <th>Title</th>
                                    <th>Course</th>
                                    <th>Order</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($lectures)): ?>
                                    <?php foreach ($lectures as $lecture): ?>
                                        <tr>
                                            <td>
                                                <strong><?php echo e(crud_get($lecture, 'title', 'Untitled')); ?></strong><br>
                                                <?php $isActive = (string) crud_get($lecture, 'lecture_status', '1') === '1'; ?>
                                                <span class="status-pill <?php echo $isActive ? 'status-active' : 'status-inactive'; ?>"><?php echo $isActive ? 'Active' : 'Inactive'; ?></span>
                                            </td>
                                            <td><?php echo e(crud_get($lecture, 'course_title', crud_get($lecture, 'course_id', '-'))); ?></td>
                                            <td><?php echo e((string) crud_get($lecture, 'order_index', '-')); ?></td>
                                            <td>
                                                <a class="btn btn-ghost btn-small" href="#">Edit</a>
                                                <a class="btn btn-danger btn-small" href="#">Delete</a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="4">No lectures yet.</td>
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