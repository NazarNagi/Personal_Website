<?php
require_once __DIR__ . '/../../Services/AuthServices/AuthServices.php';
class AuthController
{
    private $authServices;

    public function __construct(AuthServices $authServices)
    {
        $this->authServices = $authServices;
    }

    public function getAuthServices()
    {
        return $this->authServices;
    }

    public function signup() //
    {
        if (!$this->validatePostMethod()) {
            exit;
        }

        $username = trim($_POST['username'] ?? ($_POST['name'] ?? ''));
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($email === '' || $password === '' || $username === '') {
            $params = http_build_query([
                'action' => 'signup',
                'error' => 'Username, email, and password are required.',
                'username' => $username,
                'email' => $email,
            ]);
            header('Location: index.php?' . $params);
            exit;
        }

        try {
            $register = $this->authServices->signup($username, $email, $password);
            if (!$register) {
                return false;
            }

            header('Location: index.php?action=login&success=' . urlencode('Account created successfully.'));
            exit;
        } catch (Exception $e) {
            $params = http_build_query([
                'action' => 'signup',
                'error' => $e->getMessage(),
                'username' => $username,
                'email' => $email,
            ]);
            header('Location: index.php?' . $params);
            exit;
        }
    }

    public function showSignup() //
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }


        require_once __DIR__ . '/../../Views/auth/register.php';
    }

    public function login() //
    {
        if (!$this->validatePostMethod()) {
            exit;
        }
        $emailOrUsername = trim($_POST['input'] ?? ($_POST['email'] ?? ''));
        $password = $_POST['password'] ?? '';

        if ($emailOrUsername === '' || $password === '') {
            $params = http_build_query([
                'action' => 'login',
                'error' => 'Email or username and password are required.',
                'input' => $emailOrUsername,
            ]);
            header('Location: index.php?' . $params);
            exit;
        }

        try {
            $user = $this->authServices->login($emailOrUsername, $password);
            if (!$user) {
                return false;
            }
            $this->startSession($user->getUserId(), $user->getUsername(), $user->getUserRole());

            if ($_SESSION['user_role'] === 'user') {
                header('Location: index.php?action=dashboard');
                exit;
            }

            header('Location: index.php?action=dashboard');
            exit;
        } catch (Exception $e) {
            $params = http_build_query([
                'action' => 'login',
                'error' => $e->getMessage(),
                'input' => $emailOrUsername,
            ]);
            header('Location: index.php?' . $params);
            exit;
        }
    }
    public function showLogin() //
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }


        require_once __DIR__ . '/../../Views/auth/login.php';
    }

    public function startSession($userId, $username, $role) //
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $_SESSION['user_id'] = $userId;
        $_SESSION['username'] = $username;
        $_SESSION['user_role'] = $role;
    }

    public function endSession() //
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        session_destroy();
    }

    public function logout() //
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        session_destroy();
        header('Location: index.php?action=login&success=' . urlencode('You have been logged out.'));
        exit;
    }

    public function showDashboard() //
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (empty($_SESSION['username'])) {
            header('Location: index.php?action=login&error=' . urlencode('Please login first.'));
            exit;
        }

        require_once __DIR__ . '/../../Views/user/OwnerView/index.php';
    }


    public function validateGetMethod() //
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
            http_response_code(405);
            echo json_encode(['status' => 'error', 'message' => 'Method Not allowed, Only GET method is accepted.']);
            exit;
            return false;
        }

        return true;
    }

    public function validatePostMethod() //
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['status' => 'error', 'message' => 'Method Not allowed, Only POST method is accepted']);
            exit;
            return false;
        }

        return true;
    }
}
