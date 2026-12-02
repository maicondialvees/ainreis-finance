<?php

namespace App\Models;

class User
{
    public ?int $id;
    public string $name;
    public string $email;
    public string $password;
    public ?string $created_at;

    public function __construct(
        ?int $id = null,
        string $name = "",
        string $email = "",
        string $password = "",
        ?string $created_at = null
    ) {
        $this->id = $id;
        $this->name = $name;
        $this->email = $email;
        $this->password = $password;
        $this->created_at = $created_at;
    }
}