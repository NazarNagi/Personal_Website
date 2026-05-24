<?php
require_once __DIR__ . '/config/database.php';

// Global handler 
// 3. Centralized Exception Handling (Observability)
// Add a global error handler in bootstrap.php:
set_exception_handler(function(Throwable $e) {
    Logger::error('Uncaught exception', [
        'message' => $e->getMessage(),
        'file' => $e->getFile(),
        'line' => $e->getLine(),
        'trace' => $e->getTraceAsString(),
        'user' => $_SESSION['username'] ?? 'guest',
        'url' => $_SERVER['REQUEST_URI'] ?? null,
    ]);
    
    // Send to monitoring service (e.g., Sentry, Rollbar)
    sendToExternalMonitoring($e);
    
    // Show safe error to user
    http_response_code(500);
    echo json_encode(['error' => 'An error occurred. Please try again.']);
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
