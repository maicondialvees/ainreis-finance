<?php

namespace App\Repositories;

use App\Database\Connection;
use App\Models\User;
use PDO;

class UserRepository
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Connection::get();
    }

    // Cria um novo usuário no banco
    public function create(User $user): bool
    {
        $sql = "INSERT INTO users (name, email, password) VALUES (:name, :email, :password)";
        $stmt = $this->db->prepare($sql);
        
        return $stmt->execute([
            ':name' => $user->name,
            ':email' => $user->email,
            ':password' => $user->password // A senha já virá criptografada
        ]);
    }

    // Busca um usuário pelo e-mail (para o login)
    public function findByEmail(string $email): ?User
    {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE email = :email");
        $stmt->execute([':email' => $email]);
        $row = $stmt->fetch();

        if (!$row) {
            return null;
        }

        return new User(
            (int)$row['id'],
            $row['name'],
            $row['email'],
            $row['password'],
            $row['created_at']
        );
    }

    // Busca um usuário pelo ID (para manter a sessão)
    public function findById(int $id): ?User
    {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();

        if (!$row) {
            return null;
        }

        return new User(
            (int)$row['id'],
            $row['name'],
            $row['email'],
            $row['password'],
            $row['created_at']
        );
    }
}