<?php
declare(strict_types=1);

namespace App\Payment;

class CardPayment implements PaymentStrategy
{
    public function pay(float $amount): array
    {
        return [
            'status'         => 'Paid',
            'transactionRef' => 'TX-' . strtoupper(bin2hex(random_bytes(4))),
        ];
    }
}
