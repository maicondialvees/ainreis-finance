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

    // Busca todas as transações DO USUÁRIO LOGADO (com filtro opcional de mês)
    public function all(int $userId, ?string $month = null): array
    {
        $sql = "
            SELECT t.*, c.name as category_name 
            FROM transactions t
            LEFT JOIN categories c ON t.category_id = c.id
            WHERE t.user_id = :user_id
        ";
        $params = [':user_id' => $userId];

        if ($month) {
            $sql .= " AND t.transaction_date LIKE :month";
            $params[':month'] = $month . '%';
        }

        $sql .= " ORDER BY t.transaction_date DESC, t.id DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $rows = $stmt->fetchAll();
        
        $transactions = [];
        foreach ($rows as $row) {
            $transactions[] = $this->hydrateTransaction($row);
        }
        return $transactions;
    }

    // Busca uma transação específica (garantindo que é do usuário)
    public function find(int $id, int $userId): ?Transaction
    {
        $stmt = $this->db->prepare("SELECT * FROM transactions WHERE id = :id AND user_id = :user_id");
        $stmt->execute([':id' => $id, ':user_id' => $userId]);
        $row = $stmt->fetch();

        if (!$row) return null;

        return $this->hydrateTransaction($row);
    }

    // Salva uma nova transação atrelada ao usuário
    public function create(Transaction $transaction, int $userId): bool
    {
        $sql = "INSERT INTO transactions (description, amount, type, category_id, transaction_date, user_id) 
                VALUES (:description, :amount, :type, :category_id, :transaction_date, :user_id)";
        
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':description' => $transaction->description,
            ':amount' => $transaction->amount,
            ':type' => $transaction->type,
            ':category_id' => $transaction->category_id,
            ':transaction_date' => $transaction->transaction_date,
            ':user_id' => $userId
        ]);
    }

    // Atualiza uma transação (apenas se for do usuário)
    public function update(Transaction $transaction, int $userId): bool
    {
        $sql = "UPDATE transactions 
                SET description = :description, amount = :amount, type = :type, 
                    category_id = :category_id, transaction_date = :transaction_date 
                WHERE id = :id AND user_id = :user_id";
        
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id' => $transaction->id,
            ':description' => $transaction->description,
            ':amount' => $transaction->amount,
            ':type' => $transaction->type,
            ':category_id' => $transaction->category_id,
            ':transaction_date' => $transaction->transaction_date,
            ':user_id' => $userId
        ]);
    }

    // Exclui uma transação (apenas se for do usuário)
    public function delete(int $id, int $userId): bool
    {
        $sql = "DELETE FROM transactions WHERE id = :id AND user_id = :user_id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':id' => $id, ':user_id' => $userId]);
    }

    // Calcula o resumo financeiro DO USUÁRIO
    public function getSummary(int $userId, ?string $month = null): array
    {
        $sql = "SELECT type, SUM(amount) as total FROM transactions WHERE user_id = :user_id";
        $params = [':user_id' => $userId];

        if ($month) {
            $sql .= " AND transaction_date LIKE :month";
            $params[':month'] = $month . '%';
        }

        $sql .= " GROUP BY type";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $rows = $stmt->fetchAll();

        $income = 0;
        $expense = 0;

        foreach ($rows as $row) {
            if ($row['type'] === 'income') $income = (float)$row['total'];
            else $expense = (float)$row['total'];
        }

        return [
            'income' => $income,
            'expense' => $expense,
            'balance' => $income - $expense
        ];
    }

    // Transforma os dados do banco em Objeto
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