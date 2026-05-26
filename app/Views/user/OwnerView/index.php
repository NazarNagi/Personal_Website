<?php
// Data is now provided directly by the DashboardController.
// Variables available: $userId, $page, $title, $projects, $certifications
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title) ?> - Admin</title>
    <link rel="stylesheet" href="assets/admin.css">
</head>

<body>

    <!-- Sidebar Layout -->
    <aside>
        <div class="logo">Admin Panel</div>
        <a href="?action=dashboard&page=dashboard" class="<?= $page === 'dashboard' ? 'active' : '' ?>">Dashboard Overview</a>
        <a href="?action=dashboard&page=projects" class="<?= $page === 'projects' ? 'active' : '' ?>">Projects</a>
        <a href="?action=dashboard&page=certifications" class="<?= $page === 'certifications' ? 'active' : '' ?>">Certifications</a>
        <a href="?action=dashboard&page=blogs" class="<?= $page === 'blogs' ? 'active' : '' ?>">Blogs & Posts</a>
        <a href="?action=dashboard&page=courses" class="<?= $page === 'courses' ? 'active' : '' ?>">Courses & Lectures</a>
        <a href="?action=dashboard&page=media" class="<?= $page === 'media' ? 'active' : '' ?>">Media Library</a>
    </aside>

    <!-- Main Content Area -->
    <main>
        <div class="admin-header">
            <!-- Dynamic Title based on the active tab -->
            <h1><?= htmlspecialchars($title) ?></h1>
            <div class="top-nav">
                <a href="index.php" target="_blank">View Live Site</a>
                <form action="index.php?action=logout" method="POST" class="inline-form">
                    <button type="submit" class="btn-logout">Logout</button>
                </form>
            </div>
        </div>

        <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success">
                <?= htmlspecialchars($_GET['success']) ?>
            </div>
        <?php endif; ?>

        <?php if (isset($_GET['error'])): ?>
            <div class="alert alert-error">
                <?= htmlspecialchars($_GET['error']) ?>
            </div>
        <?php endif; ?>

        <?php if ($page === 'dashboard'): ?>
            <div class="panel">
                <h2>Welcome <?php echo $_SESSION['username']; ?></h2>
                <p>Use the sidebar menu to navigate through your content and manage your database records.</p>
            </div>

        <?php elseif ($page === 'projects'): ?>
            <div class="table-header">
                <p>Showing all database records for: <strong>Projects</strong></p>
                <a href="index.php?action=create&entity=project" class="btn btn-primary">+ Create New Project</a>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Project Name</th>
                        <th>Live URL</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($projects)): ?>
                        <tr>
                            <td colspan="5" class="text-center">No projects found.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($projects as $proj): ?>
                            <tr>
                                <td><?= htmlspecialchars($proj->getProjectId()) ?></td>
                                <td><?= htmlspecialchars($proj->getName()) ?></td>
                                <td><a href="<?= htmlspecialchars($proj->getLiveUrl()) ?>" target="_blank">Link</a></td>
                                <td>
                                    <span class="status <?= $proj->getProjectStatus() ? 'status-active' : 'status-draft' ?>">
                                        <?= $proj->getProjectStatus() ? 'Active' : 'Draft' ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="action-group">
                                        <a href="index.php?action=project_show&id=<?= $proj->getProjectId() ?>" class="btn btn-sm btn-view" target="_blank">Live View</a>
                                        <a href="index.php?action=edit&entity=project&id=<?= $proj->getProjectId() ?>" class="btn btn-sm btn-edit">Edit</a>
                                        <form action="index.php?action=delete_project&id=<?= $proj->getProjectId() ?>" method="POST" class="inline-form" onsubmit="return confirm('Are you sure you want to delete this project?');">
                                            <button type="submit" class="btn btn-sm btn-delete">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>

        <?php elseif ($page === 'certifications'): ?>
            <div class="table-header">
                <p>Showing all database records for: <strong>Certifications</strong></p>
                <a href="index.php?action=create&entity=certification" class="btn btn-primary">+ Add New Certification</a>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Organization</th>
                        <th>URL</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($certifications)): ?>
                        <tr>
                            <td colspan="6" class="text-center">No certifications found.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($certifications as $cert): ?>
                            <tr>
                                <td><?= htmlspecialchars($cert->getCertId()) ?></td>
                                <td><?= htmlspecialchars($cert->getName()) ?></td>
                                <td><?= htmlspecialchars($cert->getIssuingOrganization()) ?></td>
                                <td>
                                    <?php if ($cert->getCertUrl()): ?>
                                        <a href="<?= htmlspecialchars($cert->getCertUrl()) ?>" target="_blank">Link</a>
                                    <?php else: ?>
                                        -
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="status <?= $cert->getCertificationStatus() ? 'status-active' : 'status-draft' ?>">
                                        <?= $cert->getCertificationStatus() ? 'Active' : 'Draft' ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="action-group">
                                        <a href="index.php?action=certification_show&id=<?= $cert->getCertId() ?>" class="btn btn-sm btn-view" target="_blank">Live View</a>
                                        <a href="index.php?action=edit&entity=certification&id=<?= $cert->getCertId() ?>" class="btn btn-sm btn-edit">Edit</a>
                                        <form action="index.php?action=delete_certification&id=<?= $cert->getCertId() ?>" method="POST" class="inline-form" onsubmit="return confirm('Are you sure you want to delete this certification?');">
                                            <button type="submit" class="btn btn-sm btn-delete">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>

        <?php elseif ($page === 'blogs'): ?>
            <div class="table-header">
                <p>Showing all database records for: <strong>Blogs & Posts</strong></p>
                <div>
                    <a href="index.php?action=create&entity=blog" class="btn btn-sm btn-secondary">+ Create Blog Feed</a>
                    <?php if (empty($blogs)): ?>
                        <span class="btn btn-primary btn-disabled" title="You must create a Blog Feed first.">+ Write New Post</span>
                    <?php else: ?>
                        <a href="index.php?action=create&entity=blogpost" class="btn btn-primary">+ Write New Post</a>
                    <?php endif; ?>
                </div>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Title</th>
                        <th>Type</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($blogs)): ?>
                        <tr>
                            <td colspan="5" class="text-center">No blogs & posts found.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($blogs as $blog): ?>
                            <tr class="highlight-row">
                                <td><strong><?= htmlspecialchars($blog->getBlogId()) ?></strong></td>
                                <td><strong><?= htmlspecialchars($blog->getTitle()) ?></strong></td>
                                <td><strong>Blog Feed</strong></td>
                                <td>
                                    <span class="status <?= $blog->getBlogStatus() ? 'status-active' : 'status-draft' ?>">
                                        <?= $blog->getBlogStatus() ? 'Active' : 'Disabled' ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="action-group">
                                        <a href="index.php?action=blog_show&id=<?= $blog->getBlogId() ?>" class="btn btn-sm btn-view" target="_blank">Live View</a>
                                        <a href="index.php?action=edit&entity=blog&id=<?= $blog->getBlogId() ?>" class="btn btn-sm btn-edit">Edit</a>
                                        <form action="index.php?action=delete_blog&id=<?= $blog->getBlogId() ?>" method="POST" class="inline-form" onsubmit="return confirm('Are you sure you want to disable this blog?');">
                                            <button type="submit" class="btn btn-sm btn-delete">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            <?php if (!empty($posts[$blog->getBlogId()])): ?>
                                <?php foreach ($posts[$blog->getBlogId()] as $post): ?>
                                    <tr>
                                        <td class="indent">&#8627; <?= htmlspecialchars($post->getPostId()) ?></td>
                                        <td><?= htmlspecialchars($post->getTitle()) ?></td>
                                        <td>Post</td>
                                        <td>
                                            <span class="status <?= $post->getPublishState() === 'published' ? 'status-active' : 'status-draft' ?>">
                                                <?= ucfirst(htmlspecialchars($post->getPublishState())) ?>
                                            </span>
                                        </td>
                                        <td>
                                            <div class="action-group">
                                                <a href="index.php?action=post_show&id=<?= $post->getPostId() ?>" class="btn btn-sm btn-view" target="_blank">Live View</a>
                                                <a href="index.php?action=edit&entity=blogpost&id=<?= $post->getPostId() ?>" class="btn btn-sm btn-edit">Edit</a>
                                                <?php if ($post->getPublishState() === 'published'): ?>
                                                    <form action="index.php?action=unpublish_post&id=<?= $post->getPostId() ?>" method="POST" class="inline-form">
                                                        <button type="submit" class="btn btn-sm btn-secondary">Unpublish</button>
                                                    </form>
                                                <?php else: ?>
                                                    <form action="index.php?action=publish_post&id=<?= $post->getPostId() ?>" method="POST" class="inline-form">
                                                        <button type="submit" class="btn btn-sm btn-success">Publish</button>
                                                    </form>
                                                <?php endif; ?>
                                                <form action="index.php?action=delete_post&id=<?= $post->getPostId() ?>" method="POST" class="inline-form" onsubmit="return confirm('Are you sure you want to delete this post?');">
                                                    <button type="submit" class="btn btn-sm btn-delete">Delete</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>

        <?php elseif ($page === 'courses'): ?>
            <div class="table-header">
                <p>Showing all database records for: <strong>Courses & Lectures</strong></p>
                <div>
                    <a href="index.php?action=create&entity=course" class="btn btn-sm btn-secondary">+ Create Course</a>
                    <?php if (empty($courses)): ?>
                        <span class="btn btn-primary btn-disabled" title="You must create a Course first.">+ Add New Lecture</span>
                    <?php else: ?>
                        <a href="index.php?action=create&entity=lecture" class="btn btn-primary">+ Add New Lecture</a>
                    <?php endif; ?>
                </div>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Title</th>
                        <th>Type</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($courses)): ?>
                        <tr>
                            <td colspan="5" class="text-center">No courses & lectures found.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($courses as $course): ?>
                            <tr class="highlight-row">
                                <td><strong><?= htmlspecialchars($course->getCourseId()) ?></strong></td>
                                <td><strong><?= htmlspecialchars($course->getTitle()) ?></strong></td>
                                <td><strong>Course</strong></td>
                                <td>
                                    <span class="status <?= $course->getStatus() === 'published' ? 'status-active' : 'status-draft' ?>">
                                        <?= $course->getStatus() === 'published' ? 'Active' : 'Disabled' ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="action-group">
                                        <a href="index.php?action=course_show&id=<?= $course->getCourseId() ?>" class="btn btn-sm btn-view" target="_blank">Live View</a>
                                        <a href="index.php?action=edit&entity=course&id=<?= $course->getCourseId() ?>" class="btn btn-sm btn-edit">Edit</a>
                                        <form action="index.php?action=delete_course&id=<?= $course->getCourseId() ?>" method="POST" class="inline-form" onsubmit="return confirm('Are you sure you want to disable this course?');">
                                            <button type="submit" class="btn btn-sm btn-delete">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            <?php if (!empty($lectures[$course->getCourseId()])): ?>
                                <?php foreach ($lectures[$course->getCourseId()] as $lecture): ?>
                                    <tr>
                                        <td class="indent">&#8627; <?= htmlspecialchars($lecture->getLectureId()) ?></td>
                                        <td><?= htmlspecialchars($lecture->getTitle()) ?></td>
                                        <td>Lecture (Order: <?= htmlspecialchars($lecture->getOrderIndex()) ?>)</td>
                                        <td>
                                            <span class="status <?= $lecture->getLectureStatus() == 1 ? 'status-active' : 'status-draft' ?>">
                                                <?= $lecture->getLectureStatus() == 1 ? 'Active' : 'Hidden' ?>
                                            </span>
                                        </td>
                                        <td>
                                            <div class="action-group">
                                                <a href="index.php?action=lecture_show&id=<?= $lecture->getLectureId() ?>" class="btn btn-sm btn-view" target="_blank">Live View</a>
                                                <a href="index.php?action=edit&entity=lecture&id=<?= $lecture->getLectureId() ?>" class="btn btn-sm btn-edit">Edit</a>
                                                <form action="index.php?action=delete_lecture&id=<?= $lecture->getLectureId() ?>" method="POST" class="inline-form" onsubmit="return confirm('Are you sure you want to delete this lecture?');">
                                                    <button type="submit" class="btn btn-sm btn-delete">Delete</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>

        <?php elseif ($page === 'media'): ?>
            <div class="table-header">
                <p>Showing all database records for: <strong>Media</strong></p>
                <a href="index.php?action=create&entity=media" class="btn btn-primary">+ Upload Media</a>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>File Name</th>
                        <th>Type</th>
                        <th>Size</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($mediaList)): ?>
                        <tr>
                            <td colspan="6" class="text-center">No media files found.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($mediaList as $mediaItem): ?>
                            <tr>
                                <td><strong><?= htmlspecialchars($mediaItem->getMediaId()) ?></strong></td>
                                <td>
                                    <?php if ($mediaItem->getMediaType() === 'image'): ?>
                                        <img src="<?= htmlspecialchars($mediaItem->getFileUrl()) ?>" alt="<?= htmlspecialchars($mediaItem->getFileName()) ?>" class="media-thumbnail">
                                    <?php endif; ?>
                                    <a href="<?= htmlspecialchars($mediaItem->getFileUrl()) ?>" target="_blank" class="media-link">
                                        <?= htmlspecialchars($mediaItem->getFileName()) ?>
                                    </a>
                                </td>
                                <td><?= htmlspecialchars($mediaItem->getMediaType()) ?></td>
                                <td><?= htmlspecialchars(number_format($mediaItem->getFileSizeBytes() / 1024, 2)) ?> KB</td>
                                <td>
                                    <span class="status <?= $mediaItem->getMediaStatus() == 1 ? 'status-active' : 'status-draft' ?>">
                                        <?= $mediaItem->getMediaStatus() == 1 ? 'Active' : 'Hidden' ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="action-group">
                                        <form action="index.php?action=delete_media&id=<?= $mediaItem->getMediaId() ?>" method="POST" class="inline-form" onsubmit="return confirm('Are you sure you want to delete this media file?');">
                                            <button type="submit" class="btn btn-sm btn-delete">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>

        <?php endif; ?>

    </main>

</body>

</html>
