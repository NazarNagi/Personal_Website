<?php
// Determine the current page, default to 'projects'
$page = isset($_GET['page']) ? $_GET['page'] : 'projects';

$pageTitles = [
    'dashboard' => 'Dashboard Overview',
    'projects' => 'Projects Data Management',
    'certifications' => 'Certifications Management',
    'blogs' => 'Blogs & Posts',
    'courses' => 'Courses',
    'view_course' => 'Course Curriculum',
    'media' => 'Media Library'
];
$title = isset($pageTitles[$page]) ? $pageTitles[$page] : 'Admin Dashboard';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title) ?> - Admin</title>
    <style>
        body {
            display: flex;
            min-height: 100vh;
            margin: 0;
            font-family: sans-serif;
            background: #f4f7f6;
        }

        aside {
            width: 250px;
            background: #2c3e50;
            color: white;
            display: flex;
            flex-direction: column;
        }

        aside .logo {
            padding: 20px;
            font-size: 1.5em;
            font-weight: bold;
            border-bottom: 1px solid #1a252f;
            background: #1a252f;
        }

        aside a {
            color: #ecf0f1;
            text-decoration: none;
            padding: 15px 20px;
            border-bottom: 1px solid #34495e;
            transition: background 0.2s;
        }

        aside a:hover,
        aside a.active {
            background: #007BFF;
            color: white;
        }

        main {
            flex: 1;
            padding: 30px;
            overflow-y: auto;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #ddd;
            padding-bottom: 15px;
        }

        .header h1 {
            margin: 0;
            color: #333;
        }

        .top-nav a {
            padding: 8px 15px;
            background: #e2e6ea;
            color: #333;
            text-decoration: none;
            border-radius: 4px;
            margin-left: 10px;
        }

        .top-nav a.logout {
            background: #dc3545;
            color: white;
        }

        .btn {
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
            cursor: pointer;
            display: inline-block;
            border: none;
        }

        .btn-primary {
            background: #007BFF;
            color: white;
        }

        .btn-primary:hover {
            background: #0056b3;
        }

        .btn-sm {
            padding: 6px 12px;
            font-size: 0.85em;
        }

        .btn-edit {
            background: #ffc107;
            color: #333;
        }

        .btn-delete {
            background: #dc3545;
            color: white;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
            overflow: hidden;
        }

        th,
        td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        th {
            background: #f8f9fa;
            color: #555;
            font-weight: bold;
        }

        tr:hover {
            background: #f1f1f1;
        }

        .status {
            padding: 5px 10px;
            border-radius: 12px;
            font-size: 0.85em;
            font-weight: bold;
        }

        .status-active {
            background: #d4edda;
            color: #155724;
        }

        .status-draft {
            background: #fff3cd;
            color: #856404;
        }
    </style>
</head>

<body>

    <!-- Sidebar Layout -->
    <aside>
        <div class="logo">Admin Panel</div>
        <a href="?action=dashboard&page=dashboard" class="<?= $page === 'dashboard' ? 'active' : '' ?>">Dashboard Overview</a>
        <a href="?action=dashboard&page=projects" class="<?= $page === 'projects' ? 'active' : '' ?>">Projects</a>
        <a href="?action=dashboard&page=certifications" class="<?= $page === 'certifications' ? 'active' : '' ?>">Certifications</a>
        <a href="?action=dashboard&page=blogs" class="<?= $page === 'blogs' ? 'active' : '' ?>">Blogs & Posts</a>
        <a href="?action=dashboard&page=courses" class="<?= ($page === 'courses' || $page === 'view_course') ? 'active' : '' ?>">Courses</a>
        <a href="?action=dashboard&page=media" class="<?= $page === 'media' ? 'active' : '' ?>">Media Library</a>
    </aside>

    <!-- Main Content Area -->
    <main>
        <div class="header">
            <!-- Dynamic Title based on the active tab -->
            <h1><?= htmlspecialchars($title) ?></h1>
            <div class="top-nav">
                <a href="index.php" target="_blank">View Live Site</a>
                <form action="index.php?action=logout" method="POST" style="display:inline-block; margin: 0;">
                    <button type="submit" class="logout" style="border:none; cursor:pointer; font-size:16px;">Logout</button>
                </form>
            </div>
        </div>

        <?php if ($page === 'dashboard'): ?>
            <div style="background: white; padding: 20px; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
                <h2>Welcome to your Dashboard</h2>
                <p>Use the sidebar menu to navigate through your content and manage your database records.</p>
            </div>

        <?php elseif ($page === 'projects'): ?>
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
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
                    <tr>
                        <td colspan="5" style="text-align: center;">No projects found.</td>
                    </tr>
                </tbody>
            </table>

        <?php elseif ($page === 'certifications'): ?>
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                <p>Showing all database records for: <strong>Certifications</strong></p>
                <a href="index.php?action=create&entity=certification" class="btn btn-primary">+ Add New Certification</a>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Organization</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td colspan="5" style="text-align: center;">No certifications found.</td>
                    </tr>
                </tbody>
            </table>

        <?php elseif ($page === 'blogs'): ?>
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                <p>Showing all database records for: <strong>Blogs & Posts</strong></p>
                <div>
                    <a href="index.php?action=create&entity=blog" class="btn btn-sm" style="background:#e2e6ea; color:#333;">+ Create Blog Feed</a>
                    <a href="index.php?action=create&entity=blogpost" class="btn btn-primary">+ Write New Post</a>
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
                    <tr>
                        <td colspan="5" style="text-align: center;">No blogs & posts found.</td>
                    </tr>
                </tbody>
            </table>

        <?php elseif ($page === 'courses'): ?>
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                <p>Showing all database records for: <strong>Courses</strong></p>
                <div>
                    <a href="index.php?action=create&entity=course" class="btn btn-primary">+ Create Course</a>
                </div>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Course Title</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td colspan="4" style="text-align: center;">No courses found.</td>
                    </tr>
                </tbody>
            </table>

        <?php elseif ($page === 'view_course'): ?>
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                <p>Curriculum for Course ID: <strong><?= isset($_GET['id']) ? htmlspecialchars($_GET['id']) : '' ?></strong></p>
                <div>
                    <a href="?action=dashboard&page=courses" class="btn btn-sm" style="background:#e2e6ea; color:#333;">&larr; Back to Courses</a>
                    <a href="index.php?action=create&entity=lecture&course_id=<?= isset($_GET['id']) ? htmlspecialchars($_GET['id']) : '' ?>" class="btn btn-primary">+ Add New Lecture</a>
                </div>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Lecture Title</th>
                        <th>Order</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td colspan="5" style="text-align: center;">No lectures found for this course.</td>
                    </tr>
                </tbody>
            </table>

        <?php elseif ($page === 'media'): ?>
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                <p>Showing all database records for: <strong>Media</strong></p>
                <a href="#upload" class="btn btn-primary">+ Upload Media</a>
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
                    <tr>
                        <td colspan="6" style="text-align: center;">No media files found.</td>
                    </tr>
                </tbody>
            </table>

        <?php endif; ?>

    </main>

</body>

</html>