<?php

require_once __DIR__ . '/vendor/autoload.php';

use App\Database\Connection;

$pdo = Connection::get();

// 1. Tabela de Usuários (preparada também para planos e LGPD do PRD)
$pdo->exec("
    CREATE TABLE IF NOT EXISTS users (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        name TEXT NOT NULL,
        email TEXT NOT NULL UNIQUE,
        password TEXT NOT NULL,
        plan TEXT NOT NULL DEFAULT 'free',
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    );
");

// 2. Tabela de Categorias
$pdo->exec("
    CREATE TABLE IF NOT EXISTS categories (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        name TEXT NOT NULL UNIQUE,
        is_essential INTEGER NOT NULL DEFAULT 1
    );
");

// 3. Tabela de Transações / Documentos Financeiros
$pdo->exec("
    CREATE TABLE IF NOT EXISTS transactions (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        user_id INTEGER REFERENCES users(id) ON DELETE CASCADE,
        category_id INTEGER REFERENCES categories(id) ON DELETE SET NULL,
        description TEXT NOT NULL,
        amount REAL NOT NULL,
        type TEXT NOT NULL DEFAULT 'expense',
        transaction_date DATE NOT NULL,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    );
");

// Garante retrocompatibilidade caso o banco local antigo já exista sem user_id
try {
    $pdo->exec("ALTER TABLE transactions ADD COLUMN user_id INTEGER REFERENCES users(id) ON DELETE CASCADE;");
} catch (\Throwable $e) {
    // Coluna já existe, segue normalmente
}

// 4. Popula categorias iniciais alinhadas ao PRD (apenas se estiver vazio)
$countCategories = (int) $pdo->query("SELECT COUNT(*) FROM categories")->fetchColumn();
if ($countCategories === 0) {
    $defaultCategories = [
        ['Energia elétrica', 1],
        ['Água e esgoto', 1],
        ['Internet', 1],
        ['Telefonia', 1],
        ['Cartão de crédito', 0],
        ['Seguros', 1],
        ['Assinaturas e serviços', 0],
        ['Outros', 0]
    ];

    $stmt = $pdo->prepare("INSERT OR IGNORE INTO categories (name, is_essential) VALUES (:name, :is_essential)");
    foreach ($defaultCategories as [$name, $isEssential]) {
        $stmt->execute([
            ':name' => $name,
            ':is_essential' => $isEssential
        ]);
    }
}

// Só exibe mensagem se for rodado manualmente no terminal (evita quebrar header() no navegador)
if (PHP_SAPI === 'cli') {
    echo "Banco de dados inicializado e atualizado com sucesso!\n";
}