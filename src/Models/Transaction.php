<?php

namespace App\Models;

class Transaction
{
    public ?int $id;
    public string $description;
    public float $amount;
    public string $type; // 'income' ou 'expense'
    public ?int $category_id;
    public string $transaction_date;
    public ?string $created_at;

    public function __construct(
        ?int $id = null,
        string $description = "",
        float $amount = 0.0,
        string $type = "expense",
        ?int $category_id = null,
        string $transaction_date = "",
        ?string $created_at = null
    ) {
        $this->id = $id;
        $this->description = $description;
        $this->amount = $amount;
        $this->type = $type;
        $this->category_id = $category_id;
        $this->transaction_date = $transaction_date;
        $this->created_at = $created_at;
    }

    // Retorna o valor formatado para exibição (Ex: R$ 1.500,00)
    public function getFormattedAmount(): string
    {
        return "R$ " . number_format($this->amount, 2, ',', '.');
    }

    // Verifica se é uma receita
    public function isIncome(): bool
    {
        return $this->type === 'income';
    }
}