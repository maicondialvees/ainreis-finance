<?php

require_once __DIR__ . '/vendor/autoload.php';

use App\Database\Connection;

$pdo = Connection::get();

// 1. Tabela de Usuários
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

// 2. Tabela de Categorias (com coluna 'type' exigida pelo CategoryRepository)
$pdo->exec("
    CREATE TABLE IF NOT EXISTS categories (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        name TEXT NOT NULL UNIQUE,
        type TEXT NOT NULL DEFAULT 'expense',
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

// Migrações seguras caso alguma tabela antiga exista sem colunas novas
$migrations = [
    "ALTER TABLE users ADD COLUMN plan TEXT NOT NULL DEFAULT 'free';",
    "ALTER TABLE categories ADD COLUMN type TEXT NOT NULL DEFAULT 'expense';",
    "ALTER TABLE categories ADD COLUMN is_essential INTEGER NOT NULL DEFAULT 1;",
    "ALTER TABLE transactions ADD COLUMN user_id INTEGER REFERENCES users(id) ON DELETE CASCADE;",
    "ALTER TABLE transactions ADD COLUMN type TEXT NOT NULL DEFAULT 'expense';"
];

foreach ($migrations as $sql) {
    try {
        $pdo->exec($sql);
    } catch (\Throwable $e) {
        // Coluna já existe, segue normalmente
    }
}

// 4. Popula categorias iniciais (apenas se estiver vazio)
$countCategories = (int) $pdo->query("SELECT COUNT(*) FROM categories")->fetchColumn();
if ($countCategories === 0) {
    $defaultCategories = [
        ['Energia elétrica', 'expense', 1],
        ['Água e esgoto', 'expense', 1],
        ['Internet', 'expense', 1],
        ['Telefonia', 'expense', 1],
        ['Cartão de crédito', 'expense', 0],
        ['Seguros', 'expense', 1],
        ['Assinaturas e serviços', 'expense', 0],
        ['Outros', 'expense', 0],
        ['Salário / Renda Extra', 'income', 1]
    ];

    $stmt = $pdo->prepare("INSERT OR IGNORE INTO categories (name, type, is_essential) VALUES (:name, :type, :is_essential)");
    foreach ($defaultCategories as [$name, $type, $isEssential]) {
        $stmt->execute([
            ':name' => $name,
            ':type' => $type,
            ':is_essential' => $isEssential
        ]);
    }
}

if (PHP_SAPI === 'cli') {
    echo "Banco de dados atualizado com sucesso!\n";
}