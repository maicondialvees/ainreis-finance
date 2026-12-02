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

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    // Processa o cadastro com confirmação de senha
    public function register(string $name, string $email, string $password, ?string $passwordConfirm = null): ?string
    {
        $name = trim($name);
        $email = trim(strtolower($email));

        if (strlen($name) < 2) {
            return "Informe seu nome completo.";
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return "Informe um endereço de e-mail válido.";
        }

        if (strlen($password) < 6) {
            return "A senha deve ter no mínimo 6 caracteres.";
        }

        if ($passwordConfirm !== null && $password !== $passwordConfirm) {
            return "As senhas digitadas não coincidem.";
        }

        if ($this->userRepo->findByEmail($email)) {
            return "Este e-mail já está cadastrado.";
        }

        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $user = new User(null, $name, $email, $hashedPassword);

        if ($this->userRepo->create($user)) {
            $newUser = $this->userRepo->findByEmail($email);
            if ($newUser) {
                session_regenerate_id(true);
                $_SESSION['user_id'] = $newUser->id;
                $_SESSION['user_name'] = $newUser->name;
            }
            return null;
        }

        return "Erro ao criar a conta. Tente novamente.";
    }

    // Processa o login tradicional
    public function login(string $email, string $password): ?string
    {
        $email = trim(strtolower($email));
        $user = $this->userRepo->findByEmail($email);

        if (!$user) {
            return "E-mail ou senha incorretos.";
        }

        if (password_verify($password, $user->password)) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = $user->id;
            $_SESSION['user_name'] = $user->name;
            return null;
        }

        return "E-mail ou senha incorretos.";
    }

    // Verifica se as credenciais do Google OAuth estão configuradas no ambiente
    public static function isGoogleEnabled(): bool
    {
        $clientId = $_ENV['GOOGLE_CLIENT_ID'] ?? getenv('GOOGLE_CLIENT_ID');
        $clientSecret = $_ENV['GOOGLE_CLIENT_SECRET'] ?? getenv('GOOGLE_CLIENT_SECRET');
        return !empty($clientId) && !empty($clientSecret);
    }

    // Monta a URL de redirecionamento oficial do Google OAuth 2.0
    public function getGoogleAuthUrl(): string
    {
        $clientId = $_ENV['GOOGLE_CLIENT_ID'] ?? getenv('GOOGLE_CLIENT_ID') ?: '';
        $redirectUri = $this->getGoogleRedirectUri();

        $state = bin2hex(random_bytes(16));
        $_SESSION['google_oauth_state'] = $state;

        $params = [
            'client_id' => $clientId,
            'redirect_uri' => $redirectUri,
            'response_type' => 'code',
            'scope' => 'openid email profile',
            'state' => $state,
            'prompt' => 'select_account'
        ];

        return 'https://accounts.google.com/o/oauth2/v2/auth?' . http_build_query($params);
    }

    // Processa o retorno do Google e cria/autentica o usuário
    public function handleGoogleCallback(string $code, string $state): ?string
    {
        $expectedState = $_SESSION['google_oauth_state'] ?? '';
        unset($_SESSION['google_oauth_state']);

        if (empty($state) || !hash_equals($expectedState, $state)) {
            return "Falha de segurança na autenticação com o Google. Tente novamente.";
        }

        $clientId = $_ENV['GOOGLE_CLIENT_ID'] ?? getenv('GOOGLE_CLIENT_ID') ?: '';
        $clientSecret = $_ENV['GOOGLE_CLIENT_SECRET'] ?? getenv('GOOGLE_CLIENT_SECRET') ?: '';
        $redirectUri = $this->getGoogleRedirectUri();

        // 1. Troca o código pelo Access Token
        $ch = curl_init('https://oauth2.googleapis.com/token');
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_TIMEOUT => 15,
            CURLOPT_POSTFIELDS => http_build_query([
                'code' => $code,
                'client_id' => $clientId,
                'client_secret' => $clientSecret,
                'redirect_uri' => $redirectUri,
                'grant_type' => 'authorization_code'
            ])
        ]);
        $tokenResponse = curl_exec($ch);
        curl_close($ch);

        $tokenData = json_decode((string)$tokenResponse, true);
        if (empty($tokenData['access_token'])) {
            return "Não foi possível validar o acesso com o Google.";
        }

        // 2. Obtém os dados do perfil do usuário no Google
        $ch = curl_init('https://www.googleapis.com/oauth2/v3/userinfo');
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 15,
            CURLOPT_HTTPHEADER => ['Authorization: Bearer ' . $tokenData['access_token']]
        ]);
        $userInfoResponse = curl_exec($ch);
        curl_close($ch);

        $googleUser = json_decode((string)$userInfoResponse, true);
        $email = trim(strtolower($googleUser['email'] ?? ''));
        $name = trim($googleUser['name'] ?? explode('@', $email)[0]);

        if (empty($email)) {
            return "O Google não retornou um endereço de e-mail válido.";
        }

        // 3. Busca o usuário no banco ou cria automaticamente
        $existingUser = $this->userRepo->findByEmail($email);
        if (!$existingUser) {
            $randomPassword = password_hash(bin2hex(random_bytes(24)), PASSWORD_DEFAULT);
            $newUser = new User(null, $name, $email, $randomPassword);
            if (!$this->userRepo->create($newUser)) {
                return "Erro ao registrar sua conta Google no sistema.";
            }
            $existingUser = $this->userRepo->findByEmail($email);
        }

        if ($existingUser) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = $existingUser->id;
            $_SESSION['user_name'] = $existingUser->name;
            return null;
        }

        return "Não foi possível concluir o login com o Google.";
    }

    private function getGoogleRedirectUri(): string
    {
        $customRedirect = $_ENV['GOOGLE_REDIRECT_URI'] ?? getenv('GOOGLE_REDIRECT_URI');
        if (!empty($customRedirect)) {
            return $customRedirect;
        }

        $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
            || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
        $scheme = $isHttps ? 'https' : 'http';
        $host = $_SERVER['HTTP_HOST'] ?? 'localhost';

        return $scheme . '://' . $host . '/index.php?action=google_callback';
    }

    public function logout(): void
    {
        session_destroy();
        header('Location: index.php');
        exit;
    }

    public static function check(): bool
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        return isset($_SESSION['user_id']);
    }

    public static function userId(): ?int
    {
        return $_SESSION['user_id'] ?? null;
    }
}