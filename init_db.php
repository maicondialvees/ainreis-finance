<?php

require __DIR__ . '/vendor/autoload.php';

use App\Database\Connection;

try {
    $pdo = Connection::get();

    // Cria a tabela de usuários
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS users (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            name TEXT NOT NULL,
            email TEXT NOT NULL UNIQUE,
            password TEXT NOT NULL,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        );
    ");

    // Adiciona a coluna user_id na tabela de transações (se não existir)
    // O SQLite não tem um comando fácil para adicionar coluna se já existir, 
    // então vamos tentar e ignorar o erro se já estiver lá.
    try {
        $pdo->exec("ALTER TABLE transactions ADD COLUMN user_id INTEGER REFERENCES users(id);");
    } catch (\Exception $e) {
        // Ignora o erro se a coluna já existir
    }

    echo "Banco de dados atualizado: tabela de usuários e coluna user_id adicionadas!\n";

} catch (Exception $e) {
    echo "Erro ao criar o banco: " . $e->getMessage() . "\n";
}