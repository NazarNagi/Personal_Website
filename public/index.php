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
    if ($action === 'update_email') {
        $contAuth->updateEmail();
        exit;
    }
    if ($action === 'update_password') {
        $contAuth->updatePassword();
        exit;
    }
    if ($action === 'store_project') {
        $contProject = createUserProjectController();
        $contProject->store($_POST);
        exit;
    }
    if ($action === 'update_project') {
        if (session_status() === PHP_SESSION_NONE)
            session_start();
        $id = $_GET['id'] ?? null;
        if ($id) {
            $contProject = createUserProjectController();
            $contProject->update($id, $_POST);
        }
        exit;
    }
    if ($action === 'delete_project') {
        if (session_status() === PHP_SESSION_NONE)
            session_start();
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
        if (session_status() === PHP_SESSION_NONE)
            session_start();
        $id = $_GET['id'] ?? null;
        if ($id) {
            $contCert = createUserCertificationController();
            $contCert->update($id, $_POST);
        }
        exit;
    }
    if ($action === 'delete_certification') {
        if (session_status() === PHP_SESSION_NONE)
            session_start();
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
        if (session_status() === PHP_SESSION_NONE)
            session_start();
        $id = $_GET['id'] ?? null;
        if ($id) {
            $contBlog = createUserBlogController();
            $contBlog->update($id, $_POST);
        }
        exit;
    }
    if ($action === 'delete_blog') {
        if (session_status() === PHP_SESSION_NONE)
            session_start();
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
        if (session_status() === PHP_SESSION_NONE)
            session_start();
        $id = $_GET['id'] ?? null;
        if ($id) {
            $contPost = createUserPostController();
            $contPost->update($id, $_POST);
        }
        exit;
    }
    if ($action === 'delete_post') {
        if (session_status() === PHP_SESSION_NONE)
            session_start();
        $id = $_GET['id'] ?? null;
        if ($id) {
            $contPost = createUserPostController();
            $contPost->destroy($id);
        }
        exit;
    }
    if ($action === 'publish_post') {
        if (session_status() === PHP_SESSION_NONE)
            session_start();
        $id = $_GET['id'] ?? null;
        if ($id) {
            $contPost = createUserPostController();
            $contPost->publish($id);
        }
        exit;
    }
    if ($action === 'unpublish_post') {
        if (session_status() === PHP_SESSION_NONE)
            session_start();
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
        if (session_status() === PHP_SESSION_NONE)
            session_start();
        $id = $_GET['id'] ?? null;
        if ($id) {
            $contCourse = createUserCourseController();
            $contCourse->update($id, $_POST);
        }
        exit;
    }
    if ($action === 'delete_course') {
        if (session_status() === PHP_SESSION_NONE)
            session_start();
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
        if (session_status() === PHP_SESSION_NONE)
            session_start();
        $id = $_GET['id'] ?? null;
        if ($id) {
            $contLecture = createUserLectureController();
            $contLecture->update($id, $_POST);
        }
        exit;
    }
    if ($action === 'delete_lecture') {
        if (session_status() === PHP_SESSION_NONE)
            session_start();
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
        if (session_status() === PHP_SESSION_NONE)
            session_start();
        $id = $_GET['id'] ?? null;
        if ($id) {
            $contMedia = createUserMediaController();
            $contMedia->destroy($id);
        }
        exit;
    }

    // Profile Routing
    if ($action === 'store_profile' || $action === 'update_profile_info') {
        $contProfile = createUserProfileController();
        $contProfile->store($_POST);
        exit;
    }
    /*
        if ($action === 'forget_password') {
            $contAuth = createUserAuthController();
            $contAuth->forgetPassword($_POST);
            exit;
        }
     */
    // Contact Message Routing
    if ($action === 'store_message') {
        $contMessage = createUserContactMessageController();
        $contMessage->store($_POST);
        exit;
    }
    if ($action === 'delete_message') {
        $id = $_GET['id'] ?? null;
        if ($id) {
            $contMessage = createUserContactMessageController();
            $contMessage->destroy($id);
        }
        exit;
    }
    if ($action === 'mark_read_message') {
        $id = $_GET['id'] ?? null;
        if ($id) {
            $contMessage = createUserContactMessageController();
            $contMessage->markRead($id);
        }
        exit;
    }
}

// Check method request type : GET
// Check action type
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    // 1. Dynamic Routing Check (Portfolio by Username)
    $url = isset($_GET['url']) ? rtrim($_GET['url'], '/') : '';
    if ($url !== '') {
        $urlParts = explode('/', $url);
        $username = $urlParts[0];
        $subPage = $urlParts[1] ?? '';

        $pdo = getDatabaseConnection();
        require_once __DIR__ . '/../app/Models/ModelsRepository/UserRepository.php';
        $userRepo = new UserRepository($pdo);
        $user = $userRepo->findUserByUsername($username);

        if ($user) {
            if ($user->getUserStatus() == 0) {
                http_response_code(403);
                require_once __DIR__ . '/../app/Views/systemErrors/accountInactive.php';
                exit;
            }

            // Store the username in session for fallback routes (e.g., error pages)
            $_SESSION['guest_portfolio_username'] = $user->getUsername();
            $userId = $user->getUserId();

            if ($subPage === 'projects') {
                $contUserSite = createUserSiteController();
                $contUserSite->projectsIndex($userId);
                exit;
            } elseif ($subPage === 'blogs') {
                $contUserSite = createUserSiteController();
                $contUserSite->blogsIndex($userId);
                exit;
            } elseif ($subPage === 'courses') {
                $contUserSite = createUserSiteController();
                $contUserSite->coursesIndex($userId);
                exit;
            } elseif ($subPage === 'certifications') {
                $contUserSite = createUserSiteController();
                $contUserSite->certificationsIndex($userId);
                exit;
            } elseif ($subPage === 'lectures') {
                $contUserSite = createUserSiteController();
                $contUserSite->lecturesIndex($userId);
                exit;
            } elseif ($subPage === '') {
                require_once __DIR__ . '/../app/Models/ModelsRepository/ProfileRepository.php';
                require_once __DIR__ . '/../app/Models/ModelsRepository/MediaRepository.php';
                require_once __DIR__ . '/../app/Models/ModelsRepository/PivotRepository.php';
                $profileRepo = new ProfileRepository($pdo);
                $profile = $profileRepo->findByUserId($userId);

                // Load profile photo and navbar logo if they have been uploaded
                $profilePhoto = null;
                $navbarLogo = null;
                if ($profile) {
                    $mediaRepo    = new MediaRepository($pdo);
                    $pivotRepo    = new PivotRepository($pdo);
                    $profilePivots = $pivotRepo->listProfileMedia($profile->getId());
                    foreach ($profilePivots as $pp) {
                        if ($pp->getMediaRole() === 'profile_photo') {
                            $profilePhoto = $mediaRepo->findById($pp->getMediaId());
                        } elseif ($pp->getMediaRole() === 'navbar_logo') {
                            $navbarLogo = $mediaRepo->findById($pp->getMediaId());
                        }
                    }
                }

                $viewPath = __DIR__ . '/../app/Views/guest/LandingPage/index.php';
                if (file_exists($viewPath)) {
                    require_once $viewPath;
                } else {
                    echo "<h1>Welcome to the portfolio of: " . htmlspecialchars($user->getUsername()) . "</h1>";
                }
            } else {
                http_response_code(404);
                require_once __DIR__ . '/../app/Views/systemErrors/pageNotFound.php';
            }
        } else {
            http_response_code(404);
            require_once __DIR__ . '/../app/Views/systemErrors/pageNotFound.php';
        }
        exit;
    }

    // 2. Standard GET Action Routing
    if ($action === null || $action === '') {
        require_once __DIR__ . '/../app/Views/guest/index.php';
        exit;
    }

    if ($action === 'login') {
        $contAuth->showLogin();
        exit;
    }
    /*
        if ($action === 'google_callback') {
            $contAuth->google_callback();
            exit;
        }

        if ($action === 'google_login') {
            $contAuth->googleLogin();
            exit;
        }
    */
    if ($action === 'signup') {
        $contAuth->showSignup();
        exit;
    }
    /* 
        if ($action === 'forget_password') {
            $contAuth->showForgetPassword();
            exit;
        }
    */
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
            'project' => '../app/Views/user/OwnerView/Project/crud.php',
            'certification' => '../app/Views/user/OwnerView/Certification/crud.php',
            'blog' => '../app/Views/user/OwnerView/Blog/crud.php',
            'blogpost' => '../app/Views/user/OwnerView/BlogPost/crud.php',
            'course' => '../app/Views/user/OwnerView/Course/crud.php',
            'lecture' => '../app/Views/user/OwnerView/Lecture/crud.php',
            'media' => '../app/Views/user/OwnerView/Media/crud.php'
        ];

        if (array_key_exists($entity, $allowedEntities)) {
            require_once __DIR__ . '/' . $allowedEntities[$entity];
            exit;
        } else {
            http_response_code(404);
            require_once __DIR__ . '/../app/Views/systemErrors/pageNotFound.php';
            exit;
        }
    }

    if ($action === 'edit') {
        if (session_status() === PHP_SESSION_NONE)
            session_start();
        if (empty($_SESSION['username'])) {
            header('Location: index.php?action=login&error=' . urlencode('Please login first.'));
            exit;
        }
        $entity = $_GET['entity'] ?? '';
        $id = $_GET['id'] ?? null;
        if (!$id) {
            http_response_code(404);
            require_once __DIR__ . '/../app/Views/systemErrors/pageNotFound.php';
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
            http_response_code(404);
            require_once __DIR__ . '/../app/Views/systemErrors/pageNotFound.php';
            exit;
        }
    }

    // Fallthrough for unrecognized GET actions
    http_response_code(404);
    require_once __DIR__ . '/../app/Views/systemErrors/pageNotFound.php';
    exit;
}

// Fallthrough for unhandled HTTP Methods or unhandled POST actions
http_response_code(404);
require_once __DIR__ . '/../app/Views/systemErrors/pageNotFound.php';
exit;