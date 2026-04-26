<?php
require_once __DIR__ . '/../User.php';
/**
    findUserById(id)
        -Executes prepared statement (SQL injection safe)
        -Filters soft-deleted users (deleted_at IS NULL)
        -Maps database row to User object via mapRowToUser()
    findUserByEmail(email)
        -Executes prepared statement (SQL injection safe)
        -Filters soft-deleted users (deleted_at IS NULL)
        -Maps database row to User object via mapRowToUser()
    findUserByUsername(username)
        -Executes prepared statement (SQL injection safe)
        -Filters soft-deleted users (deleted_at IS NULL)
        -Maps database row to User object via mapRowToUser()
    findActiveUsers(limit, offset)
    findDisabledUsers(limit, offset) if you use status flag
    findTrashedUsers(limit, offset) if you use deleted_at

    createUser(data)
    updateUser(id, data)
    updatePassword(id, passwordHash)
    disableUser(id) and enableUser(id) if status flag exists

    softDeleteUser(id)
    restoreUser(id)
    emailExists(email, excludeUserId = null)
    usernameExists(username, excludeUserId = null)
 */

class UserRepository
{
    private $pdo;


    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    public function findUserById($id)
    {
        $sql = 'SELECT * 
                FROM user 
                WHERE user_id = :user_id 
                AND deleted_at IS NULL
                LIMIT 1';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':user_id' => $id]);

        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$result) {
            return null;
        }

        return $this->mapRowToUser($result);
    }

    public function findUserByEmail($email)
    {
        $sql = 'SELECT * 
                FROM user 
                WHERE email = :email
                AND deleted_at IS NULL
                LIMIT 1';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':email' => $email]);

        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$result) {
            return null;
        }

        return $this->mapRowToUser($result);
    }
    public function findUserByUsername($username)
    {
        $sql = 'SELECT * 
                FROM user 
                WHERE username = :username 
                AND deleted_at IS NULL 
                LIMIT 1';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':username' => $username]);

        $result  = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$result) {
            return null;
        }

        return $this->mapRowToUser($result);
    }

    public function findActiveUsers($limit, $offset)
    {
        $sql = 'SELECT * 
                FROM user 
                WHERE deleted_at IS NULL 
                AND user_status = 1 
                ORDER BY user_id DESC
                LIMIT :limited OFFSET :offset';
        $stmt = $this->pdo->prepare($sql);

        $stmt->bindValue(':limited', (int)$limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
        $stmt->execute();

        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $users = [];
        foreach ($result as $row) {
            $users[] = $this->mapRowToUser($row);
        }


        return $users;
    }
    public function findDisabledUsers($limit, $offset)
    {
        //If I use status flag
        $sql = 'SELECT * 
                FROM user 
                WHERE deleted_at IS NULL 
                AND user_status =0 
                ORDER BY user_id DESC
                LIMIT :limited OFFSET :offset';
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':limited', (int)$limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
        $stmt->execute();

        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $users = [];
        foreach ($result as $row) {
            $users[] = $this->mapRowToUser($row);
        }


        return $users;
    }
    public function findTrashedUsers($limit, $offset)
    {
        //If I use deleted at
        $sql = 'SELECT * 
                FROM user 
                WHERE deleted_at IS NOT NULL 
                AND user_status = 0 
                ORDER BY user_id DESC
                LIMIT :limited OFFSET :offset';
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':limited', (int)$limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
        $stmt->execute();

        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $users = [];
        foreach ($result as $row) {
            $users[] = $this->mapRowToUser($row);
        }


        return $users;
    }

    public function createUser(User $user)
    {
        // Removed deleted_at (usually null on creation) and matched the insert to the current model fields
        $sql = 'INSERT INTO user(username, email, password_hash, user_role, user_status)
            VALUES (:username, :email, :password, :role, :status)';
        $stmt = $this->pdo->prepare($sql);

        $success = $stmt->execute([
            ':username'   => $user->getUsername(),
            ':email'      => $user->getEmail(),
            ':password'   => $user->getPasswordHash(),
            ':role'       => $user->getUserRole(),
            ':status'     => $user->getUserStatus()
        ]);

        return $success;
    }
    public function updateUserEmail($id, $email)
    {
        $sql = 'UPDATE user
                SET email = :email
                WHERE user_id = :user_id 
                AND deleted_at IS NULL 
                LIMIT 1';
        $stmt = $this->pdo->prepare($sql);
        $success = $stmt->execute([
            ':user_id' => $id,
            ':email' => $email
        ]);

        return $success;
    }
    public function updatePassword($id, $passwordHash)
    {
        $sql = 'UPDATE user
                SET password_hash = :password
                WHERE user_id = :user_id 
                AND deleted_at IS NULL 
                LIMIT 1';
        $stmt = $this->pdo->prepare($sql);
        $success = $stmt->execute([
            ':user_id' => $id,
            ':password' => $passwordHash
        ]);


        return $success;
    }

    public function updateUser($id, User $user)
    {
        $sql = 'UPDATE user
                SET username = :username, 
                    email = :email, 
                    user_role = :role, 
                    user_status = :status
                WHERE user_id = :user_id 
                AND deleted_at IS NULL 
                LIMIT 1';

        $stmt = $this->pdo->prepare($sql);

        $success = $stmt->execute([
            ':user_id'  => $id,
            ':username' => $user->getUsername(),
            ':email'    => $user->getEmail(),
            ':role'     => $user->getUserRole(),
            ':status'   => $user->getUserStatus()
        ]);

        return $success;
    }

    public function disableUser($id)
    {
        $sql = 'UPDATE user
                SET user_status = 0
                WHERE user_id = :user_id 
                AND deleted_at IS NULL 
                LIMIT 1';
        $stmt = $this->pdo->prepare($sql);
        $success = $stmt->execute([
            ':user_id' => $id
        ]);


        return $success;
    }
    public function enableUser($id)
    {
        // If status flag exist
        $sql = 'UPDATE user
                SET user_status = 1
                WHERE user_id = :user_id 
                AND deleted_at IS NULL 
                LIMIT 1';
        $stmt = $this->pdo->prepare($sql);
        $success = $stmt->execute([
            ':user_id' => $id
        ]);

        return $success;
    }
    public function softDeleteUser($id)
    {
        $sql = 'UPDATE user
                SET user_status = 0, deleted_at = :deleted_at
                WHERE user_id = :user_id 
                AND deleted_at IS NULL 
                LIMIT 1';
        $stmt = $this->pdo->prepare($sql);
        $success = $stmt->execute([
            ':user_id' => $id,
            ':deleted_at' => date('Y-m-d H:i:s')
        ]);

        return $success;
    }
    public function restoreUser($id)
    {
        $sql = 'UPDATE user
                SET user_status = 1, deleted_at = NULL
                WHERE user_id = :user_id 
                AND deleted_at IS NOT NULL 
                LIMIT 1';
        $stmt = $this->pdo->prepare($sql);
        $success = $stmt->execute([
            ':user_id' => $id
        ]);


        return $success;
    }
    ///////////////////////////////////////////////
    public function emailExists($email, $excludedUserId = null)
    {
        $sql = 'SELECT 1
                FROM user
                WHERE email = :email
                AND deleted_at IS NULL';

        if ($excludedUserId !== null) {
            $sql .= ' AND user_id <> :excluded_user_id';
        }

        $sql .= ' LIMIT 1';

        $stmt = $this->pdo->prepare($sql);
        $params = [':email' => $email];

        if ($excludedUserId !== null) {
            $params[':excluded_user_id'] = $excludedUserId;
        }

        $stmt->execute($params);

        return (bool) $stmt->fetchColumn();
    }
    ///////////////////////////////////////////////
    public function usernameExists($username, $excludedUserId = null)
    {
        $sql = 'SELECT 1
                FROM user
                WHERE username = :username
                AND deleted_at IS NULL';

        if ($excludedUserId !== null) {
            $sql .= ' AND user_id <> :excluded_user_id';
        }

        $sql .= ' LIMIT 1';

        $stmt = $this->pdo->prepare($sql);
        $params = [':username' => $username];

        if ($excludedUserId !== null) {
            $params[':excluded_user_id'] = $excludedUserId;
        }

        $stmt->execute($params);

        return (bool) $stmt->fetchColumn();
    }
    ///////////////////////////////////////////////
    //Suggested
    public function countActiveUsers()
    {
        $sql = 'SELECT COUNT(*) as total 
                FROM user 
                WHERE deleted_at IS NULL 
                AND user_status = 1';
        $stmt = $this->pdo->query($sql);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        return (int) $result['total'];
    }
    //Suggested
    public function countDisabledUsers()
    {
        $sql = 'SELECT COUNT(*) as total 
                FROM user 
                WHERE deleted_at IS NULL 
                AND user_status = 0';
        $stmt = $this->pdo->query($sql);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        return (int) $result['total'];
    }
    //Suggested
    public function countTrashedUsers()
    {
        $sql = 'SELECT COUNT(*) as total 
                FROM user 
                WHERE deleted_at IS NOT NULL';
        $stmt = $this->pdo->query($sql);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        return (int) $result['total'];
    }

    //Suggested
    public function permanentlyDeleteUser($id)
    {
        // This completely removes the row from the database
        $sql = 'DELETE FROM user WHERE user_id = :user_id LIMIT 1';
        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([':user_id' => $id]);
    }

    //Suggested
    public function findUsersByRole($role, $limit, $offset)
    {
        $sql = 'SELECT * FROM user 
                WHERE deleted_at IS NULL 
                AND user_role = :role 
                ORDER BY user_id DESC
                LIMIT :limit OFFSET :offset';
        $stmt = $this->pdo->prepare($sql);

        $stmt->bindValue(':role', $role, PDO::PARAM_STR);
        $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
        $stmt->execute();

        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $users = [];
        foreach ($results as $row) {
            $users[] = $this->mapRowToUser($row);
        }

        return $users;
    }

    // Rec
    private function mapRowToUser(array $row)
    {
        return User::fromDatabase(
            $row['user_id'],
            $row['username'],
            $row['email'],
            $row['password_hash'],
            $row['user_role'],
            $row['created_at'],
            $row['user_status'],
            $row['deleted_at']
        );
    }
}
