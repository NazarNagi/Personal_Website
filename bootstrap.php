<?php
require_once __DIR__ . '/config/database.php';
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
        'AuthController' => $baseDir . 'Controllers/auth/AuthController.php',
    ];

    if (isset($classMap[$class]) && file_exists($classMap[$class])) {
        require_once $classMap[$class];
    }
});


function createAuthController(): AuthController
{
    try {
        // $database = '';
        $pdo  = createConfig();

        $userRepository = new UserRepository($pdo);
        $authServices = new AuthServices($userRepository);
        $authController = new AuthController($authServices);

        return $authController;
    } catch (PDOException $e) {
        throw new RuntimeException('Database connection failed.', 0, $e);
    }
}

function createConfig()
{
    return new dbConfig()->createPDO();
}

function isLoggedIn()
{
    $check = !empty($_SESSION['username']);
    return $check ? $_SESSION['username'] : null;
}

function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}
