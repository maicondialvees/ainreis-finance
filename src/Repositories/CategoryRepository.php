<?php

namespace App\Repositories;

use App\Database\Connection;
use App\Models\Category;
use PDO;

class CategoryRepository
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Connection::get();
    }

    // Busca todas as categorias (para o select do formulário)
    public function all(): array
    {
        $stmt = $this->db->query("SELECT * FROM categories ORDER BY type, is_essential DESC, name");
        $rows = $stmt->fetchAll();
        
        $categories = [];
        foreach ($rows as $row) {
            $categories[] = new Category(
                (int)$row['id'],
                $row['name'],
                $row['type'],
                (bool)$row['is_essential'] // Converte 1 ou 0 para true ou false
            );
        }
        return $categories;
    }

    // Busca apenas categorias de despesa
    public function getExpenses(): array
    {
        $stmt = $this->db->query("SELECT * FROM categories WHERE type = 'expense' ORDER BY is_essential DESC, name");
        $rows = $stmt->fetchAll();
        
        $categories = [];
        foreach ($rows as $row) {
            $categories[] = new Category((int)$row['id'], $row['name'], $row['type'], (bool)$row['is_essential']);
        }
        return $categories;
    }

    // Busca apenas categorias de receita
    public function getIncomes(): array
    {
        $stmt = $this->db->query("SELECT * FROM categories WHERE type = 'income' ORDER BY name");
        $rows = $stmt->fetchAll();
        
        $categories = [];
        foreach ($rows as $row) {
            $categories[] = new Category((int)$row['id'], $row['name'], $row['type'], (bool)$row['is_essential']);
        }
        return $categories;
    }
}