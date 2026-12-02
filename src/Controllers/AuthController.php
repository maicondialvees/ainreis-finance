<?php

namespace App\Controllers;

use App\Repositories\UserRepository;
use App\Models\User;

class AuthController
{
    private UserRepository $userRepo;

    public function __construct()
    {
        $this->userRepo = new UserRepository();
        
        // Inicia a sessão se ainda não foi iniciada
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    // Processa o cadastro
    public function register(string $name, string $email, string $password): ?string
    {
        // Verifica se o e-mail já está em uso
        if ($this->userRepo->findByEmail($email)) {
            return "Este e-mail já está cadastrado.";
        }

        // Criptografa a senha (Segurança nível profissional)
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $user = new User(null, $name, $email, $hashedPassword);
        
        if ($this->userRepo->create($user)) {
            // Faz o login automático após o cadastro
            $newUser = $this->userRepo->findByEmail($email);
            if ($newUser) {
                $_SESSION['user_id'] = $newUser->id;
                $_SESSION['user_name'] = $newUser->name;
            }
            return null; // Retorna null se der tudo certo
        }

        return "Erro ao criar a conta. Tente novamente.";
    }

    // Processa o login
    public function login(string $email, string $password): ?string
    {
        $user = $this->userRepo->findByEmail($email);

        if (!$user) {
            return "E-mail ou senha incorretos.";
        }

        // Verifica se a senha digitada bate com a criptografada no banco
        if (password_verify($password, $user->password)) {
            $_SESSION['user_id'] = $user->id;
            $_SESSION['user_name'] = $user->name;
            return null; // Login com sucesso
        }

        return "E-mail ou senha incorretos.";
    }

    // Faz o logout
    public function logout(): void
    {
        session_destroy();
        header('Location: index.php');
        exit;
    }

    // Verifica se o usuário está logado
    public static function check(): bool
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        return isset($_SESSION['user_id']);
    }

    // Pega o ID do usuário logado
    public static function userId(): ?int
    {
        return $_SESSION['user_id'] ?? null;
    }
}