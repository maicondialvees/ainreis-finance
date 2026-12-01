<?php

namespace App\Models;

class Category
{
    public ?int $id;
    public string $name;
    public string $type; 
    public bool $is_essential;

    public function __construct(
        ?int $id = null,
        string $name = "",
        string $type = "expense",
        bool $is_essential = true
    ) {
        $this->id = $id;
        $this->name = $name;
        $this->type = $type;
        $this->is_essential = $is_essential;
    }
}