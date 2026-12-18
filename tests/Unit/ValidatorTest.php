<?php
declare(strict_types=1);

namespace Tests\Unit;

use App\Core\AppException;
use App\Core\Validator;
use PHPUnit\Framework\TestCase;

final class ValidatorTest extends TestCase
{
    public function testTrimsAndLowercasesValidData(): void
    {
        $clean = Validator::validate([
            'name'  => '  Omar Khaled  ',
            'email' => '  OMAR@Courtly.TEST ',
            'hours' => '3',
            'price' => '250.5',
        ], [
            'name'  => 'trim|required|string|min:2|max:100',
            'email' => 'trim|lowercase|required|email',
            'hours' => 'required|int|between:1,4',
            'price' => 'required|numeric|gt:0',
        ]);

        $this->assertSame('Omar Khaled', $clean['name']);
        $this->assertSame('omar@courtly.test', $clean['email']);
        $this->assertSame(3, $clean['hours']);
        $this->assertSame(250.5, $clean['price']);
    }

    public function testRejectsBooleansForIntAndNumeric(): void
    {
        try {
            Validator::validate([
                'hours' => true,
                'price' => false,
            ], [
                'hours' => 'required|int',
                'price' => 'required|numeric',
            ]);
            $this->fail('Expected AppException for boolean values.');
        } catch (AppException $e) {
            $this->assertSame(400, $e->status);
            $this->assertCount(2, $e->errors);
        }
    }

    public function testReportsAllMissingRequiredFields(): void
    {
        try {
            Validator::validate([], [
                'name'  => 'required|string',
                'email' => 'required|email',
            ]);
            $this->fail('Expected AppException for missing required fields.');
        } catch (AppException $e) {
            $this->assertSame(400, $e->status);
            $fields = array_column($e->errors, 'field');
            $this->assertSame(['name', 'email'], $fields);
        }
    }
}
