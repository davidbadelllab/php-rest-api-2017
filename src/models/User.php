<?php
declare(strict_types=1);

namespace App\Models;

use PDO;

/**
 * User Model
 * PHP 7.1 features: Scalar type hints, Return types, Nullable types
 */
class User
{
    private $conn;
    private $table = 'users';

    public $id;
    public $username;
    public $email;
    public $password;
    public $createdAt;

    public function __construct(PDO $db)
    {
        $this->conn = $db;
    }

    /**
     * Get all users
     *
     * @return array
     */
    public function getAll(): array
    {
        $query = "SELECT id, username, email, created_at
                  FROM {$this->table}
                  ORDER BY created_at DESC";

        $stmt = $this->conn->prepare($query);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    /**
     * Get user by ID
     *
     * @param int $id
     * @return array|null
     */
    public function getById(int $id): ?array
    {
        $query = "SELECT id, username, email, created_at
                  FROM {$this->table}
                  WHERE id = :id";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        $user = $stmt->fetch();
        return $user ?: null;
    }

    /**
     * Get user by email
     *
     * @param string $email
     * @return array|null
     */
    public function getByEmail(string $email): ?array
    {
        $query = "SELECT * FROM {$this->table} WHERE email = :email";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':email', $email);
        $stmt->execute();

        $user = $stmt->fetch();
        return $user ?: null;
    }

    /**
     * Create new user
     *
     * @param string $username
     * @param string $email
     * @param string $password
     * @return bool
     */
    public function create(string $username, string $email, string $password): bool
    {
        $query = "INSERT INTO {$this->table} (username, email, password)
                  VALUES (:username, :email, :password)";

        $stmt = $this->conn->prepare($query);

        // Hash password
        $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

        $stmt->bindParam(':username', $username);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':password', $hashedPassword);

        return $stmt->execute();
    }

    /**
     * Update user
     *
     * @param int $id
     * @param string $username
     * @param string $email
     * @return bool
     */
    public function update(int $id, string $username, string $email): bool
    {
        $query = "UPDATE {$this->table}
                  SET username = :username, email = :email
                  WHERE id = :id";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->bindParam(':username', $username);
        $stmt->bindParam(':email', $email);

        return $stmt->execute();
    }

    /**
     * Delete user
     *
     * @param int $id
     * @return bool
     */
    public function delete(int $id): bool
    {
        $query = "DELETE FROM {$this->table} WHERE id = :id";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);

        return $stmt->execute();
    }

    /**
     * Verify password
     *
     * @param string $password
     * @param string $hashedPassword
     * @return bool
     */
    public function verifyPassword(string $password, string $hashedPassword): bool
    {
        return password_verify($password, $hashedPassword);
    }
}
