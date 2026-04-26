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

    public function login($emailOrUsername, $password) //
    {
        $identifier = trim((string)$emailOrUsername);
        if ($identifier === '') {
            throw new InvalidArgumentException('Invalid Credentials.');
        }

        if (str_contains($identifier, '@')) {
            $email = $this->normalizeEmail($identifier);
            if (!$this->validateEmail($email)) {
                throw new InvalidArgumentException('Invalid Credentials.');
            }

            $user = $this->userRepository->findUserByEmail($email);
        } else {
            $username = $this->normalizeUsername($identifier);
            $user = $this->userRepository->findUserByUsername($username);
        }

        if ($user === null || !$user->checkPassword($password)) {
            throw new RuntimeException('Invalid Credentials.');
        }

        return $user;
    }

    public function signup($username, $email, $password) //
    {
        //suggest
        $username = $this->normalizeUsername($username);
        $email = $this->normalizeEmail($email);

        // Validate input before creating domain object.
        if (!$this->validateEmail($email)) {
            throw new InvalidArgumentException('Invalid Credential.');
        }

        if (!$this->validatePassword($password)) {
            throw new InvalidArgumentException('Invalid Credential.');
        }

        if ($this->emailExists($email) || $this->usernameExists($username)) {
            throw new RuntimeException('Signup failed. Please try again.');
        }

        // Hashing happens inside User::registerUser.
        $user = User::registerUser($username, $email, $password, 'user', 1);

        $created = $this->userRepository->createUser($user);
        if (!$created) {
            throw new RuntimeException('Unable to create user account.');
        }

        return $user;
    }

    //suggest
    private function normalizeEmail($email)
    {
        return strtolower(trim((string)$email));
    }
    //suggest
    private function normalizeUsername($username)
    {
        return trim((string)$username);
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

    public function usernameExists($username)
    {
        return $this->userRepository->usernameExists($username);
    }

    // Backward-compatible alias for older calls.
    public function usernameExist($username)
    {
        return $this->usernameExists($username);
    }
}
