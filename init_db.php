<?php

require __DIR__ . '/vendor/autoload.php';

use App\Database\Connection;

try {
    $pdo = Connection::get();

    // Recria a tabela de Categorias com a nova coluna is_essential
    $pdo->exec("DROP TABLE IF EXISTS transactions");
    $pdo->exec("DROP TABLE IF EXISTS categories");

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS categories (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            name TEXT NOT NULL,
            type TEXT NOT NULL, -- 'income' (receita) ou 'expense' (despesa)
            is_essential INTEGER DEFAULT 1 -- 1 = Essencial, 0 = Não Essencial
        );
    ");

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS transactions (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            description TEXT NOT NULL,
            amount DECIMAL(10,2) NOT NULL,
            type TEXT NOT NULL,
            category_id INTEGER,
            transaction_date DATE NOT NULL,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (category_id) REFERENCES categories(id)
        );
    ");

    // Inserindo categorias com a distinção de essencial e não essencial
    $pdo->exec("
        INSERT INTO categories (name, type, is_essential) VALUES 
        -- Receitas (Geralmente não classificamos como essencial ou não, mas deixamos o padrão)
        ('Salário', 'income', 1),
        ('Investimentos', 'income', 1),
        
        -- Despesas ESSENCIAIS (1)
        ('Moradia/Aluguel', 'expense', 1),
        ('Contas Fixas (Luz/Água)', 'expense', 1),
        ('Supermercado', 'expense', 1),
        ('Transporte Público', 'expense', 1),
        ('Saúde/Farmácia', 'expense', 1),
        
        -- Despesas NÃO ESSENCIAIS (0)
        ('Lazer/Saídas', 'expense', 0),
        ('Restaurantes/Delivery', 'expense', 0),
        ('Assinaturas (Netflix/Spotify)', 'expense', 0),
        ('Compras/Roupas', 'expense', 0),
        ('Outros', 'expense', 0);
    ");

    echo "Banco de dados atualizado com categorias Essenciais e Não Essenciais!\n";

} catch (Exception $e) {
    echo "Erro ao criar o banco: " . $e->getMessage() . "\n";
}