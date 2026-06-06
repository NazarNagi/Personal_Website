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
    <link rel="stylesheet" href="<?= htmlspecialchars('/PHP/Personal_Website/public/assets/admin.css') ?>">
</head>

<body>

    <!-- Sidebar Layout -->
    <div class="sidebar-overlay"></div>
    <aside>
        <div class="logo">Admin Panel</div>
        <a href="?action=dashboard&page=dashboard" class="<?= $page === 'dashboard' ? 'active' : '' ?>">Dashboard
            Overview</a>
        <a href="?action=dashboard&page=profile" class="<?= $page === 'profile' ? 'active' : '' ?>">Profile Settings</a>
        <a href="?action=dashboard&page=projects" class="<?= $page === 'projects' ? 'active' : '' ?>">Projects</a>
        <a href="?action=dashboard&page=certifications"
            class="<?= $page === 'certifications' ? 'active' : '' ?>">Certifications</a>
        <a href="?action=dashboard&page=blogs" class="<?= $page === 'blogs' ? 'active' : '' ?>">Blogs & Posts</a>
        <a href="?action=dashboard&page=courses" class="<?= $page === 'courses' ? 'active' : '' ?>">Courses &
            Lectures</a>
        <a href="?action=dashboard&page=media" class="<?= $page === 'media' ? 'active' : '' ?>">Media Library</a>
        <a href="?action=dashboard&page=messages" class="<?= $page === 'messages' ? 'active' : '' ?>">Contact Messages</a>
    </aside>

    <!-- Main Content Area -->
    <main>
        <div class="header">
            <button class="sidebar-toggle" aria-label="Toggle Sidebar">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" width="24" height="24">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                </svg>
            </button>
            <!-- Dynamic Title based on the active tab -->
            <h1><?= htmlspecialchars($title) ?></h1>
            <div class="top-nav">
                <a href="index.php?url=<?= urlencode($_SESSION['username'] ?? '') ?>" target="_blank">View Live Site</a>
                <form action="index.php?action=logout" method="POST" style="display:inline-block; margin: 0;">
                    <button type="submit" class="logout"
                        style="border:none; cursor:pointer; font-size:16px;">Logout</button>
                </form>
            </div>
        </div>

        <?php if (isset($_GET['success'])): ?>
            <div
                style="background: #d4edda; color: #155724; padding: 15px; border-radius: 8px; margin-bottom: 20px; border: 1px solid #c3e6cb;">
                <?= htmlspecialchars($_GET['success']) ?>
            </div>
        <?php endif; ?>

        <?php if (isset($_GET['error'])): ?>
            <div
                style="background: #f8d7da; color: #721c24; padding: 15px; border-radius: 8px; margin-bottom: 20px; border: 1px solid #f5c6cb;">
                <?= htmlspecialchars($_GET['error']) ?>
            </div>
        <?php endif; ?>

        <?php if ($page === 'dashboard'): ?>
            <?php require_once __DIR__ . '/dashboard_overview.php'; ?>

        <?php elseif ($page === 'profile'): ?>
            <?php
            // Load current profile photo once for use in both sidebar and form
            $dashProfilePhoto = null;
            if ($profile) {
                $pdo_dash   = getDatabaseConnection();
                $pivDash    = new PivotRepository($pdo_dash);
                $mediaDash  = new MediaRepository($pdo_dash);
                $dashPivots = $pivDash->listProfileMedia($profile->getId());
                foreach ($dashPivots as $dp) {
                    if ($dp->getMediaRole() === 'profile_photo') {
                        $dashProfilePhoto = $mediaDash->findById($dp->getMediaId());
                        break;
                    }
                }
            }
            ?>
            <div style="display: flex; gap: 20px; flex-wrap: wrap;">
                <!-- Profile Summary -->
                <div
                    style="flex: 1; min-width: 250px; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); text-align: center;">
                    <?php if ($dashProfilePhoto): ?>
                        <img src="/PHP/Personal_Website<?= htmlspecialchars($dashProfilePhoto->getFileUrl()) ?>"
                             alt="Profile Photo"
                             style="width: 100px; height: 100px; border-radius: 50%; object-fit: cover; margin: 0 auto 20px; display: block; border: 3px solid #007BFF; box-shadow: 0 4px 12px rgba(0,123,255,0.2);">
                    <?php else: ?>
                        <div
                            style="width: 100px; height: 100px; background: #007BFF; color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 2.5em; font-weight: bold; margin: 0 auto 20px;">
                            <?= strtoupper(substr($_SESSION['username'] ?? 'U', 0, 1)) ?>
                        </div>
                    <?php endif; ?>
                    <h2 style="margin: 0 0 10px 0;"><?= htmlspecialchars($_SESSION['username'] ?? 'Admin') ?></h2>
                    <p style="color: #6c757d; margin: 0 0 20px 0;">System Administrator</p>
                    <span class="status status-active" style="padding: 8px 15px;">Account Active</span>
                </div>

                <!-- Update Forms -->
                <div style="flex: 2; min-width: 250px; display: flex; flex-direction: column; gap: 20px;">
                    <!-- Portfolio Profile Info -->
                    <div style="background: white; padding: 20px; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); box-sizing: border-box; max-width: 100%; overflow: hidden;">
                        <h3 style="margin-top: 0; border-bottom: 1px solid #eee; padding-bottom: 15px; margin-bottom: 20px;">
                            Portfolio Profile Settings</h3>
                        <form action="index.php?action=store_profile" method="POST" enctype="multipart/form-data">
                            <div style="margin-bottom: 20px;">
                                <label style="display: block; margin-bottom: 8px; font-weight: bold; color: #333;">Professional Title</label>
                                <input type="text" name="title" value="<?= $profile ? htmlspecialchars($profile->getTitle() ?? '') : '' ?>"
                                    placeholder="e.g. Senior Web Developer"
                                    style="width: 100%; padding: 12px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box;" required>
                            </div>
                            <div style="margin-bottom: 20px;">
                                <?php
                                $editorName = 'about_info';
                                $editorLabel = 'About Me';
                                $initialContent = $profile ? $profile->getAboutInfo() : '';
                                require __DIR__ . '/../../partials/_wysiwyg_editor.php';
                                ?>
                            </div>
                            <div style="margin-bottom: 25px;">
                                <label style="display: block; margin-bottom: 8px; font-weight: bold; color: #333;">Public Contact Email</label>
                                <input type="email" name="contact_email" value="<?= $profile ? htmlspecialchars($profile->getContactEmail() ?? '') : '' ?>"
                                    placeholder="e.g. hello@example.com"
                                    style="width: 100%; padding: 12px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box;" required>
                            </div>
                            <div style="margin-bottom: 25px;">
                                <label style="display: block; margin-bottom: 8px; font-weight: bold; color: #333;">GitHub Username</label>
                                <input type="text" name="github_username" value="<?= $profile ? htmlspecialchars($profile->getGithubUsername() ?? '') : '' ?>"
                                    placeholder="e.g. torvalds"
                                    style="width: 100%; padding: 12px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box;">
                                <small style="color: #6c757d;">Your GitHub handle, used to link repositories on your landing page.</small>
                            </div>
                            <div style="margin-bottom: 25px;">
                                <label style="display: block; margin-bottom: 8px; font-weight: bold; color: #333;">Profile Photo</label>
                                <?php if ($dashProfilePhoto): ?>
                                    <div style="margin-bottom: 12px; display: flex; align-items: center; gap: 15px;">
                                        <img src="/PHP/Personal_Website<?= htmlspecialchars($dashProfilePhoto->getFileUrl()) ?>" alt="Current Profile Photo"
                                            style="width: 80px; height: 80px; border-radius: 50%; object-fit: cover; border: 3px solid #007BFF;">
                                        <span style="color: #6c757d; font-size: 0.9rem;">Current photo — upload a new one to replace it.</span>
                                    </div>
                                <?php endif; ?>
                                <input type="file" name="profile_photo" accept="image/*"
                                    style="width: 100%; padding: 10px; border: 1px dashed #ccc; border-radius: 4px; box-sizing: border-box;">
                                <small style="color: #6c757d;">Accepted: JPG, PNG, GIF, WebP. Max 10 MB.</small>
                            </div>
                            <div style="margin-bottom: 25px;">
                                <label style="display: block; margin-bottom: 8px; font-weight: bold; color: #333;">Navbar Logo</label>
                                <?php
                                $dashNavbarLogo = null;
                                if ($profile) {
                                    $dashPivots2 = $pivDash->listProfileMedia($profile->getId());
                                    foreach ($dashPivots2 as $dp2) {
                                        if ($dp2->getMediaRole() === 'navbar_logo') {
                                            $dashNavbarLogo = $mediaDash->findById($dp2->getMediaId());
                                            break;
                                        }
                                    }
                                }
                                ?>
                                <?php if ($dashNavbarLogo): ?>
                                    <div style="margin-bottom: 12px; display: flex; align-items: center; gap: 15px;">
                                        <img src="/PHP/Personal_Website<?= htmlspecialchars($dashNavbarLogo->getFileUrl()) ?>" alt="Current Navbar Logo"
                                            style="max-width: 150px; max-height: 80px; object-fit: contain; border: 1px solid #ccc; background: #f9f9f9; padding: 5px;">
                                        <span style="color: #6c757d; font-size: 0.9rem;">Current logo — upload a new one to replace it.</span>
                                    </div>
                                <?php endif; ?>
                                <input type="file" name="navbar_logo" accept="image/*"
                                    style="width: 100%; padding: 10px; border: 1px dashed #ccc; border-radius: 4px; box-sizing: border-box;">
                                <small style="color: #6c757d;">Accepted: JPG, PNG, GIF, WebP. Max 10 MB.</small>
                            </div>
                            <button type="submit" class="btn btn-primary">Save Profile Info</button>
                        </form>
                    </div>


                    <!-- Update Account Info -->
                    <div
                        style="background: white; padding: 20px; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); box-sizing: border-box; max-width: 100%;">
                        <h3
                            style="margin-top: 0; border-bottom: 1px solid #eee; padding-bottom: 15px; margin-bottom: 20px;">
                            Account Settings</h3>
                        <form action="index.php?action=update_email" method="POST">
                            <div style="margin-bottom: 20px;">
                                <label style="display: block; margin-bottom: 8px; font-weight: bold; color: #333;">Username
                                </label>
                                <input type="text" name="username" value="<?= htmlspecialchars($_SESSION['username']) ?>"
                                    style="width: 100%; padding: 12px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; background-color: #e9ecef; color: #6c757d; cursor: not-allowed;"
                                    readonly>
                            </div>
                            <div style="margin-bottom: 25px;">
                                <label style="display: block; margin-bottom: 8px; font-weight: bold; color: #333;">Email
                                    Address</label>
                                <input type="email" name="email" value="<?= htmlspecialchars($_SESSION['email'] ?? '') ?>"
                                    placeholder="Enter your email address"
                                    style="width: 100%; padding: 12px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box;"
                                    required>
                            </div>
                            <button type="submit" class="btn btn-primary">Save Changes</button>
                        </form>
                    </div>

                    <!-- Change Password -->
                    <div
                        style="background: white; padding: 20px; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); box-sizing: border-box; max-width: 100%;">
                        <h3
                            style="margin-top: 0; border-bottom: 1px solid #eee; padding-bottom: 15px; margin-bottom: 20px;">
                            Update Password</h3>
                        <form action="index.php?action=update_password" method="POST">
                            <div style="margin-bottom: 20px;">
                                <label style="display: block; margin-bottom: 8px; font-weight: bold; color: #333;">Current
                                    Password</label>
                                <input type="password" name="current_password"
                                    style="width: 100%; padding: 12px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box;"
                                    required>
                            </div>
                            <div style="margin-bottom: 20px;">
                                <label style="display: block; margin-bottom: 8px; font-weight: bold; color: #333;">New
                                    Password</label>
                                <input type="password" name="new_password"
                                    style="width: 100%; padding: 12px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box;"
                                    required>
                            </div>
                            <div style="margin-bottom: 25px;">
                                <label style="display: block; margin-bottom: 8px; font-weight: bold; color: #333;">Confirm
                                    New Password</label>
                                <input type="password" name="confirm_password"
                                    style="width: 100%; padding: 12px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box;"
                                    required>
                            </div>
                            <button type="submit" class="btn btn-primary">Update Password</button>
                        </form>
                    </div>
                </div>
            </div>

        <?php elseif ($page === 'projects'): ?>
            <div class="section-header">
                <p>Showing all database records for: <strong>Projects</strong></p>
                <a href="index.php?action=create&entity=project" class="btn btn-primary">+ Create New Project</a>
            </div>
            <div class="table-responsive">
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
                            <td colspan="5" style="text-align: center;">No projects found.</td>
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
                                    <!-- Add action buttons here if needed -->
                                    <div style="display: flex; gap: 5px;">
                                        <a href="index.php?action=project_show&id=<?= $proj->getProjectId() ?>"
                                            class="btn btn-sm btn-view" target="_blank">Live View</a>
                                        <a href="index.php?action=edit&entity=project&id=<?= $proj->getProjectId() ?>"
                                            class="btn btn-sm btn-edit">Edit</a>
                                        <form action="index.php?action=delete_project&id=<?= $proj->getProjectId() ?>" method="POST"
                                            style="margin: 0;"
                                            onsubmit="return confirm('Are you sure you want to delete this project?');">
                                            <button type="submit" class="btn btn-sm btn-delete"
                                                style="border: none; cursor: pointer;">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
            </div>

        <?php elseif ($page === 'certifications'): ?>
            <div class="section-header">
                <p>Showing all database records for: <strong>Certifications</strong></p>
                <a href="index.php?action=create&entity=certification" class="btn btn-primary">+ Add New Certification</a>
            </div>
            <div class="table-responsive">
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
                            <td colspan="6" style="text-align: center;">No certifications found.</td>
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
                                    <!-- Add action buttons here if needed -->
                                    <div style="display: flex; gap: 5px;">
                                        <a href="index.php?action=certification_show&id=<?= $cert->getCertId() ?>"
                                            class="btn btn-sm btn-view" target="_blank">Live View</a>
                                        <a href="index.php?action=edit&entity=certification&id=<?= $cert->getCertId() ?>"
                                            class="btn btn-sm btn-edit">Edit</a>
                                        <form action="index.php?action=delete_certification&id=<?= $cert->getCertId() ?>"
                                            method="POST" style="margin: 0;"
                                            onsubmit="return confirm('Are you sure you want to delete this certification?');">
                                            <button type="submit" class="btn btn-sm btn-delete"
                                                style="border: none; cursor: pointer;">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
            </div>

        <?php elseif ($page === 'blogs'): ?>
            <div class="section-header">
                <p>Showing all database records for: <strong>Blogs & Posts</strong></p>
                <div class="section-actions">
                    <a href="index.php?action=create&entity=blog" class="btn"
                        style="background:#e2e6ea; color:#333;">+ Create Blog Feed</a>
                    <?php if (empty($blogs)): ?>
                        <span class="btn btn-primary" style="opacity: 0.5; cursor: not-allowed;"
                            title="You must create a Blog Feed first.">+ Write New Post</span>
                    <?php else: ?>
                        <a href="index.php?action=create&entity=blogpost" class="btn btn-primary">+ Write New Post</a>
                    <?php endif; ?>
                </div>
            </div>
            <div class="table-responsive">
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
                            <td colspan="5" style="text-align: center;">No blogs & posts found.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($blogs as $blog): ?>
                            <tr style="background: #eef2f5;">
                                <td><strong><?= htmlspecialchars($blog->getBlogId()) ?></strong></td>
                                <td><strong><?= htmlspecialchars($blog->getTitle()) ?></strong></td>
                                <td><strong>Blog Feed</strong></td>
                                <td>
                                    <span class="status <?= $blog->getBlogStatus() ? 'status-active' : 'status-draft' ?>">
                                        <?= $blog->getBlogStatus() ? 'Active' : 'Disabled' ?>
                                    </span>
                                </td>
                                <td>
                                    <div style="display: flex; gap: 5px;">
                                        <a href="index.php?action=blog_show&id=<?= $blog->getBlogId() ?>"
                                            class="btn btn-sm btn-view" target="_blank">Live View</a>
                                        <a href="index.php?action=edit&entity=blog&id=<?= $blog->getBlogId() ?>"
                                            class="btn btn-sm btn-edit">Edit</a>
                                        <form action="index.php?action=delete_blog&id=<?= $blog->getBlogId() ?>" method="POST"
                                            style="margin: 0;"
                                            onsubmit="return confirm('Are you sure you want to disable this blog?');">
                                            <button type="submit" class="btn btn-sm btn-delete"
                                                style="border: none; cursor: pointer;">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            <?php if (!empty($posts[$blog->getBlogId()])): ?>
                                <?php foreach ($posts[$blog->getBlogId()] as $post): ?>
                                    <tr>
                                        <td style="padding-left: 30px;">&#8627; <?= htmlspecialchars($post->getPostId()) ?></td>
                                        <td><?= htmlspecialchars($post->getTitle()) ?></td>
                                        <td>Post</td>
                                        <td>
                                            <span
                                                class="status <?= $post->getPublishState() === 'published' ? 'status-active' : 'status-draft' ?>">
                                                <?= ucfirst(htmlspecialchars($post->getPublishState())) ?>
                                            </span>
                                        </td>
                                        <td>
                                            <div style="display: flex; gap: 5px;">
                                                <a href="index.php?action=post_show&id=<?= $post->getPostId() ?>"
                                                    class="btn btn-sm btn-view" target="_blank">Live View</a>
                                                <a href="index.php?action=edit&entity=blogpost&id=<?= $post->getPostId() ?>"
                                                    class="btn btn-sm btn-edit">Edit</a>
                                                <?php if ($post->getPublishState() === 'published'): ?>
                                                    <form action="index.php?action=unpublish_post&id=<?= $post->getPostId() ?>" method="POST"
                                                        style="margin: 0;">
                                                        <button type="submit" class="btn btn-sm"
                                                            style="background:#6c757d; color:white; border:none; cursor:pointer;">Unpublish</button>
                                                    </form>
                                                <?php else: ?>
                                                    <form action="index.php?action=publish_post&id=<?= $post->getPostId() ?>" method="POST"
                                                        style="margin: 0;">
                                                        <button type="submit" class="btn btn-sm"
                                                            style="background:#28a745; color:white; border:none; cursor:pointer;">Publish</button>
                                                    </form>
                                                <?php endif; ?>
                                                <form action="index.php?action=delete_post&id=<?= $post->getPostId() ?>" method="POST"
                                                    style="margin: 0;"
                                                    onsubmit="return confirm('Are you sure you want to delete this post?');">
                                                    <button type="submit" class="btn btn-sm btn-delete"
                                                        style="border: none; cursor: pointer;">Delete</button>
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
            </div>

        <?php elseif ($page === 'courses'): ?>
            <div class="section-header">
                <p>Showing all database records for: <strong>Courses & Lectures</strong></p>
                <div class="section-actions">
                    <a href="index.php?action=create&entity=course" class="btn"
                        style="background:#e2e6ea; color:#333;">+ Create Course</a>
                    <?php if (empty($courses)): ?>
                        <span class="btn btn-primary" style="opacity: 0.5; cursor: not-allowed;"
                            title="You must create a Course first.">+ Add New Lecture</span>
                    <?php else: ?>
                        <a href="index.php?action=create&entity=lecture" class="btn btn-primary">+ Add New Lecture</a>
                    <?php endif; ?>
                </div>
            </div>
            <div class="table-responsive">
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
                            <td colspan="5" style="text-align: center;">No courses & lectures found.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($courses as $course): ?>
                            <tr style="background: #eef2f5;">
                                <td><strong><?= htmlspecialchars($course->getCourseId()) ?></strong></td>
                                <td><strong><?= htmlspecialchars($course->getTitle()) ?></strong></td>
                                <td><strong>Course</strong></td>
                                <td>
                                    <span
                                        class="status <?= $course->getStatus() === 'published' ? 'status-active' : 'status-draft' ?>">
                                        <?= $course->getStatus() === 'published' ? 'Active' : 'Disabled' ?>
                                    </span>
                                </td>
                                <td>
                                    <div style="display: flex; gap: 5px;">
                                        <a href="index.php?action=course_show&id=<?= $course->getCourseId() ?>"
                                            class="btn btn-sm btn-view" target="_blank">Live View</a>
                                        <a href="index.php?action=edit&entity=course&id=<?= $course->getCourseId() ?>"
                                            class="btn btn-sm btn-edit">Edit</a>
                                        <form action="index.php?action=delete_course&id=<?= $course->getCourseId() ?>" method="POST"
                                            style="margin: 0;"
                                            onsubmit="return confirm('Are you sure you want to disable this course?');">
                                            <button type="submit" class="btn btn-sm btn-delete"
                                                style="border: none; cursor: pointer;">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            <?php if (!empty($lectures[$course->getCourseId()])): ?>
                                <?php foreach ($lectures[$course->getCourseId()] as $lecture): ?>
                                    <tr>
                                        <td style="padding-left: 30px;">&#8627; <?= htmlspecialchars($lecture->getLectureId()) ?></td>
                                        <td><?= htmlspecialchars($lecture->getTitle()) ?></td>
                                        <td>Lecture (Order: <?= htmlspecialchars($lecture->getOrderIndex()) ?>)</td>
                                        <td>
                                            <span
                                                class="status <?= $lecture->getLectureStatus() == 1 ? 'status-active' : 'status-draft' ?>">
                                                <?= $lecture->getLectureStatus() == 1 ? 'Active' : 'Hidden' ?>
                                            </span>
                                        </td>
                                        <td>
                                            <div style="display: flex; gap: 5px;">
                                                <a href="index.php?action=lecture_show&id=<?= $lecture->getLectureId() ?>"
                                                    class="btn btn-sm btn-view" target="_blank">Live View</a>
                                                <a href="index.php?action=edit&entity=lecture&id=<?= $lecture->getLectureId() ?>"
                                                    class="btn btn-sm btn-edit">Edit</a>
                                                <form action="index.php?action=delete_lecture&id=<?= $lecture->getLectureId() ?>"
                                                    method="POST" style="margin: 0;"
                                                    onsubmit="return confirm('Are you sure you want to delete this lecture?');">
                                                    <button type="submit" class="btn btn-sm btn-delete"
                                                        style="border: none; cursor: pointer;">Delete</button>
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
            </div>

        <?php elseif ($page === 'media'): ?>
            <div class="section-header">
                <p>Showing all database records for: <strong>Media</strong></p>
                <a href="index.php?action=create&entity=media" class="btn btn-primary">+ Upload Media</a>
            </div>
            <div class="table-responsive">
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
                            <td colspan="6" style="text-align: center;">No media files found.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($mediaList as $mediaItem): ?>
                            <tr>
                                <td><strong><?= htmlspecialchars($mediaItem->getMediaId()) ?></strong></td>
                                <td>
                                    <?php if ($mediaItem->getMediaType() === 'image'): ?>
                                        <img src="<?= htmlspecialchars($mediaItem->getFileUrl()) ?>"
                                            alt="<?= htmlspecialchars($mediaItem->getFileName()) ?>"
                                            style="width: 50px; height: 50px; object-fit: cover; border-radius: 4px; vertical-align: middle; margin-right: 10px;">
                                    <?php endif; ?>
                                    <a href="<?= htmlspecialchars($mediaItem->getFileUrl()) ?>" target="_blank"
                                        style="text-decoration: none; color: #007BFF;">
                                        <?= htmlspecialchars($mediaItem->getFileName()) ?>
                                    </a>
                                </td>
                                <td><?= htmlspecialchars($mediaItem->getMediaType()) ?></td>
                                <td><?= htmlspecialchars(number_format($mediaItem->getFileSizeBytes() / 1024, 2)) ?> KB</td>
                                <td>
                                    <span
                                        class="status <?= $mediaItem->getMediaStatus() == 1 ? 'status-active' : 'status-draft' ?>">
                                        <?= $mediaItem->getMediaStatus() == 1 ? 'Active' : 'Hidden' ?>
                                    </span>
                                </td>
                                <td>
                                    <div style="display: flex; gap: 5px;">
                                        <form action="index.php?action=delete_media&id=<?= $mediaItem->getMediaId() ?>"
                                            method="POST" style="margin: 0;"
                                            onsubmit="return confirm('Are you sure you want to delete this media file?');">
                                            <button type="submit" class="btn btn-sm btn-delete"
                                                style="border: none; cursor: pointer;">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
            </div>

        <?php elseif ($page === 'messages'): ?>
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                <p>Showing all database records for: <strong>Contact Messages</strong></p>
            </div>
            <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Sender</th>
                        <th>Subject</th>
                        <th>Message</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($messages)): ?>
                        <tr>
                            <td colspan="6" style="text-align: center;">No contact messages found.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($messages as $msg): ?>
                            <tr style="<?= !$msg->isRead() ? 'font-weight: bold; background: #f0f8ff;' : '' ?>">
                                <td style="white-space: nowrap;"><?= htmlspecialchars(date('M j, Y g:i A', strtotime($msg->getCreatedAt()))) ?></td>
                                <td>
                                    <?= htmlspecialchars($msg->getSenderName()) ?><br>
                                    <small style="color: #6c757d; font-weight: normal;"><?= htmlspecialchars($msg->getSenderEmail()) ?></small>
                                </td>
                                <td><?= htmlspecialchars($msg->getSubject() ?: 'No Subject') ?></td>
                                <td style="max-width: 300px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;" title="<?= htmlspecialchars($msg->getMessage()) ?>">
                                    <?= htmlspecialchars($msg->getMessage()) ?>
                                </td>
                                <td>
                                    <span class="status <?= $msg->isRead() ? 'status-active' : 'status-draft' ?>">
                                        <?= $msg->isRead() ? 'Read' : 'Unread' ?>
                                    </span>
                                </td>
                                <td>
                                    <div style="display: flex; gap: 5px;">
                                        <?php if (!$msg->isRead()): ?>
                                            <form action="index.php?action=mark_read_message&id=<?= $msg->getId() ?>" method="POST" style="margin: 0;">
                                                <button type="submit" class="btn btn-sm btn-view" style="border: none; cursor: pointer;">Mark Read</button>
                                            </form>
                                        <?php endif; ?>
                                        <form action="index.php?action=delete_message&id=<?= $msg->getId() ?>" method="POST" style="margin: 0;" onsubmit="return confirm('Are you sure you want to delete this message?');">
                                            <button type="submit" class="btn btn-sm btn-delete" style="border: none; cursor: pointer;">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
            </div>

        <?php endif; ?>

    </main>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const toggleBtn = document.querySelector('.sidebar-toggle');
            const sidebar = document.querySelector('aside');
            const overlay = document.querySelector('.sidebar-overlay');

            if (toggleBtn && sidebar && overlay) {
                toggleBtn.addEventListener('click', function() {
                    sidebar.classList.toggle('active');
                    overlay.classList.toggle('active');
                });

                overlay.addEventListener('click', function() {
                    sidebar.classList.remove('active');
                    overlay.classList.remove('active');
                });
            }
        });
    </script>
</body>

</html>