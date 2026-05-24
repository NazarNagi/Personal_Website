<?php
// Determine the current page, default to 'projects'
$page = isset($_GET['page']) ? $_GET['page'] : 'projects';

$pageTitles = [
    'dashboard' => 'Dashboard Overview',
    'projects' => 'Projects Data Management',
    'certifications' => 'Certifications Management',
    'blogs' => 'Blogs & Posts',
    'courses' => 'Courses',
    'view_course' => 'Course Curriculum'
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
        <a href="?page=dashboard" class="<?= $page === 'dashboard' ? 'active' : '' ?>">Dashboard Overview</a>
        <a href="?page=projects" class="<?= $page === 'projects' ? 'active' : '' ?>">Projects</a>
        <a href="?page=certifications" class="<?= $page === 'certifications' ? 'active' : '' ?>">Certifications</a>
        <a href="?page=blogs" class="<?= $page === 'blogs' ? 'active' : '' ?>">Blogs & Posts</a>
        <a href="?page=courses" class="<?= ($page === 'courses' || $page === 'view_course') ? 'active' : '' ?>">Courses</a>
        <a href="Media/crud.php">Media Library</a>
    </aside>

    <!-- Main Content Area -->
    <main>
        <div class="header">
            <!-- Dynamic Title based on the active tab -->
            <h1><?= htmlspecialchars($title) ?></h1>
            <div class="top-nav">
                <a href="/" target="_blank">View Live Site</a>
                <a href="/logout" class="logout">Logout</a>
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
                <a href="Project/crud.php" class="btn btn-primary">+ Create New Project</a>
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
                        <td>45</td>
                        <td><strong>Weather App</strong></td>
                        <td><a href="#" target="_blank">weather.mywebsite.com</a></td>
                        <td><span class="status status-active">Active</span></td>
                        <td>
                            <a href="Project/crud.php?id=45" class="btn btn-sm btn-edit">Edit</a>
                            <form action="delete_handler.php" method="POST" style="display:inline-block; margin: 0;">
                                <input type="hidden" name="entity_type" value="project"><input type="hidden" name="id" value="45">
                                <button type="submit" class="btn btn-sm btn-delete" onclick="return confirm('Delete this project?');">Delete</button>
                            </form>
                        </td>
                    </tr>
                </tbody>
            </table>

        <?php elseif ($page === 'certifications'): ?>
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                <p>Showing all database records for: <strong>Certifications</strong></p>
                <a href="Certification/crud.php" class="btn btn-primary">+ Add New Certification</a>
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
                        <td>12</td>
                        <td><strong>AWS Solutions Architect</strong></td>
                        <td>Amazon Web Services</td>
                        <td><span class="status status-active">Active</span></td>
                        <td>
                            <a href="Certification/crud.php?id=12" class="btn btn-sm btn-edit">Edit</a>
                            <form action="delete_handler.php" method="POST" style="display:inline-block; margin: 0;">
                                <input type="hidden" name="entity_type" value="certification"><input type="hidden" name="id" value="12">
                                <button type="submit" class="btn btn-sm btn-delete" onclick="return confirm('Delete this cert?');">Delete</button>
                            </form>
                        </td>
                    </tr>
                </tbody>
            </table>

        <?php elseif ($page === 'blogs'): ?>
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                <p>Showing all database records for: <strong>Blogs & Posts</strong></p>
                <div>
                    <a href="Blog/crud.php" class="btn btn-sm" style="background:#e2e6ea; color:#333;">+ Create Blog Feed</a>
                    <a href="BlogPost/crud.php" class="btn btn-primary">+ Write New Post</a>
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
                        <td>88</td>
                        <td><strong>Tech Updates</strong></td>
                        <td>Blog Feed (Parent)</td>
                        <td><span class="status status-active">Active</span></td>
                        <td>
                            <a href="Blog/crud.php?id=88" class="btn btn-sm btn-edit">Edit</a>
                        </td>
                    </tr>
                    <tr>
                        <td>101</td>
                        <td><strong>My PHP Journey</strong></td>
                        <td>Post</td>
                        <td><span class="status status-draft">Draft</span></td>
                        <td>
                            <a href="BlogPost/crud.php?id=101" class="btn btn-sm btn-edit">Edit</a>
                        </td>
                    </tr>
                </tbody>
            </table>

        <?php elseif ($page === 'courses'): ?>
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                <p>Showing all database records for: <strong>Courses</strong></p>
                <div>
                    <a href="Course/crud.php" class="btn btn-primary">+ Create Course</a>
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
                        <td>3</td>
                        <td><strong>Advanced PHP OOP</strong></td>
                        <td><span class="status status-active">Published</span></td>
                        <td>
                            <a href="?page=view_course&id=3" class="btn btn-sm btn-primary" style="background: #17a2b8; color: white;">Manage Lectures</a>
                            <a href="Course/crud.php?id=3" class="btn btn-sm btn-edit">Edit</a>
                            <form action="delete_handler.php" method="POST" style="display:inline-block; margin: 0;">
                                <input type="hidden" name="entity_type" value="course"><input type="hidden" name="id" value="3">
                                <button type="submit" class="btn btn-sm btn-delete" onclick="return confirm('Delete this course?');">Delete</button>
                            </form>
                        </td>
                    </tr>
                </tbody>
            </table>

        <?php elseif ($page === 'view_course'): ?>
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                <p>Curriculum for Course ID: <strong><?= isset($_GET['id']) ? htmlspecialchars($_GET['id']) : '3' ?> (Advanced PHP OOP)</strong></p>
                <div>
                    <a href="?page=courses" class="btn btn-sm" style="background:#e2e6ea; color:#333;">&larr; Back to Courses</a>
                    <a href="Lecture/crud.php?course_id=<?= isset($_GET['id']) ? htmlspecialchars($_GET['id']) : '3' ?>" class="btn btn-primary">+ Add New Lecture</a>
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
                        <td>14</td>
                        <td><strong>Chapter 1: Traits</strong></td>
                        <td>1</td>
                        <td><span class="status status-active">Active</span></td>
                        <td>
                            <a href="Lecture/crud.php?id=14&course_id=<?= isset($_GET['id']) ? htmlspecialchars($_GET['id']) : '3' ?>" class="btn btn-sm btn-edit">Edit</a>
                            <form action="delete_handler.php" method="POST" style="display:inline-block; margin: 0;">
                                <input type="hidden" name="entity_type" value="lecture"><input type="hidden" name="id" value="14">
                                <button type="submit" class="btn btn-sm btn-delete" onclick="return confirm('Delete this lecture?');">Delete</button>
                            </form>
                        </td>
                    </tr>
                </tbody>
            </table>

        <?php endif; ?>

    </main>

</body>

</html>