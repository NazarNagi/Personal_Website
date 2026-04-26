<?php
require_once __DIR__ . '/config/database.php';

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
