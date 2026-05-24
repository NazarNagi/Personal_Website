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
$posts = $posts ?? [];
$postForm = $postForm ?? [];

$title = crud_get($postForm, 'title');
$slug = crud_get($postForm, 'slug');
$content = crud_get($postForm, 'content');
$publishState = (string) crud_get($postForm, 'publish_state', 'draft');
$publishedAt = crud_get($postForm, 'published_at');
$postStatus = (string) crud_get($postForm, 'post_status', '1');
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog Post CRUD</title>
    <link rel="stylesheet" href="<?php echo e(assetUrl('assets/auth.css')); ?>">
</head>

<body>
    <main class="page">
        <section class="card crud-shell">
            <header class="crud-header">
                <p class="eyebrow">Owner View</p>
                <h1>Blog Posts CRUD</h1>
                <p class="crud-subtitle">Manage blog posts for <?php echo e($ownerUsername); ?>.</p>
            </header>

            <section class="crud-grid">
                <article class="crud-panel">
                    <h2><?php echo e($mode === 'edit' ? 'Update Blog Post' : 'Create Blog Post'); ?></h2>
                    <form class="crud-form" action="<?php echo e($formAction); ?>" method="post">
                        <div class="form-group">
                            <label for="post-title">Title</label>
                            <input id="post-title" type="text" name="title" value="<?php echo e($title); ?>" required>
                        </div>

                        <div class="form-group">
                            <label for="post-slug">Slug</label>
                            <input id="post-slug" type="text" name="slug" value="<?php echo e($slug); ?>" required>
                        </div>

                        <div class="form-group">
                            <label for="post-content">Content</label>
                            <textarea id="post-content" name="content" required><?php echo e($content); ?></textarea>
                        </div>

                        <div class="form-group">
                            <label for="post-publish-state">Publish State</label>
                            <select id="post-publish-state" name="publish_state">
                                <option value="draft" <?php echo $publishState === 'draft' ? 'selected' : ''; ?>>Draft</option>
                                <option value="published" <?php echo $publishState === 'published' ? 'selected' : ''; ?>>Published</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="post-published-at">Published At</label>
                            <input id="post-published-at" type="datetime-local" name="published_at" value="<?php echo e($publishedAt); ?>">
                        </div>

                        <div class="form-group">
                            <label for="post-status">Status</label>
                            <select id="post-status" name="post_status">
                                <option value="1" <?php echo $postStatus === '1' ? 'selected' : ''; ?>>Active</option>
                                <option value="0" <?php echo $postStatus === '0' ? 'selected' : ''; ?>>Inactive</option>
                            </select>
                        </div>

                        <div class="crud-actions">
                            <button class="btn" type="submit"><?php echo e($mode === 'edit' ? 'Update Post' : 'Create Post'); ?></button>
                            <a class="btn btn-ghost" href="index.php?action=dashboard">Cancel</a>
                        </div>
                    </form>
                </article>

                <article class="crud-panel">
                    <h2>Your Posts</h2>
                    <div class="crud-table-wrap">
                        <table class="crud-table">
                            <thead>
                                <tr>
                                    <th>Title</th>
                                    <th>State</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($posts)): ?>
                                    <?php foreach ($posts as $post): ?>
                                        <?php $isPublished = crud_get($post, 'publish_state', 'draft') === 'published'; ?>
                                        <?php $isActive = (string) crud_get($post, 'post_status', '1') === '1'; ?>
                                        <tr>
                                            <td>
                                                <strong><?php echo e(crud_get($post, 'title', 'Untitled')); ?></strong><br>
                                                <span><?php echo e(crud_get($post, 'slug', '-')); ?></span>
                                            </td>
                                            <td><span class="status-pill <?php echo $isPublished ? 'status-published' : 'status-draft'; ?>"><?php echo $isPublished ? 'Published' : 'Draft'; ?></span></td>
                                            <td><span class="status-pill <?php echo $isActive ? 'status-active' : 'status-inactive'; ?>"><?php echo $isActive ? 'Active' : 'Inactive'; ?></span></td>
                                            <td>
                                                <a class="btn btn-ghost btn-small" href="#">Edit</a>
                                                <a class="btn btn-danger btn-small" href="#">Delete</a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="4">No blog posts yet.</td>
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