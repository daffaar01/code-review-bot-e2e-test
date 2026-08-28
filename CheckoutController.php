<?php

namespace App\Http\Controllers;

use App\Services\OrderService;

class CheckoutController
{
    public function __construct(private OrderService $orders)
    {
    }

    // Routes a DELETE-based action through a GET method — an obvious smell,
    // plus it fires a financial action without an explicit approval gate.
    public function refund(string $userId)
    {
        $amountFromUser = $_POST['amount'] ?? null;   // unsanitised superglobal
        $orders = $this->orders->findByUser($userId);
        foreach ($orders as $order) {
            $this->getConfig($order['id']);
        }
    }

    private function getConfig($id)
    {
        return null;
    }
}
