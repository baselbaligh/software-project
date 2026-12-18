<?php
declare(strict_types=1);

namespace Tests\Unit;

use App\Core\AppException;
use App\Services\PaymentService;
use PHPUnit\Framework\TestCase;

final class PaymentServiceTest extends TestCase
{
    public function testCardPaymentReturnsPaidWithTxRef(): void
    {
        $res = (new PaymentService())->pay('Card', 450.0);
        $this->assertSame('Paid', $res['status']);
        $this->assertIsString($res['transactionRef']);
        $this->assertStringStartsWith('TX-', $res['transactionRef']);
    }

    public function testPayAtVenueReturnsUnpaid(): void
    {
        $res = (new PaymentService())->pay('Pay at venue', 350.0);
        $this->assertSame('Unpaid', $res['status']);
        $this->assertNull($res['transactionRef']);
    }

    public function testUnsupportedMethodThrows400(): void
    {
        $this->expectException(AppException::class);
        (new PaymentService())->pay('Cash', 100.0);
    }
}
