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
    public function updateEmail() //
    {
        if (!$this->validatePostMethod()) {
            exit;
        }

        if (session_status() === PHP_SESSION_NONE)
            session_start();
        $userId = $_SESSION['user_id'] ?? null;
        if (!$userId) {
            header('Location: index.php?action=login&error=' . urlencode('Please log in first.'));
            exit;
        }

        $email = trim($_POST['email'] ?? '');

        if ($email === '') {
            header('Location: index.php?action=dashboard&page=profile&error=' . urlencode('Email is required.'));
            exit;
        }

        try {
            $updated = $this->authServices->updateEmail($userId, $email);
            if (!$updated) {
                header('Location: index.php?action=dashboard&page=profile&error=' . urlencode('Failed to update email.'));
                exit;
            }

            $_SESSION['email'] = $email;

            header('Location: index.php?action=dashboard&page=profile&success=' . urlencode('Email updated successfully.'));
            exit;
        } catch (Exception $e) {
            header('Location: index.php?action=dashboard&page=profile&error=' . urlencode($e->getMessage()));
            exit;
        }
    }

    public function updatePassword() //
    {
        if (!$this->validatePostMethod()) {
            exit;
        }

        if (session_status() === PHP_SESSION_NONE)
            session_start();
        $userId = $_SESSION['user_id'] ?? null;
        if (!$userId) {
            header('Location: index.php?action=login&error=' . urlencode('Please log in first.'));
            exit;
        }

        $currentPassword = $_POST['current_password'] ?? '';
        $newPassword = $_POST['new_password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';

        if ($currentPassword === '' || $newPassword === '' || $confirmPassword === '') {
            header('Location: index.php?action=dashboard&page=profile&error=' . urlencode('All password fields are required.'));
            exit;
        }

        if ($newPassword !== $confirmPassword) {
            header('Location: index.php?action=dashboard&page=profile&error=' . urlencode('New passwords do not match.'));
            exit;
        }

        try {
            $updated = $this->authServices->updatePassword($userId, $currentPassword, $newPassword);
            if (!$updated) {
                header('Location: index.php?action=dashboard&page=profile&error=' . urlencode('Failed to update password.'));
                exit;
            }

            header('Location: index.php?action=dashboard&page=profile&success=' . urlencode('Password updated successfully.'));
            exit;
        } catch (Exception $e) {
            header('Location: index.php?action=dashboard&page=profile&error=' . urlencode($e->getMessage()));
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
            $this->startSession($user->getUserId(), $user->getUsername(), $user->getUserRole(), $user->getEmail());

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

    public function startSession($userId, $username, $role, $email) //
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $_SESSION['user_id'] = $userId;
        $_SESSION['username'] = $username;
        $_SESSION['user_role'] = $role;
        $_SESSION['email'] = $email;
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
    /*
       public function showForgetPassword()
       {
           if (session_status() === PHP_SESSION_NONE) {
               session_start();
           }

           require_once __DIR__ . '/../../Views/auth/forget_password.php';
       }


           public function forgetPassword()
           {
               if (!$this->validatePostMethod()) {
                   exit;
               }

               $emailOrUsername = trim($_POST['input'] ?? ($_POST['email'] ?? ''));
               $current_password = $_POST['current_password'] ?? '';
               $new_password = $_POST['new_password'] ?? '';

               if ($emailOrUsername === '' || $current_password === '' || $new_password === '') {
                   $params = http_build_query([
                       'action' => 'forget_password',
                       'error' => 'Email/Username, current password, and new password are required.',
                       'input' => $emailOrUsername,
                   ]);
                   header('Location: index.php?' . $params);
                   exit;
               }

               if ($current_password === $new_password) {
                   $params = http_build_query([
                       'action' => 'forget_password',
                       'error' => 'New password cannot be the same as the current password.',
                       'input' => $emailOrUsername,
                   ]);
                   header('Location: index.php?' . $params);
                   exit;
               }

               try {
                   // Use the login method to verify the user exists and the current password is correct
                   $user = $this->authServices->login($emailOrUsername, $current_password);

                   if (!$user) {
                       throw new Exception("Invalid credentials.");
                   }

                   // Note the correct parameter order and getter
                   $this->authServices->updatePassword($user->getUserId(), $current_password, $new_password);

                   header('Location: index.php?action=login&success=' . urlencode('Password reset successfully. Please login.'));
                   exit;
               } catch (Exception $e) {
                   $params = http_build_query([
                       'action' => 'forget_password',
                       'error' => $e->getMessage(),
                       'input' => $emailOrUsername,
                   ]);
                   header('Location: index.php?' . $params);
                   exit;
               }
           }
       */
}
