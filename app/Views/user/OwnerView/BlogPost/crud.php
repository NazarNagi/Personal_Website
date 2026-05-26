<?php
$isEdit = isset($post) && $post !== null;
$actionUrl = $isEdit ? "index.php?action=update_post&id=" . $post->getPostId() : "index.php?action=store_post";
$title = $isEdit ? "Edit Blog Post" : "Create New Blog Post";
$btnText = $isEdit ? "Update Blog Post" : "Save Blog Post";

// Fetch the user's blogs to populate the dropdown
if (session_status() === PHP_SESSION_NONE) session_start();
$pdo = getDatabaseConnection(); // assumes this is available via bootstrap.php which includes this file indirectly
require_once __DIR__ . '/../../../../Models/ModelsRepository/BlogRepository.php';
$blogRepo = new BlogRepository($pdo);
$blogs = $blogRepo->findByUser($_SESSION['user_id'] ?? 0);

if (empty($blogs)) {
    header("Location: index.php?action=dashboard&page=blogs&error=" . urlencode("You must create a Blog Feed before you can write a Post."));
    exit;
}

function escPost($val) { return htmlspecialchars((string)$val, ENT_QUOTES, 'UTF-8'); }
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
        
        <!-- Post Basics -->
        <fieldset class="crud-fieldset">
            <legend>Post Details</legend>
            
            <div class="form-group">
                <label for="blog_id" class="form-label">Select Blog category / Parent Blog *</label>
                <select id="blog_id" name="blog_id" required class="form-control">
                    <option value="">-- Select a Blog --</option>
                    <?php foreach($blogs as $b): ?>
                        <option value="<?= $b->getBlogId() ?>" <?= ($isEdit && $post->getBlogId() == $b->getBlogId()) ? 'selected' : '' ?>>
                            <?= escPost($b->getTitle()) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="title" class="form-label">Post Title *</label>
                <input type="text" id="title" name="title" value="<?= $isEdit ? escPost($post->getTitle()) : '' ?>" required class="form-control">
            </div>

            <div class="form-group">
                <label for="slug" class="form-label">URL Slug (Optional)</label>
                <span class="form-help">Leave blank to auto-generate from title (e.g., my-first-post).</span>
                <input type="text" id="slug" name="slug" value="<?= $isEdit ? escPost($post->getSlug()) : '' ?>" class="form-control">
            </div>

            <div class="form-group">
                <label for="content" class="form-label">Content *</label>
                <textarea id="content" name="content" rows="12" required class="form-control" style="font-family: monospace;"><?= $isEdit ? escPost($post->getContent()) : '' ?></textarea>
            </div>
        </fieldset>

        <!-- Status & Visibility -->
        <fieldset class="crud-fieldset">
            <legend>Publishing Settings</legend>
            <div class="form-row">
                <div class="form-col">
                    <label for="publish_state" class="form-label">Publish State</label>
                    <select id="publish_state" name="publish_state" class="form-control">
                        <option value="draft" <?= $isEdit && $post->getPublishState() === 'draft' ? 'selected' : '' ?>>Draft</option>
                        <option value="published" <?= $isEdit && $post->getPublishState() === 'published' ? 'selected' : '' ?>>Published</option>
                    </select>
                </div>
                <div class="form-col">
                    <label for="post_status" class="form-label">Visibility Status</label>
                    <select id="post_status" name="post_status" class="form-control">
                        <option value="1" <?= $isEdit && $post->getPostStatus() == 1 ? 'selected' : '' ?>>Active / Visible</option>
                        <option value="0" <?= $isEdit && $post->getPostStatus() == 0 ? 'selected' : '' ?>>Hidden / Archive</option>
                    </select>
                </div>
                <div class="form-col">
                    <label for="published_at" class="form-label">Publish Date & Time</label>
                    <?php
                    $pubAt = '';
                    if ($isEdit && $post->getPublishedAt()) {
                        $pubAt = date('Y-m-d\TH:i', strtotime($post->getPublishedAt()));
                    }
                    ?>
                    <input type="datetime-local" id="published_at" name="published_at" value="<?= $pubAt ?>" class="form-control">
                </div>
            </div>
        </fieldset>

        <!-- Media Uploads (Approach 1) -->
        <fieldset class="crud-fieldset">
            <legend>Media Uploads</legend>
            <div class="form-group">
                <label for="featured_media" class="form-label">Featured Image</label>
                <span class="form-help">This will be used as the main header image and thumbnail (stored as `featured_media_id`).</span>
                <input type="file" id="featured_media" name="featured_media" accept="image/*">
            </div>

            <div class="form-group">
                <label for="inline_images" class="form-label">Additional / Inline Images</label>
                <span class="form-help">Upload extra images for the article body (stored via polymorphic `entity_media`).</span>
                <input type="file" id="inline_images" name="inline_images[]" accept="image/*" multiple>
            </div>
        </fieldset>

        <div class="form-actions">
            <a href="index.php?action=dashboard&page=blogs" class="btn btn-secondary">Cancel / Go Back</a>
            <button type="submit" class="btn btn-primary"><?= $btnText ?></button>
        </div>
    </form>
</div>
</body>
</html>
