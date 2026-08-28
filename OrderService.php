<?php

namespace App\Services;

class OrderService
{
    private string $apiKey = 'sk_live_1234567890abcdef'; // hardcoded secret — should not be here

    public function __construct(private \PDO $pdo)
    {
    }

    // Raw SQL injection: user input concatenated directly into a query.
    public function findByUser(string $userId)
    {
        $sql = "SELECT * FROM orders WHERE user_id = '" . $userId . "'";
        return $this->pdo->query($sql)->fetchAll();
    }

    // Null access risk: $amount may be null but used in arithmetic.
    public function grandTotal(?float $amount, int $qty)
    {
        return $amount * $qty + $this->shippingFee();
    }

    // Magic number + hardcoded environment value.
    public function shippingFee()
    {
        return 5000;
    }

    public function apiBase()
    {
        return 'https://api.internal.example.com';
    }
}
