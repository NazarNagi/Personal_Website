<?php
$isEdit = isset($blog) && $blog !== null;
$actionUrl = $isEdit ? "index.php?action=update_blog&id=" . $blog->getBlogId() : "index.php?action=store_blog";
$title = $isEdit ? "Edit Blog Feed" : "Create New Blog Feed";
$btnText = $isEdit ? "Update Blog Feed" : "Save Blog Feed";

function escBlog($val) { return htmlspecialchars((string)$val, ENT_QUOTES, 'UTF-8'); }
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
    <p class="form-help">Use this to create a new blog category/feed. Later, you can assign individual Blog Posts to this feed.</p>
    
    <form action="<?= $actionUrl ?>" method="POST" enctype="multipart/form-data" class="crud-form">

        <!-- Blog Basics -->
        <fieldset class="crud-fieldset">
            <legend>Blog feed Details</legend>

            <div class="form-group">
                <label for="title" class="form-label">Blog Title *</label>
                <input type="text" id="title" name="title" value="<?= $isEdit ? escBlog($blog->getTitle()) : '' ?>" required class="form-control" placeholder="e.g. Tech Updates, Personal Diary">
            </div>

            <div class="form-group">
                <label for="description" class="form-label">Description</label>
                <textarea id="description" name="description" class="form-control" placeholder="What is this blog feed about?"><?= $isEdit ? escBlog($blog->getDescription()) : '' ?></textarea>
            </div>

            <div class="form-group">
                <label for="blog_status" class="form-label">Visibility Status</label>
                <select id="blog_status" name="blog_status" class="form-control">
                    <option value="1" <?= $isEdit && $blog->getBlogStatus() == 1 ? 'selected' : '' ?>>Active / Visible</option>
                    <option value="0" <?= $isEdit && $blog->getBlogStatus() == 0 ? 'selected' : '' ?>>Draft / Hidden</option>
                </select>
            </div>
        </fieldset>

        <!-- Media Uploads via polymorphic entity_media -->
        <fieldset class="crud-fieldset">
            <legend>Media Settings</legend>
            <div class="form-group">
                <label for="blog_cover" class="form-label">Blog Cover / Banner Image</label>
                <span class="form-help">Optional banner image for the blog. Handled dynamically via `entity_media` using role: 'blog_cover'.</span>
                <input type="file" id="blog_cover" name="blog_cover" accept="image/*">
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