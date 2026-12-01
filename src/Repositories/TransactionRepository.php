<?php

namespace App\Repositories;

use App\Database\Connection;
use App\Models\Transaction;
use PDO;

class TransactionRepository
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Connection::get();
    }

    // Busca todas as transações (com filtro opcional de mês)
    public function all(?string $month = null): array
    {
        $sql = "
            SELECT t.*, c.name as category_name 
            FROM transactions t
            LEFT JOIN categories c ON t.category_id = c.id
        ";
        $params = [];

        if ($month) {
            // Filtra onde a data começa com o mês informado (ex: '2026-12%')
            $sql .= " WHERE t.transaction_date LIKE :month";
            $params[':month'] = $month . '%';
        }

        $sql .= " ORDER BY t.transaction_date DESC, t.id DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $rows = $stmt->fetchAll();
        
        $transactions = [];
        foreach ($rows as $row) {
            $transaction = $this->hydrateTransaction($row);
            $transactions[] = $transaction;
        }
        return $transactions;
    }

    // Busca uma única transação pelo ID (para editar)
    public function find(int $id): ?Transaction
    {
        $stmt = $this->db->prepare("SELECT * FROM transactions WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();

        if (!$row) {
            return null;
        }

        return $this->hydrateTransaction($row);
    }

    // Salva uma nova transação no banco
    public function create(Transaction $transaction): bool
    {
        $sql = "INSERT INTO transactions (description, amount, type, category_id, transaction_date) 
                VALUES (:description, :amount, :type, :category_id, :transaction_date)";
        
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':description' => $transaction->description,
            ':amount' => $transaction->amount,
            ':type' => $transaction->type,
            ':category_id' => $transaction->category_id,
            ':transaction_date' => $transaction->transaction_date
        ]);
    }

    // Atualiza uma transação existente
    public function update(Transaction $transaction): bool
    {
        $sql = "UPDATE transactions 
                SET description = :description, amount = :amount, type = :type, 
                    category_id = :category_id, transaction_date = :transaction_date 
                WHERE id = :id";
        
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id' => $transaction->id,
            ':description' => $transaction->description,
            ':amount' => $transaction->amount,
            ':type' => $transaction->type,
            ':category_id' => $transaction->category_id,
            ':transaction_date' => $transaction->transaction_date
        ]);
    }

    // Exclui uma transação do banco
    public function delete(int $id): bool
    {
        $sql = "DELETE FROM transactions WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }

    // Calcula o total de Receitas, Despesas e o Saldo (com filtro de mês opcional)
    public function getSummary(?string $month = null): array
    {
        $sql = "SELECT type, SUM(amount) as total FROM transactions";
        $params = [];

        if ($month) {
            $sql .= " WHERE transaction_date LIKE :month";
            $params[':month'] = $month . '%';
        }

        $sql .= " GROUP BY type";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $rows = $stmt->fetchAll();

        $income = 0;
        $expense = 0;

        foreach ($rows as $row) {
            if ($row['type'] === 'income') {
                $income = (float)$row['total'];
            } else {
                $expense = (float)$row['total'];
            }
        }

        return [
            'income' => $income,
            'expense' => $expense,
            'balance' => $income - $expense
        ];
    }

    // Transforma os dados do banco em um Objeto Transaction
    private function hydrateTransaction(array $row): Transaction
    {
        return new Transaction(
            (int)$row['id'],
            $row['description'],
            (float)$row['amount'],
            $row['type'],
            $row['category_id'] ? (int)$row['category_id'] : null,
            $row['transaction_date'],
            $row['created_at']
        );
    }
}