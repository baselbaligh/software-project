<?php
declare(strict_types=1);

namespace App\Services;

use App\Core\AppException;
use App\Payment\CardPayment;
use App\Payment\PayAtVenue;

class PaymentService
{
    /** @return array{status: string, transactionRef: ?string} */
    public function pay(string $method, float $amount): array
    {
        $strategy = match ($method) {
            'Card'         => new CardPayment(),
            'Pay at venue' => new PayAtVenue(),
            default        => throw new AppException(400, 'Unsupported payment method'),
        };

        return $strategy->pay($amount);
    }
}
