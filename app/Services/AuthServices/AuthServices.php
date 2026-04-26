<?php
require_once __DIR__ . '/../../Models/ModelsRepository/UserRepository.php';
require_once __DIR__ . '/../../Models/User.php';
class AuthServices
{
    private $userRepository;

    public function __construct(UserRepository $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    public function getUserRepository()
    {
        return $this->userRepository;
    }

    public function login($email, $password) //
    {
        // login($email, $password)
        //   ↓
        // -0-validateEmail($email) 
        //   ↓
        // 2.findUserByEmail($email) → queries database, returns User or null
        //   ↓
        // 3.user->checkPassword($password) → verifies password hash
        //   ↓
        // 4.Returns User object on success

        if (!$this->validateEmail($email)) {
            throw new InvalidArgumentException('Invalid Credential.');
        }

        $user = $this->userRepository->findUserByEmail($email);

        if ($user === null || !$user->checkPassword($password)) {
            throw new RuntimeException('Invalid Credentials.');
        }

        return $user;
    }

    public function signup($username, $email, $password) //
    {
        // Validate input before creating domain object.
        if (!$this->validateEmail($email)) {
            throw new InvalidArgumentException('Invalid Credential.');
        }

        if (!$this->validatePassword($password)) {
            throw new InvalidArgumentException('Invalid Credential.');
        }

        if ($this->emailExists($email)) {
            throw new RuntimeException('User with this email already exists.');
        }

        // Hashing happens inside User::registerUser.
        $user = User::registerUser($username, $email, $password, 'user', 1);

        $created = $this->userRepository->createUser($user);
        if (!$created) {
            throw new RuntimeException('Unable to create user account.');
        }

        return $user;
    }


    public function validatePassword($password) //
    {
        if (strlen($password) < 8) {
            return false;
        }

        if (strlen($password) > 128) {
            return false;
        }

        if (!preg_match('/[A-Z]/', $password)) {
            return false;
        }

        if (!preg_match('/[a-z]/', $password)) {
            return false;
        }

        if (!preg_match('/\d/', $password)) {
            return false;
        }

        if (!preg_match('/[!@#$%^&*()_+\-=\[\]{};\':"\\|,.<>\/?]/', $password)) {
            return false;
        }

        return true;
    }


    public function validateEmail($email) //
    {
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }
    public function emailExists($email) //
    {
        return $this->userRepository->emailExists($email);
    }

    // Backward-compatible alias for older calls.
    public function emailExist($email) //
    {
        return $this->emailExists($email);
    }
}
