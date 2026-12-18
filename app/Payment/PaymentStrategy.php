<?php
declare(strict_types=1);

namespace App\Payment;

interface PaymentStrategy
{
    /** @return array{status: string, transactionRef: ?string} */
    public function pay(float $amount): array;
}
