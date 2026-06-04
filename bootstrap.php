<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/app/Services/logger.php';

// Global handler 
// 3. Centralized Exception Handling (Observability)
// Add a global error handler in bootstrap.php:
set_exception_handler(function (Throwable $e) {
    Logger::error('Uncaught exception', [
        'message' => $e->getMessage(),
        'file' => $e->getFile(),
        'line' => $e->getLine(),
        'trace' => $e->getTraceAsString(),
        'user' => $_SESSION['username'] ?? 'guest',
        'url' => $_SERVER['REQUEST_URI'] ?? null,
    ]);

    // Show safe error to user
    http_response_code(500);
    $viewPath = __DIR__ . '/app/Views/systemErrors/internalServerError.php';
    if (file_exists($viewPath)) {
        require_once $viewPath;
    } else {
        echo "500 Internal Server Error";
    }
});






// 8. Configuration Layers (Environment Separation)
// Expand .env to support monitoring config:
$config = [
    'log_level' => getenv('LOG_LEVEL') ?: 'INFO',
    'monitoring_enabled' => getenv('MONITORING_SERVICE') !== false,
    'slow_query_threshold' => (int) (getenv('SLOW_QUERY_THRESHOLD_MS') ?: 100),
];



// Configure secure session cookie flags before starting the session.
if (session_status() === PHP_SESSION_NONE) {
    $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (isset($_SERVER['SERVER_PORT']) && (int) $_SERVER['SERVER_PORT'] === 443);

    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'domain' => '',
        'secure' => $isHttps,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
}

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Bootstrap auto-loading
// Registers an anonymous function as the autoloader.
// PHP will call this function whenever it encounters an undefined class
spl_autoload_register(function (string $class): void {
    $baseDir = __DIR__ . '/app/';
    $relativePath = str_replace('\\', DIRECTORY_SEPARATOR, $class) . '.php';
    $namespacedPath = $baseDir . $relativePath;

    if (file_exists($namespacedPath)) {
        require_once $namespacedPath;
        return;
    }

    $classMap = [
        'User' => $baseDir . 'Models/User.php',
        'UserRepository' => $baseDir . 'Models/ModelsRepository/UserRepository.php',
        'AuthServices' => $baseDir . 'Services/AuthServices/AuthServices.php',
        'AuthController' => $baseDir . 'Controllers/auth/AuthController.php'
    ];

    if (isset($classMap[$class]) && file_exists($classMap[$class])) {
        require_once $classMap[$class];
    }
});


function createAuthController(): AuthController
{
    try {
        $pdo = getDatabaseConnection();

        $userRepository = new UserRepository($pdo);
        $authServices = new AuthServices($userRepository);
        $authController = new AuthController($authServices);

        return $authController;
    } catch (Throwable $e) {
        throw new RuntimeException('Application bootstrap failed.', 0, $e);
    }
}

function createUserProjectController()
{
    try {
        $pdo = getDatabaseConnection();

        require_once __DIR__ . '/app/Models/ModelsRepository/ProjectRepository.php';
        require_once __DIR__ . '/app/Models/ModelsRepository/MediaRepository.php';
        require_once __DIR__ . '/app/Models/ModelsRepository/PivotRepository.php';
        require_once __DIR__ . '/app/Services/UserServices/ProjectServices.php';
        require_once __DIR__ . '/app/Controllers/user/UserProjectController.php';

        require_once __DIR__ . '/app/Services/UserServices/MediaService.php';
        
        $projectRepository = new ProjectRepository($pdo);
        $mediaRepository = new MediaRepository($pdo);
        $pivotRepository = new PivotRepository($pdo);
        $mediaService = new MediaService($mediaRepository);
        
        $projectServices = new ProjectServices($projectRepository, $mediaRepository, $pivotRepository, $mediaService);
        return new UserProjectController($projectServices);
    } catch (Throwable $e) {
        throw new RuntimeException('Application bootstrap failed for UserProjectController.', 0, $e);
    }
}

function createUserCertificationController()
{
    try {
        $pdo = getDatabaseConnection();

        require_once __DIR__ . '/app/Models/ModelsRepository/CertificationRepository.php';
        require_once __DIR__ . '/app/Models/ModelsRepository/MediaRepository.php';
        require_once __DIR__ . '/app/Models/ModelsRepository/PivotRepository.php';
        require_once __DIR__ . '/app/Services/UserServices/MediaService.php';
        require_once __DIR__ . '/app/Services/UserServices/CertificationService.php';
        require_once __DIR__ . '/app/Controllers/user/UserCertificationController.php';

        $certificationRepository = new CertificationRepository($pdo);
        $mediaRepository = new MediaRepository($pdo);
        $pivotRepository = new PivotRepository($pdo);
        $mediaService = new MediaService($mediaRepository);
        $certificationService = new CertificationService($certificationRepository, $mediaService, $pivotRepository);

        return new UserCertificationController($certificationService);
    } catch (Throwable $e) {
        throw new RuntimeException('Application bootstrap failed for UserCertificationController.', 0, $e);
    }
}

function createUserBlogController()
{
    try {
        $pdo = getDatabaseConnection();

        require_once __DIR__ . '/app/Models/ModelsRepository/BlogRepository.php';
        require_once __DIR__ . '/app/Models/ModelsRepository/MediaRepository.php';
        require_once __DIR__ . '/app/Models/ModelsRepository/PivotRepository.php';
        require_once __DIR__ . '/app/Services/UserServices/MediaService.php';
        require_once __DIR__ . '/app/Services/UserServices/BlogService.php';
        require_once __DIR__ . '/app/Controllers/user/UserBlogController.php';

        $blogRepository = new BlogRepository($pdo);
        $mediaRepository = new MediaRepository($pdo);
        $pivotRepository = new PivotRepository($pdo);
        $mediaService = new MediaService($mediaRepository);
        $blogService = new BlogService($blogRepository, $mediaService, $pivotRepository);

        return new UserBlogController($blogService);
    } catch (Throwable $e) {
        throw new RuntimeException('Application bootstrap failed for UserBlogController.', 0, $e);
    }
}

function createUserPostController()
{
    try {
        $pdo = getDatabaseConnection();

        require_once __DIR__ . '/app/Models/ModelsRepository/BlogRepository.php';
        require_once __DIR__ . '/app/Models/ModelsRepository/PostRepository.php';
        require_once __DIR__ . '/app/Models/ModelsRepository/MediaRepository.php';
        require_once __DIR__ . '/app/Models/ModelsRepository/PivotRepository.php';
        require_once __DIR__ . '/app/Services/UserServices/MediaService.php';
        require_once __DIR__ . '/app/Services/UserServices/PostService.php';
        require_once __DIR__ . '/app/Controllers/user/UserPostController.php';

        $blogRepository = new BlogRepository($pdo);
        $postRepository = new PostRepository($pdo);
        $mediaRepository = new MediaRepository($pdo);
        $pivotRepository = new PivotRepository($pdo);
        $mediaService = new MediaService($mediaRepository);
        $postService = new PostService($postRepository, $blogRepository, $mediaService, $pivotRepository);

        return new UserPostController($postService);
    } catch (Throwable $e) {
        throw new RuntimeException('Application bootstrap failed for UserPostController.', 0, $e);
    }
}

function createUserCourseController()
{
    try {
        $pdo = getDatabaseConnection();

        require_once __DIR__ . '/app/Models/ModelsRepository/CourseRepository.php';
        require_once __DIR__ . '/app/Models/ModelsRepository/MediaRepository.php';
        require_once __DIR__ . '/app/Models/ModelsRepository/PivotRepository.php';
        require_once __DIR__ . '/app/Services/UserServices/CourseService.php';
        require_once __DIR__ . '/app/Services/UserServices/MediaService.php';
        require_once __DIR__ . '/app/Controllers/user/UserCourseController.php';

        $courseRepository = new CourseRepository($pdo);
        $mediaRepository = new MediaRepository($pdo);
        $pivotRepository = new PivotRepository($pdo);
        $mediaService = new MediaService($mediaRepository);

        $courseService = new CourseService($courseRepository, $mediaService, $pivotRepository);

        return new UserCourseController($courseService);
    } catch (Throwable $e) {
        throw new RuntimeException('Application bootstrap failed for UserCourseController.', 0, $e);
    }
}

function createUserLectureController()
{
    try {
        $pdo = getDatabaseConnection();

        require_once __DIR__ . '/app/Models/ModelsRepository/CourseRepository.php';
        require_once __DIR__ . '/app/Models/ModelsRepository/LectureRepository.php';
        require_once __DIR__ . '/app/Models/ModelsRepository/MediaRepository.php';
        require_once __DIR__ . '/app/Models/ModelsRepository/PivotRepository.php';
        require_once __DIR__ . '/app/Services/UserServices/LectureService.php';
        require_once __DIR__ . '/app/Services/UserServices/MediaService.php';
        require_once __DIR__ . '/app/Controllers/user/UserLectureController.php';

        $courseRepository = new CourseRepository($pdo);
        $lectureRepository = new LectureRepository($pdo);
        $mediaRepository = new MediaRepository($pdo);
        $pivotRepository = new PivotRepository($pdo);
        $mediaService = new MediaService($mediaRepository);

        $lectureService = new LectureService($lectureRepository, $courseRepository, $mediaService, $pivotRepository);

        return new UserLectureController($lectureService);
    } catch (Throwable $e) {
        throw new RuntimeException('Application bootstrap failed for UserLectureController.', 0, $e);
    }
}

function createUserMediaController()
{
    try {
        $pdo = getDatabaseConnection();

        require_once __DIR__ . '/app/Models/ModelsRepository/MediaRepository.php';
        require_once __DIR__ . '/app/Services/UserServices/MediaService.php';
        require_once __DIR__ . '/app/Controllers/user/MediaController.php';

        $mediaRepository = new MediaRepository($pdo);
        $mediaService = new MediaService($mediaRepository);

        return new MediaController($mediaService);
    } catch (Throwable $e) {
        throw new RuntimeException('Application bootstrap failed for UserMediaController.', 0, $e);
    }
}

function createUserProfileController()
{
    try {
        $pdo = getDatabaseConnection();

        require_once __DIR__ . '/app/Models/ModelsRepository/ProfileRepository.php';
        require_once __DIR__ . '/app/Models/ModelsRepository/MediaRepository.php';
        require_once __DIR__ . '/app/Models/ModelsRepository/PivotRepository.php';
        require_once __DIR__ . '/app/Services/UserServices/MediaService.php';
        require_once __DIR__ . '/app/Services/UserServices/ProfileService.php';
        require_once __DIR__ . '/app/Controllers/user/UserProfileController.php';

        $profileRepository = new ProfileRepository($pdo);
        $mediaRepository   = new MediaRepository($pdo);
        $pivotRepository   = new PivotRepository($pdo);
        $mediaService      = new MediaService($mediaRepository);
        $profileService    = new ProfileService($profileRepository, $mediaService, $pivotRepository);

        return new UserProfileController($profileService);
    } catch (Throwable $e) {
        throw new RuntimeException('Application bootstrap failed for UserProfileController.', 0, $e);
    }
}
/*
function createUserAuthController()
{
    try {
        $pdo = getDatabaseConnection();

        require_once __DIR__ . '/app/Models/ModelsRepository/UserRepository.php';
        require_once __DIR__ . '/app/Services/AuthServices/AuthServices.php';
        require_once __DIR__ . '/app/Controllers/auth/AuthController.php';


        $UserRepository = new UserRepository($pdo);
        $AuthService = new AuthServices($UserRepository);

        return new AuthController($AuthService);
    } catch (Throwable $e) {
        throw new RuntimeException('Application bootstrap failed for AuthController.', 0, $e);
    }
}
*/
function createUserContactMessageController()
{
    try {
        $pdo = getDatabaseConnection();

        require_once __DIR__ . '/app/Models/ModelsRepository/ContactMessageRepository.php';
        require_once __DIR__ . '/app/Services/UserServices/ContactMessageService.php';
        require_once __DIR__ . '/app/Controllers/user/UserContactMessageController.php';

        $messageRepository = new ContactMessageRepository($pdo);
        $messageService = new ContactMessageService($messageRepository);

        return new UserContactMessageController($messageService);
    } catch (Throwable $e) {
        throw new RuntimeException('Application bootstrap failed for UserContactMessageController.', 0, $e);
    }
}

function createDashboardController()
{
    try {
        $pdo = getDatabaseConnection();

        require_once __DIR__ . '/app/Models/ModelsRepository/ProjectRepository.php';
        require_once __DIR__ . '/app/Models/ModelsRepository/CertificationRepository.php';
        require_once __DIR__ . '/app/Models/ModelsRepository/BlogRepository.php';
        require_once __DIR__ . '/app/Models/ModelsRepository/PostRepository.php';
        require_once __DIR__ . '/app/Models/ModelsRepository/CourseRepository.php';
        require_once __DIR__ . '/app/Models/ModelsRepository/LectureRepository.php';
        require_once __DIR__ . '/app/Models/ModelsRepository/MediaRepository.php';
        require_once __DIR__ . '/app/Models/ModelsRepository/PivotRepository.php';
        require_once __DIR__ . '/app/Models/ModelsRepository/ContactMessageRepository.php';
        require_once __DIR__ . '/app/Models/ModelsRepository/ProfileRepository.php';
        require_once __DIR__ . '/app/Controllers/user/DashboardController.php';

        $projectRepository = new ProjectRepository($pdo);
        $certificationRepository = new CertificationRepository($pdo);
        $blogRepository = new BlogRepository($pdo);
        $postRepository = new PostRepository($pdo);
        $courseRepository = new CourseRepository($pdo);
        $lectureRepository = new LectureRepository($pdo);
        $mediaRepository = new MediaRepository($pdo);
        $messageRepository = new ContactMessageRepository($pdo);
        $profileRepository = new ProfileRepository($pdo);

        return new DashboardController($projectRepository, $certificationRepository, $blogRepository, $postRepository, $courseRepository, $lectureRepository, $mediaRepository, $messageRepository, $profileRepository);
    } catch (Throwable $e) {
        throw new RuntimeException('Application bootstrap failed for DashboardController.', 0, $e);
    }
}

function createUserSiteController()
{
    try {
        $pdo = getDatabaseConnection();

        require_once __DIR__ . '/app/Models/ModelsRepository/UserRepository.php';
        require_once __DIR__ . '/app/Models/ModelsRepository/ProjectRepository.php';
        require_once __DIR__ . '/app/Models/ModelsRepository/CertificationRepository.php';
        require_once __DIR__ . '/app/Models/ModelsRepository/BlogRepository.php';
        require_once __DIR__ . '/app/Models/ModelsRepository/PostRepository.php';
        require_once __DIR__ . '/app/Models/ModelsRepository/CourseRepository.php';
        require_once __DIR__ . '/app/Models/ModelsRepository/LectureRepository.php';
        require_once __DIR__ . '/app/Models/ModelsRepository/MediaRepository.php';
        require_once __DIR__ . '/app/Models/ModelsRepository/PivotRepository.php';
        require_once __DIR__ . '/app/Controllers/guest/UserSiteController.php';

        $projectRepository = new ProjectRepository($pdo);
        $certificationRepository = new CertificationRepository($pdo);
        $blogRepository = new BlogRepository($pdo);
        $postRepository = new PostRepository($pdo);
        $courseRepository = new CourseRepository($pdo);
        $lectureRepository = new LectureRepository($pdo);
        $userRepository = new UserRepository($pdo);
        $mediaRepository = new MediaRepository($pdo);
        $pivotRepository = new PivotRepository($pdo);

        return new UserSiteController(
            $projectRepository,
            $certificationRepository,
            $blogRepository,
            $postRepository,
            $courseRepository,
            $lectureRepository,
            $userRepository,
            $mediaRepository,
            $pivotRepository
        );
    } catch (Throwable $e) {
        throw new RuntimeException('Application bootstrap failed for UserSiteController.', 0, $e);
    }
}

function getDatabaseConnection(): PDO
{
    $dbConfig = new dbConfig();
    return $dbConfig->createPDO();
}

function isLoggedIn(): ?string
{
    $check = !empty($_SESSION['username']);
    return $check ? $_SESSION['username'] : null;
}

function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function frontControllerUrl(array $params = []): string
{
    $scriptName = $_SERVER['SCRIPT_NAME'] ?? '/index.php';
    $basePath = rtrim(str_replace('\\', '/', dirname($scriptName)), '/');
    $path = ($basePath === '' ? '' : $basePath) . '/index.php';

    if (!empty($params)) {
        return $path . '?' . http_build_query($params);
    }

    return $path;
}

function assetUrl(string $assetPath = ''): string
{
    $projectRoot = realpath(__DIR__);
    $documentRoot = isset($_SERVER['DOCUMENT_ROOT']) ? realpath($_SERVER['DOCUMENT_ROOT']) : false;
    $baseUrl = '';

    if ($projectRoot !== false && $documentRoot !== false) {
        $projectRootNorm = str_replace('\\', '/', $projectRoot);
        $documentRootNorm = rtrim(str_replace('\\', '/', $documentRoot), '/');

        if (str_starts_with($projectRootNorm, $documentRootNorm)) {
            $relative = substr($projectRootNorm, strlen($documentRootNorm));
            $baseUrl = '/' . ltrim(str_replace('\\', '/', $relative), '/');
        }
    }

    return rtrim($baseUrl, '/') . '/public/' . ltrim($assetPath, '/');
}
