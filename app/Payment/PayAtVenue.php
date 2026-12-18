<?php
declare(strict_types=1);

namespace App\Payment;

class PayAtVenue implements PaymentStrategy
{
    public function pay(float $amount): array
    {
        return [
            'status'         => 'Unpaid',
            'transactionRef' => null,
        ];
    }
}
