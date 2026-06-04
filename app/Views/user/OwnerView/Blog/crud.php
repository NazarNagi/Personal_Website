<?php
$isEdit = isset($blog) && $blog !== null;
$actionUrl = $isEdit ? "index.php?action=update_blog&id=" . $blog->getBlogId() : "index.php?action=store_blog";
$title = $isEdit ? "Edit Blog Feed" : "Create New Blog Feed";
$btnText = $isEdit ? "Update Blog Feed" : "Save Blog Feed";

function escBlog($val)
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
        <p style="color: #666; font-size: 0.9em; margin-bottom: 20px;">Use this to create a new blog category/feed. Later,
            you can assign individual Blog Posts to this feed.</p>
        <form action="<?= $actionUrl ?>" method="POST" enctype="multipart/form-data">

            <!-- Blog Basics -->
            <fieldset>
                <legend>Blog feed Details</legend>

                <div style="margin-bottom: 10px;">
                    <label for="title">Blog Title *</label>
                    <input type="text" id="title" name="title" value="<?= $isEdit ? escBlog($blog->getTitle()) : '' ?>"
                        required placeholder="e.g. Tech Updates, Personal Diary">
                </div>

                <div style="margin-bottom: 15px;">
                    <?php
                    $editorName = 'description';
                    $editorLabel = 'Description';
                    $initialContent = $isEdit ? $blog->getDescription() : '';
                    require __DIR__ . '/../../../partials/_wysiwyg_editor.php';
                    ?>
                </div>

                <div style="margin-bottom: 10px;">
                    <label for="blog_status">Visibility Status</label>
                    <select id="blog_status" name="blog_status">
                        <option value="1" <?= $isEdit && $blog->getBlogStatus() == 1 ? 'selected' : '' ?>>Active / Visible</option>
                        <option value="0" <?= $isEdit && $blog->getBlogStatus() == 0 ? 'selected' : '' ?>>Draft / Hidden</option>
                    </select>
                </div>
            </fieldset>

            <!-- Media Uploads via polymorphic entity_media -->
            <fieldset>
                <legend>Media Settings</legend>
                <div style="margin-bottom: 15px;">
                    <label for="blog_cover">Blog Cover / Banner Image</label>
                    <p style="font-size: 0.85em; color: #666; margin-top: 0; margin-bottom: 5px;">Optional banner image for
                        the blog. Handled dynamically via `entity_media` using role: 'blog_cover'.</p>
                    <input type="file" id="blog_cover" name="blog_cover" accept="image/*">
                </div>
            </fieldset>

            <div class="form-actions">
                <a href="index.php?action=dashboard&page=blogs" class="btn btn-secondary">Cancel / Go Back</a>
                <button type="submit" class="btn btn-primary" style="flex: 1;">
                    <?= $btnText ?>
                </button>
            </div>
        </form>
    </div>
</body>
</html>