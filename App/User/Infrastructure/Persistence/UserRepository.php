<?php

namespace App\User\Infrastructure\Persistence;

use App\User\Domain\Repository\UserInterface;
use App\User\Domain\Entity\User;
use App\Catalog\Infrastructure\Persistence\BaseRepository;
use PDO;

class UserRepository extends BaseRepository implements UserInterface
{
    public function __construct(PDO $db)
    {
        parent::__construct($db, 'users', 'user_id');
    }

    public function findByUsername(string $username)
    {
        $stmt = $this->db->prepare('SELECT * FROM users WHERE username = :username');
        $stmt->execute(['username' => $username]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row ? $this->mapToModel($row) : null;
    }

    public function create(array $data): int
    {
        // Check if role is provided, if not default to 'user'
        $role = $data['role'] ?? 'user';

        $stmt = $this->db->prepare("
            INSERT INTO users (username, email, password, role) 
            VALUES (:username, :email, :password, :role)
        ");

        $stmt->execute([
            'username' => $data['username'],
            'email' => $data['email'],
            'password' => $data['password'],
            'role' => $role
        ]);

        return (int)$this->db->lastInsertId();
    }

    public function findByEmail(string $email)
    {
        $stmt = $this->db->prepare('SELECT * FROM users WHERE email = :email');
        $stmt->execute(['email' => $email]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row ? $this->mapToModel($row) : null;
    }

    public function findAll(): array
    {
        $stmt = $this->db->query("SELECT * FROM users ORDER BY user_id DESC");
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return array_map(fn($row) => $this->mapToModel($row), $rows);
    }

    protected function mapToModel(array $row): object
    {
        // Ensure role has a default value if not set
        if (!isset($row['role'])) {
            $row['role'] = 'user';
        }

        return User::fromArray($row);
    }
}
