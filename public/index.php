<?php
// MAIN Access INDEX
require_once __DIR__ . '/../bootstrap.php';

// 5. Request/Response Instrumentation (API Readiness)
// Track every HTTP request in public/index.php:
$requestId = uniqid('req_', true); // Trace ID
$startTime = microtime(true);

// ... execute controller ...

$duration = microtime(true) - $startTime;
Logger::info('Request completed', [
    'request_id' => $requestId,
    'method' => $_SERVER['REQUEST_METHOD'],
    'path' => $_SERVER['REQUEST_URI'],
    'duration_ms' => $duration * 1000,
    'status_code' => http_response_code(),
    'user' => $_SESSION['username'] ?? 'guest',
]);






$contAuth = createAuthController();


$action = $_GET['action'] ?? null;

// Check method request type : POST
// Check action type
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($action === 'login') {
        $contAuth->login();
        exit;
    }
    if ($action === 'signup') {
        $contAuth->signup();
        exit;
    }
    if ($action === 'logout') {
        $contAuth->logout();
        exit;
    }
    if ($action === 'store_project') {
        $contProject = createUserProjectController();
        $contProject->store($_POST);
        exit;
    }
    if ($action === 'update_project') {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $id = $_GET['id'] ?? null;
        if ($id) {
            $contProject = createUserProjectController();
            $contProject->update($id, $_POST);
        }
        exit;
    }
    if ($action === 'delete_project') {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $id = $_GET['id'] ?? null;
        if ($id) {
            $contProject = createUserProjectController();
            $contProject->destroy($id);
        }
        exit;
    }
    
    if ($action === 'store_certification') {
        $contCert = createUserCertificationController();
        $contCert->store($_POST);
        exit;
    }
    if ($action === 'update_certification') {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $id = $_GET['id'] ?? null;
        if ($id) {
            $contCert = createUserCertificationController();
            $contCert->update($id, $_POST);
        }
        exit;
    }
    if ($action === 'delete_certification') {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $id = $_GET['id'] ?? null;
        if ($id) {
            $contCert = createUserCertificationController();
            $contCert->destroy($id);
        }
        exit;
    }

    // Blog Routing
    if ($action === 'store_blog') {
        $contBlog = createUserBlogController();
        $contBlog->store($_POST);
        exit;
    }
    if ($action === 'update_blog') {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $id = $_GET['id'] ?? null;
        if ($id) {
            $contBlog = createUserBlogController();
            $contBlog->update($id, $_POST);
        }
        exit;
    }
    if ($action === 'delete_blog') {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $id = $_GET['id'] ?? null;
        if ($id) {
            $contBlog = createUserBlogController();
            $contBlog->destroy($id);
        }
        exit;
    }

    // Post Routing
    if ($action === 'store_post') {
        $contPost = createUserPostController();
        $contPost->store($_POST);
        exit;
    }
    if ($action === 'update_post') {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $id = $_GET['id'] ?? null;
        if ($id) {
            $contPost = createUserPostController();
            $contPost->update($id, $_POST);
        }
        exit;
    }
    if ($action === 'delete_post') {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $id = $_GET['id'] ?? null;
        if ($id) {
            $contPost = createUserPostController();
            $contPost->destroy($id);
        }
        exit;
    }
    if ($action === 'publish_post') {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $id = $_GET['id'] ?? null;
        if ($id) {
            $contPost = createUserPostController();
            $contPost->publish($id);
        }
        exit;
    }
    if ($action === 'unpublish_post') {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $id = $_GET['id'] ?? null;
        if ($id) {
            $contPost = createUserPostController();
            $contPost->unpublish($id);
        }
        exit;
    }

    // Course Routing
    if ($action === 'store_course') {
        $contCourse = createUserCourseController();
        $contCourse->store($_POST);
        exit;
    }
    if ($action === 'update_course') {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $id = $_GET['id'] ?? null;
        if ($id) {
            $contCourse = createUserCourseController();
            $contCourse->update($id, $_POST);
        }
        exit;
    }
    if ($action === 'delete_course') {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $id = $_GET['id'] ?? null;
        if ($id) {
            $contCourse = createUserCourseController();
            $contCourse->destroy($id);
        }
        exit;
    }

    // Lecture Routing
    if ($action === 'store_lecture') {
        $contLecture = createUserLectureController();
        $contLecture->store($_POST);
        exit;
    }
    if ($action === 'update_lecture') {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $id = $_GET['id'] ?? null;
        if ($id) {
            $contLecture = createUserLectureController();
            $contLecture->update($id, $_POST);
        }
        exit;
    }
    if ($action === 'delete_lecture') {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $id = $_GET['id'] ?? null;
        if ($id) {
            $contLecture = createUserLectureController();
            $contLecture->destroy($id);
        }
        exit;
    }

    // Media Routing
    if ($action === 'store_media') {
        $contMedia = createUserMediaController();
        $contMedia->store($_FILES);
        exit;
    }
    if ($action === 'delete_media') {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $id = $_GET['id'] ?? null;
        if ($id) {
            $contMedia = createUserMediaController();
            $contMedia->destroy($id);
        }
        exit;
    }
}

// Check method request type : GET
// Check action type
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    if ($action === 'login') {
        $contAuth->showLogin();
        exit;
    }

    if ($action === 'signup') {
        $contAuth->showSignup();
        exit;
    }

    if ($action === 'dashboard') {
        $contDashboard = createDashboardController();
        $contDashboard->index();
        exit;
    }

    // Guest routes
    if ($action === 'projects') {
        $contUserSite = createUserSiteController();
        $contUserSite->projectsIndex();
        exit;
    }
    if ($action === 'project_show') {
        $id = $_GET['id'] ?? null;
        if ($id) {
            $contUserSite = createUserSiteController();
            $contUserSite->projectShow($id);
        }
        exit;
    }
    if ($action === 'certifications') {
        $contUserSite = createUserSiteController();
        $contUserSite->certificationsIndex();
        exit;
    }
    if ($action === 'certification_show') {
        $id = $_GET['id'] ?? null;
        if ($id) {
            $contUserSite = createUserSiteController();
            $contUserSite->certificationShow($id);
        }
        exit;
    }
    if ($action === 'blogs') {
        $contUserSite = createUserSiteController();
        $contUserSite->blogsIndex();
        exit;
    }
    if ($action === 'blog_show') {
        $id = $_GET['id'] ?? null;
        if ($id) {
            $contUserSite = createUserSiteController();
            $contUserSite->blogShow($id);
        }
        exit;
    }
    if ($action === 'post_show') {
        $id = $_GET['id'] ?? null;
        if ($id) {
            $contUserSite = createUserSiteController();
            $contUserSite->postShow($id);
        }
        exit;
    }
    if ($action === 'courses') {
        $contUserSite = createUserSiteController();
        $contUserSite->coursesIndex();
        exit;
    }
    if ($action === 'course_show') {
        $id = $_GET['id'] ?? null;
        if ($id) {
            $contUserSite = createUserSiteController();
            $contUserSite->courseShow($id);
        }
        exit;
    }
    if ($action === 'lecture_show') {
        $id = $_GET['id'] ?? null;
        if ($id) {
            $contUserSite = createUserSiteController();
            $contUserSite->lectureShow($id);
        }
        exit;
    }
    if ($action === 'lectures') {
        $contUserSite = createUserSiteController();
        $contUserSite->lecturesIndex();
        exit;
    }

    // Handles Create routes securely
    if ($action === 'create') {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        // Session Check
        if (empty($_SESSION['username'])) {
            header('Location: index.php?action=login&error=' . urlencode('Please login first.'));
            exit;
        }

        $entity = $_GET['entity'] ?? '';
        $allowedEntities = [
            'project'       => '../app/Views/user/OwnerView/Project/crud.php',
            'certification' => '../app/Views/user/OwnerView/Certification/crud.php',
            'blog'          => '../app/Views/user/OwnerView/Blog/crud.php',
            'blogpost'      => '../app/Views/user/OwnerView/BlogPost/crud.php',
            'course'        => '../app/Views/user/OwnerView/Course/crud.php',
            'lecture'       => '../app/Views/user/OwnerView/Lecture/crud.php',
            'media'         => '../app/Views/user/OwnerView/Media/crud.php'
        ];

        if (array_key_exists($entity, $allowedEntities)) {
            require_once __DIR__ . '/' . $allowedEntities[$entity];
            exit;
        } else {
            echo "Invalid entity specified.";
            exit;
        }
    }

    if ($action === 'edit') {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (empty($_SESSION['username'])) {
            header('Location: index.php?action=login&error=' . urlencode('Please login first.'));
            exit;
        }
        $entity = $_GET['entity'] ?? '';
        $id = $_GET['id'] ?? null;
        if (!$id) {
            echo "Invalid ID specified.";
            exit;
        }

        if ($entity === 'project') {
            $contProject = createUserProjectController();
            $contProject->edit($id);
            exit;
        } elseif ($entity === 'certification') {
            $contCert = createUserCertificationController();
            $contCert->edit($id);
            exit;
        } elseif ($entity === 'blog') {
            $contBlog = createUserBlogController();
            $contBlog->edit($id);
            exit;
        } elseif ($entity === 'blogpost') {
            $contPost = createUserPostController();
            $contPost->edit($id);
            exit;
        } elseif ($entity === 'course') {
            $contCourse = createUserCourseController();
            $contCourse->edit($id);
            exit;
        } elseif ($entity === 'lecture') {
            $contLecture = createUserLectureController();
            $contLecture->edit($id);
            exit;
        } else {
            // Placeholder for other entities
            echo "Edit for entity '$entity' not implemented yet.";
            exit;
        }
    }
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$username = isLoggedIn();
?>



<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        :root {
            --bg: #f7fafc;
            --panel: #ffffff;
            --border: #e2e8f0;
            --text: #1a202c;
            --muted: #4a5568;
            --primary: #2563eb;
            --primary-hover: #1d4ed8;
            --secondary: #0f766e;
            --secondary-hover: #0d5f59;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            display: grid;
            place-items: center;
            padding: 24px;
            font-family: Segoe UI, Arial, sans-serif;
            color: var(--text);
            background:
                radial-gradient(circle at 20% 20%, #dbeafe 0, transparent 45%),
                radial-gradient(circle at 80% 0%, #ccfbf1 0, transparent 45%),
                var(--bg);
        }

        .card {
            width: 100%;
            max-width: 640px;
            background: var(--panel);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 32px;
            box-shadow: 0 14px 30px rgba(2, 6, 23, 0.08);
            text-align: center;
        }

        h1 {
            margin: 0 0 12px;
            font-size: 32px;
        }

        p {
            margin: 0 0 28px;
            color: var(--muted);
            line-height: 1.6;
        }

        .actions {
            display: flex;
            justify-content: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        .btn {
            text-decoration: none;
            font-weight: 600;
            padding: 11px 18px;
            border-radius: 10px;
            display: inline-block;
        }

        .btn-primary {
            background: var(--primary);
            color: #ffffff;
        }

        .btn-primary:hover {
            background: var(--primary-hover);
        }

        .btn-secondary {
            background: var(--secondary);
            color: #ffffff;
        }

        .btn-secondary:hover {
            background: var(--secondary-hover);
        }

        .muted-link {
            color: var(--primary);
            text-decoration: none;
        }

        .muted-link:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>
    <main class="card">
        <?php if (!empty($_SESSION['username'])): ?>
            <h1>Welcome back, <?php echo htmlspecialchars($_SESSION['username']); ?></h1>
            <p>You are already signed in. Continue your flow from the login area or add a dashboard route next.</p>
            <div class="actions">
                <a class="btn btn-primary" href="?action=dashboard">Go dashboard</a>
            </div>
        <?php else: ?>
            <h1>Welcome to Blog-PHP</h1>
            <p>This is the main entry page for guests. Choose an action below to get started.</p>
            <div class="actions">
                <a class="btn btn-primary" href="?action=login">Login</a>
                <a class="btn btn-secondary" href="?action=signup">Create Account</a>
            </div>
        <?php endif; ?>
    </main>
</body>

</html>